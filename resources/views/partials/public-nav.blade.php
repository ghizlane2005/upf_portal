@php $locale = app()->getLocale(); @endphp
<nav class="glass-effect fixed top-0 left-0 right-0 z-50" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('images/upf-logo.png') }}" alt="UPF Logo" class="h-12 w-auto" />
                </a>
                <a href="{{ route('home') }}" class="text-white font-bold text-2xl">UPF</a>
            </div>

            <!-- Menu Desktop -->
            <div class="hidden lg:flex items-center gap-6">
                <a href="{{ route('home') }}" class="text-white hover:text-blue-300 transition-colors font-medium {{ request()->routeIs('home') ? 'text-blue-300' : '' }}">{{ __('public.nav_home') }}</a>
                <a href="{{ route('presentation') }}" class="text-white hover:text-blue-300 transition-colors font-medium {{ request()->routeIs('presentation') ? 'text-blue-300' : '' }}">{{ __('public.nav_presentation') }}</a>
                <a href="{{ route('filieres') }}" class="text-white hover:text-blue-300 transition-colors font-medium {{ request()->routeIs('filieres') ? 'text-blue-300' : '' }}">{{ __('public.nav_filieres') }}</a>
                <a href="{{ route('admissions') }}" class="text-white hover:text-blue-300 transition-colors font-medium {{ request()->routeIs('admissions') ? 'text-blue-300' : '' }}">{{ __('public.nav_admissions') }}</a>
                <a href="{{ route('evenements') }}" class="text-white hover:text-blue-300 transition-colors font-medium {{ request()->routeIs('evenements') ? 'text-blue-300' : '' }}">{{ __('public.nav_evenements') }}</a>
                <a href="{{ route('actualites') }}" class="text-white hover:text-blue-300 transition-colors font-medium {{ request()->routeIs('actualites') ? 'text-blue-300' : '' }}">{{ __('public.nav_actualites') }}</a>
                <a href="{{ route('contact') }}" class="text-white hover:text-blue-300 transition-colors font-medium {{ request()->routeIs('contact') ? 'text-blue-300' : '' }}">{{ __('public.nav_contact') }}</a>
            </div>

            <!-- Right: Language + Login -->
            <div class="flex items-center gap-3">
                <!-- Language Switcher -->
                <div class="flex items-center gap-1">
                    @foreach(['fr' => 'FR', 'en' => 'EN', 'ar' => 'AR'] as $lang => $label)
                        <form method="POST" action="{{ route('lang.switch', $lang) }}" class="inline">
                            @csrf
                            <button type="submit"
                                class="text-sm font-bold px-2.5 py-1.5 rounded-lg transition-all duration-200 {{ $locale === $lang ? 'bg-white text-blue-900' : 'text-white/80 hover:text-white hover:bg-white/15' }}">
                                {{ $label }}
                            </button>
                        </form>
                        @if(!$loop->last)<span class="text-white/30 text-xs">|</span>@endif
                    @endforeach
                </div>

                @if(Route::has('login'))
                    <a href="{{ route('login') }}" class="gradient-btn text-white font-bold px-5 py-2.5 rounded-2xl transition-all duration-300 shadow-lg text-sm">
                        {{ __('public.nav_login') }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</nav>
