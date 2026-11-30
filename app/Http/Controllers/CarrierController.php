<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use Illuminate\Http\Request;

class CarrierController extends Controller
{
    public function index()
    {
        $carriers = Carrier::latest()->paginate(10);

        return view('carriers.index', compact('carriers'));
    }
}
