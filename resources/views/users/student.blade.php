@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-xl font-bold">Kelola Siswa</h1>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-x-auto">
        <table id="studentsTable" class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Referral Code</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nomor HP</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Alamat</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">JK</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status Pembayaran</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($students as $student)
                @php
                    $status = strtolower($student->student->payment_status);
                    $badge = match($status) {
                        'pending' => ['label' => 'Pending', 'bg' => 'bg-orange-100', 'text' => 'text-orange-700'],
                        'rejected'  => ['label' => 'Rejected', 'bg' => 'bg-red-100', 'text' => 'text-red-700'],
                        'accepted'  => ['label' => 'Accepted', 'bg' => 'bg-green-100', 'text' => 'text-green-700'],
                        default   => ['label' => 'Not Upload', 'bg' => 'bg-red-100', 'text' => 'text-red-700'],
                    };
                @endphp
                    <tr>
                        <td class="whitespace-nowrap text-gray-700">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $student->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $student->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $student->student->referral_code }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $student->student->phone_number }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $student->student->address }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700"> {{ $student->student->gender == 'L' ? 'Laki-laki' : ($student->gender == 'P' ? 'Perempuan' : '-') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                            <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $badge['bg'] }} {{ $badge['text'] }} inline-block mt-1">
                                {{ $badge['label'] }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    

@vite(['resources/js/app.js'])
<script>


</script>

@if (session('success') || session('error'))
    <div id="flash-message"
        data-type="{{ session('success') ? 'success' : 'error' }}"
        data-message="{{ session('success') ?? session('error') }}">
    </div>
@endif



@endsection
