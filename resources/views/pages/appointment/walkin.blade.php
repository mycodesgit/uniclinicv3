@extends('layouts.app')

@section('body')
    <div class="row ">
        <div class="col-12">
            <div class="mb-6">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                    <div>
                        <h1 class="h4 fw-bold mb-1" style="letter-spacing: -0.02em;">Consultations</h1>
                        <p class="text-muted small mb-0">Manage Patient consulations</p>
                    </div>
                </div>
                <div class="row g-4 mb-5">
                    <div class="col-md-12">
                        <ul class="nav nav-pills bg-light p-2 rounded-2" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-one-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-one" type="button" role="tab"
                                    aria-controls="pills-one" aria-selected="true"> <i class="ti ti-user-bolt"></i>
                                    Students
                                </button>
                            </li>
                            &nbsp;
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-two-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-two" type="button" role="tab"
                                    aria-controls="pills-two" aria-selected="false" tabindex="-1"> <i class="ti ti-user-code"></i>
                                    Employees
                                </button>
                            </li>
                            &nbsp;
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-three-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-three" type="button" role="tab"
                                    aria-controls="pills-three" aria-selected="false" tabindex="-1"> <i class="ti ti-users"></i>
                                    Guest
                                </button>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-12">
                        <div class="card card-animate">
                            <div class="card-header pt-3">
                                <h6 class="card-title">
                                    <i class="ti ti-search"></i> Search to show data
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="tab-content mt-1" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-one" role="tabpanel" aria-labelledby="pills-one-tab" tabindex="0">
                                        <form id="searchForm">
                                            <div class="row g-2">
                                                <div class="col-md-4">
                                                    <input type="text" id="searchInput" name="searchstud" class="form-control form-control-md" placeholder="Search Patient Last Name or First Name or Student ID">
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="submit" class="btn btn-success btn-md text-light">Search</button>
                                                </div>
                                            </div>
                                        </form>
                                        <hr>
                                        <div class="table-responsive">
                                            <table class="table table-striped" id="">
                                                <thead class="">
                                                    <tr>
                                                        <th>Name</th>
                                                        <th>StudID</th>
                                                        <th>Gender</th>
                                                        <th>Campus</th>
                                                        <th>Civil Status</th>
                                                        <th>Course</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="studentsTable">
                                                    <tr>
                                                        <td colspan="7" class="text-center">Search to load data</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <br>
                                            <nav>
                                                <ul class="pagination justify-content-center" id="paginationLinks"></ul>
                                            </nav>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-two" role="tabpanel" aria-labelledby="pills-two-tab" tabindex="0">
                                        <form id="searchEmpForm">
                                            <div class="row g-2">
                                                <div class="col-md-4">
                                                    <input type="text" id="searchEmpInput" name="searchemp" class="form-control form-control-md" placeholder="Search Patient Last Name or First Name or Employee ID">
                                                </div>
                                                <div class="col-md-4">
                                                    <button type="submit" class="btn btn-success btn-md text-light">Search</button>
                                                </div>
                                            </div>
                                        </form>
                                        <hr>
                                        <div class="table-responsive">
                                            <table class="table table-striped" id="">
                                                <thead class="">
                                                    <tr>
                                                        <th>Name</th>
                                                        <th>EmpID</th>
                                                        <th>Gender</th>
                                                        <th>Campus</th>
                                                        <th>Civil Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="employeesTable">
                                                    <tr>
                                                        <td colspan="6" class="text-center">Search to load data</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <br>
                                            <nav>
                                                <ul class="pagination justify-content-center" id="paginationEmpLinks"></ul>
                                            </nav>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-three" role="tabpanel" aria-labelledby="pills-three-tab" tabindex="0">
                                        <form id="searchGuestForm">
                                            <div class="row g-2">
                                                <div class="col-md-4">
                                                    <input type="text" id="searchGuestInput" name="searchguest" class="form-control form-control-md" placeholder="Search Patient Last Name or First Name or Patient ID">
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="submit" class="btn btn-success btn-md text-light">Search</button>
                                                </div>
                                                <div class="col-md-6 text-md-end">
                                                    <a href="{{ route('patients.students') }}" class="btn btn-outline-success btn-md">
                                                        <i class="ti ti-plus me-1"></i> New Guest Patient
                                                    </a>
                                                </div>
                                            </div>
                                        </form>
                                        <hr>
                                        <div class="table-responsive">
                                            <table class="table table-striped" id="">
                                                <thead class="">
                                                    <tr>
                                                        <th>Name</th>
                                                        <th>Patient ID</th>
                                                        <th>Gender</th>
                                                        <th>Civil Status</th>
                                                        <th>Patient Type</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="guestsTable">
                                                    <tr>
                                                        <td colspan="6" class="text-center">Search to load data</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <br>
                                            <nav>
                                                <ul class="pagination justify-content-center" id="paginationGuestLinks"></ul>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        var studentsReadRoute = "{{ route('patients.show') }}";
    </script>
    <script src="@assetv('js/validations/appointmentvalidation.js')"></script>
@endpush
