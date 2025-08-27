<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LungCancerController extends Controller
{
    /**
     * Overview About the Breast Cancer
     */
    public function overview(Request $request)
    {
        return view('cancer.lung.overview');
    }

    /**
     * Prvention Tips for the Breast Cancer
     */
    public function prevention(Request $request)
    {
        return view('cancer.lung.prevention');
    }
}
