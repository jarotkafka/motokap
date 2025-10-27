<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;

class CarsController extends Controller
{
    public function index()
    {
        $cars = Vehicle::where('type', 'car')->get();
        return view('cars', compact('cars'));
    }
}
