@extends('layouts.app')

@section('body')
    <div class="row ">
        <div class="col-12">
            <div class="mb-6">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                    <div>
                        <h1 class="h4 fw-bold mb-1" style="letter-spacing: -0.02em;">Patients</h1>
                        <p class="text-muted small mb-0">Manage Patient Records</p>
                    </div>
                </div>
                <div class="row g-4 mb-5">
                    <div class="col-md-12">
                        <div class="card card-animate">
                            <div class="row align-items-end">
                                <div class="col-xl-9 col-lg-8">
                                    <div class="d-sm-flex align-items-center position-relative z-0 overflow-hidden p-3">
                                        {{-- <img src="{{ asset('assets/img/icons/shape-01.svg') }}" alt="img" class="z-n1 position-absolute end-0 top-0 d-none d-lg-flex"> --}}
                                        <a href="javascript:void(0);" class="avatar avatar-xxxl patient-avatar me-2 flex-shrink-0">
                                            <img src="{{ asset('assets/img/user.png') }}" alt="product" class="rounded">
                                        </a>
                                        <div>
                                            <p class="mb-0 d-inline-flex align-items-center mb-1">
                                                <i class="ti ti-id me-1 text-dark"></i>Student ID No. : <span class="text-primary ms-1" style="font-weight: bold">{{ $patients->stud_id }}</span>&nbsp;&nbsp;&nbsp;&nbsp;
                                                <i class="ti ti-school me-1 text-dark"></i>Course : <span class="text-primary ms-1" style="font-weight: bold">{{ $student->enhiscourse ?? 'N/A' }}</span>
                                            </p>
                                            <h5 class="mb-1"><span style="color: teal; font-weight: bold">{{ $patients->fname }} {{ $patients->lname }}</span></h5>
                                            <p class="mb-3">{{ $patients->address }}</p>
                                            <div class="d-flex align-items-center flex-wrap">
                                                <p class="mb-0 d-inline-flex align-items-center"><i class="ti ti-phone me-1 text-dark"></i>Phone No. : <span class="text-dark ms-1">0{{ $patients->contact }}</span></p>
                                                <span class="mx-2 text-light">|</span>
                                                <p class="mb-0 d-inline-flex align-items-center"><i class="ti ti-calendar-time me-1 text-dark"></i>Last Visited : <span class="text-dark ms-1">30 Apr 2025</span></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-4">
                                    <div class="p-3 text-lg-end">
                                        <a href="{{ route('showprehepdf', $encryptedStudentId) }}" target="_blank" class="btn btn-success text-light"><i class="ti ti-calendar-event me-1"></i>Pre-entrance Health Examination</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <ul class="nav nav-pills bg-light p-2 rounded-2" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-one-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-one" type="button" role="tab"
                                    aria-controls="pills-one" aria-selected="true"> <i class="ti ti-user-bolt"></i>
                                    Personal Information
                                </button>
                            </li>
                            &nbsp;
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-two-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-two" type="button" role="tab"
                                    aria-controls="pills-two" aria-selected="false" tabindex="-1"> <i class="ti ti-file-text"></i>
                                    Medical History
                                </button>
                            </li>
                            &nbsp;
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-three-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-three" type="button" role="tab"
                                    aria-controls="pills-three" aria-selected="false" tabindex="-1"> <i class="ti ti-file-time"></i>
                                    Physical Examination
                                </button>
                            </li>
                            &nbsp;
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-four-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-four" type="button" role="tab"
                                    aria-controls="pills-four" aria-selected="false" tabindex="-1"> <i class="ti ti-file-info"></i>
                                    Patient Data Records
                                </button>
                            </li>
                        </ul>
                    </div>

                    <div class="col-md-12">
                        <div class="tab-content mt-1" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-one" role="tabpanel" aria-labelledby="pills-one-tab" tabindex="0">
                                <div class="card card-animate">
                                    <div class="card-header">
                                        <h6 class="fw-bold mb-0 d-flex align-items-center" style="color: teal"><i class="ti ti-user me-1"></i> Personal Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-2">
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Last Name<span class="text-danger ms-1">*</span></label>
                                                    <input type="text" class="form-control form-control-sm readonlytext update-field" value="{{ strtoupper($patients->lname) }}" data-column-id="{{ $patients->id }}" data-column-name="lname" placeholder="Enter Last Name" readonly>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">First Name<span class="text-danger ms-1">*</span></label>
                                                    <input type="text" class="form-control form-control-sm readonlytext update-field" value="{{ strtoupper($patients->fname) }}" data-column-id="{{ $patients->id }}" data-column-name="fname" placeholder="Enter First Name" readonly>
                                                </div>
                                            </div>


                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Middle Name<span class="text-danger ms-1">*</span></label>
                                                    <input type="text" class="form-control form-control-sm readonlytext update-field" value="{{ strtoupper($patients->mname) }}" data-column-id="{{ $patients->id }}" data-column-name="mname" placeholder="Enter Middle  Name" readonly>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Ext. Name<span class="text-danger ms-1">*</span></label>
                                                    <select name="ext" class="form-control form-control-sm update-field">
                                                        <option value=""> --Select-- </option>
                                                        <option value="Jr." data-column-id="{{ $patients->id }}" data-column-name="ext" @if($patients->ext == "Jr.") selected @endif>Jr.</option>
                                                        <option value="Sr." data-column-id="{{ $patients->id }}" data-column-name="ext" @if($patients->ext == "Sr.") selected @endif>Sr.</option>
                                                        <option value="III" data-column-id="{{ $patients->id }}" data-column-name="ext" @if($patients->ext == "III") selected @endif>III</option>
                                                        <option value="IV"  data-column-id="{{ $patients->id }}" data-column-name="ext" @if($patients->ext_name == "IV") selected @endif>IV</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Date of Birth<span class="text-danger ms-1">*</span></label>
                                                    <input type="date" value="{{ $patients->bday }}" class="form-control form-control-sm">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Sex<span class="text-danger ms-1">*</span></label>
                                                    <select name="sex" id="sex" class="form-control form-control-sm">
                                                        <option value="Male" data-column-id="{{ $patients->id }}" data-column-name="sex" @if($patients->gender == "Male") selected @endif>Male</option>
                                                        <option value="Female" data-column-id="{{ $patients->id }}" data-column-name="sex" @if($patients->gender == "Female") selected @endif>Female</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Height (cm)</label>
                                                    <input type="text" name="height_cm" id="height_cm" value="{{ $patients->height_cm }}" data-column-id="{{ $patients->id }}" data-column-name="height_cm" class="form-control form-control-sm update-field" placeholder="N/A">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Height (ft)</label><br>
                                                    <input type="text" name="height_ft" id="height_ft" value="{{ $patients->height_ft }}" data-column-id="{{ $patients->id }}" data-column-name="height_ft" class="form-control form-control-sm update-field" placeholder="N/A">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Weight (kg)</label><br>
                                                    <input type="text" name="weight_kg" id="weight_kg" value="{{ $patients->weight_kg }}" data-column-id="{{ $patients->id }}" data-column-name="weight_kg" class="form-control form-control-sm update-field" placeholder="N/A">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Weight (lb)</label><br>
                                                    <input type="text" name="weight_lb" id="weight_lb" value="{{ $patients->weight_lb }}" data-column-id="{{ $patients->id }}" data-column-name="weight_lb" class="form-control form-control-sm update-field" placeholder="N/A">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">BMI:</label>
                                                    <input type="text" name="bmi" id="bmi" value="{{ $patients->bmi }}" data-column-id="{{ $patients->id }}" data-column-name="bmi" class="form-control form-control-sm" placeholder="N/A" readonly>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">BMI Category:</label>
                                                    <input type="text" name="bami_cat" id="bmi_cat" class="form-control form-control-sm" readonly>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Temp:</label>
                                                    <input type="text" name="temp" class="form-control form-control-sm update-field" data-column-id="{{ $patients->id }}" data-column-name="temp" value="{{ $patients->temp }}" placeholder="Enter Tmp.">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">PR:</label>
                                                    <input type="text" name="pr" class="form-control form-control-sm update-field" data-column-id="{{ $patients->id }}" data-column-name="pr" value="{{ $patients->pr }}" placeholder="Enter PR">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">BP:</label>
                                                    <input type="text" name="bp" class="form-control form-control-sm update-field" data-column-id="{{ $patients->id }}" data-column-name="bp" value="{{ $patients->bp }}" placeholder="Enter BP">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">RR:</label>
                                                    <input type="text" name="rr" class="form-control form-control-sm update-field" data-column-id="{{ $patients->id }}" data-column-name="rr" value="{{ $patients->rr }}" placeholder="Enter RR">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-2">
                                            <div class="d-flex align-items-sm-center justify-content-between flex-wrap gap-2 pb-3 mb-3 border-1 border-bottom mt-4">
                                                <div>
                                                    <h6 class="fw-bold mb-0 d-flex align-items-center" style="color: teal"><i class="ti ti-home me-1"></i> Home Address</h6>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Address (<span class="text-danger ms-1">Readonly</span>)</label>
                                                    <input type="text" name="address" class="form-control form-control-sm readonlytext update-field" id="viewdatastudAddress" data-column-id="{{ $patients->id }}" data-column-name="address" value="{{ $patients->address }}" readonly>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Region<span class="text-danger ms-1">*</span></label>
                                                    <select id="region" class="form-control form-control-sm select2bs4">
                                                        <option value="">Select Region</option>
                                                        @foreach($regions as $region)
                                                            <option value="{{ $region->region_id }}" data-name="{{ $region->name }}">{{ $region->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <input type="hidden" id="region_name" class="update-field" name="region" data-column-id="{{ $patients->id }}" data-column-name="region" value="{{ $patients->region }}">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Province<span class="text-danger ms-1">*</span></label>
                                                    <select id="province" class="form-control form-control-sm select2bs4">
                                                        <option value="">Select Province</option>
                                                    </select>
                                                    <input type="hidden" id="province_name" class="update-field" name="province" data-column-id="{{ $patients->id }}" data-column-name="province" value="{{ $patients->province }}">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">City/Municipality<span class="text-danger ms-1">*</span></label>
                                                    <select id="city" class="form-control form-control-sm select2bs4">
                                                        <option value="">Select City</option>
                                                    </select>
                                                    <input type="hidden" id="city_name" class="update-field" name="city" data-column-id="{{ $patients->id }}" data-column-name="city" value="{{ $patients->city }}">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-meduim">Barangay<span class="text-danger ms-1">*</span></label>
                                                    <select id="barangay" class="form-control form-control-sm select2bs4">
                                                        <option value="">Select Barangay</option>
                                                    </select>
                                                    <input type="hidden" id="brgy_name" class="update-field" name="brgy" data-column-id="{{ $patients->id }}" data-column-name="brgy">
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-meduim">House No. / Block / Purok<span class="text-danger ms-1">*</span></label>
                                                    <input type="text" name="hnum" id="viewdatastudHnum" class="form-control form-control-sm update-field" placeholder="House No. / Block / Purok" style="text-transform: uppercase;" data-column-id="{{ $patients->id }}" data-column-name="hnum" value="{{ $patients->hnum }}">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-meduim">Zipcode<span class="text-danger ms-1">*</span></label>
                                                    <input type="text" name="zcode" id="zipcode" class="form-control form-control-sm readonlytext update-field" data-column-id="{{ $patients->id }}" data-column-name="zcode" readonly >
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-2">
                                            <div class="d-flex align-items-sm-center justify-content-between flex-wrap pb-3 mb-3 border-1 border-bottom mt-4">
                                                <div>
                                                    <h6 class="fw-bold mb-0 d-flex align-items-center" style="color: teal"><i class="ti ti-user me-1"></i> Guardian Details</h6>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Select Father & Mother / Guardian<span class="text-danger ms-1">*</span></label>
                                                    <select class="form-control form-control-sm" id="parentType">
                                                        <option value=""> --Select-- </option>
                                                        <option value="father&mother">Father & Mother</option>
                                                        <option value="guardian">Guardian</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3 parent-fields">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Father<span class="text-danger ms-1">*</span></label>
                                                    <input type="text" class="form-control form-control-sm update-field"
                                                        value="{{ $patients->stud_father }}"
                                                        name="stud_father"
                                                        placeholder="Enter Father's Name" id="parentType" data-column-id="{{ $patients->id }}" data-column-name="stud_father">
                                                </div>
                                            </div>

                                            <div class="col-md-3 parent-fields">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Mother<span class="text-danger ms-1">*</span></label>
                                                    <input type="text" class="form-control form-control-sm update-field"
                                                        value="{{ $patients->stud_mother }}"
                                                        name="stud_mother" data-column-id="{{ $patients->id }}" data-column-name="stud_mother"
                                                        placeholder="Enter Mother's Name">
                                                </div>
                                            </div>

                                            <div class="col-md-3 guardian-field">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Guardian<span class="text-danger ms-1">*</span></label>
                                                    <input type="text" class="form-control form-control-sm update-field"
                                                        value="{{ $patients->stud_guardian }}"
                                                        name="stud_guardian" data-column-id="{{ $patients->id }}" data-column-name="stud_guardian"
                                                        placeholder="Enter Guardian's Name">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Region<span class="text-danger ms-1">*</span></label>
                                                    <select id="gregion" class="form-control form-control-sm select2bs4">
                                                        <option value="">Select Region</option>
                                                        @foreach($regions as $region)
                                                            <option value="{{ $region->region_id }}" data-name="{{ $region->name }}">{{ $region->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <input type="hidden" id="gregion_name" name="gregion">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Province<span class="text-danger ms-1">*</span></label>
                                                    <select id="gprovince" class="form-control form-control-sm select2bs4">
                                                        <option value="">Select Province</option>
                                                    </select>
                                                    <input type="hidden" id="gprovince_name" name="gprovince">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">City/Municipality<span class="text-danger ms-1">*</span></label>
                                                    <select id="gcity" class="form-control form-control-sm select2bs4">
                                                        <option value="">Select City</option>
                                                    </select>
                                                    <input type="hidden" id="gcity_name" name="gcity">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-meduim">Barangay<span class="text-danger ms-1">*</span></label>
                                                    <select id="gbarangay" class="form-control form-control-sm select2bs4">
                                                        <option value="">Select Barangay</option>
                                                    </select>
                                                    <input type="hidden" id="gbrgy_name" name="gbrgy_name">
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-meduim">House No. / Block / Purok<span class="text-danger ms-1">*</span></label>
                                                    <input type="text" name="ghnum" id="gviewdatastudHnum" class="form-control form-control-sm" placeholder="House No. / Block / Purok" style="text-transform: uppercase;">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-meduim">Zipcode<span class="text-danger ms-1">*</span></label>
                                                    <input type="text" name="gzcode" id="gzipcode" class="form-control form-control-sm readonlytext" readonly>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Guardian Address (<span class="text-danger ms-1">Readonly</span>)</label>
                                                    <input type="text" name="guardian_address" class="form-control form-control-sm readonlytext update-field" id="gviewdatastudAddress" data-column-id="{{ $patients->id }}" data-column-name="guardian_address" value="{{ $patients->guardian_address }}" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-two" role="tabpanel" aria-labelledby="pills-two-tab" tabindex="0">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="fw-bold mb-0 d-flex align-items-center" style="color: teal"><i class="ti ti-prescription me-1"></i>Medical History</h6>
                                    </div>
                                    <div class="card-body pb-0">
                                        <div class="row g-2">
                                            <div class="col-md-3 text-center bg-light text-dark">
                                                <strong>Disease</strong>
                                            </div>
                                            <div class="col-md-3 text-center bg-light text-dark">
                                                <strong>Specific Disease Remarks</strong>
                                            </div>
                                            <div class="col-md-2 text-center bg-light text-dark">
                                                <strong>Hospital Confinement</strong>
                                            </div>
                                            <div class="col-md-4 text-center bg-light text-dark">
                                                <strong>Date, if confined</strong>
                                            </div>
                                        </div>
                                        @php
                                            $labels = [
                                                "Allergy (Food, Medicine.)",
                                                "COVID-19 Infection",
                                                "Nosebleed",
                                                "Dengue Fever",
                                                "Rheumatic Fever",
                                                "Typhoid Fever",
                                                "Arthritis",
                                                "Urinary Tract Infect, STD",
                                                "Amoebiasis",
                                                "Hyperacidity",
                                                "Asthma",
                                                "Hepatitis A/B",
                                                "Heart Disease",
                                                "Mumps",
                                                "Tuberculosis, Pneumonia",
                                                "Chicken Pox",
                                                "Measles",
                                                "Fainting Spells. Seizure",
                                                "Hernia",
                                                "Thyroid Disease, Cancer",
                                            ];
                                        @endphp

                                        <br>

                                        <div class="row">
                                            @for ($i = 0; $i < 20; $i++)
                                                <div class="col-md-3">
                                                    <div class="form-check">
                                                        <input type="checkbox" name="disease_{{ $i }}" class="form-check-input update-field1" data-column-id="{{ $patients->id }}" data-column-name="disease" data-array="{{ $i }}" value="1" @if(isset($patients->disease[$i]) && $patients->disease[$i] == 1) checked @endif>
                                                        <label class="form-check-label">{{ $labels[$i % count($labels)] }}</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">
                                                        <input type="text" name="disease_rem_{{ $i }}" class="form-control form-control-sm w-100 custom-input update-field1" data-column-id="{{ $patients->id }}" data-column-name="disease_rem" data-array="{{ $i }}" value="{{ isset(explode(',', $patients->disease_rem)[$i]) ? explode(',', $patients->disease_rem)[$i] : '' }}" placeholder="Enter remarks here">
                                                    </div>
                                                </div>
                                                <div class="col-md-2 text-center">
                                                    <div>
                                                        <input type="radio" class="form-check-input update-field1" id="hpcyes" name="hospital_confine_{{ $i }}" id="hospital_confine_{{ $i }}" data-column-id="{{ $patients->id }}" data-column-name="hospital_confine" data-array="{{ $i }}" value="1" {{ explode(',', $patients->hospital_confine)[$i] == 1 ? 'checked' : '' }}>
                                                        <label class="form-check-label mr-3" for="hpcyes">Yes</label>&emsp;
                                                        <input type="radio" class="form-check-input update-field1" id="hpcno" name="hospital_confine_{{ $i }}" id="hospital_confine_{{ $i }}" data-column-id="{{ $patients->id }}" data-column-name="hospital_confine" data-array="{{ $i }}" value="0" {{ explode(',', $patients->hospital_confine)[$i] == 0 ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="hpcno">No</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="date" name="date_hospitaliz_{{ $i }}" class="form-control form-control-sm w-100 custom-input update-field1" data-column-id="{{ $patients->id }}" data-column-name="date_hospitaliz" data-array="{{ $i }}" value="{{ isset(explode(',', $patients->date_hospitaliz)[$i]) ? explode(',', $patients->date_hospitaliz)[$i] : '' }}">
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="date" name="date_hospitaliz1_{{ $i }}" class="form-control form-control-sm w-100 custom-input update-field1" data-column-id="{{ $patients->id }}" data-column-name="date_hospitaliz1" data-array="{{ $i }}" value="{{ isset(explode(',', $patients->date_hospitaliz1)[$i]) ? explode(',', $patients->date_hospitaliz1)[$i] : '' }}">
                                                </div>
                                            @endfor
                                        </div>

                                        <hr>

                                        <h5 class="fw-bold mb-0" style="color: teal"><i class="ti ti-first-aid-kit me-1"></i>IMMUNIZATIONS</h5><br>

                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input update-field1" name="immunization1" data-column-id="{{ $patients->id }}" data-column-name="immunization1" data-array="0" value="1" @if(explode(',', $patients->immunization1)[0]  == "1") checked @endif>
                                                    <label class="form-check-label">Chicken Pox</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input update-field1" name="immunization1" data-column-id="{{ $patients->id }}" data-column-name="immunization1" data-array="1" value="1" @if(explode(',', $patients->immunization1)[1]  == "1") checked @endif>
                                                    <label class="form-check-label">Hepatitis A</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input update-field1" name="immunization1" data-column-id="{{ $patients->id }}" data-column-name="immunization1" data-array="2" value="1" @if(explode(',', $patients->immunization1)[2]  == "1") checked @endif>
                                                    <label class="form-check-label">Influenza</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input update-field1" name="immunization1" data-column-id="{{ $patients->id }}" data-column-name="immunization1" data-array="3" value="1" @if(explode(',', $patients->immunization1)[3]  == "1") checked @endif>
                                                    <label class="form-check-label">Tetanus Toxoid</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input update-field1" name="immunization1" data-column-id="{{ $patients->id }}" data-column-name="immunization1" data-array="4" value="1" @if(explode(',', $patients->immunization1)[4]  == "1") checked @endif>
                                                    <label class="form-check-label">HPV Vaccine</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input update-field1" name="immunization1" data-column-id="{{ $patients->id }}" data-column-name="immunization1" data-array="5" value="1" @if(explode(',', $patients->immunization1)[5]  == "1") checked @endif>
                                                    <label class="form-check-label">Hepatitis B</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input update-field1" name="immunization1" data-column-id="{{ $patients->id }}" data-column-name="immunization1" data-array="6" value="1" @if(explode(',', $patients->immunization1)[6]  == "1") checked @endif>
                                                    <label class="form-check-label">Pneumonia</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input update-field1" name="immunization1" data-column-id="{{ $patients->id }}" data-column-name="immunization1" data-array="7" value="1" @if(explode(',', $patients->immunization1)[7]  == "1") checked @endif>
                                                    <label class="form-check-label">Rabies</label>
                                                </div>
                                            </div>
                                        </div>

                                        <br>

                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Covid Vaccine</label>
                                                    <input type="text" class="form-control form-control-sm update-field1" data-column-id="{{ $patients->id }}"  data-array="0" data-column-name="immunization2" value="{{ isset(explode(',', $patients->immunization2)[0]) ? explode(',', $patients->immunization2)[0] : '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">1st Dose</label>
                                                    <input type="date" class="form-control form-control-sm update-field1" data-column-id="{{ $patients->id }}"  data-array="1" data-column-name="immunization2" value="{{ isset(explode(',', $patients->immunization2)[1]) ? explode(',', $patients->immunization2)[1] : '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Covid Vaccine</label>
                                                    <input type="text" class="form-control form-control-sm update-field1" data-column-id="{{ $patients->id }}" data-array="2" data-column-name="immunization2" value="{{ isset(explode(',', $patients->immunization2)[2]) ? explode(',', $patients->immunization2)[2] : '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">2nd Dose</label>
                                                    <input type="date" class="form-control form-control-sm update-field1" data-column-id="{{ $patients->id }}" data-array="3" data-column-name="immunization2" value="{{ isset(explode(',', $patients->immunization2)[3]) ? explode(',', $patients->immunization2)[3] : '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Booster Dose</label>
                                                    <input type="text" class="form-control form-control-sm update-field1" data-column-id="{{ $patients->id }}" data-array="4" data-column-name="immunization2" value="{{ isset(explode(',', $patients->immunization2)[4]) ? explode(',', $patients->immunization2)[4] : '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">1st Dose</label>
                                                    <input type="date" class="form-control form-control-sm update-field1" data-column-id="{{ $patients->id }}" data-array="5" data-column-name="immunization2" value="{{ isset(explode(',', $patients->immunization2)[5]) ? explode(',', $patients->immunization2)[5] : '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Booster Dose</label>
                                                    <input type="text" class="form-control form-control-sm update-field1" data-column-id="{{ $patients->id }}" data-array="6" data-column-name="immunization2" value="{{ isset(explode(',', $patients->immunization2)[6]) ? explode(',', $patients->immunization2)[6] : '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">2nd Dose</label>
                                                    <input type="date" class="form-control form-control-sm update-field1" data-column-id="{{ $patients->id }}" data-array="7" data-column-name="immunization2" value="{{ isset(explode(',', $patients->immunization2)[7]) ? explode(',', $patients->immunization2)[7] : '' }}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Smoking</label>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <input type="text" class="form-control form-control-sm update-field1" data-column-id="{{ $patients->id }}" data-column-name="smoking" data-array="0" placeholder="Sticks" value="{{ isset(explode(',', $patients->smoking)[0]) ? explode(',', $patients->smoking)[0] : '' }}">
                                                        </div>
                                                        <div class="col-6">
                                                            <input type="text" class="form-control form-control-sm update-field1" data-column-id="{{ $patients->id }}" data-column-name="smoking" data-array="1" placeholder="Years" value="{{ isset(explode(',', $patients->smoking)[1]) ? explode(',', $patients->smoking)[1] : '' }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-9">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Drinking</label>
                                                    <div class="row">
                                                        <div class="col-2">
                                                            <input type="text" class="form-control form-control-sm update-field1" data-column-id="{{ $patients->id }}" data-column-name="drinking" data-array="0" value="{{ isset(explode(',', $patients->drinking)[0]) ? explode(',', $patients->drinking)[0] : '' }}">
                                                        </div>
                                                        <div class="col-2 text-center">
                                                            Beer per
                                                        </div>
                                                        <div class="col-2">
                                                            <input type="text" class="form-control form-control-sm update-field1" data-column-id="{{ $patients->id }}" data-column-name="drinking" data-array="1" value="{{ isset(explode(',', $patients->drinking)[1]) ? explode(',', $patients->drinking)[1] : '' }}">
                                                        </div>
                                                        <div class="col-2">
                                                            <input type="text" class="form-control form-control-sm update-field1" data-column-id="{{ $patients->id }}" data-column-name="drinking" data-array="2" value="{{ isset(explode(',', $patients->drinking)[2]) ? explode(',', $patients->drinking)[2] : '' }}">
                                                        </div>
                                                        <div class="col-2 text-center">
                                                            Shots per
                                                        </div>
                                                        <div class="col-2">
                                                            <input type="text" class="form-control form-control-sm update-field1" data-column-id="{{ $patients->id }}" data-column-name="drinking" data-array="3" value="{{ isset(explode(',', $patients->drinking)[3]) ? explode(',', $patients->drinking)[3] : '' }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Menarche</label>
                                                    <input type="text" class="form-control form-control-sm update-field" name="menarche" data-column-id="{{ $patients->id }}" data-column-name="menarche" value="{{ ucfirst(strtolower($patients->menarche)) }}" placeholder="">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Duration</label>
                                                    <input type="text" class="form-control form-control-sm update-field" name="studuration" data-column-id="{{ $patients->id }}" data-column-name="studuration" value="{{ ucfirst(strtolower($patients->studuration)) }}" placeholder="">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium text-center">Interval</label>
                                                    <div>
                                                        <input type="radio" class="form-check-input update-field" name="studinterval" data-column-id="{{ $patients->id }}" data-column-name="studinterval" value="1" @if(isset($patients->studinterval) && $patients->studinterval == 1) checked @endif>
                                                        <label class="form-check-label mr-3">Regular</label>&emsp;
                                                        <input type="radio" class="form-check-input update-field" name="studinterval" data-column-id="{{ $patients->id }}" data-column-name="studinterval" value="0" @if(isset($patients->studinterval) && $patients->studinterval == 0) checked @endif>
                                                        <label class="form-check-label">Irregular</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Pads Used per Day</label>
                                                    <input type="number" class="form-control form-control-sm update-field" data-column-id="{{ $patients->id }}" data-column-name="pads_use" value="{{ $patients->pads_use }}">
                                                </div>
                                            </div>

                                            <div class="col-md-9">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">Menstrual Symtoms</label>
                                                    <input type="text" class="form-control form-control-sm update-field" data-column-id="{{ $patients->id }}" data-column-name="mens_symp" value="{{ ucfirst(strtolower($patients->mens_symp)) }}">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label mb-1 fw-medium">LMP</label>
                                                    <input type="date" class="form-control form-control-sm update-field" data-column-id="{{ $patients->id }}" data-column-name="lmp" value="{{ $patients->lmp }}">
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-three" role="tabpanel" aria-labelledby="pills-three-tab" tabindex="0">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="fw-bold mb-0 d-flex align-items-center" style="color: teal"><i class="ti ti-heart me-1"></i>Physical Examination</h6>
                                    </div>
                                    <div class="card-body pb-0">
                                        <div class="row g-2">
                                            <div class="col-md-2 text-center bg-light text-dark">
                                                <strong>FINDING</strong>
                                            </div>
                                            <div class="col-md-2 text-center bg-light text-dark">
                                                <strong>E/N</strong>
                                            </div>
                                            <div class="col-md-6 text-center bg-light text-dark">
                                                <strong>FINDING/S</strong>
                                            </div>
                                            <div class="col-md-2 text-center bg-light text-dark">
                                                <strong>OTHER FINDINGS</strong>
                                            </div>
                                        </div>

                                        <br>

                                        {{-- row1 --}}
                                        <div class="row">
                                            <div class="col-md-2">
                                                <label class="form-check-label"><b>SKIN</b></label>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <div>
                                                    <input type="radio" class="form-check-input update-field1" id="enskinyes" name="en_pexam" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="0" value="1" {{ isset(explode(',', $patients->en_pexam)[1]) && explode(',', $patients->en_pexam)[1] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3" for="enskinyes">Yes</label>&emsp;
                                                    <input type="radio" class="form-check-input update-field1" id="enskinno" name="en_pexam" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="0" value="" {{ isset(explode(',', $patients->en_pexam)[0]) && explode(',', $patients->en_pexam)[0] == '' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="enskinno">No</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 text-left">
                                                <div>
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="0" value="1" {{ explode(',', $patients->findings_pexam)[0] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Discoloration</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="1" value="1" {{ explode(',', $patients->findings_pexam)[1] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Congenital Marks</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="2" value="1" {{ explode(',', $patients->findings_pexam)[2] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Lesion</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="3" value="1" {{ explode(',', $patients->findings_pexam)[3] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label">Deformity</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" class="form-control form-control-sm custom-input w-100 update-field1" data-column-id="{{ $patients->id }}"  data-array="0" data-column-name="other_pexam" value="{{ isset(explode(',', $patients->other_pexam)[0]) ? explode(',', $patients->other_pexam)[0] : '' }}" placeholder="Enter findings here">
                                            </div>
                                        </div>

                                        {{-- row2 --}}
                                        <div class="row">
                                            <div class="col-md-2">
                                                <label class="form-check-label"><b>HEAD</b></label>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <div class="">
                                                    <input type="radio" class="form-check-input update-field1" id="enheadyes" name="en_pexam1" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="1" value="1" {{ isset(explode(',', $patients->en_pexam)[1]) && explode(',', $patients->en_pexam)[1] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3" for="enheadyes">Yes</label>&emsp;
                                                    <input type="radio" class="form-check-input update-field1" id="enheadno" name="en_pexam1" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="1" value="" {{ isset(explode(',', $patients->en_pexam)[1]) && explode(',', $patients->en_pexam)[1] == '' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="enheadno">No</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 text-left">
                                                <div>
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam1" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="4" value="1" {{ explode(',', $patients->findings_pexam)[4] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Deformity</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam1" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="5" value="1" {{ explode(',', $patients->findings_pexam)[5] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Mass/Nodules</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" class="form-control form-control-sm custom-input w-100 update-field1" data-column-id="{{ $patients->id }}"  data-array="1" data-column-name="other_pexam" value="{{ isset(explode(',', $patients->other_pexam)[1]) ? explode(',', $patients->other_pexam)[1] : '' }}" placeholder="Enter findings here">
                                            </div>
                                        </div>

                                        {{-- row3 --}}
                                        <div class="row">
                                            <div class="col-md-2">
                                                <label class="form-check-label"><b>EYES</b></label>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <div>
                                                    <input type="radio" class="form-check-input update-field1" id="eneyesyes" name="en_pexam2" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="2" value="1" {{ isset(explode(',', $patients->en_pexam)[2]) && explode(',', $patients->en_pexam)[2] == 2 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3" for="eneyesyes">Yes</label>&emsp;
                                                    <input type="radio" class="form-check-input update-field1" id="eneyesno" name="en_pexam2" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="2" value="" {{ isset(explode(',', $patients->en_pexam)[2]) && explode(',', $patients->en_pexam)[2] == '' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="eneyesno">No</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 text-left">
                                                <div>
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam2" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="6" value="1" {{ explode(',', $patients->findings_pexam)[6] == 1 ? 'checked' : '' }} >
                                                    <label class="form-check-label mr-3">Deformity</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam2" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="7" value="1" {{ explode(',', $patients->findings_pexam)[7] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Discharge</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam2" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="8" value="1" {{ explode(',', $patients->findings_pexam)[8] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Swelling</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam2" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="9" value="1" {{ explode(',', $patients->findings_pexam)[9] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label">Pale/Red Conjectiva</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" class="form-control form-control-sm custom-input w-100 update-field1" data-column-id="{{ $patients->id }}"  data-array="2" data-column-name="other_pexam" value="{{ isset(explode(',', $patients->other_pexam)[2]) ? explode(',', $patients->other_pexam)[2] : '' }}" placeholder="Enter findings here">
                                            </div>
                                        </div>

                                        {{-- row4 --}}
                                        <div class="row">
                                            <div class="col-md-2">
                                                <label class="form-check-label"><b>EARS</b></label>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <div>
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam3" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="3" value="1" {{ isset(explode(',', $patients->en_pexam)[3]) && explode(',', $patients->en_pexam)[3] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Yes</label>&emsp;
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam3" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="3" value="" {{ isset(explode(',', $patients->en_pexam)[3]) && explode(',', $patients->en_pexam)[3] == '' ? 'checked' : '' }}>
                                                    <label class="form-check-label">No</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 text-left">
                                                <div>
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam3" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="10" value="1" {{ explode(',', $patients->findings_pexam)[10] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Acuity (Right)</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam3" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="11" value="1" {{ explode(',', $patients->findings_pexam)[11] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Acuity (Left)</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam3" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="12" value="1" {{ explode(',', $patients->findings_pexam)[12] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Deformity</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam3" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="13" value="1" {{ explode(',', $patients->findings_pexam)[13] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label">Dscharges</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" class="form-control form-control-sm custom-input w-100 update-field1" data-column-id="{{ $patients->id }}"  data-array="3" data-column-name="other_pexam" value="{{ isset(explode(',', $patients->other_pexam)[3]) ? explode(',', $patients->other_pexam)[3] : '' }}" placeholder="Enter findings here">
                                            </div>
                                        </div>

                                        {{-- row5 --}}
                                        <div class="row">
                                            <div class="col-md-2">
                                                <label class="form-check-label"><b>NOSE</b></label>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <div>
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam4" data-column-id="{{ $patients->id }}" data-column-name="en_pexam4" data-array="4" value="1" {{ isset(explode(',', $patients->en_pexam)[4]) && explode(',', $patients->en_pexam)[4] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Yes</label>&emsp;
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam4" data-column-id="{{ $patients->id }}" data-column-name="en_pexam4" data-array="4" value="" {{ isset(explode(',', $patients->en_pexam)[4]) && explode(',', $patients->en_pexam)[4] == '' ? 'checked' : '' }}>
                                                    <label class="form-check-label">No</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 text-left">
                                                <div>
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam4" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="14" value="1" {{ explode(',', $patients->findings_pexam)[14] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Deformity</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam4" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="15" value="1" {{ explode(',', $patients->findings_pexam)[15] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Lesion</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam4" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="16" value="1" {{ explode(',', $patients->findings_pexam)[16] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Bleeding</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam4" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="17" value="1" {{ explode(',', $patients->findings_pexam)[17] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label">Dscharge</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" class="form-control form-control-sm custom-input w-100 update-field1" data-column-id="{{ $patients->id }}"  data-array="4" data-column-name="other_pexam" value="{{ isset(explode(',', $patients->other_pexam)[4]) ? explode(',', $patients->other_pexam)[4] : '' }}" placeholder="Enter findings here">
                                            </div>
                                        </div>

                                        {{-- row6 --}}
                                        <div class="row">
                                            <div class="col-md-2">
                                                <label class="form-check-label"><b>MOUTH & TONGUE</b></label>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <div>
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam5" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="5" value="1" {{ isset(explode(',', $patients->en_pexam)[5]) && explode(',', $patients->en_pexam)[5] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Yes</label>&emsp;
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam5" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="5" value="" {{ isset(explode(',', $patients->en_pexam)[5]) && explode(',', $patients->en_pexam)[5] == '' ? 'checked' : '' }}>
                                                    <label class="form-check-label">No</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 text-left">
                                                <div>
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam5" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="18" value="1" {{ explode(',', $patients->findings_pexam)[18] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Inflamation</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam5" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="19" value="1" {{ explode(',', $patients->findings_pexam)[19] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Lesion</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam5" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="20" value="1" {{ explode(',', $patients->findings_pexam)[20] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Tongue Deviation</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam5" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="21" value="1" {{ explode(',', $patients->findings_pexam)[21] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label">Deformity</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" class="form-control form-control-sm custom-input w-100 update-field1" data-column-id="{{ $patients->id }}"  data-array="5" data-column-name="other_pexam" value="{{ isset(explode(',', $patients->other_pexam)[5]) ? explode(',', $patients->other_pexam)[5] : '' }}" placeholder="Enter findings here">
                                            </div>
                                        </div>

                                        {{-- row7 --}}
                                        <div class="row">
                                            <div class="col-md-2">
                                                <label class="form-check-label"><b>NECK & LYMPH NODES</b></label>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <div>
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam6" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="6" value="1" {{ isset(explode(',', $patients->en_pexam)[6]) && explode(',', $patients->en_pexam)[6] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Yes</label>&emsp;
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam6" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="6" value="" {{ isset(explode(',', $patients->en_pexam)[6]) && explode(',', $patients->en_pexam)[6] == '' ? 'checked' : '' }}>
                                                    <label class="form-check-label">No</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 text-left">
                                                <div>
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam6" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="22" value="1" {{ explode(',', $patients->findings_pexam)[22] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Rigidity</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam6" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="23" value="1" {{ explode(',', $patients->findings_pexam)[23] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Tenderness</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam6" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="24" value="1" {{ explode(',', $patients->findings_pexam)[24] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Mass/Swelling</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam6" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="25" value="1" {{ explode(',', $patients->findings_pexam)[25] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label">Fistula</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" class="form-control form-control-sm custom-input w-100 update-field1" data-column-id="{{ $patients->id }}"  data-array="6" data-column-name="other_pexam" value="{{ isset(explode(',', $patients->other_pexam)[6]) ? explode(',', $patients->other_pexam)[6] : '' }}" placeholder="Enter findings here">
                                            </div>
                                        </div>

                                        {{-- row8 --}}
                                        <div class="row">
                                            <div class="col-md-2">
                                                <label class="form-check-label"><b>HEART</b></label>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <div>
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam7" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="7" value="1" {{ isset(explode(',', $patients->en_pexam)[7]) && explode(',', $patients->en_pexam)[7] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Yes</label>&emsp;
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam7" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="7" value="" {{ isset(explode(',', $patients->en_pexam)[7]) && explode(',', $patients->en_pexam)[7] == '' ? 'checked' : '' }}>
                                                    <label class="form-check-label">No</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 text-left">
                                                <div>
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam7" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="26" value="1" {{ explode(',', $patients->findings_pexam)[26] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Tachycardia</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam7" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="27" value="1" {{ explode(',', $patients->findings_pexam)[27] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Murmur</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam7" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="28" value="1" {{ explode(',', $patients->findings_pexam)[28] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Bradycardia</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam7" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="29" value="1" {{ explode(',', $patients->findings_pexam)[29] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label">Irregular Beat</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" class="form-control form-control-sm custom-input w-100 update-field1" data-column-id="{{ $patients->id }}"  data-array="7" data-column-name="other_pexam" value="{{ isset(explode(',', $patients->other_pexam)[7]) ? explode(',', $patients->other_pexam)[7] : '' }}" placeholder="Enter findings here">
                                            </div>
                                        </div>

                                        {{-- row9 --}}
                                        <div class="row">
                                            <div class="col-md-2">
                                                <label class="form-check-label"><b>CHEST</b></label>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <div>
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam8" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="8" value="1" {{ isset(explode(',', $patients->en_pexam)[8]) && explode(',', $patients->en_pexam)[8] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Yes</label>&emsp;
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam8" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="8" value="" {{ isset(explode(',', $patients->en_pexam)[8]) && explode(',', $patients->en_pexam)[8] == '' ? 'checked' : '' }}>
                                                    <label class="form-check-label">No</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 text-left">
                                                <div>
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam8" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="30" value="1" {{ explode(',', $patients->findings_pexam)[30] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Tenderness</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam8" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="31" value="1" {{ explode(',', $patients->findings_pexam)[31] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Retraction</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam8" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="32" value="1" {{ explode(',', $patients->findings_pexam)[32] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Bulges</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam8" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="33" value="1" {{ explode(',', $patients->findings_pexam)[33] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label">Deformity</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" class="form-control form-control-sm custom-input w-100 update-field1" data-column-id="{{ $patients->id }}"  data-array="8" data-column-name="other_pexam" value="{{ isset(explode(',', $patients->other_pexam)[8]) ? explode(',', $patients->other_pexam)[8] : '' }}" placeholder="Enter findings here">
                                            </div>
                                        </div>

                                        {{-- row10 --}}
                                        <div class="row">
                                            <div class="col-md-2">
                                                <label class="form-check-label"><b>LUNGS</b></label>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <div>
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam9" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="9" value="1" {{ isset(explode(',', $patients->en_pexam)[9]) && explode(',', $patients->en_pexam)[9] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Yes</label>&emsp;
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam9" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="9" value="" {{ isset(explode(',', $patients->en_pexam)[9]) && explode(',', $patients->en_pexam)[9] == '' ? 'checked' : '' }}>
                                                    <label class="form-check-label">No</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 text-left">
                                                <div>
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam9" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="34" value="1" {{ explode(',', $patients->findings_pexam)[34] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Wheezing</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam9" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="35" value="1" {{ explode(',', $patients->findings_pexam)[35] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Crackles</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam9" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="36" value="1" {{ explode(',', $patients->findings_pexam)[36] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Rales</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" class="form-control form-control-sm custom-input w-100 update-field1" data-column-id="{{ $patients->id }}"  data-array="9" data-column-name="other_pexam" value="{{ isset(explode(',', $patients->other_pexam)[9]) ? explode(',', $patients->other_pexam)[9] : '' }}" placeholder="Enter findings here">
                                            </div>
                                        </div>

                                        {{-- row10 --}}
                                        <div class="row">
                                            <div class="col-md-2">
                                                <label class="form-check-label"><b>BREAS & AXILLA</b></label>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <div>
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam10" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="10" value="1" {{ isset(explode(',', $patients->en_pexam)[10]) && explode(',', $patients->en_pexam)[10] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Yes</label>&emsp;
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam10" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="10" value="" {{ isset(explode(',', $patients->en_pexam)[10]) && explode(',', $patients->en_pexam)[10] == '' ? 'checked' : '' }}>
                                                    <label class="form-check-label">No</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 text-left">
                                                <div>
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam10" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="37" value="1" {{ explode(',', $patients->findings_pexam)[37] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Dimpling</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam10" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="38" value="1" {{ explode(',', $patients->findings_pexam)[38] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Mass/Nodu.</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam10" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="39" value="1" {{ explode(',', $patients->findings_pexam)[39] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Enlarge Lymph</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam10" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="40" value="1" {{ explode(',', $patients->findings_pexam)[40] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label">Discharge Nipples</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" class="form-control form-control-sm custom-input w-100 update-field1" data-column-id="{{ $patients->id }}"  data-array="10" data-column-name="other_pexam" value="{{ isset(explode(',', $patients->other_pexam)[10]) ? explode(',', $patients->other_pexam)[10] : '' }}" placeholder="Enter findings here">
                                            </div>
                                        </div>

                                        {{-- row11 --}}
                                        <div class="row">
                                            <div class="col-md-2">
                                                <label class="form-check-label"><b>ABDOMEN</b></label>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <div>
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam111" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="11" value="1" {{ isset(explode(',', $patients->en_pexam)[11]) && explode(',', $patients->en_pexam)[11] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Yes</label>&emsp;
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam111" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="11" value="" {{ isset(explode(',', $patients->en_pexam)[11]) && explode(',', $patients->en_pexam)[11] == '' ? 'checked' : '' }}>
                                                    <label class="form-check-label">No</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 text-left">
                                                <div>
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam11" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="41" value="1" {{ explode(',', $patients->findings_pexam)[41] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Striae</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam11" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="42" value="1" {{ explode(',', $patients->findings_pexam)[42] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Mass/Nodule</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam11" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="43" value="1" {{ explode(',', $patients->findings_pexam)[43] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Tenderness</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam11" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="44" value="1" {{ explode(',', $patients->findings_pexam)[44] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label">Distention</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" class="form-control form-control-sm custom-input w-100 update-field1" data-column-id="{{ $patients->id }}"  data-array="11" data-column-name="other_pexam" value="{{ isset(explode(',', $patients->other_pexam)[11]) ? explode(',', $patients->other_pexam)[11] : '' }}"" placeholder="Enter findings here">
                                            </div>
                                        </div>

                                        {{-- row12 --}}
                                        <div class="row">
                                            <div class="col-md-2">
                                                <label class="form-check-label"><b>BACK & SHOULDERS</b></label>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <div>
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam112" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="12" value="1" {{ isset(explode(',', $patients->en_pexam)[12]) && explode(',', $patients->en_pexam)[12] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Yes</label>&emsp;
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam112" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="12" value="" {{ isset(explode(',', $patients->en_pexam)[12]) && explode(',', $patients->en_pexam)[12] == '' ? 'checked' : '' }}>
                                                    <label class="form-check-label">No</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 text-left">
                                                <div>
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam12" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="45" value="1" {{ explode(',', $patients->findings_pexam)[45] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Lordosis</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam12" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="46" value="1" {{ explode(',', $patients->findings_pexam)[46] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Scoliosis</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam12" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="47" value="1" {{ explode(',', $patients->findings_pexam)[47] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Kyphosis</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam12" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="48" value="1" {{ explode(',', $patients->findings_pexam)[48] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label">Scoliosis</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" class="form-control form-control-sm custom-input w-100 update-field1" data-column-id="{{ $patients->id }}"  data-array="12" data-column-name="other_pexam" value="{{ isset(explode(',', $patients->other_pexam)[12]) ? explode(',', $patients->other_pexam)[12] : '' }}" placeholder="Enter findings here">
                                            </div>
                                        </div>

                                        {{-- row13 --}}
                                        <div class="row">
                                            <div class="col-md-2">
                                                <label class="form-check-label"><b>EXTRIMITIES</b></label>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <div>
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam13" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="13" value="1" {{ isset(explode(',', $patients->en_pexam)[13]) && explode(',', $patients->en_pexam)[13] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Yes</label>&emsp;
                                                    <input type="radio" class="form-check-input update-field1" name="en_pexam13" data-column-id="{{ $patients->id }}" data-column-name="en_pexam" data-array="13" value="" {{ isset(explode(',', $patients->en_pexam)[13]) && explode(',', $patients->en_pexam)[13] == '' ? 'checked' : '' }}>
                                                    <label class="form-check-label">No</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 text-left">
                                                <div>
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam13" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="49" value="1" {{ explode(',', $patients->findings_pexam)[49] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Deformity</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam13" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="50" value="1" {{ explode(',', $patients->findings_pexam)[50] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Tremors</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam13" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="51" value="1" {{ explode(',', $patients->findings_pexam)[51] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Clubbing of nails</label>&emsp;
                                                    <input type="checkbox" class="form-check-input update-field1" name="findings_pexam13" data-column-id="{{ $patients->id }}" data-column-name="findings_pexam" data-array="52" value="1" {{ explode(',', $patients->findings_pexam)[52] == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label">Lesions</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" class="form-control form-control-sm custom-input w-100 update-field1" data-column-id="{{ $patients->id }}"  data-array="13" data-column-name="other_pexam" value="{{ isset(explode(',', $patients->other_pexam)[13]) ? explode(',', $patients->other_pexam)[13] : '' }}" placeholder="Enter findings here">
                                            </div>
                                        </div>
                                        <br>
                                        {{-- Other Findings --}}
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label class="form-check-label"><b>OTHER SIGNIFICANT FINDINGS</b></label>
                                                <textarea type="text" class="form-control w-100 update-field mb-3" data-column-id="{{ $patients->id }}" data-column-name="other_find"> {{ $patients->other_find }}</textarea>
                                            </div>
                                            <div class="col-md-12 text-left mb-3">
                                                <label class="form-check-label"><b>PWD</b></label>
                                                <div>
                                                    <input type="radio" class="form-check-input update-field" name="pexam_pwd" data-column-id="{{ $patients->id }}" data-column-name="pexam_pwd" value="1" {{ $patients->pexam_pwd == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">NO</label>&emsp;
                                                    <input type="radio" class="form-check-input update-field" name="pexam_pwd" data-column-id="{{ $patients->id }}" data-column-name="pexam_pwd" value="2" {{ $patients->pexam_pwd == 2 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">YES</label>&emsp;
                                                </div>
                                            </div>
                                            <div class="col-md-12 text-left mb-3">
                                                <label class="form-check-label"><b>PHYSICAL EXAMINATION REMARKS</b></label>
                                                <div>
                                                    <input type="radio" class="form-check-input update-field" name="pexam_remarks" data-column-id="{{ $patients->id }}" data-column-name="pexam_remarks" value="1" {{ $patients->pexam_remarks == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Fit for enrollment</label>&emsp;
                                                    <input type="radio" class="form-check-input update-field" name="pexam_remarks" data-column-id="{{ $patients->id }}" data-column-name="pexam_remarks" value="2" {{ $patients->pexam_remarks == 2 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Not fit for enrollment</label>&emsp;
                                                    <input type="radio" class="form-check-input update-field" name="pexam_remarks" data-column-id="{{ $patients->id }}" data-column-name="pexam_remarks" value="3" {{ $patients->pexam_remarks == 3 ? 'checked' : '' }}>
                                                    <label class="form-check-label mr-3">Pending</label>&emsp;
                                                </div>
                                            </div>
                                            <div class="col-md-12 mb-3">
                                                <label class="form-check-label"><b>PENDING REASONS</b></label>
                                                <textarea type="text" class="form-control w-100 update-field" name="pend_reason" data-column-id="{{ $patients->id }}"  data-array="13" data-column-name="pend_reason">{{ $patients->pend_reason }}</textarea>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-four" role="tabpanel" aria-labelledby="pills-four-tab" tabindex="0">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="fw-bold mb-0 d-flex align-items-center" style="color: teal"><i class="ti ti-file me-1"></i>Patient Data Records</h6>
                                    </div>
                                    <div class="card-body pb-0">
                                        <div class="row g-3">
                                            <style>
                                                .nav-tabs .nav-link {
                                                    background-color: transparent !important;
                                                    color: inherit !important;
                                                }

                                                /* Remove hover effect */
                                                .nav-tabs .nav-link:hover {
                                                    background-color: none !important;
                                                    color: none !important;
                                                }

                                                /* Remove active tab styling */
                                                .nav-tabs .nav-link.active {
                                                    background-color: transparent !important;
                                                    color: inherit !important;
                                                    box-shadow: none !important;
                                                }
                                            </style>
                                            <ul class="nav nav-tabs nav-bordered mb-3">
                                                <li class="nav-item">
                                                    <a href="#consult" data-bs-toggle="tab" aria-expanded="false" class="nav-link active bg-transparent">
                                                        <span>Consultation</span>
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="#referral" data-bs-toggle="tab" aria-expanded="true" class="nav-link bg-transparent">
                                                        <span>Referral</span>
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="#toothextraction" data-bs-toggle="tab" aria-expanded="true" class="nav-link bg-transparent">
                                                        <span>Tooth Extraction</span>
                                                    </a>
                                                </li>
                                            </ul>
                                            <div class="tab-content">
                                                <div class="tab-pane show active" id="consult">
                                                    <div class="table-responsive mt-2 p-2">
                                                        <table id="consultationTable" class="table table-hover" style="width: 100%">
                                                            <thead class="">
                                                                <tr>
                                                                    <th>Patient</th>
                                                                    <th>Date</th>
                                                                    <th>Time</th>
                                                                    <th>Chief Complaint</th>
                                                                    <th>Treatment</th>
                                                                    <th>Medicine</th>
                                                                    <th>Quantity</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody style="font-size: 10pt;">
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="tab-pane" id="referral">
                                                    <div class="table-responsive mt-2 p-2">
                                                        <table id="referlisttab" class="table table-striped" style="width: 100%">
                                                            <thead class="">
                                                                <tr>
                                                                    <th>Patient</th>
                                                                    <th>Date</th>
                                                                    <th>Time</th>
                                                                    <th>Referred from</th>
                                                                    <th>Referred to</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody style="font-size: 10pt;">

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="tab-pane" id="toothextraction">
                                                    <div class="table-responsive mt-2 p-2">
                                                        <table id="toothextractlisttab" class="table table-striped" style="width: 100%">
                                                            <thead class="">
                                                                <tr>
                                                                    <th>Patient</th>
                                                                    <th>Date</th>
                                                                    <th>Time</th>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        window.PageData = { walkinId: @js(request()->route('adid')) };
    </script>
    <script src="@assetv('js/patient/studentscript.js')"></script>
    <script src="@assetv('js/patient/patientaddressscript.js')"></script>
@endpush
