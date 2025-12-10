<div id="overlay" onclick="closeSidebar()" class="fixed inset-0 bg-[rgba(0,0,0,0.75)] z-30 hidden lg:hidden"></div>



<!-- Sidebar -->
<aside id="sidebar" class="fixed z-40 top-0 left-0 w-64 min-h-screen bg-white border-r border-gray-200 transform -translate-x-full transition-transform duration-300 lg:translate-x-0 lg:static lg:z-auto">
    <div class="p-4 flex items-center gap-2">
    <img src="{{ asset('logo-lkp-fitri.jpeg') }}" alt="Logo LKP Fitri" class="w-8 h-8 rounded-full object-cover" />
    <div>
        <h1 class="font-bold text-sm">LKP-FITRI</h1>
        <p class="text-xs text-gray-500">Staff</p>
    </div>
    </div>
    <nav class="mt-4 space-y-2 text-sm">
    <!-- Single link -->
    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-gray-100">
        <i class="fas fa-home w-5 h-5 pt-1 text-gray-600"></i>
        Dashboard
    </a>
    @hasrole('admin')
    <a href="{{ route('admins.index') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-gray-100">
        <i class="fa-solid fa-user w-5 h-5 pt-1 text-gray-600"></i>
        Kelola User
    </a>
    <a href="{{ route('students.index') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-gray-100">
        <i class="fa-solid fa-graduation-cap w-5 h-5 pt-1 text-gray-600"></i>
        Kelola Siswa
    </a>
    <a href="{{ route('referrals.index') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-gray-100">
        <i class="fa-solid fa-ticket w-5 h-5 pt-1 text-gray-600"></i>
        Riwayat Referral
    </a>
    <a href="{{ route('approvals.index') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-gray-100">
        <i class="fa-solid fa-thumbs-up w-5 h-5 pt-1 text-gray-600"></i>
        Approved Pembayaran
    </a>
    <a href="{{ route('schedules.index') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-gray-100">
        <i class="fa-solid fa-calendar-days w-5 h-5 pt-1 text-gray-600"></i>
        Daftar Jadwal
    </a>
    @endhasrole

    @hasrole('student')
        @php
            $student = Auth::user()->student;
        @endphp

        @if ($student && $student->payment_status === 'Accepted')
            <a href="{{ route('schedulesStudent.index') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-gray-100">
                <i class="fa-solid fa-calendar-days w-5 h-5 pt-1 text-gray-600"></i>
                Daftar Jadwal
            </a>
        @endif
    @endhasrole
    </nav>
</aside>
