<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Submission $submission)
    {
        $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        $user = Auth::user();
        $classroom = $submission->material->classroom;

        // Hanya pemilik submission (murid) atau pengajar kelas yang berhak berkomentar
        $isOwner = $submission->user_id === $user->id;
        $isTeacher = $classroom->isTeacher($user);

        if (!$isOwner && !$isTeacher) {
            abort(403, 'Anda tidak memiliki akses ke percakapan tugas ini.');
        }

        $submission->comments()->create([
            'material_id' => $submission->material_id,
            'user_id' => $user->id,
            'body' => $request->body,
        ]);

        return back()->with('success', 'Catatan timbal balik berhasil dikirim.');
    }
}