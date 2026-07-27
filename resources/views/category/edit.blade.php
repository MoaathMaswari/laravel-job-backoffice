<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Job Category
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <div class="bg-white max-w-3xl p-2 shadow-md mx-auto rounded-xl">
            <form class="mx-5 my-5" action="/categories/{{$category->id}}" method="POST">
                @csrf
                @method('PATCH')
                <label class="font-bold" for="name">Category Name</label>
                <input value="{{old('name', $category->name)}}" type="text" class="{{$errors->has('name') ? 'outline-red-600' : 'outline-none'}} outline-1 outline my-2 w-full border-gray-300 rounded-lg block" name=name id='name'>
                @error('name')
                    <p class="text-red-700 text-sm font-bold">{{ $message }}</p>
                @enderror

                <div class="flex justify-end items-center mt-4">
                    <a href="/categories" class="font-bold cursor-pointer text-gray-800 hover:text-gray-600">Cancel</a>
                    <button class="bg-blue-700 hover:bg-blue-500 text-white font-bold px-5 py-2 ml-5 rounded-md"
                        type="submit">Edit
                        Category
                    </button>
                </div>
            </form>
        </div>
    </div>




</x-app-layout>
