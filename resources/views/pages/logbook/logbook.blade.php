@extends('layouts.app')

@section('body')
    <div class="row">
        <div class="col-12">
            <div class="mb-6">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                    <div>
                        <h1 class="h4 fw-bold mb-1" style="letter-spacing: -0.02em;">Logbook</h1>
                        <p class="text-muted small mb-0">Consultations and referrals of all patients, newest first</p>
                    </div>
                </div>

                <div class="card card-animate">
                    <div class="card-header pt-3 d-flex justify-content-between align-items-center">
                        <h6 class="card-title">
                            <i class="ti ti-notebook"></i> Patient Logbook
                        </h6>
                        <button type="button" class="btn btn-danger btn-sm text-light" id="logbookPdfBtn" disabled title="Search first to preview the PDF">
                            <i class="ti ti-file-type-pdf me-1"></i> Preview PDF
                        </button>
                    </div>
                    <div class="card-body">
                        <form id="logbookFilterForm" class="row g-2 align-items-end mb-2">
                            <div class="col-md-3">
                                <label class="form-label mb-1 text-dark fs-13 fw-medium">Patient Type</label>
                                <select class="form-control form-select-sm" name="ptype">
                                    <option value="">All</option>
                                    @foreach (\App\Http\Controllers\LogbookController::PATIENT_TYPES as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label mb-1 text-dark fs-13 fw-medium">Record</label>
                                <select class="form-control form-select-sm" name="rtype">
                                    <option value="">All</option>
                                    <option value="consultation">Consultations</option>
                                    <option value="referral">Referrals</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label mb-1 text-dark fs-13 fw-medium">Date From</label>
                                <input type="date" class="form-control form-control-sm" name="date_from">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label mb-1 text-dark fs-13 fw-medium">Date To</label>
                                <input type="date" class="form-control form-control-sm" name="date_to">
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-success btn-sm text-light">
                                    <i class="ti ti-search"></i> Search
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="logbookFilterReset">
                                    Reset
                                </button>
                            </div>
                        </form>
                        <hr>
                        <div class="table-responsive mt-2 p-2">
                            <table id="logbookTable" class="table table-hover" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Patient Type</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Type of Cases</th>
                                        <th>Chief Complaint</th>
                                        <th>Treatment</th>
                                        <th>Medicine</th>
                                        <th>Quantity</th>
                                    </tr>
                                </thead>
                                <tbody style="font-size: 10pt;"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PDF preview -->
    <div class="modal fade" id="logbookPdfModal" tabindex="-1" aria-labelledby="logbookPdfModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="logbookPdfModalLabel">
                        <i class="ti ti-file-type-pdf"></i> Logbook PDF Preview
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0 position-relative">
                    <div id="logbookPdfLoading" class="position-absolute top-50 start-50 translate-middle text-muted">
                        <span class="spinner-border spinner-border-sm me-1"></span> Generating PDF...
                    </div>
                    <iframe id="logbookPdfIframe" src="about:blank" style="width: 100%; height: 75vh; border: 0;" title="Logbook PDF"></iframe>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="@assetv('js/logbook/logbookScript.js')"></script>
@endpush
