<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Roles / Create') }}
            </h2>
            <a href="{{route('role.index')}}" class="bg-slate-700 text-sm rounded-md text-white px-3 py-3">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{route('role.store')}}" method="POST">
                        @csrf
                        <div>
                            <label for="" class="text-lg font-medium">Name <span class="text-red-400">*</span></label>
                            <div class="my-3 ">
                                <input placeholder="Enter Name" type="text" value="{{old('name')}}"
                                    class="border-gray-300 shadow-sm w-1/2 rounded-lg " name="name" id="">
                            </div>
                            @error('name')
                            <span class="text-red-400 font-medium">{{$message}}</span>
                            @enderror

                        </div>
                        <div class="grid grid-cols-4 mb-4">
                            @if ($permissions->isNotEmpty())
                            @foreach ($permissions as $permission)

                            <div class="mt-3">
                                <input type="checkbox" class="rounded" name="permission[]"
                                    id="permission-{{$permission->id}}" value="{{$permission->name}}" />
                                <label for="permission-{{$permission->id}}">{{$permission->name}}</label>
                            </div>
                            @endforeach
                            @endif
                        </div>

                        <button class="bg-slate-700 text-sm rounded-md px-5 py-3 text-white"
                            type="submit">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>