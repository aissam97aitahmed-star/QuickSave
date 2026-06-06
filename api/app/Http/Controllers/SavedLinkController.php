<?php

namespace App\Http\Controllers;

use App\Models\SavedLink;
use Illuminate\Http\Request;

class SavedLinkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'url' => 'required|string',
            'note' => 'nullable|string',
        ]);

        $link = $request->user()->savedLinks()->create($data);

        return response()->json([
            'message' => 'Link saved successfully',
            'link' => $link,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(SavedLink $savedLink)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SavedLink $savedLink)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SavedLink $savedLink)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SavedLink $savedLink)
    {
        //
    }
}
