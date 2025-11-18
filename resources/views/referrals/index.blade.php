@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-xl font-bold">Riwayat Referral Code</h1>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-x-auto">
        <table id="referralsTable" class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama Pengajak</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama Yang Diajak</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status Reward</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($referralDetails as $detail)
                @php
                    $status = strtolower($detail->reward_status);
                    $badge = match($status) {
                        'pending' => ['label' => 'Pending', 'bg' => 'bg-orange-100', 'text' => 'text-orange-700'],
                        'rejected'  => ['label' => 'Rejected', 'bg' => 'bg-red-100', 'text' => 'text-red-700'],
                        'accepted'  => ['label' => 'Accepted', 'bg' => 'bg-green-100', 'text' => 'text-green-700'],
                        default   => ['label' => 'NULL', 'bg' => 'bg-red-100', 'text' => 'text-red-700'],
                    };
                @endphp
                    <tr>
                        <td class="whitespace-nowrap text-gray-700">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $detail->referrer->name ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $detail->referred->name ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                            <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $badge['bg'] }} {{ $badge['text'] }} inline-block mt-1">
                                {{ $badge['label'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <!-- Tombol Edit -->
                                <button
                                    type="button"
                                    class="text-blue-600 hover:text-blue-900 border border-blue-600 rounded-md px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-200"
                                    onclick='openEditModal(@json($detail))'>
                                    Edit
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

<!-- Modal Edit -->
<div id="modal-edit-referral" class="fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-50 hidden">
    <div class="min-h-screen flex items-center justify-center py-6 px-4">
        <div class="bg-white w-full max-w-md mx-auto rounded-lg shadow-lg p-6 relative">
            <button onclick="document.getElementById('modal-edit-referral').classList.add('hidden')"
                class="absolute top-4 right-4 text-xl font-bold text-gray-600 hover:text-gray-800">&times;</button>

            <h2 class="text-lg font-semibold mb-4">Approval Reward Referral</h2>

            <form id="editReferralForm" method="POST" action="{{ route('referrals.update', ['referral' => '__ID__']) }}">
                @csrf
                @method('PATCH')

                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status *</label>
                    <select name="status" id="editStatus" required
                        class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1 text-sm">
                        <option value="" disabled selected>Pilih Status</option>
                        <option value="Accepted">Diterima</option>
                        <option value="Rejected">Ditolak</option>
                    </select>
                </div>

                <!-- Password -->
                <div class="mt-3">
                    <label class="block text-sm font-medium text-gray-700">Password *</label>
                    <input type="password" name="password" required
                        class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1 text-sm">
                </div>

                <div class="flex justify-end gap-2 pt-4">
                    <button type="button"
                        onclick="document.getElementById('modal-edit-referral').classList.add('hidden')"
                        class="px-4 py-2 rounded-md border text-sm">Batal</button>
                    <button type="submit"
                        class="px-4 py-2 bg-black text-white rounded-md text-sm hover:bg-gray-800">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>


@vite(['resources/js/app.js'])
<script>
    function openEditModal(referral) {
        const modal = document.getElementById('modal-edit-referral');
        modal.classList.remove('hidden');

        const form = document.getElementById('editReferralForm');
        form.action = form.action.replace('__ID__', referral.id);
        statusSelect.value = '';
    }

</script>

@if (session('success') || session('error'))
    <div id="flash-message"
        data-type="{{ session('success') ? 'success' : 'error' }}"
        data-message="{{ session('success') ?? session('error') }}">
    </div>
@endif

@if(session('editReferral'))
    <script>
        window.onload = function() {
            openEditModal(@json(session('editAdmin')));
        }
    </script>
@endif



@endsection
