<x-app-layout>
    <x-slot name="header">
        <div class="space-y-2">
            <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.28em] text-amber-900">{{ __('Courses') }}</span>
            <h2 class="text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">{{ __('Edit Course') }}: {{ $course->title }}</h2>
            <p class="text-sm text-slate-600">{{ __('Update the course record and keep the catalog current.') }}</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-[2rem] border border-slate-200 bg-white/95 p-6 shadow-[0_24px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                @include('courses._form', ['formAction' => route('courses.update', $course)])
            </div>
        </div>
    </div>
</x-app-layout>