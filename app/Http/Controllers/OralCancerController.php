<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OralCancerController extends Controller
{
    /**
     * Overview About the Lung Cancer
     */
    public function overview(Request $request)
    {
        return view('cancer.oral.overview');
    }

    /**
     * Screening for the Lung Cancer
     */
    public function screening(Request $request)
    {
        return view('cancer.oral.screening');
    }

    /**
     * Prvention Tips for the Lung Cancer
     */
    public function prevention(Request $request)
    {
        return view('cancer.oral.prevention');
    }

    /**
     * Treatment Tips for the Lung Cancer
     */
    public function treatment(Request $request)
    {
        return view('cancer.oral.treatment');
    }

    /**
     * Guidelines for the Lung Cancer
     */
    public function guidelines(Request $request)
    {
        return view('cancer.oral.guidelines');
    }

    /**
     * Guidelines for the Lung Cancer
     */
    public function centers(Request $request)
    {
        return view('cancer.oral.centers');
    }
}
