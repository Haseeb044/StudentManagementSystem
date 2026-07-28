@php
    $isEdit = $course->exists;
@endphp

<form method="POST" action="{{ $formAction }}" class="space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid gap-6 md:grid-cols-2">
        <div>
            <label class="block text-sm font-medium text-slate-700" for="code">{{ __('Course Code') }}</label>
            <input id="code" name="code" value="{{ old('code', $course->code) }}" class="mt-1 w-full rounded-2xl border-slate-300 bg-white px-4 py-3 shadow-sm focus:border-slate-950 focus:ring-slate-950" />
            @error('code')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700" for="title">{{ __('Title') }}</label>
            <input id="title" name="title" value="{{ old('title', $course->title) }}" class="mt-1 w-full rounded-2xl border-slate-300 bg-white px-4 py-3 shadow-sm focus:border-slate-950 focus:ring-slate-950" />
            @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700" for="credits">{{ __('Credits') }}</label>
            <input id="credits" type="number" min="1" max="10" name="credits" value="{{ old('credits', $course->credits ?: 3) }}" class="mt-1 w-full rounded-2xl border-slate-300 bg-white px-4 py-3 shadow-sm focus:border-slate-950 focus:ring-slate-950" />
            @error('credits')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center gap-3 pt-6">
            <input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $course->exists ? $course->is_active : true)) class="rounded border-slate-300 text-slate-950 focus:ring-slate-950" />
            <label for="is_active" class="text-sm font-medium text-slate-700">{{ __('Active course') }}</label>
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700" for="description">{{ __('Description') }}</label>
        <textarea id="description" name="description" rows="5" class="mt-1 w-full rounded-2xl border-slate-300 bg-white px-4 py-3 shadow-sm focus:border-slate-950 focus:ring-slate-950">{{ old('description', $course->description) }}</textarea>
        @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('courses.index') }}" class="rounded-2xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">{{ __('Cancel') }}</a>
        <button type="submit" class="rounded-2xl bg-slate-950 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">{{ $isEdit ? __('Update Course') : __('Create Course') }}</button>
    </div>
</form>