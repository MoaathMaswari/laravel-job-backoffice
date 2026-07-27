@php
    $admin = Auth::user()->role == 'admin';
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Update job - {{ $job->title }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6 max-w-3xl mx-auto my-10 rounded-lg bg-white">

        <div class="max-w-3xl p-2 mx-auto rounded-xl">
            <form class="mx-5"
                action={{ route('jobs.update', ['job' => $job->id, 'fromShow' => request('fromShow')]) }}
                method="POST">
                @csrf
                @method('PATCH')

                <div class="bg-gray-100 shadow-sm p-5 rounded-lg">
                    <h3 class="text-lg font-bold text-black">Job Details</h3>
                    <p class="text-sm text-gray-500 mb-3">Enter job details</p>

                    <label for="title">Tilte</label>
                    <input value="{{ old('title', $job->title) }}" type="text"
                        class="{{ $errors->has('title') ? 'outline-red-600' : 'outline-none' }} outline-1 outline my-2 w-full border-gray-300 rounded-lg block"
                        name=title id='title'>
                    @error('title')
                        <p class="text-red-700 text-sm font-bold">{{ $message }}</p>
                    @enderror

                    <label for="location">Location</label>
                    <input value="{{ old('location', $job->location) }}" type="text"
                        class="{{ $errors->has('location') ? 'outline-red-600' : 'outline-none' }} outline-1 outline my-2 w-full border-gray-300 rounded-lg block"
                        name=location id='location'>
                    @error('location')
                        <p class="text-red-700 text-sm font-bold">{{ $message }}</p>
                    @enderror

                    <label for="salary">Salary</label>
                    <input value="{{ old('salary', $job->salary) }}" type="number"
                        class="{{ $errors->has('salary') ? 'outline-red-600' : 'outline-none' }} outline-1 outline my-2 w-full border-gray-300 rounded-lg block"
                        name=salary id='salary'>
                    @error('salary')
                        <p class="text-red-700 text-sm font-bold">{{ $message }}</p>
                    @enderror

                    {{-- to be deletd later --}}
                    <label for="company_id">Company</label>
                    @if ($admin)
                        <select class="mb-3 block w-full border-gray-300 rounded-lg" name="company_id" id="company_id">
                            @foreach ($companies as $company)
                                <option {{ old('company_id', $job->company->id) == $company->id ? 'selected' : '' }}
                                    value="{{ $company->id }}">{{ $company->name }}</option>
                            @endforeach
                        </select>
                        @else
                        <select class="mb-3 block w-full border-gray-300 rounded-lg" name="company_id" id="company_id">
                                <option selected
                                    value="{{ Auth::user()->companies[0]->id }}">{{ Auth::user()->companies[0]->name }}</option>
                        </select>
                    @endif
                    @error('company_id')
                        <p class="text-red-700 text-sm font-bold">{{ $message }}</p>
                    @enderror

                    <label for="type">Type</label>
                    <select class="mb-3 block w-full border-gray-300 rounded-lg" name="type" id="type">
                        @foreach ($types as $type)
                            <option {{ old('type', $job->type) == $type ? 'selected' : '' }}
                                value="{{ $type }}">{{ $type }}</option>
                        @endforeach
                    </select>
                    @error('type')
                        <p class="text-red-700 text-sm font-bold">{{ $message }}</p>
                    @enderror

                    <label for="category">Category</label>
                    <select class="mb-3 block w-full border-gray-300 rounded-lg" name="category_id" id="category">
                        @foreach ($categories as $category)
                            <option {{ old('category_id', $job->category->id) == $category->id ? 'selected' : '' }}
                                value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="text-red-700 text-sm font-bold">{{ $message }}</p>
                    @enderror

                    <label for="description">Description</label>
                    <textarea rows="5"
                        class="{{ $errors->has('description') ? 'outline-red-600' : 'outline-none' }} outline-1 outline my-2 w-full border-gray-300 rounded-lg block"
                        name=description id='description'>{{ old('description', $job->description) }}</textarea>
                    @error('description')
                        <p class="text-red-700 text-sm font-bold">{{ $message }}</p>
                    @enderror

                </div>

                <div class="flex justify-end items-center mt-4">
                    <a href="/jobs" class="font-bold cursor-pointer text-gray-800 hover:text-gray-600">Cancel</a>
                    <button class="bg-green-700 hover:bg-green-500 text-white font-bold px-5 py-2 ml-5 rounded-md"
                        type="submit">Edit
                        Job
                    </button>
                </div>
            </form>
        </div>
    </div>




</x-app-layout>
