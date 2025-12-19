<?php

namespace App\Http\Controllers;

use App\Models\Donut;
use Illuminate\Http\Request;

class DonutController extends Controller
{
    public function index()
    {
        try {
            $donuts = Donut::where('stock', '>', 0)->get();
            return view('donuts.index', compact('donuts'));
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }

    public function show($id)
    {
        $donut = Donut::findOrFail($id);
        return view('donuts.show', compact('donut'));
    }
}