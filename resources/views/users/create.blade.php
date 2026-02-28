<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Users / Create') }}
            </h2>
            <a href="{{route('users.index')}}" class="px-3 py-3 text-sm text-white rounded-md bg-slate-700">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{route('users.store')}}" method="POST">
                        @csrf
                        {{-- @method('PUT') --}}
                        {{-- <input type="hidden" name="id" value="{{$role->id}}" id=""> --}}
                        <div>
                            <label for="" class="text-lg font-medium">Name <span class="text-red-400">*</span></label>
                            <div class="my-3 ">
                                <input placeholder="Enter Name" type="text" value="{{old('name')}}"
                                    class="w-1/2 border-gray-300 rounded-lg shadow-sm " name="name" id="">
                            </div>
                            @error('name')
                            <span class="font-medium text-red-400">{{$message}}</span>
                            @enderror

                        </div>
                        <div>
                            <label for="" class="text-lg font-medium">Email <span class="text-red-400">*</span></label>
                            <div class="my-3 ">
                                <input placeholder="Enter email" type="email" value="{{old('email')}}"
                                    class="w-1/2 border-gray-300 rounded-lg shadow-sm " name="email" id="">
                            </div>
                            @error('email')
                            <span class="font-medium text-red-400">{{$message}}</span>
                            @enderror

                        </div>
                        <div>
                            <label for="" class="text-lg font-medium">Password <span
                                    class="text-red-400">*</span></label>
                            <div class="my-3 ">
                                <input placeholder="Enter password" type="password" value="{{old('password')}}"
                                    class="w-1/2 border-gray-300 rounded-lg shadow-sm " name="password" id="">
                            </div>
                            @error('password')
                            <span class="font-medium text-red-400">{{$message}}</span>
                            @enderror

                        </div>
                        <div>
                            <label for="" class="text-lg font-medium">Confirm Password <span
                                    class="text-red-400">*</span></label>
                            <div class="my-3 ">
                                <input placeholder="Conform your password" type="password"
                                    value="{{old('confirm_password')}}"
                                    class="w-1/2 border-gray-300 rounded-lg shadow-sm " name="confirm_password" id="">
                            </div>
                            @error('confirm_password')
                            <span class="font-medium text-red-400">{{$message}}</span>
                            @enderror

                        </div>
                        <div class="grid grid-cols-4 mb-4">
                            @if ($roles->isNotEmpty())
                            @foreach ($roles as $role)

                            <div class="mt-3">
                                {{-- {{($hasRoles->contains($role->id)) ? "checked" : "" }} --}}
                                <input type="checkbox" class="rounded" name="role[]" id="role-{{$role->id}}"
                                    value="{{$role->name}}" />
                                <label for="role-{{$role->id}}">{{$role->name}}</label>
                            </div>
                            @endforeach
                            @endif
                        </div>

                        <button class="px-5 py-3 text-sm text-white rounded-md bg-slate-700"
                            type="submit">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>