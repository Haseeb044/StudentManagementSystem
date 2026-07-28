<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));

        $students = Student::query()
            ->with('courses')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('student_number', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhereHas('courses', function ($courseQuery) use ($search) {
                            $courseQuery->where('code', 'like', "%{$search}%")
                                ->orWhere('title', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('students.index', [
            'students' => $students,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('students.create', [
            'student' => new Student(),
            'courses' => Course::orderBy('title')->get(),
            'selectedCourseIds' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_number' => ['required', 'string', 'max:50', 'unique:students,student_number'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:students,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'address' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'profile_image' => ['nullable', 'image', 'max:2048'],
            'courses' => ['array'],
            'courses.*' => ['integer', 'exists:courses,id'],
        ]);

        $student = Student::create($this->prepareStudentData($request, $validated));
        $this->syncCourses($student, $validated['courses'] ?? []);

        return redirect()->route('students.index')->with('status', 'Student created successfully.');
    }

    public function show(Student $student): View
    {
        $student->load('courses');

        return view('students.show', compact('student'));
    }

    public function edit(Student $student): View
    {
        $student->load('courses');

        return view('students.edit', [
            'student' => $student,
            'courses' => Course::orderBy('title')->get(),
            'selectedCourseIds' => $student->courses->pluck('id')->all(),
        ]);
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'student_number' => ['required', 'string', 'max:50', Rule::unique('students', 'student_number')->ignore($student->id)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('students', 'email')->ignore($student->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'address' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'profile_image' => ['nullable', 'image', 'max:2048'],
            'courses' => ['array'],
            'courses.*' => ['integer', 'exists:courses,id'],
        ]);

        $student->update($this->prepareStudentData($request, $validated, $student));
        $this->syncCourses($student, $validated['courses'] ?? []);

        return redirect()->route('students.show', $student)->with('status', 'Student updated successfully.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        if ($student->profile_image) {
            Storage::disk('public')->delete($student->profile_image);
        }

        $student->courses()->detach();
        $student->delete();

        return redirect()->route('students.index')->with('status', 'Student deleted successfully.');
    }

    private function prepareStudentData(Request $request, array $validated, ?Student $student = null): array
    {
        $data = collect($validated)->only([
            'student_number',
            'name',
            'email',
            'phone',
            'date_of_birth',
            'gender',
            'address',
            'status',
        ])->toArray();

        if ($request->hasFile('profile_image')) {
            if ($student?->profile_image) {
                Storage::disk('public')->delete($student->profile_image);
            }

            $data['profile_image'] = $request->file('profile_image')->store('students', 'public');
        }

        return $data;
    }

    private function syncCourses(Student $student, array $courseIds): void
    {
        $student->courses()->sync($courseIds);
    }
}