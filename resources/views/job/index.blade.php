<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            jobs {{ request()->has('archived') ? '(archived)' : '' }}
        </h2>
    </x-slot>


    <div class=" overflow-x-auto mt-2 mx-10">

        <x-success-message />
        <x-fail-message />

        <div class="flex items-center justify-end mt-2">
            @if (request()->has('archived'))
                <a class="border border-transparent text-sm bg-gray-700 hover:bg-gray-500 text-white font-bold rounded-md px-5 py-2 mx-2"
                    href="jobs">
                    Active jobs
                </a>
            @else
                <a class="border border-transparent text-sm bg-gray-700 hover:bg-gray-500 text-white font-bold rounded-md px-5 py-2 mx-2"
                    href="{{ route('jobs.index', ['archived' => true]) }}">
                    Archived jobs
                </a>
            @endif


            <a class="border border-transparent text-sm bg-green-700 hover:bg-green-500 text-white font-bold rounded-md px-5 py-2 mx-2"
                href="/jobs/create">
                Add New Job
            </a>

        </div>

        <table class="text-sm  text-left min-w-full divide-y-2 divide-gray-300 bg-white rounded-lg shadow mt-4">
            <thead class="bg-gray-300">
                <tr>
                    <th class="text-gray-700 py-2 px-5 font-bold">Title</th>
                    <th class="text-gray-700 py-2 px-5 font-bold">Location</th>
                    <th class="text-gray-700 py-2 px-5 font-bold">Salary</th>
                    <th class="text-gray-700 py-2 px-5 font-bold">Type</th>
                    <th class="text-gray-700 py-2 px-5 font-bold">Category</th>
                    <th class="text-gray-700 py-2 px-5 font-bold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jobs as $job)
                    <tr class="border-b ">
                        <td class="px-5 py-2">
                            @if (request()->has('archived'))
                            <span>{{ $job->title }}</span>
                            @else
                            <a class="text-blue-700 hover:text-blue-500 font-bold"  href="jobs/{{$job->id}}">{{ $job->title }}</a>
                            @endif
                        </td>
                        <td class="px-5 py-2">{{ $job->location }}</td>
                        <td class="px-5 py-2">{{ $job->salary }}</td>
                        <td class="px-5 py-2">{{ $job->type }}</td>
                        <td class="px-5 py-2">{{ $job->category->name }}</td>
                        @if (request()->has('archived'))
                        <td class="px-5 py-2">
                            <form action="/jobs/{{ $job->id }}/restore" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="text-green-700 hover:text-green-500 font-semibold">↪️ Activate</button>
                            </form>
                        </td>
                        @else
                            <td class="px-5 py-2 flex space-x-10">
                                <a class="text-blue-900 hover:text-blue-500 font-semibold"
                                    href="/jobs/{{ $job->id }}/edit">✎ Edit</a>
                                <form action="/jobs/{{ $job->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-900 hover:text-red-500 font-semibold">🗃️ Archive</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr class="border-b ">
                        <td colspan="6" class="text-center text-lg px-5 py-2 text-gray-500">There are no {{ request()->has('archived') ? 'archived ' : '' }}jobs
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $jobs->links() }}
        </div>
    </div>



</x-app-layout>
