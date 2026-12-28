<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StripeController extends Controller
{
    public function dashboard()
    {
        return view('admin.stripe.dashboard');
    }
}
