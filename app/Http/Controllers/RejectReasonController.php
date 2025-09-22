<?php

namespace App\Http\Controllers;

use App\Models\RejectReason;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RejectReasonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function rejectReasons(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'reason' => 'required|string|max:255',
            ]);
            $reason = $request->input('reason');
            RejectReason::create([
                'reason' => $reason,
                'slug' => Str::slug($reason) . '-' . uniqid(),
            ]);
            return redirect()->back()->with('success', 'Reason added');
        }

        $reasons = RejectReason::orderByDesc('id')->get();
        return view('admin.rejectReasonAndProof.rejectReason', compact('reasons'));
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
    public function show(RejectReason $rejectReason)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RejectReason $rejectReason)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RejectReason $rejectReason)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RejectReason $rejectReason)
    {
        //
    }
}
