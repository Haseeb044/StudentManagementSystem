<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/95 text-white shadow-[0_20px_50px_rgba(15,23,42,0.35)] backdrop-blur-xl">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center gap-10">
                <a href="{{ url('/') }}" class="group flex min-h-11 items-center gap-3 rounded-2xl px-1 py-1 touch-manipulation">
                    <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-400 via-cyan-300 to-emerald-300 text-slate-950 shadow-lg shadow-sky-500/20">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l7 4v6c0 5-3 8-7 10-4-2-7-5-7-10V6l7-4Z"/></svg>
                    </span>
                    <div>
                        <p class="text-sm font-semibold tracking-[0.18em] text-slate-200 uppercase">{{ config('app.name', 'Student Management System') }}</p>
                        <p class="text-xs text-slate-400">{{ __('Student operations in one place') }}</p>
                    </div>
                </a>

                <div class="hidden items-center gap-2 lg:flex">
                    @role('student')
                        <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 items-center rounded-full px-4 py-2 text-sm font-medium transition touch-manipulation {{ request()->routeIs('dashboard') ? 'bg-white text-slate-950' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">{{ __('Dashboard') }}</a>
                    @endrole
                    @role('admin')
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex min-h-11 items-center rounded-full px-4 py-2 text-sm font-medium transition touch-manipulation {{ request()->routeIs('admin.dashboard') ? 'bg-white text-slate-950' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">{{ __('Admin') }}</a>
                        <a href="{{ route('students.index') }}" class="inline-flex min-h-11 items-center rounded-full px-4 py-2 text-sm font-medium transition touch-manipulation {{ request()->routeIs('students.*') ? 'bg-white text-slate-950' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">{{ __('Students') }}</a>
                    @endrole
                    <a href="{{ route('courses.index') }}" class="inline-flex min-h-11 items-center rounded-full px-4 py-2 text-sm font-medium transition touch-manipulation {{ request()->routeIs('courses.*') ? 'bg-white text-slate-950' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">{{ __('Courses') }}</a>
                </div>
            </div>

            <div class="hidden items-center gap-3 sm:flex">
                <a href="{{ route('profile.edit') }}" class="inline-flex min-h-11 items-center rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm font-medium text-slate-100 transition touch-manipulation hover:bg-white/10">{{ Auth::user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex min-h-11 items-center rounded-full bg-gradient-to-r from-amber-300 to-orange-300 px-4 py-2 text-sm font-semibold text-slate-950 transition touch-manipulation hover:opacity-90">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>

            <button @click="open = ! open" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-xl border border-white/10 bg-white/5 p-2 text-slate-200 transition touch-manipulation hover:bg-white/10 sm:hidden">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-white/10 bg-slate-950/95 px-4 py-4 sm:hidden">
        <div class="space-y-2">
            @role('student')
                <a href="{{ route('dashboard') }}" class="block min-h-11 rounded-xl px-4 py-3 text-sm font-medium touch-manipulation {{ request()->routeIs('dashboard') ? 'bg-white text-slate-950' : 'text-slate-200 hover:bg-white/10' }}">{{ __('Dashboard') }}</a>
            @endrole
            @role('admin')
                <a href="{{ route('admin.dashboard') }}" class="block min-h-11 rounded-xl px-4 py-3 text-sm font-medium touch-manipulation {{ request()->routeIs('admin.dashboard') ? 'bg-white text-slate-950' : 'text-slate-200 hover:bg-white/10' }}">{{ __('Admin Dashboard') }}</a>
                <a href="{{ route('students.index') }}" class="block min-h-11 rounded-xl px-4 py-3 text-sm font-medium touch-manipulation {{ request()->routeIs('students.*') ? 'bg-white text-slate-950' : 'text-slate-200 hover:bg-white/10' }}">{{ __('Students') }}</a>
            @endrole
            <a href="{{ route('courses.index') }}" class="block min-h-11 rounded-xl px-4 py-3 text-sm font-medium touch-manipulation {{ request()->routeIs('courses.*') ? 'bg-white text-slate-950' : 'text-slate-200 hover:bg-white/10' }}">{{ __('Courses') }}</a>
            <a href="{{ route('profile.edit') }}" class="block min-h-11 rounded-xl px-4 py-3 text-sm font-medium text-slate-200 touch-manipulation hover:bg-white/10">{{ __('Profile') }}</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full min-h-11 rounded-xl bg-gradient-to-r from-amber-300 to-orange-300 px-4 py-3 text-left text-sm font-semibold text-slate-950 touch-manipulation">
                    {{ __('Log Out') }}
                </button>
            </form>
        </div>
    </div>
</nav>
