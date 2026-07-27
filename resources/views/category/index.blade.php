<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Job Categories {{ request()->has('archived') ? '(archived)' : '' }}
        </h2>
    </x-slot>


    <div class=" overflow-auto mt-2 mx-10">

        <x-success-message />

        <div class="flex items-center justify-end mt-2">
            @if (request()->has('archived'))
                <a class="border border-transparent bg-gray-700 hover:bg-gray-500 text-white text-sm font-bold rounded-md px-5 py-2 mx-2"
                    href="categories">
                    Active Categories
                </a>
            @else
                <a class="border border-transparent bg-gray-700 hover:bg-gray-500 text-white text-sm font-bold rounded-md px-5 py-2 mx-2"
                    href="{{ route('categories.index', ['archived' => true]) }}">
                    Archived Categories
                </a>
            @endif


            <a class="border border-transparent bg-green-700 hover:bg-green-500 text-white text-sm font-bold rounded-md px-5 py-2 mx-2"
                href="/categories/create">
                Add New Category
            </a>

        </div>

        <table class=" text-left min-w-full divide-y-2 divide-gray-300 bg-white rounded-lg shadow mt-4">
            <thead class="bg-gray-300">
                <tr>
                    <th class="text-gray-700 py-2 px-5 text-sm font-bold">Job Categories</th>
                    <th class="text-gray-700 py-2 px-5 text-sm font-bold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="border-b border-gray-400">
                        <td class="px-5 py-1 text-sm">{{ $category->name }}</td>
                        @if (request()->has('archived'))
                        <td class="px-5 py-1 text-sm">
                            <form action="/categories/{{ $category->id }}/restore" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="text-green-700 text-sm hover:text-green-500 font-semibold">↪️ Activate</button>
                            </form>
                        </td>
                        @else
                            <td class="px-5 py-1 flex space-x-10">
                                <a class="text-blue-900 text-sm hover:text-blue-500 font-semibold"
                                    href="/categories/{{ $category->id }}/edit">✎ Edit</a>
                                <form action="/categories/{{ $category->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-900 text-sm hover:text-red-500 font-semibold">🗃️ Archive</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr class="border-b ">
                        <td class="px-5 py-2">There are no {{ request()->has('archived') ? 'archived ' : '' }}categories
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $categories->links() }}
        </div>
    </div>



</x-app-layout>
