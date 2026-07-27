<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Users {{ request()->has('archived') ? '(archived)' : '' }}
        </h2>
    </x-slot>


    <div class=" overflow-x-auto mt-2 mx-10">

        <x-success-message />
        <x-fail-message />

        <div class="flex items-center justify-end mt-2">
            @if (request()->has('archived'))
                <a class="border border-transparent text-sm bg-gray-700 hover:bg-gray-500 text-white font-bold rounded-md px-5 py-2 mx-2"
                    href="users">
                    Active Users
                </a>
            @else
                <a class="border border-transparent text-sm bg-gray-700 hover:bg-gray-500 text-white font-bold rounded-md px-5 py-2 mx-2"
                    href="{{ route('users.index', ['archived' => true]) }}">
                    Archived Users
                </a>
            @endif

        </div>

        <table class="text-sm  text-left min-w-full divide-y-2 divide-gray-300 bg-white rounded-lg shadow mt-4">
            <thead class="bg-gray-300">
                <tr>
                    <th class="text-gray-700 py-2 px-5 font-bold">Name</th>
                    <th class="text-gray-700 py-2 px-5 font-bold">Email</th>
                    <th class="text-gray-700 py-2 px-5 font-bold">Role</th>
                    <th class="text-gray-700 py-2 px-5 font-bold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="border-b ">
                        <td class="px-5 py-2">
                            <span>{{ $user->name }}</span>
                        </td>
                        <td class="px-5 py-2">{{ $user->email }}</td>
                        <td class="px-5 py-2">{{ $user->role }}</td>

                        @if (request()->has('archived'))
                            <td class="px-5 py-2">
                                <form action="/users/{{ $user->id }}/restore" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button class="text-green-700 hover:text-green-500 font-semibold">↪️
                                        Activate</button>
                                </form>
                            </td>
                        @else
                            @if ($user->role != 'admin')
                                <td class="px-5 py-2 flex space-x-10">
                                    <a class="text-blue-900 hover:text-blue-500 font-semibold"
                                        href="/users/{{ $user->id }}/edit">✎ Change pssword</a>
                                    <form action="/users/{{ $user->id }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-900 hover:text-red-500 font-semibold">🗃️
                                            Archive</button>
                                    </form>
                                </td>
                            @endif
                        @endif
                    </tr>
                @empty
                    <tr class="border-b ">
                        <td colspan="6" class="text-center text-lg px-5 py-2 text-gray-500">There are no
                            {{ request()->has('archived') ? 'archived ' : '' }}users
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>



</x-app-layout>
