<?php

namespace App\Http\Controllers;

use App\Models\ProofOfData;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProofOfDataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function proofOfData(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'proof_name' => 'required|string|max:255',
            ]);
            $name = $request->input('proof_name');
            ProofOfData::create([
                'proof_name' => $name,
                'slug' => Str::slug($name) . '-' . uniqid(),
            ]);
            return redirect()->back()->with('success', 'Proof added');
        }

        $proofs = ProofOfData::orderByDesc('id')->get();
        return view('admin.rejectReasonAndProof.proofOfData', compact('proofs'));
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
    public function show(ProofOfData $proofOfData)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProofOfData $proofOfData)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProofOfData $proofOfData)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProofOfData $proofOfData)
    {
        //
    }
}
