<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class GeoController extends Controller
{
    public function states()
    {
        $states = DB::table('states')->select('State_key as key','State_name as name')->orderBy('State_name')->get();
        return response()->json($states);
    }

    public function districts(Request $request)
    {
        $stateKey = $request->query('state_key');
        $query = DB::table('districts')->select('District_key as key','District_name as name','State_key as state_key');
        if ($stateKey) {
            $query->where('State_key', $stateKey);
        }
        $districts = $query->orderBy('District_name')->get();
        return response()->json($districts);
    }
}


