@php
    $caseTypes = [
        1 => 'New Cases',
        2 => 'Follow-up Cases',
        3 => 'Emergency Cases',
        4 => 'Teleconsultation',
        5 => 'Walk-in Consultation',
    ];
    $patientTypes = ['student' => 'Student', 'employee' => 'Employee', 'guest' => 'Guest'];
    $recordTypes  = ['consultation' => 'Consultations', 'referral' => 'Referrals'];

    $fmtDate = fn ($d) => $d ? \Carbon\Carbon::parse($d)->format('M d, Y') : '';
    $fmtTime = fn ($t) => $t ? \Carbon\Carbon::parse($t)->format('h:i A') : '';

    $period = 'All dates';
    if ($filters['date_from'] && $filters['date_to']) {
        $period = $fmtDate($filters['date_from']) . ' to ' . $fmtDate($filters['date_to']);
    } elseif ($filters['date_from']) {
        $period = 'From ' . $fmtDate($filters['date_from']);
    } elseif ($filters['date_to']) {
        $period = 'Up to ' . $fmtDate($filters['date_to']);
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MDHU Logbook</title>
    <style>
        /* Bottom margin (125px) is taller than the fixed footer (100px), so table rows break above it */
        @page { margin: 25px 50px 125px 50px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 8.5pt; color: #000; }

        .header-wrap { width: 100%; text-align: center; margin-bottom: 4px; }
        .header-img { width: 75%; }
        .title { text-align: center; font-weight: bold; font-size: 12pt; margin: 6px 0 2px; }
        .subtitle { text-align: center; font-size: 8.5pt; margin-bottom: 8px; }

        #logtable { width: 100%; border-collapse: collapse; }
        #logtable th, #logtable td { border: 1px solid #000; padding: 3px 4px; vertical-align: top; }
        #logtable th { background: #babcbe; font-weight: bold; text-align: center; }
        #logtable thead { display: table-header-group; }
        #logtable tr { page-break-inside: avoid; }
        .center { text-align: center; }
        .nowrap { white-space: nowrap; }

        .footer { position: fixed; bottom: -110px; left: 0; right: 0; height: 100px; }
        .footer-img-wrap { text-align: center; height: 82px; }
        .footer-img { height: 85px; width: 80%; }
        .footer-meta { font-size: 7pt; color: #444; margin-top: 4px; }
        .pagenum:before { content: counter(page); }
    </style>
</head>
<body>
    {{-- Fixed elements repeat on every page; keep this before the content --}}
    <div class="footer">
        @if ($footerImage)
            <div class="footer-img-wrap">
                <img src="{{ $footerImage }}" class="footer-img" alt="">
            </div>
        @endif
        <div class="footer-meta">
            Generated {{ now()->format('M d, Y h:i A') }}
            <span style="float: right;">Page <span class="pagenum"></span></span>
        </div>
    </div>

    @if ($headerImage)
        <div class="header-wrap">
            <img src="{{ $headerImage }}" class="header-img" alt="">
        </div>
    @endif

    <div class="title">PATIENT LOGBOOK</div>
    <div class="subtitle">
        {{ $period }}
        &nbsp;|&nbsp; Patients: {{ $patientTypes[$filters['ptype']] ?? 'All' }}
        &nbsp;|&nbsp; Records: {{ $recordTypes[$filters['rtype']] ?? 'Consultations and Referrals' }}
        &nbsp;|&nbsp; Total: {{ $rows->count() }}
    </div>

    <table id="logtable">
        <thead>
            <tr>
                <th style="width: 3%;">#</th>
                <th style="width: 15%;">Name</th>
                <th style="width: 7%;">Type</th>
                <th style="width: 8%;">Date</th>
                <th style="width: 6%;">Time</th>
                <th style="width: 10%;">Type of Cases</th>
                <th style="width: 16%;">Chief Complaint</th>
                <th style="width: 16%;">Treatment</th>
                <th style="width: 13%;">Medicine</th>
                <th style="width: 6%;">Quantity</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $i => $row)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $row['name'] }}</td>
                    <td class="center">{{ $patientTypes[$row['patient_type']] ?? 'N/A' }}</td>
                    <td class="nowrap">{{ $fmtDate($row['date']) }}</td>
                    <td class="nowrap">{{ $fmtTime($row['time']) }}</td>
                    <td>
                        @if ($row['record'] === 'referral')
                            Referral{{ !empty($row['referto']) ? ' to ' . $row['referto'] : '' }}
                        @else
                            {{ $caseTypes[$row['typeofconsultation']] ?? 'N/A' }}
                        @endif
                    </td>
                    <td>{{ $row['complaintname'] }}</td>
                    <td>{{ $row['treatment'] }}</td>
                    <td>{{ $row['medicinename'] }}</td>
                    <td class="center">{{ $row['qty'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="center">No records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
