<x-app-layout>
    <x-slot name="header">
        <div class="space-y-2">
            <span class="inline-flex items-center rounded-full bg-cyan-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.28em] text-cyan-900">{{ __('Students') }}</span>
            <h2 class="text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">{{ __('Add Student') }}</h2>
            <p class="text-sm text-slate-600">{{ __('Create a new student profile and assign courses from the same screen.') }}</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-[2rem] border border-slate-200 bg-white/95 p-6 shadow-[0_24px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                @include('students._form', ['formAction' => route('students.store')])
            </div>
        </div>
    </div>
</x-app-layout>