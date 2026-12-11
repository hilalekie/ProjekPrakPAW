<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ClassroomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $classrooms = $user->role === 'pengajar'
            ? Classroom::where('user_id', $user->id)->latest()->get()
            : Classroom::whereHas('students', function ($query) use ($user) {
                $query->whereKey($user->id);
            })->with('teacher')->latest()->get();

        return view('classrooms.index', compact('classrooms'));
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
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        do {
            $code = strtoupper(Str::random(6));
        } while (Classroom::where('class_code', $code)->exists());

        Classroom::create([
            'user_id' => Auth::id(),
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'class_code' => $code,
        ]);

        return redirect()->route('classrooms.index')->with('success', 'Kelas berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Classroom $classroom)
    {
        $this->authorizeAccess($classroom);
        $classroom->load(['teacher', 'students', 'materials.submissions']);

        return view('classrooms.show', compact('classroom'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Classroom $classroom)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Classroom $classroom)
    {
        abort_if($classroom->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $classroom->update($data);

        return back()->with('success', 'Kelas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Classroom $classroom)
    {
        abort_if($classroom->user_id !== Auth::id(), 403);
        $classroom->delete();

        return redirect()->route('classrooms.index')->with('success', 'Kelas dihapus.');
    }

    // Murid bergabung ke kelas pakai kode
    public function join(Request $request)
    {
        $request->validate(['class_code' => 'required|string|size:6']);

        $classroom = Classroom::where('class_code', strtoupper($request->class_code))->first();
        if (!$classroom) {
            return back()->withErrors(['class_code' => 'Kode kelas tidak ditemukan.']);
        }

        $classroom->students()->syncWithoutDetaching([Auth::id()]);

        return redirect()->route('classrooms.show', $classroom)->with('success', 'Berhasil bergabung ke kelas.');
    }

    // Pengajar mengeluarkan siswa atau Murid keluar dari kelas
    public function removeStudent(Classroom $classroom, User $user)
    {
        $isTeacher = $classroom->user_id === Auth::id();
        $isSelf = Auth::id() === $user->id;
        abort_if(!$isTeacher && !$isSelf, 403);

        $classroom->students()->detach($user->id);

        return $isSelf
            ? redirect()->route('classrooms.index')->with('success', 'Anda keluar dari kelas.')
            : back()->with('success', 'Siswa dikeluarkan dari kelas.');
    }

    private function authorizeAccess(Classroom $classroom)
    {
        $isTeacher = $classroom->user_id === Auth::id();
        $isStudent = $classroom->students()->where('user_id', Auth::id())->exists();
        abort_if(!$isTeacher && !$isStudent, 403);
    }
}
