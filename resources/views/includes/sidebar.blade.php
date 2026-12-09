{{-- $activeNav comes from layouts/app.blade.php. The sidebar is persisted across
     wire:navigate, so js/core/navigate.js re-highlights it from <body data-active-nav>. --}}
@php
    $activeNav = $activeNav ?? '';
@endphp

<ul class="nav flex-column">
    <li class="px-4 py-2">
        <small class="nav-text text-muted">Main</small>
    </li>
    <li>
        <a class="nav-link {{ $activeNav === 'dashboard' ? 'active' : '' }}" data-nav="dashboard" href="{{ route('dashboard.index') }}" wire:navigate>
            <i class="ti ti-layout-grid"></i><span class="nav-text">Dashboard</span>
        </a>
    </li>
    <li>
        <a class="nav-link {{ $activeNav === 'patients' ? 'active' : '' }}" data-nav="patients" href="{{ route('patients.students') }}" wire:navigate>
            <i class="ti ti-users"></i><span class="nav-text">Patients</span>
        </a>
    </li>
    <li>
        <a class="nav-link {{ $activeNav === 'medicine' ? 'active' : '' }}" data-nav="medicine" href="{{ route('medicine.index') }}" wire:navigate>
            <i class="ti ti-pills"></i><span class="nav-text">Medicines</span>
        </a>
    </li>
    <li>
        <a class="nav-link {{ $activeNav === 'complaint' ? 'active' : '' }}" data-nav="complaint" href="{{ route('complaint.index') }}" wire:navigate>
            <i class="ti ti-details"></i><span class="nav-text">Chief Complaints</span>
        </a>
    </li>
    <li>
        <a class="nav-link {{ $activeNav === 'medservices' ? 'active' : '' }}" data-nav="medservices" href="{{ route('medservices.index') }}" wire:navigate>
            <i class="ti ti-server"></i><span class="nav-text">Medical Services</span>
        </a>
    </li>

    <li class="px-4 py-2">
        <small class="nav-text text-muted">Admission</small>
    </li>
    <li>
        <a class="nav-link {{ $activeNav === 'admission' ? 'active' : '' }}" data-nav="admission" href="{{ route('admission.index') }}" wire:navigate>
            <i class="ti ti-users-group"></i><span class="nav-text">Pre-enrollment</span>
        </a>
    </li>
    <li class="px-4 py-2">
        <small class="nav-text text-muted">Appointments</small>
    </li>
    <li>
        <a class="nav-link {{ $activeNav === 'walkin' ? 'active' : '' }}" data-nav="walkin" href="{{ route('appointment.walkin') }}" wire:navigate>
            <i class="ti ti-calendar-check"></i><span class="nav-text">Consultations</span>
        </a>
    </li>
    <li>
        <a class="nav-link {{ $activeNav === 'logbook' ? 'active' : '' }}" data-nav="logbook" href="{{ route('logbook.index') }}" wire:navigate>
            <i class="ti ti-notebook"></i><span class="nav-text">Logbook</span>
        </a>
    </li>
    {{-- <li>
        <a class="nav-link {{ $onlineActive }}" href="{{ route('appointment.online') }}">
            <i class="ti ti-calendar-check"></i><span class="nav-text">Online Consultations</span>
        </a>
    </li> --}}

    <li class="px-4 py-2">
        <small class="nav-text text-muted">Reports</small>
    </li>
    <li>
        <a class="nav-link {{ $activeNav === 'reports-medstat' ? 'active' : '' }}" data-nav="reports-medstat" href="{{ route('reports.medical.statistic') }}" wire:navigate>
            <i class="ti ti-file-type-pdf"></i><span class="nav-text">Medical Statistics</span>
        </a>
    </li>
    <li>
        <a class="nav-link {{ $activeNav === 'reports-medicine' ? 'active' : '' }}" data-nav="reports-medicine" href="{{ route('reports.medicine') }}" wire:navigate>
            <i class="ti ti-file-type-pdf"></i><span class="nav-text">Medicines Report</span>
        </a>
    </li>
    <li>
        <a class="nav-link {{ $activeNav === 'reports-stock' ? 'active' : '' }}" data-nav="reports-stock" href="{{ route('reports.stockmedicine') }}" wire:navigate>
            <i class="ti ti-file-type-pdf"></i><span class="nav-text">Medicines Stock Report</span>
        </a>
    </li>

    @if(Auth::guard('web')->user()->role == 'Administrator')
        <li class="px-4 py-2">
            <small class="nav-text text-muted">User Management</small>
        </li>
        <li>
            <a class="nav-link {{ $activeNav === 'users' ? 'active' : '' }}" data-nav="users" href="{{ route('users.list') }}" wire:navigate>
                <i class="ti ti-users"></i><span class="nav-text">Users</span>
            </a>
        </li>
    @endif
</ul>
