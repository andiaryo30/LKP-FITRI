<?php

namespace App\Http\Controllers;

use App\Models\ReferralDetails;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::pluck('name');
        $students = User::role('student')->with('student')->get();

        return view('users.student', compact('roles','students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'phone_number' => 'required|string|max:20|phone:ID',
            'password' => 'required|confirmed|min:6',
            'gender' => 'nullable|string',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'referral_code' => 'nullable|string|exists:students,referral_code', // pastikan referral code valid
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        $user->assignRole('student');

        $student = Student::create([
            'user_id' => $user->id,
            'referral_code' => strtoupper(substr($user->name, 0, 3)) . rand(100, 999), // generate kode unik
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
        ]);

        // Jika user memasukkan kode referral
        if ($request->filled('referral_code')) {
            $referrer = Student::where('referral_code', $request->referral_code)->first();

            if ($referrer) {
                ReferralDetails::create([
                    'referrer_id' => $referrer->user_id,
                    'referred_id' => $user->id,
                    'reward_status' => 'Pending',
                ]);
            }
        }
        return redirect()->route('login')->with('status', 'Registrasi berhasil! Silakan login untuk upload bukti pembayaran.');
    }

    public function uploadPayment(Request $request)
    {

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'payment_proof.required' => 'Bukti pembayaran wajib diunggah.',
            'payment_proof.image' => 'File harus berupa gambar.',
            'payment_proof.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
            'payment_proof.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        // Ambil data student berdasarkan user yang login
        $student = Auth::user()->student;

        if (!$student) {
            return redirect()->back()->with('error', 'Data student tidak ditemukan.');
        }

        $randomName = 'bukti_pembayaran_' . uniqid() . '.' . $request->file('payment_proof')->getClientOriginalExtension();
        $photoPath = $request->file('payment_proof')->storeAs('buktiPembayaran', $randomName, 'public');

        // Update data student
        $student->update([
            'payment_proof' => $photoPath,
            'payment_status' => 'Pending'
        ]);

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diunggah, silakan menunggu konfirmasi admin.');
    }

    public function editPayment(Request $request)
    {

        $request->validate([
            'payment_proof' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'payment_proof.image' => 'File harus berupa gambar.',
            'payment_proof.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
            'payment_proof.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        // Ambil data student berdasarkan user yang login
        $student = Auth::user()->student;

        if (!$student) {
            return redirect()->back()->with('error', 'Data student tidak ditemukan.');
        }

        if ($request->hasFile('payment_proof')) {
            if ($student->payment_proof && Storage::disk('public')->exists($student->payment_proof)) {
                Storage::disk('public')->delete($student->payment_proof);
            }
            $randomName = 'bukti_pembayaran_' . uniqid() . '.' . $request->file('payment_proof')->getClientOriginalExtension();
            $photoPath = $request->file('payment_proof')->storeAs('buktiPembayaran', $randomName, 'public');
            // Update data student
            $student->update([
                'payment_proof' => $photoPath,
                'payment_status' => 'Pending'
            ]);
        }


        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diedit, silakan menunggu konfirmasi admin.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        //
    }
}
