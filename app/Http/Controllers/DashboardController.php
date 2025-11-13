<?php

namespace App\Http\Controllers;

use App\Models\DataEntry;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $role  = auth()->user()->role;          // 'kaling' | 'pkk'
        $filled = DataEntry::getFillableData(auth()->user());

        return view('dashboard', compact('role', 'filled'));
    }
}