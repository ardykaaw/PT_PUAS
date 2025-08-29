@php
    $user = Auth::user();
    $menus = [];
    if ($user && $user->role === 'bos') {
        $menus = [
            [
                'label' => 'Manajemen Produk',
                'url' => '/dashboard/bos',
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-box" viewBox="0 0 24 24"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>'
            ],
            [
                'label' => 'Manajemen Kategori',
                'url' => '#',
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-tags" viewBox="0 0 24 24"><path d="M3 7V3h4"/><path d="m3 17 6-6"/><circle cx="9" cy="15" r="1"/><path d="M21 17V3a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2Z"/></svg>'
            ],
            [
                'label' => 'Laporan Penjualan & Profit Bulanan',
                'url' => '#',
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bar-chart" viewBox="0 0 24 24"><path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-6"/></svg>'
            ],
        ];
    } elseif ($user && $user->role === 'karyawan') {
        $menus = [
            [
                'label' => 'Produk Masuk',
                'url' => '/dashboard/karyawan',
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-down-circle" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M8 12l4 4 4-4"/><path d="M12 8v8"/></svg>'
            ],
            [
                'label' => 'Produk Keluar',
                'url' => '#',
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-circle" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M16 12l-4-4-4 4"/><path d="M12 16V8"/></svg>'
            ],
            [
                'label' => 'Lihat Stok Gudang',
                'url' => '#',
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-warehouse" viewBox="0 0 24 24"><path d="M3 21V7.5a2 2 0 0 1 1.2-1.8l7-3.11a2 2 0 0 1 1.6 0l7 3.11A2 2 0 0 1 21 7.5V21"/><path d="M6 21V10h12v11"/></svg>'
            ],
        ];
    }
@endphp
<aside class="sidebar bg-white shadow-sm py-4 px-2 d-flex flex-column h-100 position-relative" style="border-radius:1rem 0 0 1rem;min-height:100vh;">
    <ul class="nav flex-column gap-3 mb-0">
        @foreach($menus as $menu)
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 fw-semibold {{ request()->is(ltrim($menu['url'], '/')) ? 'active' : '' }}" href="{{ $menu['url'] }}" style="color:#198754; border-radius: 0.5rem; transition: background 0.2s; {{ request()->is(ltrim($menu['url'], '/')) ? 'background:#e9f7ef;' : '' }}" onmouseover="this.style.background='#e9f7ef'" onmouseout="if(!this.classList.contains('active'))this.style.background='transparent'">
                    {!! $menu['icon'] !!}
                    <span>{{ $menu['label'] }}</span>
                </a>
            </li>
        @endforeach
        <li class="nav-item mt-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-danger w-100 fw-bold" style="border-radius:0.5rem;">Logout</button>
            </form>
        </li>
    </ul>
</aside>
