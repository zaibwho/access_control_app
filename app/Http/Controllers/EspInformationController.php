<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EspInformation;

class EspInformationController extends Controller
{
    public function index()
    {
        $espInformation = EspInformation::all();
        return response()->json($espInformation);
    }
}
