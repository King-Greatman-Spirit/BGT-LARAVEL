<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>@yield('title', 'Admin Dashboard') - {{ config('app.name', 'BGT') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="{{ asset('adminlte/css/adminlte.min.css') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/home/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/home/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/home/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <!-- DataTables Bootstrap 5 CSS -->
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.1.0/datatables.min.css" rel="stylesheet">
    @stack('styles')
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                    <li class="nav-item d-none d-md-block">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">
                            <i class="bi bi-grid-1x2 me-1"></i>
                            Dashboard
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item d-none d-lg-flex align-items-center me-3">
                        <span class="text-sm fw-semibold text-muted">
                            Hello, {{ Auth::user()->name ?: (Auth::user()->first_name ?: (Auth::user()->username ?: 'there')) }} 👋
                        </span>
                    </li>
                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="{{ Auth::user()->profile_image_url }}" class="user-image rounded-circle shadow" alt="User Image" />
                            <span class="d-none d-md-inline">{{ Auth::user()->first_name ?? Auth::user()->email }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <li class="user-header text-bg-primary">
                                <img src="{{ Auth::user()->profile_image_url }}" class="rounded-circle shadow" alt="User Image" />
                                <p>{{ Auth::user()->first_name ?? '' }} {{ Auth::user()->last_name ?? '' }}<small>{{ Auth::user()->email }}</small></p>
                            </li>
                            <li class="user-footer">
                                <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary">Profile</a>
                                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger float-end">Sign out</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <a href="{{ route('admin.dashboard') }}" class="brand-link">
                    <img src="{{ asset('images/logo/logo.png') }}" alt="BGT Logo" class="brand-image opacity-75 shadow" style="width: auto; max-height: 33px;" />
                    <span class="brand-text fw-light">BGT Admin</span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-2" aria-label="Main navigation">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false">

                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link @if(Request::routeIs('admin.dashboard')) active @endif">
                                <i class="nav-icon bi bi-speedometer"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-header">COMPANY</li>
                        <li class="nav-item">
                            <a href="{{ route('admin.company.settings') }}" class="nav-link @if(Request::routeIs('admin.company.settings')) active @endif">
                                <i class="nav-icon bi bi-gear"></i>
                                <p>Settings</p>
                            </a>
                        </li>
                        <li class="nav-item @if(Request::routeIs('admin.company.awards.*')) menu-open @endif">
                            <a href="#" class="nav-link @if(Request::routeIs('admin.company.awards.*')) active @endif">
                                <i class="nav-icon bi bi-trophy"></i>
                                <p>Awards<i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('admin.company.awards.index') }}" class="nav-link @if(Request::routeIs('admin.company.awards.index')) active @endif"><i class="nav-icon bi bi-circle"></i><p>All Awards</p></a></li>
                                <li class="nav-item"><a href="{{ route('admin.company.awards.create') }}" class="nav-link @if(Request::routeIs('admin.company.awards.create')) active @endif"><i class="nav-icon bi bi-circle"></i><p>Add Award</p></a></li>
                            </ul>
                        </li>
                        <li class="nav-item @if(Request::routeIs('admin.company.recognitions.*')) menu-open @endif">
                            <a href="#" class="nav-link @if(Request::routeIs('admin.company.recognitions.*')) active @endif">
                                <i class="nav-icon bi bi-award"></i>
                                <p>Recognitions<i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('admin.company.recognitions.index') }}" class="nav-link @if(Request::routeIs('admin.company.recognitions.index')) active @endif"><i class="nav-icon bi bi-circle"></i><p>All Recognitions</p></a></li>
                                <li class="nav-item"><a href="{{ route('admin.company.recognitions.create') }}" class="nav-link @if(Request::routeIs('admin.company.recognitions.create')) active @endif"><i class="nav-icon bi bi-circle"></i><p>Add Recognition</p></a></li>
                            </ul>
                        </li>

                        <li class="nav-header">PROJECTS</li>
                        <li class="nav-item @if(Request::routeIs('admin.projects.*')) menu-open @endif">
                            <a href="#" class="nav-link @if(Request::routeIs('admin.projects.*')) active @endif">
                                <i class="nav-icon bi bi-folder"></i>
                                <p>Projects<i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('admin.projects.index') }}" class="nav-link @if(Request::routeIs('admin.projects.index')) active @endif"><i class="nav-icon bi bi-circle"></i><p>All Projects</p></a></li>
                                <li class="nav-item"><a href="{{ route('admin.projects.create') }}" class="nav-link @if(Request::routeIs('admin.projects.create')) active @endif"><i class="nav-icon bi bi-circle"></i><p>Add Project</p></a></li>
                            </ul>
                        </li>
                        <li class="nav-item @if(Request::routeIs('admin.projects.clients.*')) menu-open @endif">
                            <a href="#" class="nav-link @if(Request::routeIs('admin.projects.clients.*')) active @endif">
                                <i class="nav-icon bi bi-people"></i>
                                <p>Clients<i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('admin.projects.clients.index') }}" class="nav-link @if(Request::routeIs('admin.projects.clients.index')) active @endif"><i class="nav-icon bi bi-circle"></i><p>All Clients</p></a></li>
                                <li class="nav-item"><a href="{{ route('admin.projects.clients.create') }}" class="nav-link @if(Request::routeIs('admin.projects.clients.create')) active @endif"><i class="nav-icon bi bi-circle"></i><p>Add Client</p></a></li>
                            </ul>
                        </li>
                        <li class="nav-item @if(Request::routeIs('admin.projects.partners.*')) menu-open @endif">
                            <a href="#" class="nav-link @if(Request::routeIs('admin.projects.partners.*')) active @endif">
                                <i class="nav-icon bi bi-handshake"></i>
                                <p>Partners<i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('admin.projects.partners.index') }}" class="nav-link @if(Request::routeIs('admin.projects.partners.index')) active @endif"><i class="nav-icon bi bi-circle"></i><p>All Partners</p></a></li>
                                <li class="nav-item"><a href="{{ route('admin.projects.partners.create') }}" class="nav-link @if(Request::routeIs('admin.projects.partners.create')) active @endif"><i class="nav-icon bi bi-circle"></i><p>Add Partner</p></a></li>
                            </ul>
                        </li>
                        <li class="nav-item @if(Request::routeIs('admin.projects.testimonials.*')) menu-open @endif">
                            <a href="#" class="nav-link @if(Request::routeIs('admin.projects.testimonials.*')) active @endif">
                                <i class="nav-icon bi bi-chat-quote"></i>
                                <p>Testimonials<i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('admin.projects.testimonials.index') }}" class="nav-link @if(Request::routeIs('admin.projects.testimonials.index')) active @endif"><i class="nav-icon bi bi-circle"></i><p>All Testimonials</p></a></li>
                                <li class="nav-item"><a href="{{ route('admin.projects.testimonials.create') }}" class="nav-link @if(Request::routeIs('admin.projects.testimonials.create')) active @endif"><i class="nav-icon bi bi-circle"></i><p>Add Testimonial</p></a></li>
                            </ul>
                        </li>

                        <li class="nav-header">SERVICES</li>
                        <li class="nav-item @if(Request::routeIs('admin.services.*')) menu-open @endif">
                            <a href="#" class="nav-link @if(Request::routeIs('admin.services.*')) active @endif">
                                <i class="nav-icon bi bi-box"></i>
                                <p>Services<i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('admin.services.index') }}" class="nav-link @if(Request::routeIs('admin.services.index')) active @endif"><i class="nav-icon bi bi-circle"></i><p>All Services</p></a></li>
                                <li class="nav-item"><a href="{{ route('admin.services.create') }}" class="nav-link @if(Request::routeIs('admin.services.create')) active @endif"><i class="nav-icon bi bi-circle"></i><p>Add Service</p></a></li>
                            </ul>
                        </li>

                        <li class="nav-header">CMS</li>
                        <li class="nav-item @if(Request::routeIs('admin.cms.authors.*')) menu-open @endif">
                            <a href="#" class="nav-link @if(Request::routeIs('admin.cms.authors.*')) active @endif">
                                <i class="nav-icon bi bi-person-badge"></i>
                                <p>Authors<i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('admin.cms.authors.index') }}" class="nav-link @if(Request::routeIs('admin.cms.authors.index')) active @endif"><i class="nav-icon bi bi-circle"></i><p>All Authors</p></a></li>
                                <li class="nav-item"><a href="{{ route('admin.cms.authors.create') }}" class="nav-link @if(Request::routeIs('admin.cms.authors.create')) active @endif"><i class="nav-icon bi bi-circle"></i><p>Add Author</p></a></li>
                            </ul>
                        </li>
                        <li class="nav-item @if(Request::routeIs('admin.cms.blog.*')) menu-open @endif">
                            <a href="#" class="nav-link @if(Request::routeIs('admin.cms.blog.*')) active @endif">
                                <i class="nav-icon bi bi-pencil-square"></i>
                                <p>Blog<i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('admin.cms.blog.index') }}" class="nav-link @if(Request::routeIs('admin.cms.blog.index')) active @endif"><i class="nav-icon bi bi-circle"></i><p>All Posts</p></a></li>
                                <li class="nav-item"><a href="{{ route('admin.cms.blog.create') }}" class="nav-link @if(Request::routeIs('admin.cms.blog.create')) active @endif"><i class="nav-icon bi bi-circle"></i><p>Add Post</p></a></li>
                            </ul>
                        </li>
                        <li class="nav-item @if(Request::routeIs('admin.cms.case-studies.*')) menu-open @endif">
                            <a href="#" class="nav-link @if(Request::routeIs('admin.cms.case-studies.*')) active @endif">
                                <i class="nav-icon bi bi-journal-richtext"></i>
                                <p>Case Studies<i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('admin.cms.case-studies.index') }}" class="nav-link @if(Request::routeIs('admin.cms.case-studies.index')) active @endif"><i class="nav-icon bi bi-circle"></i><p>All Case Studies</p></a></li>
                                <li class="nav-item"><a href="{{ route('admin.cms.case-studies.create') }}" class="nav-link @if(Request::routeIs('admin.cms.case-studies.create')) active @endif"><i class="nav-icon bi bi-circle"></i><p>Add Case Study</p></a></li>
                            </ul>
                        </li>

                        <li class="nav-header">CONTENT</li>
                        <li class="nav-item @if(Request::routeIs('admin.gallery.*')) menu-open @endif">
                            <a href="#" class="nav-link @if(Request::routeIs('admin.gallery.*')) active @endif">
                                <i class="nav-icon bi bi-images"></i>
                                <p>Gallery<i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('admin.gallery.index') }}" class="nav-link @if(Request::routeIs('admin.gallery.index')) active @endif"><i class="nav-icon bi bi-circle"></i><p>All Images</p></a></li>
                                <li class="nav-item"><a href="{{ route('admin.gallery.create') }}" class="nav-link @if(Request::routeIs('admin.gallery.create')) active @endif"><i class="nav-icon bi bi-circle"></i><p>Add Image</p></a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.faq.index') }}" class="nav-link @if(Request::routeIs('admin.faq.*')) active @endif">
                                <i class="nav-icon bi bi-question-circle"></i>
                                <p>FAQ</p>
                            </a>
                        </li>
                        <li class="nav-item @if(Request::routeIs('admin.leads.*')) menu-open @endif">
                            <a href="#" class="nav-link @if(Request::routeIs('admin.leads.*')) active @endif">
                                <i class="nav-icon bi bi-envelope"></i>
                                <p>Leads<i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('admin.leads.index') }}" class="nav-link @if(Request::routeIs('admin.leads.index')) active @endif"><i class="nav-icon bi bi-circle"></i><p>All Leads</p></a></li>
                            </ul>
                        </li>

                        <li class="nav-header">HR</li>
                        <li class="nav-item @if(Request::routeIs('admin.hr.staff.*')) menu-open @endif">
                            <a href="#" class="nav-link @if(Request::routeIs('admin.hr.staff.*')) active @endif">
                                <i class="nav-icon bi bi-person-lines-fill"></i>
                                <p>Staff<i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('admin.hr.staff.index') }}" class="nav-link @if(Request::routeIs('admin.hr.staff.index')) active @endif"><i class="nav-icon bi bi-circle"></i><p>All Staff</p></a></li>
                                <li class="nav-item"><a href="{{ route('admin.hr.staff.create') }}" class="nav-link @if(Request::routeIs('admin.hr.staff.create')) active @endif"><i class="nav-icon bi bi-circle"></i><p>Add Staff</p></a></li>
                            </ul>
                        </li>
                        <li class="nav-item @if(Request::routeIs('admin.hr.managers.*')) menu-open @endif">
                            <a href="#" class="nav-link @if(Request::routeIs('admin.hr.managers.*')) active @endif">
                                <i class="nav-icon bi bi-person-check"></i>
                                <p>Managers<i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('admin.hr.managers.index') }}" class="nav-link @if(Request::routeIs('admin.hr.managers.index')) active @endif"><i class="nav-icon bi bi-circle"></i><p>All Managers</p></a></li>
                                <li class="nav-item"><a href="{{ route('admin.hr.managers.create') }}" class="nav-link @if(Request::routeIs('admin.hr.managers.create')) active @endif"><i class="nav-icon bi bi-circle"></i><p>Add Manager</p></a></li>
                            </ul>
                        </li>

                        <li class="nav-header">SYSTEM</li>
                        <li class="nav-item @if(Request::routeIs('admin.users.*')) menu-open @endif">
                            <a href="#" class="nav-link @if(Request::routeIs('admin.users.*')) active @endif">
                                <i class="nav-icon bi bi-people-fill"></i>
                                <p>Users<i class="nav-arrow bi bi-chevron-right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('admin.users.index') }}" class="nav-link @if(Request::routeIs('admin.users.index')) active @endif"><i class="nav-icon bi bi-circle"></i><p>All Users</p></a></li>
                                <li class="nav-item"><a href="{{ route('admin.users.create') }}" class="nav-link @if(Request::routeIs('admin.users.create')) active @endif"><i class="nav-icon bi bi-circle"></i><p>Add User</p></a></li>
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">@yield('title', 'Dashboard')</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                                @if ($__env->hasSection('breadcrumbs'))
                                    @yield('breadcrumbs')
                                @else
                                    <li class="breadcrumb-item active">@yield('title', 'Dashboard')</li>
                                @endif
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="app-content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/overlayscrollbars.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('adminlte/js/adminlte.min.js') }}"></script>
    <!-- jQuery and DataTables JS -->
    <script src="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.1.0/datatables.min.js"></script>
    @stack('scripts')
</body>
</html>