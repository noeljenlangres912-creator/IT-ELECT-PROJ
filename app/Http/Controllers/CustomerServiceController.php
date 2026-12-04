<?php

namespace App\Http\Controllers;

class CustomerServiceController extends Controller
{
    public function index()
    {
        if (!session()->has('user_id') || session('user_type') !== 'patient') {
            return redirect()->route('custom.login.page');
        }

        return view('patients.customer-service');
    }
}