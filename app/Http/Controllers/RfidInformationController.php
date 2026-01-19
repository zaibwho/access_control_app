<?php

namespace App\Http\Controllers;

use App\Models\RfidInformation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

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
            'rfid_tag' => 'required|string|unique:rfid_information,rfid_tag',
            'tag_info' => 'required|string',
            'amount'   => 'numeric|min:0',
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

public function deductAmount(Request $request)
{
    $validated = $request->validate([
            // Table name is singular in migrations: 'rfid_information'
        'rfid_tag' => 'required|string|exists:rfid_information,rfid_tag',
        'payment'  => 'required|numeric|min:0.01',
    ]);

    $rfidInformation = RfidInformation::where('rfid_tag', $validated['rfid_tag'])->first();

    if (!$rfidInformation) {
        return response()->json(['error' => 'RFID information not found'], 404);
    }

    if ($rfidInformation->amount < $validated['payment']) {
        return response()->json(['error' => 'Insufficient balance'], 400);
    }

    $rfidInformation->amount = $rfidInformation->amount - $validated['payment'];
    $rfidInformation->save();

    return response()->json([
        'rfid_tag' => $rfidInformation->rfid_tag,
        'remaining_amount' => $rfidInformation->amount,
    ]);


    // return response()->json([
    //     'rfid_tag' => $rfidInformation->rfid_tag,
    // ]);
}

    /**
     * Show the login form for web users.
     */
    public function showLoginForm()
    {
        return view('login');
    }

    /**
     * Handle login POST.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = $credentials['username'];

        // Try by email first, then by name
        if (Auth::attempt(['email' => $username, 'password' => $credentials['password']]) ||
            Auth::attempt(['name' => $username, 'password' => $credentials['password']])) {
            $request->session()->regenerate();

            return redirect()->intended(route('load.form'));
        }

        return back()->withErrors(['username' => 'The provided credentials do not match our records.'])->onlyInput('username');
    }

    /**
     * Logout the user.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(route('login.form'));
    }

    /**
     * Show the load balance form (protected).
     */
    public function showLoadForm()
    {
        return view('load');
    }

    /**
     * Process the load: add balance to an RFID tag.
     */
    public function processLoad(Request $request)
    {
        $validated = $request->validate([
            'rfid_tag' => 'required|string',
            'load' => 'required|numeric|min:0.01',
        ]);

        $rfid = RfidInformation::where('rfid_tag', $validated['rfid_tag'])->first();

        if (! $rfid) {
            return back()->withErrors(['rfid_tag' => 'RFID tag not found'])->withInput();
        }

        $rfid->amount = $rfid->amount + $validated['load'];
        $rfid->save();

        return back()->with('status', 'Load successful')->with('total', $rfid->amount)->withInput(['rfid_tag' => $rfid->rfid_tag]);
    }



}