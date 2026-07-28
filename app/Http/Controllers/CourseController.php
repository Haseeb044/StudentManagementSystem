<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));

        $courses = Course::query()
            ->withCount('students')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $enrolledCourseIds = [];
        if ($request->user() && $request->user()->hasRole('student')) {
            $student = Student::where('email', $request->user()->email)->first();
            if ($student) {
                $enrolledCourseIds = $student->courses()->pluck('courses.id')->toArray();
            }
        }

        return view('courses.index', compact('courses', 'search', 'enrolledCourseIds'));
    }

    public function create(): View
    {
        return view('courses.create', ['course' => new Course()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:courses,code'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'credits' => ['required', 'integer', 'min:1', 'max:10'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Course::create([
            'code' => $validated['code'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'credits' => $validated['credits'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('courses.index')->with('status', 'Course created successfully.');
    }

    public function show(Request $request, Course $course): View
    {
        $course->load('students');

        $isEnrolled = false;
        if ($request->user() && $request->user()->hasRole('student')) {
            $student = Student::where('email', $request->user()->email)->first();
            if ($student) {
                $isEnrolled = $student->courses()->where('courses.id', $course->id)->exists();
            }
        }

        return view('courses.show', compact('course', 'isEnrolled'));
    }

    public function enroll(Request $request, Course $course): RedirectResponse
    {
        $user = $request->user();

        $student = Student::firstOrCreate(
            ['email' => $user->email],
            [
                'student_number' => 'STD-' . str_pad((string) $user->id, 4, '0', STR_PAD_LEFT),
                'name' => $user->name,
                'phone' => null,
                'date_of_birth' => null,
                'gender' => null,
                'address' => null,
                'status' => 'active',
            ]
        );

        $student->courses()->syncWithoutDetaching([$course->id]);

        return redirect()->route('courses.show', $course)->with('status', 'You are now enrolled in this course.');
    }

    public function edit(Course $course): View
    {
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('courses', 'code')->ignore($course->id)],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'credits' => ['required', 'integer', 'min:1', 'max:10'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $course->update([
            'code' => $validated['code'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'credits' => $validated['credits'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('courses.show', $course)->with('status', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->students()->detach();
        $course->delete();

        return redirect()->route('courses.index')->with('status', 'Course deleted successfully.');
    }
}