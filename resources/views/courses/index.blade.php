<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div class="space-y-2">
                <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.28em] text-amber-900">{{ __('Courses') }}</span>
                <h2 class="text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">{{ __('Course Catalog') }}</h2>
                <p class="max-w-3xl text-sm leading-6 text-slate-600">{{ __('Search and manage the course catalog with active status and enrollment counts.') }}</p>
            </div>
            @role('admin')
                <a href="{{ route('courses.create') }}" class="inline-flex items-center rounded-2xl bg-slate-950 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">{{ __('Add Course') }}</a>
            @endrole
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-3xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-sm">{{ session('status') }}</div>
            @endif

            <div class="mb-6 rounded-[2rem] border border-slate-200 bg-white/90 p-4 shadow-[0_24px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                <form method="GET" class="flex flex-col gap-3 sm:flex-row">
                    <input name="q" value="{{ $search }}" placeholder="{{ __('Search by code or title...') }}" class="w-full rounded-2xl border-slate-300 bg-white px-4 py-3 shadow-sm focus:border-slate-950 focus:ring-slate-950" />
                    <button class="rounded-2xl bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">{{ __('Search') }}</button>
                </form>
            </div>

            <div class="mb-6 grid gap-4 sm:grid-cols-3">
                <div class="rounded-3xl bg-white/90 p-5 shadow-[0_20px_50px_rgba(15,23,42,0.08)] ring-1 ring-slate-200 backdrop-blur">
                    <p class="text-sm text-slate-500">{{ __('Total matching records') }}</p>
                    <p class="mt-1 text-3xl font-semibold tracking-tight text-slate-950">{{ $courses->total() }}</p>
                </div>
                <div class="rounded-3xl bg-white/90 p-5 shadow-[0_20px_50px_rgba(15,23,42,0.08)] ring-1 ring-slate-200 backdrop-blur">
                    <p class="text-sm text-slate-500">{{ __('Page') }}</p>
                    <p class="mt-1 text-3xl font-semibold tracking-tight text-slate-950">{{ $courses->currentPage() }}</p>
                </div>
                <div class="rounded-3xl bg-white/90 p-5 shadow-[0_20px_50px_rgba(15,23,42,0.08)] ring-1 ring-slate-200 backdrop-blur">
                    <p class="text-sm text-slate-500">{{ __('Per page') }}</p>
                    <p class="mt-1 text-3xl font-semibold tracking-tight text-slate-950">{{ $courses->perPage() }}</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white/95 shadow-[0_24px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-950">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.22em] text-slate-300">{{ __('Course') }}</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.22em] text-slate-300">{{ __('Credits') }}</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.22em] text-slate-300">{{ __('Students') }}</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-[0.22em] text-slate-300">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($courses as $course)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-950">{{ $course->title }}</div>
                                    <div class="mt-1 flex flex-wrap items-center gap-2 text-sm text-slate-500">
                                        <span>{{ $course->code }}</span>
                                        <span>·</span>
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $course->is_active ? __('Active') : __('Inactive') }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $course->credits }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $course->students_count }}</td>
                                <td class="px-6 py-4 text-right text-sm">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                        <a href="{{ route('courses.show', $course) }}" class="rounded-xl border border-slate-300 px-3 py-1.5 text-slate-700 transition hover:bg-slate-50">{{ __('View') }}</a>
                                        @role('student')
                                            @if (in_array($course->id, $enrolledCourseIds ?? []))
                                                <button disabled class="rounded-xl border border-slate-200 px-3 py-1.5 text-slate-400 bg-slate-50 cursor-not-allowed">{{ __('Registered') }}</button>
                                            @else
                                                <form method="POST" action="{{ route('courses.enroll', $course) }}">
                                                    @csrf
                                                    <button class="rounded-xl border border-emerald-200 px-3 py-1.5 text-emerald-700 transition hover:bg-emerald-50">{{ __('Register') }}</button>
                                                </form>
                                            @endif
                                        @endrole
                                        @role('admin')
                                            <a href="{{ route('courses.edit', $course) }}" class="rounded-xl border border-slate-300 px-3 py-1.5 text-slate-700 transition hover:bg-slate-50">{{ __('Edit') }}</a>
                                            <form method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('{{ __('Delete this course?') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="rounded-xl border border-red-200 px-3 py-1.5 text-red-600 transition hover:bg-red-50">{{ __('Delete') }}</button>
                                            </form>
                                        @endrole
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-14 text-center text-sm text-slate-500">{{ __('No courses found.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $courses->links() }}
            </div>
        </div>
    </div>
</x-app-layout>