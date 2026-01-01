<nav class="top-nav">
    <ul>
        {{-- Petugas --}}
        @if(auth()->user()->role == 'petugas')
        <li>
            <a href="{{ route('petugas.dashboard') }}"
                class="top-menu {{ request()->routeIs('petugas.dashboard') ? 'top-menu--active' : '' }}">
                <div class="top-menu__icon"><i data-feather="home"></i></div>
                <div class="top-menu__title">Dashboard</div>
            </a>
        </li>
        <li>
            <a href="javascript:;" class="top-menu">
                <div class="top-menu__icon"><i data-feather="credit-card"></i></div>
                <div class="top-menu__title">Transaksi
                    <i data-feather="chevron-down" class="top-menu__sub-icon"></i>
                </div>
            </a>
            <ul>
                <li>
                    <a href="{{ route('petugas.income.create') }}"
                        class="top-menu {{ request()->routeIs('income.*') ? 'top-menu--active' : '' }}">
                        <div class="top-menu__icon"><i data-feather="arrow-down-circle"></i></div>
                        <div class="top-menu__title">Input Pendapatan</div>
                    </a>
                </li>
                <li>
                    <a href="{{ route('petugas.expense.create') }}"
                        class="top-menu {{ request()->routeIs('expense.*') ? 'top-menu--active' : '' }}">
                        <div class="top-menu__icon"><i data-feather="arrow-up-circle"></i></div>
                        <div class="top-menu__title">Input Belanja</div>
                    </a>
                </li>
            </ul>
        </li>
        <li>
            <a href="{{ route('petugas.transactions.index') }}"
                class="top-menu {{ request()->routeIs('transactions.index') ? 'top-menu--active' : '' }}">
                <div class="top-menu__icon"><i data-feather="list"></i></div>
                <div class="top-menu__title">Riwayat Transaksi</div>
            </a>
        </li>
        <li>
            <a href="{{ route('petugas.reports.preview') }}"
                class="top-menu {{ request()->routeIs('reports.preview') ? 'top-menu--active' : '' }}">
                <div class="top-menu__icon"><i data-feather="file-text"></i></div>
                <div class="top-menu__title">Preview Laporan</div>
            </a>
        </li>
        @endif

        {{-- Admin --}}
        @if(auth()->user()->role == 'admin')
        <li>
            <a href="{{ route('admin.dashboard') }}"
                class="top-menu {{ request()->routeIs('admin.dashboard') ? 'top-menu--active' : '' }}">
                <div class="top-menu__icon"><i data-feather="home"></i></div>
                <div class="top-menu__title">Dashboard Admin</div>
            </a>
        </li>

        <li>
            <a href="javascript:;" class="top-menu">
                <div class="top-menu__icon"><i data-feather="credit-card"></i></div>
                <div class="top-menu__title">Transaksi
                    <i data-feather="chevron-down" class="top-menu__sub-icon"></i>
                </div>
            </a>
            <ul>
                <li>
                    <a href="{{ route('admin.transactions.index') }}"
                        class="top-menu {{ request()->routeIs('admin.transactions.*') ? 'top-menu--active' : '' }}">
                        <div class="top-menu__icon"><i data-feather="list"></i></div>
                        <div class="top-menu__title">Semua Transaksi</div>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.transactions.pending') }}" class="top-menu">
                        <div class="top-menu__icon"><i data-feather="clock"></i></div>
                        <div class="top-menu__title">Validasi Pending
                            {{-- @if($pendingCount > 0)
                                    <span class="ml-2 px-2 py-0.5 text-xs bg-theme-6 text-white rounded-full">{{ $pendingCount }}</span>
                            @endif --}}
                        </div>
                    </a>
                </li>
            </ul>
        </li>

        <li>
            <a href="{{ route('admin.users.index') }}"
                class="top-menu {{ request()->routeIs('admin.users.*') ? 'top-menu--active' : '' }}">
                <div class="top-menu__icon"><i data-feather="users"></i></div>
                <div class="top-menu__title">Manajemen Pengguna</div>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.categories.index') }}"
                class="top-menu {{ request()->routeIs('admin.categories.*') ? 'top-menu--active' : '' }}">
                <div class="top-menu__icon"><i data-feather="tag"></i></div>
                <div class="top-menu__title">Kategori Keuangan</div>
            </a>
        </li>

        <li>
            <a href="javascript:;" class="top-menu">
                <div class="top-menu__icon"><i data-feather="file-text"></i></div>
                <div class="top-menu__title">Laporan
                    <i data-feather="chevron-down" class="top-menu__sub-icon"></i>
                </div>
            </a>
            <ul>
                <li>
                    <a href="{{ route('admin.reports.monthly') }}" class="top-menu">
                        <div class="top-menu__icon"><i data-feather="calendar"></i></div>
                        <div class="top-menu__title">Laporan Bulanan</div>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.reports.yearly') }}" class="top-menu">
                        <div class="top-menu__icon"><i data-feather="bar-chart-2"></i></div>
                        <div class="top-menu__title">Laporan Tahunan</div>
                    </a>
                </li>
                {{-- <li>
                        <a href="{{ route('admin.reports.export') }}" class="top-menu">
                <div class="top-menu__icon"><i data-feather="download"></i></div>
                <div class="top-menu__title">Export PDF/Excel</div>
                </a>
        </li> --}}
    </ul>
    </li>

    <li>
        <a href="{{ route('admin.announcements.index') }}"
            class="top-menu {{ request()->routeIs('admin.announcements.*') ? 'top-menu--active' : '' }}">
            <div class="top-menu__icon"><i data-feather="bell"></i></div>
            <div class="top-menu__title">Pengumuman Publik</div>
        </a>
    </li>

    <li>
        <a href="{{ route('admin.settings.edit') }}"
            class="top-menu {{ request()->routeIs('admin.settings*') ? 'top-menu--active' : '' }}">
            <div class="top-menu__icon"><i data-feather="settings"></i></div>
            <div class="top-menu__title">Pengaturan Sistem</div>
        </a>
    </li>
    @endif
    </ul>
</nav>
