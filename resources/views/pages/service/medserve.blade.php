@extends('layouts.app')

@section('body')
    <div class="row ">
        <div class="col-12">
            <div class="mb-6">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                    <div>
                        <h1 class="h4 fw-bold mb-1" style="letter-spacing: -0.02em;">Medical Services</h1>
                        <p class="text-muted small mb-0">Manage Medical Services Records</p>
                    </div>
                </div>
                <div class="row g-3 mb-5">
                    <div class="col-md-4">
                        <div class="card card-animate">
                            <div class="card-header pt-3 d-flex justify-content-between align-items-center">
                                <h6 class="card-title">
                                    <i class="ti ti-plus"></i> Add New Medical Services
                                </h6>
                            </div>
                            <div class="card-body">
                                <form id="medservrenderForm" method="POST">
                                    @csrf

                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label class="form-label mb-1 text-dark fs-14 fw-medium">Medical Services: <span class="text-danger">*</span></label>
                                            <input type="text" name="medservrender" class="form-control" oninput="var words = this.value.split(' '); for(var i = 0; i < words.length; i++){ words[i] = words[i].substr(0,1).toUpperCase() + words[i].substr(1); } this.value = words.join(' ');" required>
                                        </div>
                                    </div>

                                    <!-- Form Footer Actions -->
                                    <div class="offcanvas-footer mb-1 mt-4 pt-3 border-top">
                                        <div class="d-flex justify-content-between gap-2">
                                            <button type="reset" class="btn btn-light px-3">Clear</button>
                                            <button type="submit" class="btn btn-outline-success px-3">
                                                <i class="fas fa-save me-1"></i> Save Data
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card card-animate">
                            <div class="card-header pt-3 d-flex justify-content-between align-items-center">
                                <h6 class="card-title">
                                    <i class="ti ti-server"></i> List of Medical Services
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive mt-2 p-2">
                                    <table id="medserviceslistab" class="table table-hover" style="width: 100%">
                                        <thead class="">
                                            <tr>
                                                <th>Services</th>
                                                <th>Status</th>
                                                <th class="text-center" width="7%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody style="font-size: 10pt;">

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Center modal content -->
    <div class="modal fade" id="editMedServiceModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myCenterModalLabel">Edit Chief Complaint</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editMedServiceForm" method="POST">
                        @csrf

                        <!-- Hidden ID Field -->
                        <input type="hidden" name="id" id="editMedServiceId">

                        <div class="row g-3">
                            <!-- Category & Medicine Name -->
                            <div class="col-md-12">
                                <label class="form-label mb-1 text-dark fs-14 fw-medium" for="editMedServe">Medical Services: <span class="text-danger">*</span></label>
                                <input type="text" name="medservrender" class="form-control" id="editMedServe" required>
                            </div>
                        </div>

                        <!-- Form Footer Actions -->
                        <div class="offcanvas-footer mb-1 mt-4 pt-3 border-top">
                            <div class="d-flex justify-content-between gap-2">
                                <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success px-3">
                                    <i class="fas fa-save me-1"></i> Update Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="@assetv('js/servrender/medservrenderjs.js')"></script>
@endpush
