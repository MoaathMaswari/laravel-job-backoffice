@php
    $admin = Auth::user()->role == 'admin';
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12 px-6">
        <div class="grid grid-cols-3 text-center gap-6">

            <div class="bg-white p-6 overflow-hidden rounded-3xl shadow-lg">
                <h3 class=" text-lg text-gray-600">Active Usere</h3>
                <h1 class="text-3xl text-indigo-800 py-2 font-semibold">{{ $data['activeUsers'] }}</h1>
                <p class="text-gray-400">Last month</p>
            </div class="bg-white">

            <div class="bg-white p-6 overflow-hidden rounded-3xl shadow-lg">
                <h3 class=" text-lg text-gray-600">Active Job Offers</h3>
                <h1 class="text-3xl text-indigo-800  py-2 font-semibold">{{ $data['activeJobs'] }}</h1>
                <p class="text-gray-400">All time</p>
            </div>

            <div class="bg-white p-6 overflow-hidden rounded-3xl shadow-lg">
                <h3 class=" text-lg text-gray-600">Total Applications</h3>
                <h1 class="text-3xl text-indigo-800  py-2 font-semibold">{{ $data['activeApplications'] }}</h1>
                <p class="text-gray-400">All time</p>
            </div>

        </div>


        <div class="bg-white rounded-3xl w-full my-6 p-6 shadow-lg">
            <h3 class="mb-5">Most Apllied Jobs</h3>

            <table class="w-full divide-y-2">
                <thead class="text-left uppercase  text-gray-400">
                    <tr>
                        <th class="py-3">Job Title</th>
                        @if ($admin)
                        <th>Company</th>
                        @endif
                        <th class="text-center">Total Applications</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2">
                    @foreach ($data['mostAppliedJobs'] as $job)
                        <tr class="py-3">
                            <td class="py-2">{{ $job->title }}</td>
                            @if ($admin)
                            <td>{{ $job->company->name }}</td>
                            @endif
                            <td class="text-center">{{ $job->totalCount }}</td>
                        </tr>
                    @endforeach


                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-3xl w-full my-6 p-6 shadow-lg">
            <h3 class="mb-5">Top Converting Jobs</h3>

            <table class="w-full divide-y-2">
                <thead class="text-left uppercase  text-gray-400">
                    <tr>
                        <th class="py-3">Job Title</th>
                        <th class="text-center">Views</th>
                        <th class="text-center">Applications</th>
                        <th class="text-center">Conversion Rate</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2">
                    @foreach ($data['jobConversionRates'] as $job)
                        <tr class="py-3">
                            <td class="py-2">{{$job->title}}</td>
                            <td class="text-center">{{$job->views}}</td>
                            <td class="text-center">{{$job->totalCount}}</td>
                            <td class="text-center">{{$job->rate}}%</td>
                        </tr>
                    @endforeach



                </tbody>
            </table>
        </div>




    </div>
</x-app-layout>
