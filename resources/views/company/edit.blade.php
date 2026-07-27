@php
    $admin = Auth::user()->role == 'admin';
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Updatting {{ $company->name }} Company
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6 max-w-3xl mx-auto my-10 rounded-lg bg-white">

        <div class="max-w-3xl p-2 mx-auto rounded-xl">
            <form class="mx-5" action={{$admin ? route('companies.update', ['company' => $company->id , 'fromShow' => request('fromShow')])
            : route('my-company.update', ['my_company' => $company->id , 'fromShow' => request('fromShow')])}} method="POST">
                @csrf
                @method('PATCH')

                <div class="bg-gray-100 shadow-sm p-5 rounded-lg">
                    <h3 class="text-lg font-bold text-black">Company Details</h3>
                    <p class="text-sm text-gray-500 mb-3">Enter company details</p>

                    <label for="name">Name</label>
                    <input value="{{ old('name', $company->name)}}" type="text"
                        class="{{ $errors->has('name') ? 'outline-red-600' : 'outline-none' }} outline-1 outline my-2 w-full border-gray-300 rounded-lg block"
                        name=name id='name'>
                    @error('name')
                        <p class="text-red-700 text-sm font-bold">{{ $message }}</p>
                    @enderror

                    <label for="address">Address</label>
                    <input value="{{ old('address', $company->address) }}" type="text"
                        class="{{ $errors->has('address') ? 'outline-red-600' : 'outline-none' }} outline-1 outline my-2 w-full border-gray-300 rounded-lg block"
                        name=address id='address'>
                    @error('address')
                        <p class="text-red-700 text-sm font-bold">{{ $message }}</p>
                    @enderror

                    <label for="industry">Industry</label>
                    <select class="mb-3 block w-full border-gray-300 rounded-lg" name="industry" id="industry">
                        @foreach ($industries as $industry)
                            <option {{$industry == $company->industry ? 'selected' : ''}} value="{{ $industry }}">{{ $industry }}</option>
                        @endforeach
                    </select>
                    @error('industry')
                        <p class="text-red-700 text-sm font-bold">{{ $message }}</p>
                    @enderror

                    <label for="website">Website (optional)</label>
                    <input value="{{ old('website', $company->website) }}" type="text"
                        class="{{ $errors->has('website') ? 'outline-red-600' : 'outline-none' }} outline-1 outline my-2 w-full border-gray-300 rounded-lg block"
                        name=website id='website'>
                    @error('website')
                        <p class="text-red-700 text-sm font-bold">{{ $message }}</p>
                    @enderror

                </div>

                <div class="flex justify-end items-center mt-4">
                    <a href="{{ url()->previous() == url()->current() ? '/' : url()->previous() }}" class="font-bold cursor-pointer text-gray-800 hover:text-gray-600">Cancel</a>
                    <button class="bg-green-700 hover:bg-green-500 text-white font-bold px-5 py-2 ml-5 rounded-md"
                        type="submit">Edit
                        Company
                    </button>
                </div>
            </form>
        </div>
    </div>

</x-app-layout>
