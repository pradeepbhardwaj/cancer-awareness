<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LungCancerController extends Controller
{
    /**
     * Overview About the Lung Cancer
     */
    public function overview(Request $request)
    {
        return view('cancer.lung.overview');
    }

    /**
     * Screening for the Lung Cancer
     */
    public function screening(Request $request)
    {
        return view('cancer.lung.screening');
    }

    /**
     * Prvention Tips for the Lung Cancer
     */
    public function prevention(Request $request)
    {
        return view('cancer.lung.prevention');
    }

    /**
     * Treatment Tips for the Lung Cancer
     */
    public function treatment(Request $request)
    {
        return view('cancer.lung.treatment');
    }

    /**
     * Guidelines for the Lung Cancer
     */
    public function guidelines(Request $request)
    {
        return view('cancer.lung.guidelines');
    }

    /**
     * Guidelines for the Lung Cancer
     */
    public function centers(Request $request)
    {
        return view('cancer.lung.centers');
    }
}
