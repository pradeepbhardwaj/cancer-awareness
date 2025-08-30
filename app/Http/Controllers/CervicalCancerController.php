<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CervicalCancerController extends Controller
{
    /**
     * Overview About the Lung Cancer
     */
    public function overview(Request $request)
    {
        return view('cancer.cervical.overview');
    }

    /**
     * Screening for the Lung Cancer
     */
    public function screening(Request $request)
    {
        return view('cancer.cervical.screening');
    }

    /**
     * Prvention Tips for the Lung Cancer
     */
    public function prevention(Request $request)
    {
        return view('cancer.cervical.prevention');
    }

    /**
     * Treatment Tips for the Lung Cancer
     */
    public function treatment(Request $request)
    {
        return view('cancer.cervical.treatment');
    }

    /**
     * Guidelines for the Lung Cancer
     */
    public function guidelines(Request $request)
    {
        return view('cancer.cervical.guidelines');
    }

    /**
     * Guidelines for the Lung Cancer
     */
    public function centers(Request $request)
    {
        return view('cancer.cervical.centers');
    }
}
