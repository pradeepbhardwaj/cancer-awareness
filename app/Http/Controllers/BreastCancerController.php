<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;

class BreastCancerController extends Controller
{
    /**
     * Overview About the Breast Cancer
     */
    public function overview(Request $request)
    {
        return view('cancer.breast.overview');
    }

    /**
     * Screening for the Breast Cancer
     */
    public function screening(Request $request)
    {
        return view('cancer.breast.screening');
    }

    /**
     * Prvention Tips for the Breast Cancer
     */
    public function prevention(Request $request)
    {
        return view('cancer.breast.prevention');
    }

    /**
     * Treatment Tips for the Breast Cancer
     */
    public function treatment(Request $request)
    {
        return view('cancer.breast.treatment');
    }

    /**
     * Guidelines for the Breast Cancer
     */
    public function guidelines(Request $request)
    {
        return view('cancer.breast.guidelines');
    }

    /**
     * Guidelines for the Breast Cancer
     */
    public function centers(Request $request)
    {
        return view('cancer.breast.centers');
    }
}
