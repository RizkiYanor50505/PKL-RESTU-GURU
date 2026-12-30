@php
    $mobileRole = session('auth_role');
@endphp

<!-- Mobile Bottom Dock (<768px) in Solid Teal (#0F766E) + Active Bright Teal (#14B8A6) -->
<nav class="md:hidden fixed inset-x-3 z-30 flex justify-center pointer-events-none"
     style="bottom: max(0.75rem, env(safe-area-inset-bottom, 0.75rem));"
     aria-label="Mobile">
    <div class="nav-pill pointer-events-auto w-full max-w-md px-1.5 py-1.5">
        @if(in_array($mobileRole, ['manajement', 'supervisor'], true))
            <div class="grid grid-cols-5 items-center gap-0.5">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex flex-col items-center justify-center min-h-[48px] px-1 rounded-full text-xs font-semibold transition-colors duration-200 active:scale-95 {{ request()->routeIs('admin.dashboard') ? 'bg-teal-active text-white font-bold' : 'text-[#F8FAFC]/85 hover:text-white hover:bg-white/10' }}"
                   @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                    <span class="text-[10px] mt-1 leading-none">Ringkas</span>
                </a>

                <a href="{{ route('admin.rekap') }}"
                   class="flex flex-col items-center justify-center min-h-[48px] px-1 rounded-full text-xs font-semibold transition-colors duration-200 active:scale-95 {{ request()->routeIs('admin.rekap', 'admin.karyawan.show') ? 'bg-teal-active text-white font-bold' : 'text-[#F8FAFC]/85 hover:text-white hover:bg-white/10' }}"
                   @if(request()->routeIs('admin.rekap', 'admin.karyawan.show')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><rect x="7" y="10" width="3" height="7" rx="1"/><rect x="12" y="6" width="3" height="11" rx="1"/><rect x="17" y="13" width="3" height="4" rx="1"/></svg>
                    <span class="text-[10px] mt-1 leading-none">Rekap</span>
                </a>

                <a href="{{ route('admin.izin') }}"
                   class="relative flex flex-col items-center justify-center min-h-[48px] px-1 rounded-full text-xs font-semibold transition-colors duration-200 active:scale-95 {{ request()->routeIs('admin.izin') ? 'bg-teal-active text-white font-bold' : 'text-[#F8FAFC]/85 hover:text-white hover:bg-white/10' }}"
                   @if(request()->routeIs('admin.izin')) aria-current="page" @endif>
                    <div class="relative flex items-center justify-center">
                        <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2 4-4"/></svg>
                        @if(($pendingLeaveCount ?? 0) > 0)
                            <span id="mobileLeaveDot" class="absolute -top-1 -right-1.5 w-2.5 h-2.5 rounded-full bg-orange ring-2 ring-teal" aria-hidden="true"></span>
                        @endif
                    </div>
                    <span id="mobileLeaveText" class="text-[10px] mt-1 leading-none">Izin{{ ($pendingLeaveCount ?? 0) > 0 ? ' ('.$pendingLeaveCount.')' : '' }}</span>
                </a>

                <a href="{{ route('admin.pengaturan') }}"
                   class="flex flex-col items-center justify-center min-h-[48px] px-1 rounded-full text-xs font-semibold transition-colors duration-200 active:scale-95 {{ request()->routeIs('admin.pengaturan') ? 'bg-teal-active text-white font-bold' : 'text-[#F8FAFC]/85 hover:text-white hover:bg-white/10' }}"
                   @if(request()->routeIs('admin.pengaturan')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/></svg>
                    <span class="text-[10px] mt-1 leading-none">Atur</span>
                </a>

                <a href="{{ route('admin.qr.display') }}"
                   class="flex flex-col items-center justify-center min-h-[48px] px-1 rounded-full text-xs font-semibold transition-colors duration-200 active:scale-95 {{ request()->routeIs('admin.qr.display') ? 'bg-teal-active text-white font-bold' : 'text-[#F8FAFC]/85 hover:text-white hover:bg-white/10' }}"
                   @if(request()->routeIs('admin.qr.display')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="6" height="6" rx="1"/><rect x="15" y="3" width="6" height="6" rx="1"/><rect x="3" y="15" width="6" height="6" rx="1"/><path d="M15 15h2v2h-2zM19 19h2v2h-2z"/></svg>
                    <span class="text-[10px] mt-1 leading-none">QR</span>
                </a>
            </div>
        @else
            <div class="grid grid-cols-4 items-center gap-1">
                <a href="{{ route('karyawan.dashboard') }}"
                   class="flex flex-col items-center justify-center min-h-[48px] px-2 rounded-full text-xs font-semibold transition-colors duration-200 active:scale-95 {{ request()->routeIs('karyawan.dashboard') ? 'bg-teal-active text-white font-bold' : 'text-[#F8FAFC]/85 hover:text-white hover:bg-white/10' }}"
                   @if(request()->routeIs('karyawan.dashboard')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                    <span class="text-[11px] mt-1 leading-none">Beranda</span>
                </a>

                <a href="{{ route('karyawan.scan') }}"
                   class="flex flex-col items-center justify-center min-h-[48px] px-2 rounded-full text-xs font-semibold transition-colors duration-200 active:scale-95 {{ request()->routeIs('karyawan.scan') ? 'bg-teal-active text-white font-bold' : 'text-[#F8FAFC]/85 hover:text-white hover:bg-white/10' }}"
                   @if(request()->routeIs('karyawan.scan')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="6" height="6" rx="1"/><rect x="15" y="3" width="6" height="6" rx="1"/><rect x="3" y="15" width="6" height="6" rx="1"/><path d="M15 15h2v2h-2zM19 19h2v2h-2z"/></svg>
                    <span class="text-[11px] mt-1 leading-none">Scan</span>
                </a>

                <a href="{{ route('karyawan.izin') }}"
                   class="flex flex-col items-center justify-center min-h-[48px] px-2 rounded-full text-xs font-semibold transition-colors duration-200 active:scale-95 {{ request()->routeIs('karyawan.izin') ? 'bg-teal-active text-white font-bold' : 'text-[#F8FAFC]/85 hover:text-white hover:bg-white/10' }}"
                   @if(request()->routeIs('karyawan.izin')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg>
                    <span class="text-[11px] mt-1 leading-none">Izin</span>
                </a>

                <a href="{{ route('karyawan.riwayat') }}"
                   class="flex flex-col items-center justify-center min-h-[48px] px-2 rounded-full text-xs font-semibold transition-colors duration-200 active:scale-95 {{ request()->routeIs('karyawan.riwayat') ? 'bg-teal-active text-white font-bold' : 'text-[#F8FAFC]/85 hover:text-white hover:bg-white/10' }}"
                   @if(request()->routeIs('karyawan.riwayat')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    <span class="text-[11px] mt-1 leading-none">Riwayat</span>
                </a>
            </div>
        @endif
    </div>
</nav>
