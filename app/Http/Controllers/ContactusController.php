<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactusController extends Controller
{
    /**
     * Contact US Page
     */
    public function index(Request $request)
    {
        return view('contact-us');
    }
}
