@php
    // Which sidebar link is active. Worked out here so the persisted sidebar
    // can be re-highlighted after every wire:navigate (see js/core/navigate.js).
    $current_route = request()->route() ? request()->route()->getName() : null;
    $activeNavMap = [
        'dashboard'        => ['dashboard.index'],
        'medicine'         => ['medicine.index'],
        'complaint'        => ['complaint.index'],
        'medservices'      => ['medservices.index'],
        'admission'        => ['admission.index', 'admission.store'],
        'walkin'           => ['appointment.walkin', 'appointment.walkin.details', 'appointment.walkin.empdetails', 'appointment.walkin.guestdetails'],
        'logbook'          => ['logbook.index'],
        'reports-medstat'  => ['reports.medical.statistic', 'reports.medical.statistic.store'],
        'reports-medicine' => ['reports.medicine', 'reports.medicine.store'],
        'reports-stock'    => ['reports.stockmedicine', 'reports.stockmedicine.store'],
        'users'            => ['users.list'],
    ];
    $activeNav = request()->is('patient/*') ? 'patients' : '';
    foreach ($activeNavMap as $navKey => $navRoutes) {
        if (in_array($current_route, $navRoutes)) {
            $activeNav = $navKey;
            break;
        }
    }
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>CPSU || MDHU</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('uilibs/images/cpsulogov4.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('uilibs/images/cpsulogov4.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('uilibs/images/cpsulogov4.png') }}">

    <link rel="stylesheet" href="{{ asset('uilibs/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('uilibs/css/custom.css') }}">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{ asset('uilibs/plugins/fontawesome-free-V6/css/all.min.css') }}">
    <!-- Toastr -->
    <link rel="stylesheet" href="{{ asset('uilibs/plugins/toastr/toastr.min.css') }}">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="{{ asset('uilibs/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}">
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('uilibs/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('uilibs/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    <!-- DataTables  -->
    <link rel="stylesheet" href="{{ asset('uilibs/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('uilibs/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('uilibs/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    <!-- fullCalendar -->
    <link rel="stylesheet" href="{{ asset('uilibs/plugins/fullcalendar/fullcalendar.css') }}">
    @livewireStyles
    <script>
        // DOMContentLoaded and load only fire on a full page load, not after
        // wire:navigate. These two run the callback in both cases.
        window.onPageReady = function (callback) {
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', callback, { once: true });
            } else {
                callback();
            }
        };
        window.onPageLoaded = function (callback) {
            if (document.readyState === 'complete') {
                callback();
            } else {
                window.addEventListener('load', callback, { once: true });
            }
        };
    </script>

    <style>
        .nav-link {
            font-size: 14px;
        }

        .nav-link:hover {
            background-color: #f8f9fa;
            border-radius: 6px;
        }

        .collapse .nav-link {
            color: #555;
        }
        .sidebar .nav-link.active {
            color: #000000 !important;
            background-color: #65ac86 !important;
        }
        /* When sidebar is collapsed, remove active background */
        .sidebar.collapsed .nav-link.active,
        .sidebar.collapsed .nav-link:hover {
            background-color: transparent !important;
            color: inherit !important;
        }
        /* main {
            background-color: #f4f6f9;
        } */
        .fc-event {
            border-color: #198754; background-color: #198754;
        }
        @media (max-width: 768px) {
            .fc .fc-daygrid-day-frame {
                min-height: 45px;
            }
        }
        .card-hover {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .card-hover:hover {
            transform: scale(1.03);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        .sidebar .nav-link .fa {
            font-size: 18px !important;
        }
        .fa {
            font-family: tabler-icons !important;
            speak: none;
            font-style: normal;
            font-weight: 400;
            font-variant: normal;
            text-transform: none;
            line-height: 1;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .select2-container--open {
            z-index: 99999 !important;
        }
    </style>
</head>

<body data-active-nav="{{ $activeNav }}">
    @persist('overlay')
        <div id="overlay" class="overlay"></div>
    @endpersist
    <!-- TOPBAR -->
    @persist('topbar')
    <nav id="topbar" class="navbar bg-white border-bottom fixed-top topbar px-3">
        <button id="toggleBtn" class="d-none d-lg-inline-flex btn btn-light btn-icon btn-sm ">
            <i class="fas fa-bars"></i>
        </button>

        <!-- MOBILE -->
        <button id="mobileBtn" class="btn btn-light btn-icon btn-sm d-lg-none me-2">
            <i class="ti ti-layout-sidebar-left-expand"></i>
        </button>
        <div>
            <!-- Navbar nav -->
            <ul class="list-unstyled d-flex align-items-center mb-0 gap-1">
                <!-- Dropdown -->
                <li class="ms-3 dropdown">
                    <a href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ asset('uilibs/images/user.png') }}" alt="" class="avatar avatar-sm rounded-circle" /> {{ Auth::guard('web')->user()->fname }} {{ Auth::guard('web')->user()->lname }}
                    </a>
                    <div class="dropdown-menu dropdown-menu-end p-0" style="min-width: 200px;">
                        <div>
                            <div class="d-flex gap-3 align-items-center border-dashed border-bottom px-3 py-3">
                                <img src="{{ asset('uilibs/images/user.png') }}" alt="" class="avatar avatar-md rounded-circle" />
                                <div>
                                    <h5 class="mb-0 small">{{ Auth::guard('web')->user()->email }}</h5>
                                    @php
                                        $roles = [
                                            0 => 'Administrator',
                                            1 => 'Administer QA',
                                            2 => 'Administer QA Staff',
                                            3 => 'Administer Result',
                                            4 => 'Administer Result Staff',
                                        ];

                                        $userRole = Auth::guard('web')->user()->role;
                                    @endphp
                                    <p class="mb-0 small text-warning">{{ $roles[$userRole] ?? 'Unknown Role' }}</p>
                                </div>
                            </div>
                            <div class="p-3 d-flex flex-column gap-1 medium lh-lg">
                                <a href="#!" class="text-secondary">
                                    <i class="ti ti-settings"></i> <span>Account Settings</span>
                                </a>
                                <a href="#!" class="text-success">
                                    <i class="ti ti-message"></i><span> Chat Message</span>
                                </a>
                                <a href="{{ route('logout') }}" class="text-danger" data-no-navigate>
                                    <i class="ti ti-logout"></i><span> Signout</span>
                                </a>
                            </div>

                        </div>
                    </div>
                </li>
            </ul>
        </div>

    </nav>
    @endpersist

    <!-- SIDEBAR -->
    @persist('sidebar')
    <aside id="sidebar" class="sidebar">
        <div class="logo-area">
            <div class="d-inline-flex">
                <img src="{{ asset('uilibs/images/cpsulogov4.png') }}" alt="logo" width="24">
                <span class="logo-text ms-2" style="font-weight: bold">MDHU</span>
            </div>
        </div>
        @include('includes.sidebar')

    </aside>
    @endpersist

    <!-- MAINmainCONTENT -->
    <main id="content" class="content py-10">
        <div class="container-fluid">
            @yield('body')

            <div class="row">
                <div class="col-12">
                    <footer class="text-center py-2 mt-6 text-secondary fixed-bottom bg-white" style="z-index: 99">
                        <p class="mb-0">CPSU MDHU V.1.0: Maintained and Managed by Management Information System Office (MISO) under the Leadership of Dr. Aladino C. Moraca.</p>
                    </footer>
                </div>
            </div>

        </div>
    </main>

    <!-- Bootstrap JS -->

    <script type="text/javascript" src="{{ asset('uilibs/js/main.js') }}" data-navigate-once></script>
    <!-- jQuery -->
    <script src="{{ asset('uilibs/plugins/jquery/jquery.min.js') }}" data-navigate-once></script>

    <!-- DataTables  & Plugins -->
    <script src="{{ asset('uilibs/plugins/datatables/jquery.dataTables.min.js') }}" data-navigate-once></script>
    <script src="{{ asset('uilibs/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}" data-navigate-once></script>
    <script src="{{ asset('uilibs/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}" data-navigate-once></script>
    <script src="{{ asset('uilibs/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}" data-navigate-once></script>
    <script src="{{ asset('uilibs/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}" data-navigate-once></script>
    <script src="{{ asset('uilibs/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}" data-navigate-once></script>
    <script src="{{ asset('uilibs/plugins/jszip/jszip.min.js') }}" data-navigate-once></script>
    <script src="{{ asset('uilibs/plugins/pdfmake/pdfmake.min.js') }}" data-navigate-once></script>
    <script src="{{ asset('uilibs/plugins/pdfmake/vfs_fonts.js') }}" data-navigate-once></script>
    <script src="{{ asset('uilibs/plugins/datatables-buttons/js/buttons.html5.min.js') }}" data-navigate-once></script>
    <script src="{{ asset('uilibs/plugins/datatables-buttons/js/buttons.print.min.js') }}" data-navigate-once></script>
    <script src="{{ asset('uilibs/plugins/datatables-buttons/js/buttons.colVis.min.js') }}" data-navigate-once></script>
    <!-- fullCalendar 2.2.5 -->
    <script src="{{ asset('uilibs/plugins/moment/moment.min.js') }}" data-navigate-once></script>
    <script src="{{ asset('uilibs/plugins/fullcalendar/fullcalendar.js') }}" data-navigate-once></script>
    <!-- SweetAlert2 -->
    <script src="{{ asset('uilibs/plugins/sweetalert2/sweetalert2.min.js') }}" data-navigate-once></script>
    <!-- Toastr -->
    <script src="{{ asset('uilibs/plugins/toastr/toastr.min.js') }}" data-navigate-once></script>
    <!-- Select2 -->
    <script src="{{ asset('uilibs/plugins/select2/js/select2.full.min.js') }}" data-navigate-once></script>
    <!-- ChartJS -->
    <script src="{{ asset('uilibs/plugins/chart.js/Chart.min.js') }}" data-navigate-once></script>
    <!-- Validation JS -->
    <script src="{{ asset('uilibs/plugins/jquery-validation/jquery.validate.min.js') }}" data-navigate-once></script>
    <script src="{{ asset('uilibs/plugins/jquery-validation/additional-methods.min.js') }}" data-navigate-once></script>
    <script src="@assetv('js/core/navigate.js')" data-navigate-once></script>
    <script data-navigate-once>
        // Named routes for the scripts in public/js (they are plain .js files and
        // cannot call route()). Placeholders like __id__ / :id are replaced in JS.
        window.AppRoutes = {
            accidentCreate:                 @js(route('accident.create')),
            accidentShow:                   @js(route('accident.show')),
            appointmentWalkinDetails:       @js(route('appointment.walkin.details', ['adid' => ':id'])),
            appointmentWalkinEmpdetails:    @js(route('appointment.walkin.empdetails', ['emp_ID' => ':emp_ID'])),
            appointmentWalkinGuestdetails:  @js(route('appointment.walkin.guestdetails', ['patientID' => ':patientID'])),
            appointmentWalkinconsultStore:  @js(route('appointment.walkinconsult.store')),
            appointmentWalkinreferralStore: @js(route('appointment.walkinreferral.store')),
            complaintCreate:                @js(route('complaint.create')),
            complaintDelete:                @js(route('complaint.delete', '__id__')),
            complaintShow:                  @js(route('complaint.show')),
            complaintUpdate:                @js(route('complaint.update')),
            dashboardData:                  @js(route('dashboard.data')),
            getPortalBarangays:             @js(route('getPortalBarangays', '')),
            getPortalCities:                @js(route('getPortalCities', '')),
            getPortalProvinces:             @js(route('getPortalProvinces', '')),
            getStockMedicines:              @js(route('getStockMedicines')),
            logbookPdf:                     @js(route('logbook.pdf')),
            logbookShow:                    @js(route('logbook.show')),
            getmedicineRead:                @js(route('getmedicineRead')),
            getwalkinconsultWalkin:         @js(route('getwalkinconsult.walkin', ['adid' => '__ID__'])),
            getwalkinempconsultWalkin:      @js(route('getwalkinempconsult.walkin', ['emp_ID' => '__ID__'])),
            getwalkinempreferralWalkin:     @js(route('getwalkinempreferral.walkin', ['emp_ID' => '__ID__'])),
            getwalkinguestconsultWalkin:    @js(route('getwalkinguestconsult.walkin', ['patientID' => '__ID__'])),
            getwalkinguestreferralWalkin:   @js(route('getwalkinguestreferral.walkin', ['patientID' => '__ID__'])),
            getwalkinreferralWalkin:        @js(route('getwalkinreferral.walkin', ['adid' => '__ID__'])),
            medicineBatchCreate:            @js(route('medicineBatchCreate')),
            medicineBatchUpdate:            @js(route('medicineBatchUpdate')),
            medicineBatchesRead:            @js(route('medicineBatchesRead', '__id__')),
            medicineCreate:                 @js(route('medicineCreate')),
            medicineDelete:                 @js(route('medicineDelete', '__id__')),
            medicineUpdate:                 @js(route('medicineUpdate')),
            medservicesCreate:              @js(route('medservices.create')),
            medservicesDelete:              @js(route('medservices.delete', '__id__')),
            medservicesShow:                @js(route('medservices.show')),
            medservicesUpdate:              @js(route('medservices.update')),
            patientsCreate:                 @js(route('patients.create')),
            patientsDetails:                @js(route('patients.details', ['adid' => ':id'])),
            patientsEmployeeEmpdetails:     @js(route('patients.employee.empdetails', ['id' => ':id'])),
            patientsEmployeeSearch:         @js(route('patients.employee.search')),
            patientsGuestSearch:            @js(route('patients.guest.search')),
            patientsGuestUpdate:            @js(route('patients.guest.update')),
            patientsShow:                   @js(route('patients.show')),
            patientsShowguest:              @js(route('patients.showguest')),
            patientsStudentsHistory:        @js(route('patients.studentsHistory')),
            patientsUpdate:                 @js(route('patients.update')),
            userCreate:                     @js(route('user.create')),
            userPassUpdate:                 @js(route('userPassUpdate')),
            userShow:                       @js(route('user.show')),
            userStatusUpdate:               @js(route('userStatusUpdate')),
            userUpdate:                     @js(route('user.update')),
            walkinSearchResultJson:         @js(route('walkin.search.result.json')),
        };
        window.PageData = window.PageData || {};
    </script>

    <script>
        $(function () {
            // Attach the dropdown inside its modal (if any) so Bootstrap's focus trap doesn't block the search box
            function select2Parent(el) {
                var $modal = $(el).closest('.modal');
                return $modal.length ? $modal : $(document.body);
            }

            $('.select2').each(function () {
                $(this).select2({
                    dropdownParent: select2Parent(this),
                });
            });

            $('.select2bs4').each(function () {
                $(this).select2({
                    theme: 'bootstrap4',
                    width: '100%',
                    dropdownParent: select2Parent(this),
                });
            });
        });
        window.onPageReady(function () {
            var cards = document.querySelectorAll('.card-animate');

            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('show');
                }, index * 90); // stagger effect
            });
        });
    </script>

    {{-- Page scripts: each page pushes its own (public/js/...) with @push('scripts') --}}
    @stack('scripts')

    @livewireScripts
</body>
</html>
