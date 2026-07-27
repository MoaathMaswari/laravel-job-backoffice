<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $application->user->name }} <span class="text-gray-500 text-base">applied to</span>
                {{ $application->job->title }} -
                <span class="text-gray-400">application
                    (
                    <span
                        class="{{ $application->status == 'Accepted'
                            ? 'text-green-400'
                            : ($application->status == 'Rejected'
                                ? 'text-red-400'
                                : 'text-black') }}">
                        {{ $application->status }}
                    </span>
                    )
                </span>
            </h2>
            <div>
                <a class="text-gray-700 hover:text-gray-300 font-bold"
                    href="{{ url()->previous() == url()->current() ? '/' : url()->previous() }}">←
                    Back</a>
            </div>
        </div>

    </x-slot>

    <x-fail-message />



    <div class="p-5 text-lg overflow-x-auto mt-5 mx-10 bg-white rounded-lg shadow">

        <h1 class="text-xl font-bold mb-2">Application Information:</h1>
        <p class="text-sm"><span class="font-bold">Applicant name:</span> {{ $application->user->name }}</p>
        <p class="text-sm"><span class="font-bold">Job:</span>
            <a class="text-blue-700 hover:text-blue-500 font-bold"
                href="/jobs/{{ $application->job->id }}">{{ $application->job->title }}
            </a>
        </p>
        <p class="text-sm"><span class="font-bold">Job disciption:</span></p>
        <p class="text-sm mb-2">{{ $application->job->description }}</p>
        <p class="text-sm"><span class="font-bold">Company:</span>
            <a class="text-blue-700 hover:text-blue-500 font-bold"
                href="/companies/{{ $application->job->company->id }}">{{ $application->job->company->name }}
            </a>
        </p>
        <p class="text-sm"><span class="font-bold">Status:</span><span
                class="text-md font-semibold {{ $application->status == 'Accepted'
                    ? 'text-green-500'
                    : ($application->status == 'Rejected'
                        ? 'text-red-500'
                        : 'text-black') }}"> {{ $application->status }}</span>
        </p>
        <p class="text-sm"><span class="font-bold">AI score:</span> {{ $application->ai_score }}</p>

        <p class="text-sm"><span class="font-bold">AI feedback:</span></p>
        <p class="text-sm mb-2"> {{ $application->ai_feedback }}</p>
        <p class="text-sm"><span class="font-bold">Resume:</span>
            <a class="text-blue-700 hover:text-blue-500 font-bold"
            href="/pdfview?file_url={{$application->resume->file_url}}" target="_blank">{{ $application->resume->file_name }}
            </a>
        </p>

        <div class="flex items-center justify-end space-x-5">
            <a class="bg-blue-900 hover:bg-blue-500 text-white text-sm px-5 py-2 rounded-lg font-semibold"
                href={{ route('applications.edit', ['application' => $application->id, 'fromShow' => true]) }}>Edit
                Application Status
            </a>
            <form action="/applications/{{ $application->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button
                    class="bg-red-900 hover:bg-red-500 text-sm text-white px-5 py-2 rounded-lg font-semibold">Archive</button>
            </form>

        </div>

        <h1 class="text-xl font-bold">Reusme:</h1>

        <p class="text-sm"><span class="font-bold">Summary:</span></p>
        <p class="text-sm mb-2">{{ $application->resume->summary }}</p>

        <p class="text-sm"><span class="font-bold">Experience:</span></p>
        <p class="text-sm mb-2"> {{ $application->resume->experience }}</p>

        <p class="text-sm"><span class="font-bold">Skills:</span></p>
        <p class="text-sm mb-2"> {{ $application->resume->skills }}</p>

        <p class="text-sm"><span class="font-bold">Education:</span></p>
        <p class="text-sm mb-2"> {{ $application->resume->education }}</p>


    </div>



</x-app-layout>
