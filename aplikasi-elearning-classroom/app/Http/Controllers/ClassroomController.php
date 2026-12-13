<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Material;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ClassroomController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->query('search');
        $filter = $request->query('filter', 'semua');

        if ($user->role === 'pengajar') {
            $ownedIds = Classroom::where('user_id', $user->id)->pluck('id');
            $coTeachingIds = Classroom::whereHas('members', function ($query) use ($user) {
                $query->where('users.id', $user->id)
                    ->where('classroom_user.role', 'co_teacher');
            })->pluck('classrooms.id');
            $allTeacherClassIds = $ownedIds->merge($coTeachingIds)->unique();

            $query = Classroom::with(['teacher', 'students', 'materials'])
                ->whereIn('id', $allTeacherClassIds);

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('class_code', 'like', "%{$search}%");
                });
            }

            $classrooms = $query->latest()->get();

            return view('classrooms.index', compact('classrooms', 'search', 'filter'));
        }

        // Khusus Murid
        $studentClassIds = Classroom::whereHas('members', function ($query) use ($user) {
            $query->where('users.id', $user->id)
                ->where('classroom_user.role', 'student');
        })->pluck('classrooms.id');
        $allStudentClassrooms = Classroom::with(['teacher', 'materials.submissions'])
            ->whereIn('id', $studentClassIds)
            ->latest()
            ->get();

        // Hitung statistik ringkasan & progres per kelas
        $totalActiveClasses = $allStudentClassrooms->count();
        $pendingTasksCount = 0;
        $submittedTasksCount = 0;

        foreach ($allStudentClassrooms as $cls) {
            $cls->progress = $cls->getStudentProgress($user);
            $tasks = $cls->materials->where('type', 'tugas');
            $pendingForClass = 0;

            foreach ($tasks as $task) {
                $isSubmitted = $task->submissions->where('user_id', $user->id)->isNotEmpty();
                if ($isSubmitted) {
                    $submittedTasksCount++;
                } else {
                    $pendingTasksCount++;
                    $pendingForClass++;
                }
            }
            $cls->pending_tasks_count = $pendingForClass;
        }

        // Terapkan filter pencarian & tab status
        $classrooms = $allStudentClassrooms->filter(function ($cls) use ($search, $filter) {
            if ($search && !str_contains(strtolower($cls->name), strtolower($search)) && !str_contains(strtolower($cls->class_code), strtolower($search))) {
                return false;
            }
            if ($filter === 'ada_tugas' && $cls->pending_tasks_count === 0) {
                return false;
            }
            if ($filter === 'selesai' && ($cls->progress['percentage'] < 100 || $cls->progress['total'] === 0)) {
                return false;
            }
            return true;
        });

        // Tenggat Mendatang (urut ascending berdasarkan deadline)
        $upcomingDeadlines = Material::with(['classroom', 'submissions'])
            ->whereIn('classroom_id', $studentClassIds)
            ->where('type', 'tugas')
            ->whereNotNull('deadline')
            ->orderBy('deadline', 'asc')
            ->take(5)
            ->get();

        // Pembaruan Terbaru di kelas yang diikuti
        $recentUpdates = Material::with('classroom')
            ->whereIn('classroom_id', $studentClassIds)
            ->latest()
            ->take(4)
            ->get();

        $punctuality = $user->punctuality_stats;

        return view('classrooms.index', compact(
            'classrooms',
            'allStudentClassrooms',
            'search',
            'filter',
            'totalActiveClasses',
            'pendingTasksCount',
            'submittedTasksCount',
            'upcomingDeadlines',
            'recentUpdates',
            'punctuality'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'schedule' => 'nullable|string|max:100',
            'room' => 'nullable|string|max:100',
            'banner_color' => 'nullable|string|max:50',
        ]);

        do {
            $code = strtoupper(Str::random(6));
        } while (Classroom::where('class_code', $code)->exists());

        Classroom::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'description' => $request->description,
            'schedule' => $request->schedule,
            'room' => $request->room,
            'banner_color' => $request->banner_color ?? 'bg-blue-600',
            'class_code' => $code,
        ]);

        return redirect()->route('classrooms.index')->with('success', 'Kelas berhasil dibuat dengan kode: ' . $code);
    }

    public function show(Classroom $classroom)
    {
        $this->authorizeAccess($classroom);

        $classroom->load([
            'teacher',
            'coTeachers',
            'students',
            'materials.submissions.student',
            'materials.submissions.comments.user',
            'materials.comments.user',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $isTeacher = $classroom->isTeacher($user);
        $studentProgress = !$isTeacher ? $classroom->getStudentProgress($user) : null;
        $completedMaterialIds = !$isTeacher
            ? $user->completedMaterials()->pluck('materials.id')->toArray()
            : [];

        return view('classrooms.show', compact(
            'classroom',
            'isTeacher',
            'studentProgress',
            'completedMaterialIds'
        ));
    }

    public function update(Request $request, Classroom $classroom)
    {
        abort_if(!$classroom->isTeacher(Auth::user()), 403);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'schedule' => 'nullable|string|max:100',
            'room' => 'nullable|string|max:100',
            'banner_color' => 'nullable|string|max:50',
        ]);

        $classroom->update($request->only('name', 'description', 'schedule', 'room', 'banner_color'));

        return back()->with('success', 'Informasi kelas berhasil diperbarui.');
    }

    public function destroy(Classroom $classroom)
    {
        abort_if($classroom->user_id !== Auth::id(), 403, 'Hanya pembuat kelas utama yang dapat menghapus kelas.');
        $classroom->delete();

        return redirect()->route('classrooms.index')->with('success', 'Kelas berhasil dihapus.');
    }

    public function join(Request $request)
    {
        $request->validate([
            'class_code' => 'required|string|size:6',
        ]);

        $classroom = Classroom::where('class_code', strtoupper($request->class_code))->first();

        if (!$classroom) {
            return back()->withErrors(['class_code' => 'Kode kelas tidak ditemukan.']);
        }

        if ($classroom->members()->where('users.id', Auth::id())->exists()) {
            return back()->withErrors(['class_code' => 'Anda sudah tergabung di kelas ini.']);
        }

        $classroom->members()->attach(Auth::id(), ['role' => 'student']);

        return redirect()->route('classrooms.show', $classroom)->with('success', 'Berhasil bergabung ke kelas ' . $classroom->name);
    }

    public function addCoTeacher(Request $request, Classroom $classroom)
    {
        abort_if(!$classroom->isTeacher(Auth::user()), 403);

        $request->validate([
            'teacher_email' => 'required|email|exists:users,email',
        ]);

        $coTeacher = User::where('email', $request->teacher_email)->first();

        if ($coTeacher->role !== 'pengajar') {
            return back()->withErrors(['teacher_email' => 'Akun tersebut bukan akun Pengajar.']);
        }

        if ($classroom->isTeacher($coTeacher)) {
            return back()->withErrors(['teacher_email' => 'Pengajar tersebut sudah terdaftar di kelas ini.']);
        }

        $classroom->members()->attach($coTeacher->id, ['role' => 'co_teacher']);

        return back()->with('success', $coTeacher->name . ' berhasil ditambahkan sebagai rekan pengajar.');
    }

    public function removeStudent(Classroom $classroom, User $user)
    {
        abort_if(!$classroom->isTeacher(Auth::user()) && Auth::id() !== $user->id, 403);

        $classroom->members()->detach($user->id);

        if (Auth::id() === $user->id) {
            return redirect()->route('classrooms.index')->with('success', 'Anda telah keluar dari kelas.');
        }

        return back()->with('success', 'Anggota berhasil dikeluarkan dari kelas.');
    }

    private function authorizeAccess(Classroom $classroom)
    {
        $user = Auth::user();
        $isMember = $classroom->members()->where('users.id', $user->id)->exists();

        if (!$classroom->isTeacher($user) && !$isMember) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }
    }
}