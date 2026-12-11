<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    // Create & Update jawaban tugas murid
    public function store(Request $request, Material $material)
    {
        abort_if($material->type !== 'tugas', 400);

        $data = $request->validate([
            'answer_link' => 'required|url',
            'notes' => 'nullable|string',
        ]);

        Submission::updateOrCreate(
            ['material_id' => $material->id, 'user_id' => Auth::id()],
            ['answer_link' => $data['answer_link'], 'notes' => $data['notes'] ?? null]
        );

        return back()->with('success', 'Tugas berhasil dikumpulkan.');
    }

    // Batalkan pengumpulan (Delete)
    public function destroy(Submission $submission)
    {
        abort_if($submission->user_id !== Auth::id(), 403);
        $submission->delete();

        return back()->with('success', 'Pengumpulan tugas dibatalkan.');
    }
}
