<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StripeController extends Controller
{
    public function dashboard()
    {
        // Check if user has permission to access Stripe dashboard
        $hasPermission = auth()->user()->hasPermission('admin.stripe.dashboard');
        
        if (!$hasPermission) {
            abort(403, 'Unauthorized access to Stripe dashboard.');
        }
        
        return view('admin.stripe.dashboard');
    }
}
