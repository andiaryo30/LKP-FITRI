@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto bg-white p-6 rounded-lg shadow">
<!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('schedulesStudent.index') }}" class="text-gray-600 hover:text-gray-800">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    <!-- Detail Jadwal -->
    <h1 class="text-2xl font-semibold text-gray-800 mb-4">{{ $schedule->name }}</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <p class="text-sm text-gray-500">Kode Jadwal</p>
            <p class="text-base font-medium text-gray-800">{{ $schedule->schedule_code }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-500">Hari</p>
            <p class="text-base font-medium text-gray-800">{{ $schedule->day_of_week }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-500">Waktu</p>
            <p class="text-base font-medium text-gray-800">{{ $schedule->start_time }} - {{ $schedule->end_time }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-500">Ruangan</p>
            <p class="text-base font-medium text-gray-800">{{ $schedule->room }}</p>
        </div>
        <div>
            <p class="text-sm text-gray-500">Status</p>
            <p class="text-base font-medium text-gray-800">{{ $pivot->status }}</p>
        </div>
        @if($pivot->final_score !== null)
        <div>
            <p class="text-sm text-gray-500">Nilai Akhir</p>
            <p class="text-base font-medium text-gray-800">{{ $pivot->final_score }}</p>
        </div>
        @endif
        @if($pivot->status === 'Lulus' && $pivot->certificate_file)
            <div>
                <p class="text-sm text-gray-500">Sertifikat</p>
                <a href="{{ asset('storage/' . $pivot->certificate_file) }}"
                class="inline-block mt-1 px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-xs rounded-md"
                target="_blank">
                    <i class="fa-solid fa-download mr-1"></i> Download Sertifikat
                </a>
            </div>
        @endif

    </div>


    <div class="mb-6">
        <p class="text-sm text-gray-500 mb-1">Deskripsi</p>
        <p class="text-gray-800">{{ $schedule->description }}</p>
    </div>


    <!-- Daftar Absen -->
    <div class="mt-8">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Daftar Absen</h2>

        @if ($attendanceSessions->isEmpty())
            <p class="text-gray-600 italic">Belum ada absen untuk jadwal ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-200 divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Tanggal</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Status</th>
                            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($attendanceSessions as $session)
                            @php
                                $attendance = $session->student_attendance;
                            @endphp
                            <tr>
                                <td class="px-4 py-2 text-sm text-gray-800">
                                    {{ \Carbon\Carbon::parse($session->date)->format('d M Y') }}
                                </td>

                                <td class="px-4 py-2 text-sm">
                                    @if ($attendance)
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            Hadir
                                        </span>
                                    @elseif ($session->is_open === 'open')
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                            Belum Absen
                                        </span>
                                    @else
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                            Tidak Absen
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-2 text-sm">
                                    @if (!$attendance && $session->is_open == 'open')
                                        <form id="attendance-form-{{ $session->id }}"
                                            action="{{ route('schedulesStudent.attendanceStore') }}"
                                            method="POST">
                                            @csrf
                                            <input type="hidden" name="attendance_session_id" value="{{ $session->id }}">
                                            <button type="button"
                                                    onclick="confirmAttendance({{ $session->id }}, '{{ $pivot->status }}')"
                                                    class="text-blue-600 hover:underline">
                                                Absen Sekarang
                                            </button>
                                        </form>
                                    @elseif ($attendance)
                                        <span class="text-gray-500 text-sm">Sudah Absen</span>
                                    @else
                                        <span class="text-gray-400 text-sm">Absen Ditutup</span>
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>


@vite('resources/js/app.js')
<script>

function confirmAttendance(id, status) {
    // Cek status pivot student
    if (status === 'Tidak Aktif' || status === 'Lulus') {
        Swal.fire({
            icon: 'warning',
            title: 'Tidak Bisa Absen',
            text: `Anda tidak bisa absen karena status anda ${status}.`,
            confirmButtonText: 'OK'
        });
        return; // hentikan eksekusi selanjutnya
    }

    // Jika aktif, tampilkan konfirmasi absensi normal
    Swal.fire({
        title: 'Konfirmasi Absensi',
        text: 'Yakin ingin melakukan absensi sekarang?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Absen Sekarang',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('attendance-form-' + id).submit();
        }
    });
}

</script>


@if (session('success') || session('error'))
    <div id="flash-message"
        data-type="{{ session('success') ? 'success' : 'error' }}"
        data-message="{{ session('success') ?? session('error') }}">
    </div>
@endif

@endsection
