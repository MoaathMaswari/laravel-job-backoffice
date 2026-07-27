<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $job->title }}
            </h2>
            <div>
                <a class="text-gray-700 hover:text-gray-300 font-bold"
                    href="{{ url()->previous() == url()->current() ? '/' : url()->previous() }}">←
                    Back</a>
            </div>
        </div>

    </x-slot>


    <div class="p-5 text-lg overflow-x-auto mt-5 mx-10 bg-white rounded-lg shadow">

        <h1 class="text-xl font-bold mb-2">Job information:</h1>
        <p class="text-sm"><span class="font-bold">Title:</span> {{ $job->title }}</p>
        <p class="text-sm"><span class="font-bold">Disciption:</span></p>
        <p class="text-sm mb-2">{{ $job->description }}</p>
        <p class="text-sm"><span class="font-bold">Location:</span> {{ $job->location }}</p>
        <p class="text-sm"><span class="font-bold">Salary:</span> {{ $job->salary }}</p>
        <p class="text-sm"><span class="font-bold">Type:</span> {{ $job->type }}</p>
        <p class="text-sm"><span class="font-bold">Category:</span> {{ $job->category->name }}</p>





        <h1 class="text-xl font-bold mt-2">Company:</h1>
        <p class="text-md"><a class="text-blue-700 hover:text-blue-500 font-bold"
                href="/companies/{{ $job->company->id }}"> {{ $job->company->name }}</a> </p>

        <div class="flex items-center justify-end space-x-5">
            <a class="bg-blue-900 hover:bg-blue-500 text-white text-sm px-5 py-2 rounded-lg font-semibold"
                href={{ route('jobs.edit', ['job' => $job->id, 'fromShow' => true]) }}>Edit</a>
            <form action="/jobs/{{ $job->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button
                    class="bg-red-900 hover:bg-red-500 text-sm text-white px-5 py-2 rounded-lg font-semibold">Archive</button>
            </form>

        </div>

    </div>

    <div class="p-5 overflow-x-auto mt-5 mx-10 bg-white rounded-lg shadow">

        <h1 class="text-xl font-bold mb-2">Job Applications:</h1>

        <table class="min-w-full text-sm rounded-lg shadow-lg bg-gray-100">
            <thead class="bg-gray-200">
                <tr>
                    <th class="font-bold text-left px-5 py-2">Applicant Name</th>
                    <th class="font-bold text-left px-5 py-2">AI Score</th>
                    <th class="font-bold text-left px-5 py-2">Status</th>
                    <th class="font-bold text-left px-5 py-2">Actions</th>
                </tr>

            </thead>
            <tbody>

                @forelse ($job->applications as $application)
                    <tr>
                        <td class="px-5 py-2">{{ $application->user->name }}</td>
                        <td class="px-5 py-2">{{ $application->ai_score }}</td>
                        <td class="px-5 py-2">{{ $application->status }}</td>


                        <td class="px-5 py-2"><a class="text-blue-700 hover:text-blue-500"
                                href="/applications/{{ $application->id }}">View application</a>
                    </tr>

                @empty
                    <tr>
                        <td colspan="4" class="px-5 text-center py-2 text-lg text-gray-600">
                            Job has no applications
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>



</x-app-layout>
