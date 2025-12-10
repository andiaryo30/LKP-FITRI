<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Schedule;
use App\Models\ScheduleStudent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $schedules = Schedule::all();

        return view('schedules.index', compact('schedules'));
    }

    public function indexStudent()
    {
        $user = User::find(Auth::id());
        $student = $user->student; // Ambil data student dari user login

        if (!$student) {
            return redirect()->back()->with('error', 'Data student tidak ditemukan.');
        }

        $schedules = $student->schedules()->get(); // Ambil jadwal yang diikuti student

        return view('schedules.indexStudent', compact('schedules'));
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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'day_of_week' => 'required|string',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'required|string|max:255',
            'description' => 'required|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            $schedule = Schedule::create([
                'name' => $validated['name'],
                'schedule_code' => strtoupper(substr($validated['name'], 0, 3)) . rand(100, 999),
                'day_of_week' => $validated['day_of_week'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'room' => $validated['room'],
                'description' => $validated['description'],
            ]);
        DB::commit();
            return redirect()->route('schedules.index')->with('success', 'Pengguna admin berhasil ditambahkan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menyimpan data pengguna admin.'])->withInput();
        }
    }

    public function scheduleCode(Request $request)
    {
        $request->validate([
            'schedule_code' => 'required|string|max:50',
        ]);

        // Ambil user login
        $user = Auth::user();
        $student = $user->student;

        if (!$student) {
            return back()->with('error', 'Data student tidak ditemukan.');
        }

        // Cek apakah kode jadwal valid
        $schedule = Schedule::where('schedule_code', $request->schedule_code)->first();

        if (!$schedule) {
            return back()->with('error', 'Kode jadwal tidak ditemukan.');
        }

        // Cek apakah student sudah terdaftar di jadwal ini
        $isAlreadyJoined = ScheduleStudent::where('student_id', $student->id)
            ->where('schedule_id', $schedule->id)
            ->exists();

        if ($isAlreadyJoined) {
            return back()->with('error', 'Anda sudah terdaftar pada jadwal ini.');
        }

        // Jika belum, tambahkan ke tabel pivot
        ScheduleStudent::create([
            'student_id' => $student->id,
            'schedule_id' => $schedule->id,
            'joined_at' => now(),
            'status' => 'Aktif', // opsional
        ]);

        return back()->with('success', 'Berhasil bergabung ke jadwal: ' . $schedule->name);
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        $schedule->load([
            'students.user',
            'attendanceSessions'
        ]);

        $attendances = $schedule->attendanceSessions;

        return view('schedules.detail', compact('schedule', 'attendances'));
    }

    public function showStudent(Schedule $schedule)
    {
        $student = Auth::user()->student; // ambil student yang login
        $pivot = $schedule->students()
        ->where('student_id', $student->id)
        ->first()?->pivot;
        $attendanceSessions = $schedule->attendanceSessions()
            ->orderBy('date', 'asc')
            ->get()
            ->map(function ($session) use ($student) {
                // cari attendance milik student untuk session ini
                $attendance = $session->attendances()
                    ->where('student_id', $student->id)
                    ->first();

                $session->student_attendance = $attendance;
                return $session;
            });

        return view('schedules.detailStudent', compact('schedule', 'attendanceSessions', 'pivot'));
    }

    public function attendanceStore(Request $request)
    {
        $request->validate([
            'attendance_session_id' => 'required|exists:attendance_sessions,id',
        ]);

        $student = Auth::user()->student;
        $session = AttendanceSession::findOrFail($request->attendance_session_id);

        // Cek apakah sesi absensi masih terbuka
        if ($session->is_open == 'closed') {
            return redirect()->back()->with('error', 'Sesi absensi sudah ditutup.');
        }

        // Cek apakah sudah pernah absen
        $existingAttendance = Attendance::where('attendance_session_id', $session->id)
            ->where('student_id', $student->id)
            ->first();

        if ($existingAttendance) {
            return redirect()->back()->with('error', 'Anda sudah melakukan absensi untuk sesi ini.');
        }

        // Simpan absensi baru
        Attendance::create([
            'attendance_session_id' => $session->id,
            'student_id' => $student->id,
            'status' => 'hadir',
            'attendance_time' => now(),
        ]);

        return redirect()->back()->with('success', 'Absensi berhasil disimpan.');
    }



    public function open(Request $request, $scheduleId)
    {
        // Cek apakah sudah ada sesi absen yang masih open
        $existingOpenSession = AttendanceSession::where('schedule_id', $scheduleId)
            ->where('is_open', 'open')
            ->first();

        if ($existingOpenSession) {
            return back()->with('error', 'Masih ada sesi absensi yang belum ditutup.');
        }

        // Buat sesi absen baru
        AttendanceSession::create([
            'schedule_id' => $scheduleId,
            'date' => Carbon::now()->toDateString(),
            'opened_at' => Carbon::now()->toTimeString(),
            'is_open' => 'open',
        ]);

        return back()->with('success', 'Sesi absensi berhasil dibuka.');
    }

    public function close(Request $request, $schedule)
    {
        $sessionId = $request->input('attendance_session_id');

        $session = AttendanceSession::where('schedule_id', $schedule)
            ->where('id', $sessionId)
            ->firstOrFail();

        if ($session->is_open === 'closed') {
            return back()->with('error', 'Sesi absen ini sudah ditutup.');
        }

        $session->update(['is_open' => 'closed']);

        return back()->with('success', 'Sesi absensi berhasil ditutup.');
    }

    public function updateStudent(Request $request, $scheduleId)
    {
        $validated = $request->validate([
            'schedule_student_id' => 'required|exists:schedule_students,id',
            'status' => 'required|string|in:Aktif,Lulus,Tidak Aktif',
            'final_score' => 'nullable|numeric|min:0|max:100',
            'certificate' => 'nullable|mimes:pdf|max:2048', // tambahan
        ]);
    
        $scheduleStudent = ScheduleStudent::where('schedule_id', $scheduleId)
            ->where('id', $request->schedule_student_id)
            ->firstOrFail();
    
        // Jika status Lulus dan upload file sertifikat
        if ($request->status === 'Lulus' && $request->hasFile('certificate')) {
            $file = $request->file('certificate');
    
            // buat nama file unik
            $filename = 'certificate_' . $scheduleStudent->id . '_' . time() . '.pdf';
    
            // simpan ke storage/app/public/certificates
            $file->storeAs('certificates', $filename, 'public');
    
            // simpan path ke database
            $scheduleStudent->certificate_file = 'certificates/' . $filename;
        }
    
        // update status dan nilai
        $scheduleStudent->status = $request->status;
        $scheduleStudent->final_score = $request->final_score;
    
        $scheduleStudent->save();
    
        return back()->with('success', 'Data student berhasil diperbarui.');
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'day_of_week' => 'required|string|max:50',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'required|string|max:100',
            'description' => 'required|string|max:500',
        ]);
        try{
            DB::beginTransaction();
            $schedule->update($validated);
            DB::commit();
            return redirect()->back()->with('success', 'Jadwal berhasil diperbarui.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal Update Jadwal.')->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return redirect()->route('schedules.index')->with('success', 'Jadwal dan semua data terkait berhasil dihapus.');
    }
}
