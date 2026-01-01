<?php

namespace App\Http\Controllers;

use App\Models\RfidInformation;
use Illuminate\Http\Request;

class RfidInformationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return RfidInformation::all();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Not needed for API
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rfid_tag' => 'required|integer|unique:rfid_information,rfid_tag',
            'tag_info' => 'required|string',
            'amount' => 'numeric|min:0',
        ]);

        return RfidInformation::create($validated);
    }

    /**
     * Display the specified resource.
     */
    public function show(RfidInformation $rfidInformation)
    {
        return $rfidInformation;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($rfid_tag)
    {
        // Not needed for API
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RfidInformation $rfidInformation)
    {
        $validated = $request->validate([
            'tag_info' => 'sometimes|string',
            'amount' => 'sometimes|numeric|min:0',
        ]);

        $rfidInformation->update($validated);

        return $rfidInformation;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RfidInformation $rfidInformation)
    {
        $rfidInformation->delete();

        return response()->noContent();
    }

public function getTagByInfo($tag_info)
    {
        $rfidInformation = RfidInformation::where('tag_info', $tag_info)->first();

    if (!$rfidInformation) {
        return response()->json(['error' => 'RFID information not found'], 404);
    }

    return response()->json(['rfid_tag' => $rfidInformation->rfid_tag]);
}

}