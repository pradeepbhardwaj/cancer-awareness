<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuidelinesController extends Controller
{
    /**
     * Prevention Guidelines
     */
    public function preventionGuidelines(Request $request)
    {
        return view('prevention-guidelines');
    }

    /**
     * Treatment Guidelines
     */
    public function treatmentGuidelines(Request $request)
    {
        return view('treatment-guidelines');
    }
}
