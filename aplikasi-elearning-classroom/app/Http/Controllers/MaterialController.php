<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaterialController extends Controller
{
    public function store(Request $request, Classroom $classroom)
    {
        abort_if(!$classroom->isTeacher(Auth::user()), 403);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:materi,tugas,pengumuman',
            'link_url' => 'nullable|url',
            'deadline' => 'nullable|date',
        ]);

        $classroom->materials()->create($request->only('title', 'content', 'type', 'link_url', 'deadline'));

        return back()->with('success', ucfirst($request->type) . ' berhasil ditambahkan.');
    }

    public function update(Request $request, Material $material)
    {
        abort_if(!$material->classroom->isTeacher(Auth::user()), 403);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:materi,tugas,pengumuman',
            'link_url' => 'nullable|url',
            'deadline' => 'nullable|date',
        ]);

        $material->update($request->only('title', 'content', 'type', 'link_url', 'deadline'));

        return back()->with('success', 'Postingan berhasil diperbarui.');
    }

    public function destroy(Material $material)
    {
        abort_if(!$material->classroom->isTeacher(Auth::user()), 403);
        $material->delete();

        return back()->with('success', 'Postingan berhasil dihapus.');
    }

    // Tandai materi/pengumuman selesai dibaca oleh murid
    public function toggleComplete(Material $material)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->completedMaterials()->where('materials.id', $material->id)->exists()) {
            $user->completedMaterials()->detach($material->id);
            return back()->with('success', 'Status selesai dibatalkan.');
        }

        $user->completedMaterials()->attach($material->id, ['completed_at' => now()]);
        return back()->with('success', 'Materi ditandai selesai!');
    }
}