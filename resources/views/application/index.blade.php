@php
    $admin = Auth::user()->role == 'admin';
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Jobs Applications {{ request()->has('archived') ? '(archived)' : '' }}
        </h2>
    </x-slot>

    <div class=" overflow-x-auto mt-2 mx-10">

        <x-success-message />
        <x-fail-message />

        <div class="flex items-center justify-end my-2">
            @if (request()->has('archived'))
                <a class="border border-transparent text-sm bg-gray-700 hover:bg-gray-500 text-white font-bold rounded-md px-5 py-2"
                    href="applications">
                    Active applications
                </a>
            @else
                <a class="border border-transparent text-sm bg-gray-700 hover:bg-gray-500 text-white font-bold rounded-md px-5 py-2"
                    href="{{ route('applications.index', ['archived' => true]) }}">
                    Archived applications
                </a>
            @endif

        </div>

        <table class="min-w-full text-sm rounded-lg shadow-lg bg-gray-100">
            <thead class="bg-gray-200">
                <tr>
                    <th class="font-bold text-left px-5 py-2">Applicant Name</th>
                    <th class="font-bold text-left px-5 py-2">Job Title</th>
                    @if ($admin)
                        <th class="font-bold text-left px-5 py-2">Company</th>
                    @endif
                    <th class="font-bold text-left px-5 py-2">AI Score</th>
                    <th class="font-bold text-left px-5 py-2">Status</th>
                    <th class="font-bold text-left px-5 py-2">Actions</th>
                </tr>

            </thead>
            <tbody>

                @forelse ($applications as $application)
                    <tr>
                        <td class="px-5 py-2">{{ $application->user->name }}</td>
                        <td class="px-5 py-2">
                            <a class="text-blue-700 hover:text-blue-500 font-bold"
                                href="jobs/{{ $application->job->id }}">{{ $application->job->title }}
                            </a>
                        </td>
                        @if ($admin)
                            <td class="px-5 py-2">
                                <a class="text-blue-700 hover:text-blue-500 font-bold"
                                    href="companies/{{ $application->job->company->id }}">{{ $application->job->company->name }}
                                </a>
                            </td>
                        @endif
                        <td class="px-5 py-2 ">{{ $application->ai_score }}</td>
                        <td
                            class="px-5 py-2
                                {{ $application->status == 'Accepted'
                                    ? 'text-green-500'
                                    : ($application->status == 'Rejected'
                                        ? 'text-red-500'
                                        : 'text-black') }}">
                            {{ $application->status }}
                        </td>



                        @if (request()->has('archived'))
                            <td class="px-5 py-2">
                                <form action="/applications/{{ $application->id }}/restore" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button class="text-green-700 hover:text-green-500 font-semibold">↪️
                                        Activate</button>
                                </form>
                            </td>
                        @else
                            <td class="px-5 py-2 flex space-x-10">
                                <a class="text-blue-700 hover:text-blue-500 font-bold text-lg underline-offset-4 underline"
                                    href="/applications/{{ $application->id }}">View application <span>→</span>
                                </a>

                                <form action="/applications/{{ $application->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-900 hover:text-red-500 font-semibold">🗃️ Archive</button>
                                </form>
                            </td>
                        @endif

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
        </table>

        <div class="mt-4">
            {{ $applications->links() }}
        </div>
    </div>



</x-app-layout>
