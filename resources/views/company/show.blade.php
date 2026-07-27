@php
    $admin = Auth::user()->role == 'admin';
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $company->name }} company
            </h2>
            @if ($admin)
                <div>
                    <a class="text-gray-700 hover:text-gray-300 font-bold"
                        href="{{ url()->previous() == url()->current() ? '/' : url()->previous() }}">←
                        Back</a>
                </div>
            @endif

        </div>

    </x-slot>




    <div class="p-5 text-lg overflow-x-auto mt-5 mx-10 bg-white rounded-lg shadow">

        <h1 class="text-xl font-bold mb-2">Company information:</h1>
        <p class="text-sm"><span class="font-bold">Address:</span> {{ $company->address }}</p>
        <p class="text-sm"><span class="font-bold">Industry:</span> {{ $company->industry }}</p>
        <p class="text-sm"><span class="font-bold">Website:</span> <a
                class="text-blue-700 hover:text-blue-500 font-bold"
                href="{{ $company->website }}">{{ $company->website }}</a></p>

        <h1 class="text-xl font-bold my-2">Owner information:</h1>
        <p class="text-sm"><span class="font-bold">Name:</span> {{ $company->owner->name }} </p>
        <p class="text-sm"><span class="font-bold">Email:</span> {{ $company->owner->email }}</p>

        <div class="flex items-center justify-end space-x-5">
            <a class="bg-blue-900 hover:bg-blue-500 text-white text-sm px-5 py-2 rounded-lg font-semibold"
                href={{ $admin
                    ? route('companies.edit', ['company' => $company->id, 'fromShow' => true])
                    : route('my-company.edit', ['my_company' => $company->id, 'fromShow' => true]) }}>Edit</a>
            @if ($admin)
                <form action="/companies/{{ $company->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button
                        class="bg-red-900 hover:bg-red-500 text-sm text-white px-5 py-2 rounded-lg font-semibold">Archive</button>
                </form>
            @endif


        </div>

    </div>

    <div class="p-5 overflow-x-auto mt-5 mx-10 bg-white rounded-lg shadow">

        <h1 class="text-xl font-bold mb-2">Company jobs:</h1>

        <table class="min-w-full text-sm rounded-lg shadow-lg bg-gray-100">
            <thead class="bg-gray-200">
                <tr>
                    <th class="font-bold text-left px-5 py-2">Title</th>
                    <th class="font-bold text-left px-5 py-2">Type</th>
                    <th class="font-bold text-left px-5 py-2">Location</th>
                    <th class="font-bold text-left px-5 py-2">Salary</th>
                    <th class="font-bold text-left px-5 py-2">Job</th>
                    {{-- <th class="font-bold text-left px-5 py-2">Applications</th> --}}
                </tr>

            </thead>
            <tbody>

                @forelse ($company->jobs as $job)
                    <tr>
                        <td class="px-5 py-2">{{ $job->title }}</td>
                        <td class="px-5 py-2">{{ $job->type }}</td>
                        <td class="px-5 py-2">{{ $job->location }}</td>
                        <td class="px-5 py-2">{{ $job->salary }}$</td>
                        <td class="px-5 py-2"><a class="text-blue-700 hover:text-blue-500"
                                href="/jobs/{{ $job->id }}">View job</a>
                            {{-- <td class="px-5 py-2"><a class="text-blue-700 hover:text-blue-500"
                                href="/jobs/{{ $job->id }}/applications">View job appications</a>
                        </td> --}}
                    </tr>





                @empty
                    <tr>
                        <td class="px-5 py-2 text-lg text-gray-500">
                            Company has no jobs
                        </td>
                    </tr>




                    {{--
                    <p><span class="font-bold">Title:</span> {{ $job->tilte }}</p>
                    <p><span class="font-bold">Description:</span> {{ $job->description }}</p>
                    <p><span class="font-bold">Location:</span> {{ $job->location }}</p>
                    <p><span class="font-bold">Salary:</span> {{ $job->salary }}</p>
                    <p class="mb-5"><span class="font-bold">Type:</span> {{ $job->type }}</p> --}}
                @endforelse
            </tbody>
        </table>

    </div>



</x-app-layout>
