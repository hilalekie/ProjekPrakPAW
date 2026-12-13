<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    public function store(Request $request, Material $material)
    {
        abort_if($material->type !== 'tugas', 400, 'Postingan ini bukan merupakan tugas.');

        $request->validate([
            'answer_link' => 'nullable|url|required_without:submission_file',
            'submission_file' => 'nullable|file|max:15360', // Maks 15MB (PDF, DOCX, ZIP, RAR, Gambar, dll.)
            'notes' => 'nullable|string|max:500',
        ], [
            'answer_link.required_without' => 'Harap masukkan tautan URL atau unggah file/ZIP jawaban.',
        ]);

        $existing = Submission::where('material_id', $material->id)
            ->where('user_id', Auth::id())
            ->first();

        $filePath = $existing?->file_path;
        $originalFilename = $existing?->original_filename;

        if ($request->hasFile('submission_file')) {
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            $file = $request->file('submission_file');
            $originalFilename = $file->getClientOriginalName();
            $filePath = $file->store('submissions', 'public');
        }

        // Cek ketepatan waktu terhadap tenggat deadline
        $isOnTime = true;
        if ($material->deadline && now()->gt($material->deadline)) {
            $isOnTime = false;
        }

        $submission = Submission::updateOrCreate(
            [
                'material_id' => $material->id,
                'user_id' => Auth::id(),
            ],
            [
                'answer_link' => $request->answer_link,
                'file_path' => $filePath,
                'original_filename' => $originalFilename,
                'notes' => $request->notes,
                'is_on_time' => $isOnTime,
                'submitted_at' => now(),
            ]
        );

        // Jika murid mengisi catatan awal saat submit, simpan juga ke riwayat komentar
        if ($request->filled('notes')) {
            $material->comments()->create([
                'user_id' => Auth::id(),
                'submission_id' => $submission->id,
                'body' => $request->notes,
            ]);
        }

        return back()->with('success', $isOnTime
            ? 'Tugas berhasil dikumpulkan tepat waktu!'
            : 'Tugas berhasil dikumpulkan (tercatat melewati tenggat waktu).');
    }

    public function grade(Request $request, Submission $submission)
    {
        abort_if(!$submission->material->classroom->isTeacher(Auth::user()), 403);

        $request->validate([
            'grade' => 'required|integer|min:0|max:100',
            'feedback' => 'nullable|string|max:1000',
        ]);

        $submission->update([
            'grade' => $request->grade,
        ]);

        if ($request->filled('feedback')) {
            $submission->material->comments()->create([
                'user_id' => Auth::id(),
                'submission_id' => $submission->id,
                'body' => '[Penilaian: ' . $request->grade . '/100] ' . $request->feedback,
            ]);
        }

        return back()->with('success', 'Nilai berhasil disimpan untuk ' . $submission->student->name);
    }

    public function destroy(Submission $submission)
    {
        abort_if($submission->user_id !== Auth::id(), 403);

        if ($submission->file_path && Storage::disk('public')->exists($submission->file_path)) {
            Storage::disk('public')->delete($submission->file_path);
        }

        $submission->delete();

        return back()->with('success', 'Pengumpulan tugas dibatalkan.');
    }
}