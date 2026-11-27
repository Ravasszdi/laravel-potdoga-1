<?php

namespace App\Http\Controllers;

use App\Models\Trader;
use App\Http\Requests\StoreTraderRequest;
use App\Http\Requests\UpdateTraderRequest;

class TraderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Trader::all();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Trader::getModel();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTraderRequest $request)
    {
        Trader::create([
            "name"=>$request->name,
            "description"=>$request->description,
            "country"=>$request->country,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return Trader::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Trader $trader)
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTraderRequest $request, Trader $trader)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Trader::destroy($id);
    }
}
