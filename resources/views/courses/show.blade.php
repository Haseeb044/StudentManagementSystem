<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div class="space-y-2">
                <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.28em] text-amber-900">{{ __('Course Details') }}</span>
                <h2 class="text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">{{ $course->title }}</h2>
                <p class="text-sm text-slate-600">{{ $course->code }}</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center rounded-2xl bg-slate-950 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">{{ __('Edit') }}</a>
                <a href="{{ route('courses.index') }}" class="inline-flex items-center rounded-2xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">{{ __('Back') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-3xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-sm">{{ session('status') }}</div>
            @endif

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="rounded-[2rem] border border-slate-200 bg-white/95 p-6 shadow-[0_24px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                    <div class="space-y-4">
                        <div><p class="text-sm text-slate-500">{{ __('Credits') }}</p><p class="font-medium text-slate-900">{{ $course->credits }}</p></div>
                        <div><p class="text-sm text-slate-500">{{ __('Status') }}</p><p class="font-medium text-slate-900"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $course->is_active ? __('Active') : __('Inactive') }}</span></p></div>
                        <div><p class="text-sm text-slate-500">{{ __('Students Enrolled') }}</p><p class="font-medium text-slate-900">{{ $course->students->count() }}</p></div>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-6">
                    <div class="rounded-[2rem] border border-slate-200 bg-white/95 p-6 shadow-[0_24px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                        <h3 class="text-lg font-semibold text-slate-950">{{ __('Description') }}</h3>
                        <p class="mt-4 text-sm leading-7 text-slate-600">{{ $course->description ?: __('No description provided.') }}</p>
                    </div>

                    <div class="rounded-[2rem] border border-slate-200 bg-white/95 p-6 shadow-[0_24px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                        <h3 class="text-lg font-semibold text-slate-950">{{ __('Enrolled Students') }}</h3>
                        <div class="mt-4 flex flex-wrap gap-2">
                            @forelse ($course->students as $student)
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700 ring-1 ring-slate-200">{{ $student->student_number }} · {{ $student->name }}</span>
                            @empty
                                <p class="text-sm text-slate-500">{{ __('No students enrolled yet.') }}</p>
                            @endforelse
                        </div>
                        @role('student')
                            @if ($isEnrolled ?? false)
                                <div class="mt-6">
                                    <button disabled class="rounded-2xl bg-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-500 cursor-not-allowed">{{ __('Already Registered') }}</button>
                                </div>
                            @else
                                <form method="POST" action="{{ route('courses.enroll', $course) }}" class="mt-6">
                                    @csrf
                                    <button class="rounded-2xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-500">{{ __('Register for this course') }}</button>
                                </form>
                            @endif
                        @endrole
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>