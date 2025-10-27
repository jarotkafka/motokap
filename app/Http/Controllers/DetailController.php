<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;

class DetailController extends Controller
{
    public function show($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        return view('detail', compact('vehicle'));
    }
}
