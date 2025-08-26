<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Lot;

class AdminController extends Controller
{
    public function index()
    {
        $totalLotes = Lot::count();
        $ultimoLote = Lot::latest()->first();

        return view('admin.dashboard', compact('totalLotes', 'ultimoLote'));
    }
}
