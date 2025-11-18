<?php

namespace App\Http\Controllers;

use App\Models\ReferralDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ReferralDetailsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $referralDetails = ReferralDetails::with(['referrer', 'referred'])->get();

        return view('referrals.index', compact('referralDetails'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ReferralDetails $referral_details)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ReferralDetails $referral_details)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
        public function update(Request $request, ReferralDetails $referral)
    {
        $validated = $request->validate([
            'status' => 'required|in:Accepted,Rejected',
            'password' => 'required',
        ]);

        // Validasi password staff
        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()->with('error', 'Password salah.')->withInput();
        }

        $referral->update([
            'reward_status' => $request->status,
        ]);

        return redirect()->route('referrals.index')->with('success', 'Reward Status berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReferralDetails $referralDetails)
    {
        //
    }
}
