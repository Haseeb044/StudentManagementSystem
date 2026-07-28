@php
    $isEdit = $student->exists;
@endphp

<form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid gap-6 md:grid-cols-2">
        <div>
            <label class="block text-sm font-medium text-slate-700" for="student_number">{{ __('Student Number') }}</label>
            <input id="student_number" name="student_number" value="{{ old('student_number', $student->student_number) }}" class="mt-1 w-full rounded-2xl border-slate-300 bg-white px-4 py-3 shadow-sm focus:border-slate-950 focus:ring-slate-950" />
            @error('student_number')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700" for="name">{{ __('Full Name') }}</label>
            <input id="name" name="name" value="{{ old('name', $student->name) }}" class="mt-1 w-full rounded-2xl border-slate-300 bg-white px-4 py-3 shadow-sm focus:border-slate-950 focus:ring-slate-950" />
            @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700" for="email">{{ __('Email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email', $student->email) }}" class="mt-1 w-full rounded-2xl border-slate-300 bg-white px-4 py-3 shadow-sm focus:border-slate-950 focus:ring-slate-950" />
            @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700" for="phone">{{ __('Phone') }}</label>
            <input id="phone" name="phone" value="{{ old('phone', $student->phone) }}" class="mt-1 w-full rounded-2xl border-slate-300 bg-white px-4 py-3 shadow-sm focus:border-slate-950 focus:ring-slate-950" />
            @error('phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700" for="date_of_birth">{{ __('Date of Birth') }}</label>
            <input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', optional($student->date_of_birth)->format('Y-m-d')) }}" class="mt-1 w-full rounded-2xl border-slate-300 bg-white px-4 py-3 shadow-sm focus:border-slate-950 focus:ring-slate-950" />
            @error('date_of_birth')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700" for="gender">{{ __('Gender') }}</label>
            <select id="gender" name="gender" class="mt-1 w-full rounded-2xl border-slate-300 bg-white px-4 py-3 shadow-sm focus:border-slate-950 focus:ring-slate-950">
                @foreach (['' => __('Select gender'), 'male' => __('Male'), 'female' => __('Female'), 'other' => __('Other')] as $value => $label)
                    <option value="{{ $value }}" @selected(old('gender', $student->gender) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('gender')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700" for="status">{{ __('Status') }}</label>
            <select id="status" name="status" class="mt-1 w-full rounded-2xl border-slate-300 bg-white px-4 py-3 shadow-sm focus:border-slate-950 focus:ring-slate-950">
                @foreach (['active' => __('Active'), 'inactive' => __('Inactive')] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $student->status ?: 'active') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700" for="address">{{ __('Address') }}</label>
        <textarea id="address" name="address" rows="4" class="mt-1 w-full rounded-2xl border-slate-300 bg-white px-4 py-3 shadow-sm focus:border-slate-950 focus:ring-slate-950">{{ old('address', $student->address) }}</textarea>
        @error('address')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700" for="profile_image">{{ __('Profile Image') }}</label>
        <input id="profile_image" type="file" name="profile_image" accept="image/*" class="mt-1 block w-full rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-3 text-sm text-slate-600 file:mr-4 file:rounded-full file:border-0 file:bg-slate-950 file:px-4 file:py-2 file:text-white hover:file:bg-slate-800" />
        <p class="mt-2 text-sm text-slate-500">{{ __('PNG, JPG, or WEBP up to 2 MB.') }}</p>
        @if ($student->profile_image)
            <p class="mt-2 text-sm text-slate-500">{{ __('Current photo:') }} <span class="font-medium text-slate-800">{{ basename($student->profile_image) }}</span></p>
        @endif
        @error('profile_image')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <p class="text-sm font-medium text-slate-700">{{ __('Assign Courses') }}</p>
        <div class="mt-3 grid gap-3 sm:grid-cols-2">
            @forelse ($courses as $course)
                <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 transition hover:border-slate-300 hover:bg-white">
                    <input type="checkbox" name="courses[]" value="{{ $course->id }}" @checked(in_array($course->id, old('courses', $selectedCourseIds))) class="rounded border-slate-300 text-slate-950 focus:ring-slate-950" />
                    <span>
                        <span class="block font-medium text-slate-950">{{ $course->title }}</span>
                        <span class="block text-sm text-slate-500">{{ $course->code }}</span>
                    </span>
                </label>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-4 py-6 text-sm text-slate-500 sm:col-span-2">{{ __('Create a course first so it can be assigned to students.') }}</div>
            @endforelse
        </div>
        @error('courses')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('students.index') }}" class="rounded-2xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">{{ __('Cancel') }}</a>
        <button type="submit" class="rounded-2xl bg-slate-950 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">{{ $isEdit ? __('Update Student') : __('Create Student') }}</button>
    </div>
</form>