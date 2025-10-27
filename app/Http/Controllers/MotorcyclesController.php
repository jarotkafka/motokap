<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;

class MotorcyclesController extends Controller
{
    public function index()
    {
        $motorcycles = Vehicle::where('type', 'motorcycle')->get();
        return view('motorcycles', compact('motorcycles'));
    }
}
