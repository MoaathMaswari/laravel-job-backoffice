<nav class="w-[200px] h-screen border-r">
    <div class="flex items-center px-6 py-2 border-b">
        <a href="/" class="flex items-center">
            <x-logo class="w-10 h-10 pr-3" />
            <span class="text-md font-semibold">Tawzeef</span>
        </a>
    </div>

    <ul class="flex flex-col px-4 py-6 space-y-2">

        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            Dashboard
        </x-nav-link>
        @if (Auth::user()->role == 'admin')
            <x-nav-link :href="route('companies.index')" :active="request()->routeIs('companies*')">
                Companies
            </x-nav-link>
        @else
            <x-nav-link :href="route('my-company.show', Auth::user()->companies[0]->id)" :active="request()->routeIs('my-company*')">
                My Company
            </x-nav-link>
        @endif
        <x-nav-link :href="route('jobs.index')" :active="request()->routeIs('jobs*')">
            Jobs
        </x-nav-link>
        <x-nav-link :href="route('applications.index')" :active="request()->routeIs('applications*')">
            Job Application
        </x-nav-link>
        @if (Auth::user()->role == 'admin')

        <x-nav-link :href="route('categories.index')" :active="request()->routeIs('categories*')">
            Job Categories
        </x-nav-link>
        @endif
        @if (Auth::user()->role == 'admin')

        <x-nav-link :href="route('users.index')" :active="request()->routeIs('users*')">
            Users
        </x-nav-link>
        @endif
        <hr>
        <form action="/logout" method="POST">
            @csrf
            <button class="px-1 text-red-400 font-bold text-sm hover:text-red-700" type="submit">Logout</button>
        </form>

    </ul>

</nav>
