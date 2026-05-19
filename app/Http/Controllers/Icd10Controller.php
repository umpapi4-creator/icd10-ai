<?php

namespace App\Http\Controllers;

use App\Models\Icd10Code;
use Illuminate\Http\Request;

class Icd10Controller extends Controller
{
    public function index()
    {
        return view('icd10');
    }

    public function search(Request $request)
    {
        $q = $request->q;

        $results = Icd10Code::where('title', 'LIKE', "%$q%")
            ->orWhere('description', 'LIKE', "%$q%")
            ->orWhere('keywords', 'LIKE', "%$q%")
            ->orWhere('code', 'LIKE', "%$q%")
            ->get();

        return view('icd10', compact('results'));
    }
}
