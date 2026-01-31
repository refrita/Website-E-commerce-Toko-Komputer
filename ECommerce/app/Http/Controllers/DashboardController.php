<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()->role != 'admin') {
            return redirect()->route('transaksi.index');
        }

        $data = array('title' => 'Dashboard');
        return view('dashboard.index', $data);
    }
}
