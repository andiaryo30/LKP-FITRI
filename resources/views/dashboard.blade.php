@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-xl font-bold">Dashboard</h1>
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                    @php
                        $student = Auth::user()->student;
                    @endphp

                    @if ($student && is_null($student->payment_proof) && is_null($student->payment_status))
                    <div class="mt-6">
                        <h2 class="text-lg font-semibold text-gray-900">Metode Pembayaran (E-Wallet / Bank)</h2>
                        <p class="text-sm text-gray-600 mt-1">Silakan transfer ke salah satu metode berikut lalu unggah bukti pembayaran.</p>
                        <div class="grid gap-4 md:grid-cols-3 mt-4">
                            <div class="border rounded-lg p-4 shadow-sm bg-gradient-to-br from-indigo-50 to-white">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">BCA</div>
                                    <div>
                                        <p class="font-semibold text-gray-900">Bank BCA</p>
                                        <p class="text-xs text-gray-600">Transfer</p>
                                    </div>
                                </div>
                                <div class="mt-3 text-sm text-gray-800 space-y-1">
                                    <p>No. Rekening: <span class="font-semibold">1234567890</span></p>
                                    <p>a.n. <span class="font-semibold">LKP Fitri</span></p>
                                </div>
                            </div>
                            <div class="border rounded-lg p-4 shadow-sm bg-gradient-to-br from-purple-50 to-white">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-full bg-purple-600 text-white flex items-center justify-center font-bold">OVO</div>
                                    <div>
                                        <p class="font-semibold text-gray-900">OVO</p>
                                        <p class="text-xs text-gray-600">E-Wallet</p>
                                    </div>
                                </div>
                                <div class="mt-3 text-sm text-gray-800 space-y-1">
                                    <p>No. OVO: <span class="font-semibold">0812-3456-7890</span></p>
                                    <p>a.n. <span class="font-semibold">LKP Fitri</span></p>
                                </div>
                            </div>
                            <div class="border rounded-lg p-4 shadow-sm bg-gradient-to-br from-orange-50 to-white">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-full bg-orange-500 text-white flex items-center justify-center font-bold">SP</div>
                                    <div>
                                        <p class="font-semibold text-gray-900">ShopeePay</p>
                                        <p class="text-xs text-gray-600">E-Wallet</p>
                                    </div>
                                </div>
                                <div class="mt-3 text-sm text-gray-800 space-y-1">
                                    <p>No. ShopeePay: <span class="font-semibold">0812-3456-7890</span></p>
                                    <p>a.n. <span class="font-semibold">LKP Fitri</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mt-4 rounded">
                            <p class="font-semibold">Anda belum memasukkan bukti pembayaran.</p>
                            <button onclick="document.getElementById('modal-tambah-bukti').classList.remove('hidden')" class="inline-block mt-2 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                Upload Bukti Pembayaran
                            </button>
                        </div>
                    @elseif ($student && !is_null($student->payment_proof) && $student->payment_status == 'Pending')
                    <div class="mt-6">
                        <h2 class="text-lg font-semibold text-gray-900">Metode Pembayaran (E-Wallet / Bank)</h2>
                        <p class="text-sm text-gray-600 mt-1">Silakan transfer ke salah satu metode berikut lalu unggah bukti pembayaran.</p>
                        <div class="grid gap-4 md:grid-cols-3 mt-4">
                            <div class="border rounded-lg p-4 shadow-sm bg-gradient-to-br from-indigo-50 to-white">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">BCA</div>
                                    <div>
                                        <p class="font-semibold text-gray-900">Bank BCA</p>
                                        <p class="text-xs text-gray-600">Transfer</p>
                                    </div>
                                </div>
                                <div class="mt-3 text-sm text-gray-800 space-y-1">
                                    <p>No. Rekening: <span class="font-semibold">1234567890</span></p>
                                    <p>a.n. <span class="font-semibold">LKP Fitri</span></p>
                                </div>
                            </div>
                            <div class="border rounded-lg p-4 shadow-sm bg-gradient-to-br from-purple-50 to-white">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-full bg-purple-600 text-white flex items-center justify-center font-bold">OVO</div>
                                    <div>
                                        <p class="font-semibold text-gray-900">OVO</p>
                                        <p class="text-xs text-gray-600">E-Wallet</p>
                                    </div>
                                </div>
                                <div class="mt-3 text-sm text-gray-800 space-y-1">
                                    <p>No. OVO: <span class="font-semibold">0812-3456-7890</span></p>
                                    <p>a.n. <span class="font-semibold">LKP Fitri</span></p>
                                </div>
                            </div>
                            <div class="border rounded-lg p-4 shadow-sm bg-gradient-to-br from-orange-50 to-white">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-full bg-orange-500 text-white flex items-center justify-center font-bold">SP</div>
                                    <div>
                                        <p class="font-semibold text-gray-900">ShopeePay</p>
                                        <p class="text-xs text-gray-600">E-Wallet</p>
                                    </div>
                                </div>
                                <div class="mt-3 text-sm text-gray-800 space-y-1">
                                    <p>No. ShopeePay: <span class="font-semibold">0812-3456-7890</span></p>
                                    <p>a.n. <span class="font-semibold">LKP Fitri</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mt-4 rounded">
                            <p class="font-semibold">Bukti Pembayaran Anda Belum di verifikasi admin mohon tunggu.</p>
                            <!-- Tombol Edit -->
                            <button type="button" class="inline-flex items-center px-4 py-2.5 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600"
                            onclick='openEditModal(@json($student))'>
                            Edit Bukti Pembayaran
                        </div>
                    @elseif ($student && !is_null($student->payment_proof) && $student->payment_status == 'Rejected')
                    <div class="mt-6">
                        <h2 class="text-lg font-semibold text-gray-900">Metode Pembayaran (E-Wallet / Bank)</h2>
                        <p class="text-sm text-gray-600 mt-1">Silakan transfer ke salah satu metode berikut lalu unggah bukti pembayaran.</p>
                        <div class="grid gap-4 md:grid-cols-3 mt-4">
                            <div class="border rounded-lg p-4 shadow-sm bg-gradient-to-br from-indigo-50 to-white">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">BCA</div>
                                    <div>
                                        <p class="font-semibold text-gray-900">Bank BCA</p>
                                        <p class="text-xs text-gray-600">Transfer</p>
                                    </div>
                                </div>
                                <div class="mt-3 text-sm text-gray-800 space-y-1">
                                    <p>No. Rekening: <span class="font-semibold">1234567890</span></p>
                                    <p>a.n. <span class="font-semibold">LKP Fitri</span></p>
                                </div>
                            </div>
                            <div class="border rounded-lg p-4 shadow-sm bg-gradient-to-br from-purple-50 to-white">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-full bg-purple-600 text-white flex items-center justify-center font-bold">OVO</div>
                                    <div>
                                        <p class="font-semibold text-gray-900">OVO</p>
                                        <p class="text-xs text-gray-600">E-Wallet</p>
                                    </div>
                                </div>
                                <div class="mt-3 text-sm text-gray-800 space-y-1">
                                    <p>No. OVO: <span class="font-semibold">0812-3456-7890</span></p>
                                    <p>a.n. <span class="font-semibold">LKP Fitri</span></p>
                                </div>
                            </div>
                            <div class="border rounded-lg p-4 shadow-sm bg-gradient-to-br from-orange-50 to-white">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-full bg-orange-500 text-white flex items-center justify-center font-bold">SP</div>
                                    <div>
                                        <p class="font-semibold text-gray-900">ShopeePay</p>
                                        <p class="text-xs text-gray-600">E-Wallet</p>
                                    </div>
                                </div>
                                <div class="mt-3 text-sm text-gray-800 space-y-1">
                                    <p>No. ShopeePay: <span class="font-semibold">0812-3456-7890</span></p>
                                    <p>a.n. <span class="font-semibold">LKP Fitri</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mt-4 rounded">
                            <p class="font-semibold">Bukti Pembayaran Anda ditolak coba untuk upload ulang bukti pembayaran.</p>
                            <!-- Tombol Edit -->
                            <button type="button" class="inline-flex items-center px-4 py-2.5 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600"
                            onclick='openEditModal(@json($student))'>
                            Edit Bukti Pembayaran
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

<!-- Modal Tambah -->
<div id="modal-tambah-bukti" class="fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-50 hidden">
    <div class="min-h-screen flex items-center justify-center py-6 px-4">
        <div class="bg-white w-full max-w-md mx-auto rounded-lg shadow-lg p-6 relative">
            <!-- Close button -->
            <button onclick="document.getElementById('modal-tambah-bukti').classList.add('hidden')" class="absolute top-4 right-4 text-xl font-bold text-gray-600 hover:text-gray-800">&times;</button>

            <h2 class="text-lg font-semibold mb-4">Upload Bukti Pembayaran</h2>

                <form action="{{ route('payments.uploadPayment') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <!-- Foto -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Foto (optional)</label>
                        <div class="border-2 border-dashed rounded-lg p-4 text-center">
                            <input type="file" name="payment_proof" accept=".jpg,.jpeg,.png" class="hidden" id="photoInput" onchange="previewPhoto(event)">
                            <label for="photoInput" class="cursor-pointer inline-block px-4 py-2 bg-gray-100 rounded-md text-sm font-medium text-gray-700">
                                Upload file
                            </label>
                            <p class="text-xs text-gray-500 mt-2">Hanya mendukung format file: .jpg, .jpeg, .png</p>
                            <div id="photoPreviewContainer" class="mt-4 hidden">
                                <img id="photoPreview" class="mx-auto w-36 h-36 object-cover border" alt="Preview Foto">
                            </div>
                        </div>
                        @error('photo')
                            <div class="text-red-500 text-xs mt-2">{{ $message }}</div>
                        @enderror
                    </div>


                    <!-- Action -->
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="resetForm(); document.getElementById('modal-tambah-bukti').classList.add('hidden')" class="px-4 py-2 rounded-md border text-sm">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-black text-white rounded-md text-sm hover:bg-gray-800">Simpan</button>
                    </div>
                </form>

        </div>
    </div>
</div>
<!-- Modal Edit -->
<div id="modal-edit-bukti" class="fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-50 hidden">
    <div class="min-h-screen flex items-center justify-center py-6 px-4">
        <div class="bg-white w-full max-w-md mx-auto rounded-lg shadow-lg p-6 relative">
            <!-- Close button -->
            <button onclick="document.getElementById('modal-edit-bukti').classList.add('hidden')" class="absolute top-4 right-4 text-xl font-bold text-gray-600 hover:text-gray-800">&times;</button>

            <h2 class="text-lg font-semibold mb-4">Edit Bukti Pembayaran</h2>

                <form action="{{ route('payments.editPayment') }}" method="POST" enctype="multipart/form-data">
                @csrf
                {{-- @method('PATCH') --}}

                    <!-- Foto -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Foto (optional)</label>
                        <div class="border-2 border-dashed rounded-lg p-4 text-center">
                            <input type="file" name="payment_proof" accept=".jpg,.jpeg,.png" class="hidden" id="editPhotoInput" onchange="previewPhoto(event)">
                            <label for="editPhotoInput" class="cursor-pointer inline-block px-4 py-2 bg-gray-100 rounded-md text-sm font-medium text-gray-700">
                                Upload file
                            </label>
                            <p class="text-xs text-gray-500 mt-2">Hanya mendukung format file: .jpg, .jpeg, .png</p>
                            <div id="photoPreviewContainer" class="mt-4 hidden">
                                <img id="photoPreview" class="mx-auto w-36 h-36 object-cover border" alt="Preview Foto">
                            </div>
                            <div id="previewEditPhotoContainer" class="mt-4">
                                <img id="previewEditPhoto" class="mx-auto w-36 h-36 object-cover border" alt="Foto Sebelumnya" style="display: none;">
                            </div>
                        </div>
                        @error('photo')
                            <div class="text-red-500 text-xs mt-2">{{ $message }}</div>
                        @enderror
                    </div>


                    <!-- Action -->
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="resetForm(); document.getElementById('modal-edit-bukti').classList.add('hidden')" class="px-4 py-2 rounded-md border text-sm">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-black text-white rounded-md text-sm hover:bg-gray-800">Simpan</button>
                    </div>
                </form>

        </div>
    </div>
</div>


@vite(['resources/js/app.js'])
<script>

function previewPhoto(event) {
    const input = event.target;
    const preview = document.getElementById('photoPreview');
    const container = document.getElementById('photoPreviewContainer');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            container.classList.remove('hidden');
        }

        reader.readAsDataURL(input.files[0]);
    } else {
        container.classList.add('hidden');
        preview.src = '';
    }
}

    function openEditModal(user) {
    document.getElementById('modal-edit-bukti').classList.remove('hidden');
    document.getElementById('editPhotoInput').value = "";
    document.getElementById('previewEditPhoto').src = user.payment_proof ?? '#';
    document.getElementById('previewEditPhoto').style.display = user.payment_proof ? 'block' : 'none';

    const preview = document.getElementById('previewEditPhoto');
    preview.src = user.payment_proof ? `/storage/${user.payment_proof}` : '#';
    preview.style.display = user.payment_proof ? 'block' : 'none';
    }

    document.getElementById('editPhotoInput').addEventListener('change', function (event) {
    const input = event.target;
    const preview = document.getElementById('previewEditPhoto');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.src = '#';
        preview.style.display = 'none';
    }
});

document.addEventListener('DOMContentLoaded', function () {
    @if($errors->any())
        document.getElementById('modal-tambah-bukti').classList.remove('hidden');
    @endif
});

function resetForm() {
    const form = document.querySelector('#modal-tambah-bukti form');
    form.reset();
}

</script>

@if (session('success') || session('error'))
    <div id="flash-message"
        data-type="{{ session('success') ? 'success' : 'error' }}"
        data-message="{{ session('success') ?? session('error') }}">
    </div>
@endif




@endsection
