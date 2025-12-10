@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto bg-white p-6 rounded-lg shadow">
<!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('schedules.index') }}" class="text-gray-600 hover:text-gray-800">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
        </a>
        <div class="relative inline-block text-left">
            <button id="dropdownToggleOption" onclick="toggleDropdownOption()" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                <i class="fa-solid fa-ellipsis-vertical text-xl"></i>
            </button>
            <div id="dropdownMenuOption" class="hidden absolute right-0 mt-2 w-44 bg-white border border-gray-200 rounded shadow-md z-10">
                <a href="javascript:void(0)" onclick="openEditModal({{ $schedule->toJson() }})"
                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    <i class="fa-solid fa-pen mr-2"></i>Edit Jadwal
                </a>
                <form id="delete-form-{{ $schedule->id }}" action="{{ route('schedules.destroy', $schedule) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="confirmDelete({{ $schedule->id }})"
                        class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                        <i class="fa-solid fa-trash mr-2"></i>Hapus Jadwal
                    </button>
                </form>
            </div>
        </div>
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
    </div>

    <div class="mb-6">
        <p class="text-sm text-gray-500 mb-1">Deskripsi</p>
        <p class="text-gray-800">{{ $schedule->description }}</p>
    </div>

    <!-- Tabs -->
    <div>
        <div class="border-b border-gray-200 mb-4">
            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                <button id="tab-absen" onclick="showTab('absen')" class="tab-button border-b-2 border-black text-black px-3 py-2 text-sm font-medium">
                    Daftar Tanggal Absen
                </button>
                <button id="tab-student" onclick="showTab('student')" class="tab-button border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 px-3 py-2 text-sm font-medium">
                    Daftar Student
                </button>
            </nav>
        </div>

        <!-- Tab 1: Daftar Absen -->
        <div id="content-absen" class="tab-content">
            <!-- Tombol Buka Absen -->
            <form id="openAttendanceForm{{ $schedule->id }}" action="{{ route('schedules.open', $schedule) }}" method="POST">
                @csrf
                <button
                    type="button"
                    onclick="openAttendance('{{ $schedule->id }}')"
                    class="text-green-600 hover:text-green-900 border border-green-600 rounded-md px-4 py-2 mb-5 text-sm focus:outline-none focus:ring-2 focus:ring-green-200">
                    Buka Absen
                </button>
            </form>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm border border-gray-200">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-2 text-left">No</th>
                            <th class="px-4 py-2 text-left">Tanggal</th>
                            <th class="px-4 py-2 text-left">Status</th>
                            <th class="px-4 py-2 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($attendances as $attendance)
                            <tr class="border-b">
                                <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2">{{ $attendance->date }}</td>
                                <td class="px-4 py-2">{{ ucfirst($attendance->is_open) }}</td>
                                <td class="px-4 py-2">
                                @if ($attendance->is_open === 'open')
                                    <form id="closeAttendanceForm{{ $attendance->id }}"
                                        action="{{ route('schedules.close', $schedule) }}"
                                        method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="attendance_session_id" value="{{ $attendance->id }}">
                                        <button
                                            type="button"
                                            onclick="closeAttendance('{{ $attendance->id }}')"
                                            class="text-red-600 hover:text-red-900 border border-red-600 rounded-md px-3 py-1 text-xs focus:outline-none focus:ring-2 focus:ring-red-200">
                                            Tutup Absen
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-center text-gray-500">Belum ada data absen</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        <!-- Tab 2: Daftar Student -->
        <div id="content-student" class="tab-content hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm border border-gray-200">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-2 text-left">No</th>
                            <th class="px-4 py-2 text-left">Nama</th>
                            <th class="px-4 py-2 text-left">Email</th>
                            <th class="px-4 py-2 text-left">Status</th>
                            <th class="px-4 py-2 text-left">Nilai</th>
                            <th class="px-4 py-2 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($schedule->students as $student)
                            <tr class="border-b">
                                <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2">{{ $student->user->name }}</td>
                                <td class="px-4 py-2">{{ $student->user->email }}</td>
                                <td class="px-4 py-2">{{ $student->pivot->status }}</td>
                                <td class="px-4 py-2">{{ $student->pivot->final_score ?? '-' }}</td>
                                <td class="px-4 py-2">
                                    <button
                                        type="button"
                                        onclick="openEditStudentModal({{ $student->pivot->id }}, '{{ $student->pivot->status }}', '{{ $student->pivot->final_score }}')"
                                        class="text-blue-600 hover:text-blue-900 border border-blue-600 rounded-md px-3 py-1 text-xs focus:outline-none focus:ring-2 focus:ring-blue-200">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-center text-gray-500">Belum ada student</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


    <!-- Modal Edit Jadwal -->
<div id="modal-edit-schedule" class="fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-50 hidden">
    <div class="min-h-screen flex items-center justify-center py-6 px-4">
        <div class="bg-white w-full max-w-md mx-auto rounded-lg shadow-lg p-6 relative">
            <!-- Close button -->
            <button onclick="document.getElementById('modal-edit-schedule').classList.add('hidden')" class="absolute top-4 right-4 text-xl font-bold text-gray-600 hover:text-gray-800">&times;</button>

            <h2 class="text-lg font-semibold mb-4">Edit Jadwal</h2>

                <form id="editScheduleForm" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <!-- Nama -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1 text-sm">
                        @error('name')
                            <div class="text-red-500 text-xs mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Hari -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Hari *</label>
                            <div>
                                <select name="day_of_week"
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1 text-sm" required>
                                    <option value="" selected>Pilih Hari</option>
                                    <option value="Senin">Senin</option>
                                    <option value="Selasa">Selasa</option>
                                    <option value="Rabu">Rabu</option>
                                    <option value="Kamis">Kamis</option>
                                    <option value="Jumaat">Jumat</option>
                                    <option value="Sabtu">Sabtu</option>
                                    <option value="Minggu">Minggu</option>
                        </select>
                    </div>
                    @error('day_of_week')
                        <div class="text-red-500 text-xs mt-2">{{ $message }}</div>
                    @enderror
                </div>
                    <!-- Time -->
                    <div>
                        <label for="start_time" class="block mb-2 text-sm font-medium text-gray-900">Jam Mulai:</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 end-0 top-0 flex items-center pe-3.5 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm11-4a1 1 0 1 0-2 0v4a1 1 0 0 0 .293.707l3 3a1 1 0 0 0 1.414-1.414L13 11.586V8Z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <input type="time" name="start_time" class="bg-gray-50 border leading-none border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required />
                        @error('start_time')
                            <div class="text-red-500 text-xs mt-2">{{ $message }}</div>
                        @enderror
                        </div>
                    </div>
                    <div>
                        <label for="end_time" class="block mb-2 text-sm font-medium text-gray-900">Jam Selesai:</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 end-0 top-0 flex items-center pe-3.5 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm11-4a1 1 0 1 0-2 0v4a1 1 0 0 0 .293.707l3 3a1 1 0 0 0 1.414-1.414L13 11.586V8Z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <input type="time" name="end_time" class="bg-gray-50 border leading-none border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required />
                            @error('end_time')
                                <div class="text-red-500 text-xs mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Room -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Ruangan *</label>
                        <input type="text" name="room" value="{{ old('room') }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1 text-sm">
                        @error('room')
                            <div class="text-red-500 text-xs mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- description -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Deskripsi *</label>
                        <textarea name="description" required class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1 text-sm">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="text-red-500 text-xs mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Action -->
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="resetForm(); document.getElementById('modal-edit-schedule').classList.add('hidden')" class="px-4 py-2 rounded-md border text-sm">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-black text-white rounded-md text-sm hover:bg-gray-800">Simpan</button>
                    </div>
                </form>
        </div>
    </div>
</div>


<!-- Modal Edit Student -->
<div id="modal-edit-student" class="fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-50 hidden">
    <div class="min-h-screen flex items-center justify-center py-6 px-4">
        <div class="bg-white w-full max-w-md mx-auto rounded-lg shadow-lg p-6 relative">
            <!-- Close button -->
            <button onclick="document.getElementById('modal-edit-student').classList.add('hidden')" class="absolute top-4 right-4 text-xl font-bold text-gray-600 hover:text-gray-800">&times;</button>

            <h2 class="text-lg font-semibold mb-4">Edit Student</h2>

                <form id="editStudentForm" action="{{ route('schedules.updateStudent', $schedule->id) }}" method="POST" enctype="multipart/form-data"
                >
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="schedule_student_id" id="schedule_student_id">

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status *</label>
                        <select name="status" id="status"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1 text-sm" required>
                            <option value="">Pilih Status</option>
                            <option value="Aktif">Aktif</option>
                            <option value="Lulus">Lulus</option>
                            <option value="Tidak Aktif">Tidak Aktif</option>
                        </select>
                        @error('status')
                            <div class="text-red-500 text-xs mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div id="upload_certificate_box" class="hidden">
                        <label class="block text-sm font-medium text-gray-700">Upload Sertifikat (PDF)</label>
                        <input type="file" name="certificate" accept="application/pdf"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1 text-sm">
                    </div>


                    <!-- Final Score -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nilai Akhir *</label>
                        <input type="text" name="final_score" id="final_score"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1 text-sm">
                        @error('final_score')
                            <div class="text-red-500 text-xs mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Action -->
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button"
                            onclick="document.getElementById('modal-edit-student').classList.add('hidden')"
                            class="px-4 py-2 rounded-md border text-sm">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-black text-white rounded-md text-sm hover:bg-gray-800">
                            Simpan
                        </button>
                    </div>
                </form>


        </div>
    </div>
</div>


@vite('resources/js/app.js')
<script>

document.getElementById('status').addEventListener('change', function () {
    const box = document.getElementById('upload_certificate_box');

    if (this.value === 'Lulus') {
        box.classList.remove('hidden');
    } else {
        box.classList.add('hidden');
    }
});

function toggleDropdownOption() {
    document.getElementById('dropdownMenuOption').classList.toggle('hidden');
}

function openEditModal(schedule) {
    // Buka modal
    document.getElementById('modal-edit-schedule').classList.remove('hidden');

    // Set form action
    const form = document.getElementById('editScheduleForm');
    form.action = `/schedules/${schedule.id}`;

    // Isi data ke form
    form.querySelector('[name="name"]').value = schedule.name;
    form.querySelector('[name="day_of_week"]').value = schedule.day_of_week;
    form.querySelector('[name="date"]').value = schedule.date;
    form.querySelector('[name="start_time"]').value = schedule.start_time;
    form.querySelector('[name="end_time"]').value = schedule.end_time;
    form.querySelector('[name="room"]').value = schedule.room;
    form.querySelector('[name="description"]').value = schedule.description;
}

function resetForm() {
    document.getElementById('editScheduleForm').reset();
}

function showTab(tab) {
    document.querySelectorAll('.tab-button').forEach(btn => {
        btn.classList.remove('border-black', 'text-black');
        btn.classList.add('border-transparent', 'text-gray-500');
    });
    document.querySelectorAll('.tab-content').forEach(content => content.classList.add('hidden'));

    document.getElementById('tab-' + tab).classList.add('border-black', 'text-black');
    document.getElementById('tab-' + tab).classList.remove('border-transparent', 'text-gray-500');
    document.getElementById('content-' + tab).classList.remove('hidden');
}

function confirmDelete(id) {
    Swal.fire({
        title: 'Hapus Jadwal?',
        text: 'Data jadwal akan dihapus secara permanen, dan semua data yang berhubungan dengan jadwal ini seperti absensi nilai dan lain lain juga akan terhapus.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}

function openAttendance(id) {
    Swal.fire({
        title: 'Buka Absensi?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, buka',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('openAttendanceForm' + id).submit();
        }
    });
}

function closeAttendance(id) {
    Swal.fire({
        title: 'Tutup Absensi?',
        text: 'Setelah ditutup, absensi tidak dapat di buka kembali.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, tutup',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('closeAttendanceForm' + id).submit();
        }
    });
}

function openEditStudentModal(id, status, score) {
    document.getElementById('schedule_student_id').value = id;
    document.getElementById('status').value = status;
    document.getElementById('final_score').value = score;
    document.getElementById('modal-edit-student').classList.remove('hidden');
}
</script>


@if (session('success') || session('error'))
    <div id="flash-message"
        data-type="{{ session('success') ? 'success' : 'error' }}"
        data-message="{{ session('success') ?? session('error') }}">
    </div>
@endif

@endsection
