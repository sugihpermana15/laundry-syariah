<div class="startbar d-print-none">
    <!-- Start Brand -->
    <div class="brand">
        <a href="{{ route('index') }}" class="logo d-flex align-items-center gap-2">
            <img src="/images/logo-sm.png" alt="logo" class="logo-sm" style="height:36px;">
            <span class="fw-bold fs-18 brand-text">Laundry Syariah</span>
        </a>
    </div>

    <!-- Start Startbar Menu -->
    <div class="startbar-menu">
        <div class="startbar-collapse" id="startbarCollapse" data-simplebar>
            <div class="d-flex align-items-start flex-column w-100">
                @php
                    $roleMap = ['admin' => 1, 'karyawan' => 2, 'user' => 3];
                    $menus = [
                        1 => [ // Admin
                            (object) ["title" => "Dashboard", "route" => "index", "icon" => "iconoir-report-columns"],
                            (object) [
                                "title" => "Bookings",
                                "icon" => "iconoir-calendar",
                                "children" => [
                                    (object) ["title" => "Buat Booking", "route" => "booking.create"],
                                    (object) ["title" => "Tracking Antrian", "route" => "booking.track"],
                                    (object) ["title" => "Daftar Booking", "route" => "booking.list"],
                                ]
                            ],
                            (object) ["title" => "Laundry Room", "route" => "laundry.room", "icon" => "iconoir-home-user"],
                            (object) ["title" => "Riwayat Transaksi", "route" => "transaction.history", "icon" => "iconoir-money-square"],
                        ],
                        2 => [ // Karyawan
                            (object) ["title" => "Dashboard", "route" => "index", "icon" => "iconoir-report-columns"],
                            (object) [
                                "title" => "Bookings",
                                "icon" => "iconoir-calendar",
                                "children" => [
                                    (object) ["title" => "Buat Booking", "route" => "booking.create"],
                                    (object) ["title" => "Tracking Antrian", "route" => "booking.track"],
                                    (object) ["title" => "Daftar Booking", "route" => "booking.list"],
                                ]
                            ],
                            (object) ["title" => "Laundry Room", "route" => "laundry.room", "icon" => "iconoir-home-user"],
                            (object) ["title" => "Riwayat Transaksi", "route" => "transaction.history", "icon" => "iconoir-money-square"],
                        ],
                        3 => [ // User
                            (object) [
                                "title" => "Bookings",
                                "icon" => "iconoir-calendar",
                                "children" => [
                                    (object) ["title" => "Buat Booking", "route" => "booking.create"],
                                    (object) ["title" => "Tracking Antrian", "route" => "booking.track"],
                                ]
                            ],
                        ],
                    ];
                    $roleId = isset($roleMap[auth()->user()->role]) ? $roleMap[auth()->user()->role] : 3;
                @endphp
                <ul class="navbar-nav mb-auto w-100">
                    <li class="menu-label mt-2"><span>Main</span></li>
                    @foreach($menus[$roleId] as $menu)
                        @if(isset($menu->children))
                            <li class="nav-item">
                                <a class="nav-link" href="#sidebarBookings" data-bs-toggle="collapse" role="button"
                                    aria-expanded="false" aria-controls="sidebarBookings">
                                    <i class="{{ $menu->icon }} menu-icon"></i>
                                    <span>{{ $menu->title }}</span>
                                </a>
                                <div class="collapse" id="sidebarBookings">
                                    <ul class="nav flex-column">
                                        @foreach($menu->children as $child)
                                            <li class="nav-item">
                                                <a class="nav-link {{ request()->routeIs($child->route) ? 'active' : '' }}"
                                                    href="{{ route($child->route) }}">{{ $child->title }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs($menu->route) ? 'active' : '' }}"
                                    href="{{ route($menu->route) }}">
                                    <i class="{{ $menu->icon }} menu-icon"></i>
                                    <span>{{ $menu->title }}</span>
                                </a>
                            </li>
                        @endif
                    @endforeach

                    <!-- Configuration Label -->
                    <li class="menu-label mt-2">
                        <small class="label-border">
                            <div class="border_left hidden-xs"></div>
                            <div class="border_right"></div>
                        </small>
                        <span>Konfigurasi</span>
                    </li>

                    <!-- Settings Menu -->
                    <li class="nav-item">
                        <a class="nav-link" href="#sidebarSettings" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarSettings">
                            <i class="las la-cog menu-icon"></i>
                            <span>Settings</span>
                        </a>
                        <div class="collapse" id="sidebarSettings">
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                                        href="{{ route('profile.index') }}">Profile</a>
                                </li>
                                @if(auth()->user() && in_array(auth()->user()->role, ['admin']))
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('booking.destroy.history') ? 'active' : '' }}"
                                            href="{{ route('booking.destroy.history') }}">History Booking Dihapus</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                                            href="{{ route('users.index') }}">Users</a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Overlay -->
<div class="startbar-overlay d-print-none"></div>