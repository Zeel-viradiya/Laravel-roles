<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('articles / Create') }}
            </h2>
            <a href="{{route('articles.index')}}" class="px-3 py-3 text-sm text-white rounded-md bg-slate-700">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{route('articles.store')}}" method="POST">
                        @csrf

                        <div class="my-3 ">
                            <label for="" class="text-lg font-medium">Title <span class="text-red-400">*</span></label>
                            <div>
                                <input placeholder="Enter title" type="text" value="{{old('title')}}"
                                    class="w-1/2 border-gray-300 rounded-lg shadow-sm " name="title" id="">
                            </div>
                            @error('title')
                            <span class="font-medium text-red-400">{{$message}}</span>
                            @enderror

                        </div>
                        <div class="my-3 ">
                            <label for="" class="text-lg font-medium">Text <span class="text-red-400">*</span></label>
                            <div>
                                <textarea class="w-1/2 border-gray-300 rounded-lg shadow-sm " name="text" rows="5"
                                    cols="10" placeholder="This is my text" id="">{{old('text')}}</textarea>
                            </div>
                            @error('text')
                            <span class="font-medium text-red-400">{{$message}}</span>
                            @enderror

                        </div>
                        <div class="my-3 ">
                            <label for="" class="text-lg font-medium">Author <span class="text-red-400">*</span></label>
                            <div>
                                <input placeholder="{{ Auth::user()->name }}" type="text"
                                    value="{{ Auth::user()->name }}" class="w-1/2 border-gray-300 rounded-lg shadow-sm "
                                    name="author" disabled readonly>
                                <input type="hidden" value="{{ Auth::user()->name }}"
                                    class="w-1/2 border-gray-300 rounded-lg shadow-sm " name="author">
                            </div>
                            @error('author')
                            <span class="font-medium text-red-400">{{$message}}</span>
                            @enderror

                        </div>
                        <button class="px-5 py-3 text-sm text-white rounded-md bg-slate-700"
                            type="submit">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>