<?php

namespace App\Http\Controllers;

use App\Models\ClinicDB\Complaint;
use App\Models\ClinicDB\GuestPatient;
use App\Models\ClinicDB\PatientReferral;
use App\Models\ClinicDB\Patientvisit;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use PDF;

class LogbookController extends Controller
{
    public function index()
    {
        return view('pages.logbook.logbook');
    }

    /**
     * Every consultation and referral of every patient (students, employees, guests),
     * newest first, as one DataTables source.
     *
     * Optional filters: ptype (student|employee|guest), rtype (consultation|referral),
     * date_from, date_to (Y-m-d).
     */
    public function show(Request $request)
    {
        return response()->json(['data' => $this->buildRows($request)]);
    }

    /**
     * The same rows and filters as show(), as a Legal landscape PDF streamed
     * inline for the preview iframe.
     */
    public function pdf(Request $request)
    {
        $rows = $this->buildRows($request);

        $pdf = PDF::loadView('pages.logbook.pdf.logbookpdf', [
            'rows'        => $rows,
            'headerImage' => $this->imageDataUri('uilibs/images/allformheader/header-mdhu.png'),
            'footerImage' => $this->imageDataUri('uilibs/images/allformheader/footer.png'),
            'filters'     => [
                'ptype'     => $request->query('ptype'),
                'rtype'     => $request->query('rtype'),
                'date_from' => $request->query('date_from'),
                'date_to'   => $request->query('date_to'),
            ],
        ])->setPaper('Legal', 'landscape');

        return $pdf->stream('Logbook_' . now()->format('Y-m-d') . '.pdf', ['Attachment' => false]);
    }

    /**
     * Embeds a public image as a data URI so dompdf needs no file or remote access.
     */
    private function imageDataUri(string $relativePath): ?string
    {
        $path = public_path($relativePath);

        return is_file($path)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($path))
            : null;
    }

    private function buildRows(Request $request): Collection
    {
        $ptype    = $request->query('ptype');
        $rtype    = $request->query('rtype');
        $dateFrom = $request->query('date_from');
        $dateTo   = $request->query('date_to');

        $visits = collect();
        $referrals = collect();

        if ($rtype !== 'referral') {
            $visits = $this->applyFilters(Patientvisit::with(['transactions.batch.medicine']), $dateFrom, $dateTo)->get();
        }
        if ($rtype !== 'consultation') {
            $referrals = $this->applyFilters(PatientReferral::query(), $dateFrom, $dateTo)->get();
        }

        $names = $this->resolvePatientNames($visits->concat($referrals));

        $complaintIds = $visits->pluck('chief_complaint')
            ->filter()
            ->flatMap(fn ($v) => explode(',', $v))
            ->map(fn ($id) => trim($id))
            ->filter()
            ->unique();

        $complaints = $complaintIds->isNotEmpty()
            ? Complaint::whereIn('id', $complaintIds)->pluck('complaintname', 'id')
            : collect();

        $rows = collect();

        foreach ($visits as $visit) {
            $patient = $this->patientFor($visit, $names);

            $medicineNames = $visit->transactions
                ->map(fn ($tx) => $tx->batch->medicine->name ?? null)
                ->filter()
                ->unique()
                ->implode(', ');

            $totalQty = $visit->transactions->sum('quantity');

            $rows->push([
                'record'             => 'consultation',
                'id'                 => $visit->id,
                'name'               => $patient['name'],
                'patient_type'       => $patient['type'],
                'date'               => $visit->date,
                'time'               => $visit->time,
                'typeofconsultation' => $visit->typeofconsultation,
                'complaintname'      => collect(explode(',', (string) $visit->chief_complaint))
                    ->map(fn ($id) => $complaints[trim($id)] ?? null)
                    ->filter()
                    ->implode(', '),
                'treatment'          => $visit->treatment,
                'medicinename'       => $medicineNames ?: 'N/A',
                'qty'                => $totalQty > 0 ? $totalQty : ($visit->qty ?? 0),
            ]);
        }

        foreach ($referrals as $refer) {
            $patient = $this->patientFor($refer, $names);

            $rows->push([
                'record'             => 'referral',
                'id'                 => $refer->id,
                'name'               => $patient['name'],
                'patient_type'       => $patient['type'],
                'date'               => $refer->date,
                'time'               => $refer->time,
                'typeofconsultation' => null,
                'referto'            => $refer->preferto,
                'complaintname'      => $refer->reasonrefer,
                'treatment'          => $refer->treatmentmedgiven,
                'medicinename'       => 'N/A',
                'qty'                => 0,
            ]);
        }

        if ($ptype) {
            $rows = $rows->where('patient_type', $ptype);
        }

        return $rows->sort(function ($a, $b) {
            return [$b['date'], $b['time']] <=> [$a['date'], $a['time']];
        })->values();
    }

    private function applyFilters($query, $dateFrom, $dateTo)
    {
        if ($dateFrom) {
            $query->whereDate('date', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('date', '<=', $dateTo);
        }

        return $query;
    }

    /**
     * Looks up names only for the patients that appear in the records, from the
     * three sources: students (enrollment, by stid), guests (guestpatient, by
     * stdntID GSTP-xxxx) and employees (hremp, by stdntID).
     */
    private function resolvePatientNames(Collection $records): array
    {
        $studentIds = $records->pluck('stid')->filter()->unique()->values();
        $otherIds   = $records->filter(fn ($r) => empty($r->stid))
            ->pluck('stdntID')->filter()->unique()->values();

        $students = collect();
        foreach ($studentIds->chunk(1000) as $chunk) {
            $students = $students->union(
                DB::connection('enrollment')->table('students')
                    ->select('id', 'lname', 'fname', 'mname', 'ext')
                    ->whereIn('id', $chunk)
                    ->get()->keyBy('id')
            );
        }

        $guests = collect();
        $employees = collect();
        foreach ($otherIds->chunk(1000) as $chunk) {
            $guests = $guests->union(
                GuestPatient::select('patientID', 'lname', 'fname', 'mname', 'ext')
                    ->whereIn('patientID', $chunk)
                    ->get()->keyBy('patientID')
            );
            $employees = $employees->union(
                DB::connection('hremp')->table('employees')
                    ->select('emp_ID', 'lname', 'fname', 'mname', 'suffix as ext')
                    ->whereIn('emp_ID', $chunk)
                    ->get()->keyBy('emp_ID')
            );
        }

        return compact('students', 'guests', 'employees');
    }

    private function patientFor($record, array $names): array
    {
        if (!empty($record->stid)) {
            return [
                'name' => $this->formatName($names['students'][$record->stid] ?? null),
                'type' => 'student',
            ];
        }

        $key = $record->stdntID;

        if ($key !== null && isset($names['guests'][$key])) {
            return ['name' => $this->formatName($names['guests'][$key]), 'type' => 'guest'];
        }

        return [
            'name' => $this->formatName($key !== null ? ($names['employees'][$key] ?? null) : null),
            'type' => 'employee',
        ];
    }

    private function formatName($person): string
    {
        if (!$person) {
            return 'Unknown patient';
        }

        $first = trim(implode(' ', array_filter([$person->fname, $person->mname, $person->ext ?? null])));

        return trim($person->lname . ', ' . $first, ', ');
    }
}
