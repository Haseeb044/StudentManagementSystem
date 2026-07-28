<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div class="space-y-2">
                <span class="inline-flex items-center rounded-full bg-cyan-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.28em] text-cyan-900">{{ __('Admin') }}</span>
                <h2 class="text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">{{ __('Admin Control Center') }}</h2>
                <p class="max-w-3xl text-sm leading-6 text-slate-600">{{ __('This is the full operational view for managing students, courses, and the overall system status.') }}</p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('students.index') }}" class="inline-flex items-center rounded-2xl bg-slate-950 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">{{ __('Students') }}</a>
                <a href="{{ route('courses.index') }}" class="inline-flex items-center rounded-2xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">{{ __('Courses') }}</a>
                <a href="{{ route('courses.create') }}" class="inline-flex items-center rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-900 transition hover:bg-emerald-100">{{ __('Add Course') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-3xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-[2rem] border border-slate-200 bg-white/90 p-6 shadow-[0_24px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                    <p class="text-sm font-medium text-slate-500">{{ __('Students') }}</p>
                    <p class="mt-2 text-4xl font-semibold tracking-tight text-slate-950">{{ $studentCount }}</p>
                </div>
                <div class="rounded-[2rem] border border-slate-200 bg-white/90 p-6 shadow-[0_24px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                    <p class="text-sm font-medium text-slate-500">{{ __('Courses') }}</p>
                    <p class="mt-2 text-4xl font-semibold tracking-tight text-slate-950">{{ $courseCount }}</p>
                </div>
                <div class="rounded-[2rem] border border-slate-200 bg-white/90 p-6 shadow-[0_24px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                    <p class="text-sm font-medium text-slate-500">{{ __('Admins') }}</p>
                    <p class="mt-2 text-4xl font-semibold tracking-tight text-slate-950">{{ $adminCount }}</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-[2rem] border border-slate-200 bg-white/90 p-6 shadow-[0_24px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-slate-950">{{ __('Recent Students') }}</h3>
                        <a href="{{ route('students.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-950">{{ __('View all') }}</a>
                    </div>

                    <div class="mt-4 space-y-4">
                        @forelse ($recentStudents as $student)
                            <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3 ring-1 ring-slate-100">
                                <div>
                                    <p class="font-medium text-slate-950">{{ $student->name }}</p>
                                    <p class="text-sm text-slate-500">{{ $student->student_number }} · {{ $student->courses->pluck('code')->join(', ') ?: __('No courses') }}</p>
                                </div>
                                <a href="{{ route('students.show', $student) }}" class="text-sm font-medium text-slate-700 hover:text-slate-900">{{ __('Open') }}</a>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">{{ __('No students yet.') }}</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-[2rem] border border-slate-200 bg-white/90 p-6 shadow-[0_24px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-slate-950">{{ __('Recent Courses') }}</h3>
                        <a href="{{ route('courses.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-950">{{ __('View all') }}</a>
                    </div>

                    <div class="mt-4 space-y-4">
                        @forelse ($recentCourses as $course)
                            <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3 ring-1 ring-slate-100">
                                <div>
                                    <p class="font-medium text-slate-950">{{ $course->title }}</p>
                                    <p class="text-sm text-slate-500">{{ $course->code }} · {{ $course->credits }} {{ __('credits') }}</p>
                                </div>
                                <a href="{{ route('courses.show', $course) }}" class="text-sm font-medium text-slate-700 hover:text-slate-900">{{ __('Open') }}</a>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">{{ __('No courses yet.') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>