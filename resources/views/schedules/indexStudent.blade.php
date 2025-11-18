@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-xl font-bold">Daftar Jadwal</h1>
        <button onclick="document.getElementById('modal-tambah-schedule').classList.remove('hidden')" class="bg-black text-white px-4 py-2 rounded-md shadow hover:bg-gray-800">
            Tambah
        </button>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-x-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 m-5">
            @forelse ($schedules as $schedule)
                <a href="{{ route('schedulesStudent.show', $schedule) }}"
                    class="block bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow duration-300">
                    <div class="p-4">
                        <div class="text-sm text-gray-500 mb-1">
                            <span class="font-bold text-gray-800">{{ $schedule->schedule_code }}</span> •
                            <span
                                class="px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-700 inline-block mt-1">
                                {{ $schedule->day_of_week }} • {{ $schedule->start_time }} - {{ $schedule->end_time }}
                            </span>
                        </div>
                        <h2 class="text-lg font-bold text-gray-900 mb-2">
                            {{ $schedule->name }}
                        </h2>
                        <div class="w-full h-24 text-sm text-gray-600 overflow-hidden">
                            {{ Str::limit(strip_tags($schedule->description), 200) }}
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full text-center text-gray-500 py-10">
                    <p class="text-lg font-medium">Anda tidak memiliki jadwal.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Modal Tambah -->
<div id="modal-tambah-schedule" class="fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-50 hidden">
    <div class="min-h-screen flex items-center justify-center py-6 px-4">
        <div class="bg-white w-full max-w-md mx-auto rounded-lg shadow-lg p-6 relative">
            <!-- Close button -->
            <button onclick="document.getElementById('modal-tambah-schedule').classList.add('hidden')" class="absolute top-4 right-4 text-xl font-bold text-gray-600 hover:text-gray-800">&times;</button>

            <h2 class="text-lg font-semibold mb-4">Tambah Jadwal</h2>

                <form action="{{ route('schedulesStudent.scheduleCode') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <!-- Kode Jadwal -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kode Jadwal *</label>
                        <input type="text" name="schedule_code" value="{{ old('schedule_code') }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1 text-sm">
                        @error('schedule_code')
                            <div class="text-red-500 text-xs mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Action -->
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="resetForm(); document.getElementById('modal-tambah-schedule').classList.add('hidden')" class="px-4 py-2 rounded-md border text-sm">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-black text-white rounded-md text-sm hover:bg-gray-800">Simpan</button>
                    </div>
                </form>

        </div>
    </div>
</div>

@vite(['resources/js/app.js'])
<script>

document.addEventListener('DOMContentLoaded', function () {
    @if($errors->any())
        document.getElementById('modal-tambah-schedule').classList.remove('hidden');
    @endif
});

function resetForm() {
    const form = document.querySelector('#modal-tambah-schedule form');
    form.reset();
}

document.querySelector('#modal-tambah-schedule .absolute').addEventListener('click', function() {
    resetForm();
    document.getElementById('modal-tambah-schedule').classList.add('hidden');
});



</script>

@if (session('success') || session('error'))
    <div id="flash-message"
        data-type="{{ session('success') ? 'success' : 'error' }}"
        data-message="{{ session('success') ?? session('error') }}">
    </div>
@endif



@endsection
