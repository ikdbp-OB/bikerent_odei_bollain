<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bike;
class BikeController extends Controller
{
    public function index()
    {
        $bikes = Bike::all();   
        return view("bikes.index", compact("bikes"));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        $bike = Bike::findOrFail($id);
        return view("bikes.show", compact("bike"));
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}