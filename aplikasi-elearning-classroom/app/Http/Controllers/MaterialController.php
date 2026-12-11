<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaterialController extends Controller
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
    public function store(Request $request, Classroom $classroom)
    {
        abort_if($classroom->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:materi,tugas',
            'link_url' => 'nullable|url',
            'deadline' => 'nullable|date',
        ]);

        $classroom->materials()->create($data);

        return back()->with('success', ucfirst($data['type']) . ' berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Material $material)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Material $material)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Material $material)
    {
        abort_if($material->classroom->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:materi,tugas',
            'link_url' => 'nullable|url',
            'deadline' => 'nullable|date',
        ]);

        $material->update($data);

        return back()->with('success', 'Berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Material $material)
    {
        abort_if($material->classroom->user_id !== Auth::id(), 403);
        $material->delete();

        return back()->with('success', 'Berhasil dihapus.');
    }
}
