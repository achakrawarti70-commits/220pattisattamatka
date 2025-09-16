<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('admin.dashboard') }}">
                        <x-application-mark class="block h-9 w-auto" />
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    
                    {{-- ADDED THIS LINK --}}
                    <x-nav-link href="{{ route('admin.markets') }}" :active="request()->routeIs('admin.markets')">
                        {{ __('Markets') }}
                    </x-nav-link>

                    {{-- ADDED THIS LINK --}}
                    <x-nav-link href="{{ route('admin.results') }}" :active="request()->routeIs('admin.results')">
                        {{ __('Results') }}
                    </x-nav-link>
                </div>
            </div>

            {{-- ... (The rest of the file remains the same) ... --}}
            
        </div>
    </div>
    
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            {{-- ADDED THIS LINK --}}
            <x-responsive-nav-link href="{{ route('admin.markets') }}" :active="request()->routeIs('admin.markets')">
                {{ __('Markets') }}
            </x-responsive-nav-link>

            {{-- ADDED THIS LINK --}}
             <x-responsive-nav-link href="{{ route('admin.results') }}" :active="request()->routeIs('admin.results')">
                {{ __('Results') }}
            </x-responsive-nav-link>
        </div>
        
        {{-- ... (The rest of the file remains the same) ... --}}
    </div>
</nav>