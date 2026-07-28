<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div class="space-y-2">
                <span class="inline-flex items-center rounded-full bg-cyan-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.28em] text-cyan-900">{{ __('Student Profile') }}</span>
                <h2 class="text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">{{ $student->name }}</h2>
                <p class="text-sm text-slate-600">{{ $student->student_number }}</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center rounded-2xl bg-slate-950 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">{{ __('Edit') }}</a>
                <a href="{{ route('students.index') }}" class="inline-flex items-center rounded-2xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">{{ __('Back') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-3xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-sm">{{ session('status') }}</div>
            @endif

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white/95 shadow-[0_24px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                    @if ($student->profile_image_url)
                        <img src="{{ $student->profile_image_url }}" alt="{{ $student->name }}" class="h-56 w-full rounded-2xl object-cover" />
                    @else
                        <div class="flex h-56 items-center justify-center rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400">{{ __('No Image') }}</div>
                    @endif
                </div>

                <div class="lg:col-span-2 space-y-6">
                    <div class="rounded-[2rem] border border-slate-200 bg-white/95 p-6 shadow-[0_24px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="text-lg font-semibold text-slate-950">{{ __('Student Details') }}</h3>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $student->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ ucfirst($student->status) }}</span>
                        </div>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div><p class="text-sm text-slate-500">{{ __('Email') }}</p><p class="font-medium text-slate-900">{{ $student->email ?: __('Not set') }}</p></div>
                            <div><p class="text-sm text-slate-500">{{ __('Phone') }}</p><p class="font-medium text-slate-900">{{ $student->phone ?: __('Not set') }}</p></div>
                            <div><p class="text-sm text-slate-500">{{ __('Date of Birth') }}</p><p class="font-medium text-slate-900">{{ $student->date_of_birth?->format('d M Y') ?: __('Not set') }}</p></div>
                            <div><p class="text-sm text-slate-500">{{ __('Gender') }}</p><p class="font-medium text-slate-900">{{ $student->gender ? ucfirst($student->gender) : __('Not set') }}</p></div>
                            <div><p class="text-sm text-slate-500">{{ __('Status') }}</p><p class="font-medium text-slate-900">{{ ucfirst($student->status) }}</p></div>
                            <div><p class="text-sm text-slate-500">{{ __('Address') }}</p><p class="font-medium text-slate-900">{{ $student->address ?: __('Not set') }}</p></div>
                        </div>
                    </div>

                    <div class="rounded-[2rem] border border-slate-200 bg-white/95 p-6 shadow-[0_24px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                        <h3 class="text-lg font-semibold text-slate-950">{{ __('Courses') }}</h3>
                        <div class="mt-4 flex flex-wrap gap-2">
                            @forelse ($student->courses as $course)
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700 ring-1 ring-slate-200">{{ $course->code }} · {{ $course->title }}</span>
                            @empty
                                <p class="text-sm text-slate-500">{{ __('No courses assigned.') }}</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>