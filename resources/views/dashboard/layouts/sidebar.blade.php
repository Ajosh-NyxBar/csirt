<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
    <div class="position-sticky">
        <!-- Logo/Brand Section -->
        <div class="sidebar-brand text-center py-4 border-bottom">
            @foreach ($properties->where('property', 'Logo')->take(1) as $property)
                <img src="{{ asset('storage/' . $property->image) }}" alt="Logo" class="sidebar-logo mb-2" style="width: 40px; height: 40px; object-fit: contain;">
            @endforeach
            <h6 class="sidebar-brand-text mb-0 fw-bold text-primary">CSIRT Dashboard</h6>
            <small class="text-muted">{{ auth()->user()->name }}</small>
        </div>

        <!-- Navigation Menu -->
        <div class="sidebar-content">
            <!-- Main Navigation -->
            <div class="nav-section">
                <ul class="nav flex-column nav-pills">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="/dashboard">
                            <i class="fas fa-tachometer-alt nav-icon"></i>
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('dashboard/posts*') ? 'active' : '' }}" href="/dashboard/posts">
                            <i class="fas fa-edit nav-icon"></i>
                            <span class="nav-text">My Posts</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Ticket Management Section -->
            <div class="nav-section mt-4">
                <h6 class="nav-section-title">
                    <i class="fas fa-ticket-alt me-2"></i>
                    Ticket Management
                </h6>
                <ul class="nav flex-column nav-pills">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('dashboard/tickets*') && !Request::has('needs_response') ? 'active' : '' }}" href="/dashboard/tickets">
                            <i class="fas fa-list nav-icon"></i>
                            <span class="nav-text">All Tickets</span>
                            @php
                                $totalTickets = \App\Models\Ticket::count();
                            @endphp
                            @if($totalTickets > 0)
                                <span class="badge bg-info rounded-pill ms-auto">{{ $totalTickets }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::has('needs_response') && Request::get('needs_response') == '1' ? 'active' : '' }}" href="/dashboard/tickets?needs_response=1">
                            <i class="fas fa-exclamation-circle nav-icon text-warning"></i>
                            <span class="nav-text">Need Response</span>
                            @php
                                $needsResponseCount = \App\Models\Ticket::whereDoesntHave('responses', function($q) {
                                    $q->where('is_visible_to_reporter', true);
                                })->where('status', '!=', 'closed')->count();
                            @endphp
                            @if($needsResponseCount > 0)
                                <span class="badge bg-warning rounded-pill ms-auto">{{ $needsResponseCount }}</span>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>

            @can('admin')
                <!-- Content Management Section -->
                <div class="nav-section mt-4">
                    <h6 class="nav-section-title">
                        <i class="fas fa-cogs me-2"></i>
                        Content Management
                    </h6>
                    <ul class="nav flex-column nav-pills">
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('dashboard/categories*') ? 'active' : '' }}" href="/dashboard/categories">
                                <i class="fas fa-tags nav-icon"></i>
                                <span class="nav-text">Post Categories</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('dashboard/ticket-categories*') ? 'active' : '' }}" href="/dashboard/ticket-categories">
                                <i class="fas fa-bookmark nav-icon"></i>
                                <span class="nav-text">Ticket Categories</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('dashboard/footers*') ? 'active' : '' }}" href="/dashboard/footers">
                                <i class="fas fa-window-maximize nav-icon"></i>
                                <span class="nav-text">Footer Content</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- System Configuration Section -->
                <div class="nav-section mt-4">
                    <h6 class="nav-section-title">
                        <i class="fas fa-wrench me-2"></i>
                        System Configuration
                    </h6>
                    <ul class="nav flex-column nav-pills">
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('dashboard/profils*') ? 'active' : '' }}" href="/dashboard/profils">
                                <i class="fas fa-building nav-icon"></i>
                                <span class="nav-text">Organization Profile</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('dashboard/properties*') ? 'active' : '' }}" href="/dashboard/properties">
                                <i class="fas fa-image nav-icon"></i>
                                <span class="nav-text">Image Properties</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('dashboard/services*') ? 'active' : '' }}" href="/dashboard/services">
                                <i class="fas fa-concierge-bell nav-icon"></i>
                                <span class="nav-text">Services</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('dashboard/keys*') ? 'active' : '' }}" href="/dashboard/keys">
                                <i class="fas fa-key nav-icon"></i>
                                <span class="nav-text">PGP Keys</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Documents & Files Section -->
                <div class="nav-section mt-4">
                    <h6 class="nav-section-title">
                        <i class="fas fa-folder me-2"></i>
                        Documents & Files
                    </h6>
                    <ul class="nav flex-column nav-pills">
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('dashboard/files*') ? 'active' : '' }}" href="/dashboard/files">
                                <i class="fas fa-file-pdf nav-icon"></i>
                                <span class="nav-text">RFC2350 Files</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('dashboard/guidances*') ? 'active' : '' }}" href="/dashboard/guidances">
                                <i class="fas fa-book-open nav-icon"></i>
                                <span class="nav-text">Guidance Documents</span>
                            </a>
                        </li>
                    </ul>
                </div>
            @endcan

            @can('superadmin')
                <!-- Super Admin Section -->
                <div class="nav-section mt-4">
                    <h6 class="nav-section-title">
                        <i class="fas fa-crown me-2 text-warning"></i>
                        Super Admin
                    </h6>
                    <ul class="nav flex-column nav-pills">
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('dashboard/users*') ? 'active' : '' }}" href="/dashboard/users">
                                <i class="fas fa-users nav-icon"></i>
                                <span class="nav-text">User Management</span>
                            </a>
                        </li>
                    </ul>
                </div>
            @endcan
        </div>
    </div>
</nav>