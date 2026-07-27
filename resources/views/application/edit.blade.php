<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Update application status
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6 max-w-3xl mx-auto my-10 rounded-lg bg-white">

        <div class="max-w-3xl p-2 mx-auto rounded-xl">
            <form class="mx-5"
                action={{ route('applications.update', ['application' => $application->id, 'fromShow' => request('fromShow')]) }}
                method="POST">
                @csrf
                @method('PATCH')

                <div class="bg-gray-100 shadow-sm p-5 rounded-lg">
                    <h3 class="text-lg font-bold text-black">Application Details</h3>

k
                    <h3 class="text-gray-600 font-semibold text-sm">Job</h3>
                    <p class="mb-2">{{ $application->job->title }}</p>
                    <h3 class="text-gray-600 font-semibold text-sm">Company</h3>
                    <p class="mb-2">{{ $application->job->company->name }}</p>
                    <h3 class="text-gray-600 font-semibold text-sm">AI Score</h3>
                    <p class="mb-2">{{ $application->ai_score }}</p>
                    <h3 class="text-gray-600 font-semibold text-sm">AI Feedback</h3>
                    <p class="mb-5">{{ $application->ai_feedback }}</p>

                    <h3 class=" mb-2text-gray-600 font-semibold text-sm">Application Status</h3>
                    <select class="mb-3 block w-full border-gray-300 rounded-lg" name="status">
                        <option {{ old('status', $application->status) == 'Pending' ? 'selected' : '' }}
                            value="Pending">Pending</option>
                        <option {{ old('status', $application->status) == 'Rejected' ? 'selected' : '' }}
                            value="Rejected">Rejected</option>
                        <option {{ old('status', $application->status) == 'Accepted' ? 'selected' : '' }}
                            value="Accepted">Accepted</option>
                    </select>
                    @error('status')
                        <p class="text-red-700 text-sm font-bold">{{ $message }}</p>
                    @enderror

                </div>

                <div class="flex justify-end items-center mt-4">
                    <a href="/applications"
                        class="font-bold cursor-pointer text-gray-800 hover:text-gray-600">Cancel</a>
                    <button class="bg-green-700 hover:bg-green-500 text-white font-bold px-5 py-2 ml-5 rounded-md"
                        type="submit">Edit
                        Application Status
                    </button>
                </div>
            </form>
        </div>
    </div>




</x-app-layout>
