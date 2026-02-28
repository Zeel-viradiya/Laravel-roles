<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('users') }}
            </h2>
            @can('create users')

            <a href="{{route('users.create')}}" class="px-3 py-3 text-sm text-white rounded-md bg-slate-700">Create</a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <x-message></x-message>
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr class="border-b">
                        <th class="px-6 py-4 text-left" width=" 60">#</th>
                        <th class="px-6 py-4 text-left">Name</th>
                        <th class="px-6 py-4 text-left">Email</th>
                        <th class="px-6 py-4 text-left" width=" 180">Created</th>
                        <th class="px-6 py-4 text-center" width=" 180">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @if ($users->isNotEmpty())

                    @foreach ($users as $user )
                    <tr class="border-b hover:bg-slate-50">
                        <td class="px-6 py-4 text-left">{{$users->firstItem() + $loop->index }}</td>
                        <td class="px-6 py-4 text-left">{{$user->name}}</td>
                        {{-- <td class="px-6 py-4 text-left">
                            @foreach ($user->permissions as $pname)
                            <span>{{$pname->name}},</span>
                            @endforeach
                        </td> --}}
                        <td class="px-6 py-4 text-left">{{$user->email}}</td>
                        <td class="px-6 py-4 text-left">{{ \Carbon\Carbon::parse($user->created_at)->format('d M,
                            Y')}}</td>
                        <td class="px-6 py-4 text-center ">
                            <a href="{{route('users.edit',$user->id)}}"
                                class="px-3 py-2 text-sm text-white rounded-md bg-slate-700 hover:bg-slate-500">Edit</a>
                            <a href="javascript:void(0);" onclick="deleteuser({{$user->id}})"
                                class="px-3 py-2 text-sm text-white bg-red-600 rounded-md hover:bg-red-400 delete">Delete</a>
                        </td>

                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td class="px-6 py-3 text-center text-red-400" colspan="4"> No Data Found !</td>
                    </tr>
                    @endif
                </tbody>

            </table>
            <div class="my-3">

                {{$users->links('pagination::tailwind')}}
            </div>
        </div>
    </div>
    </div>
    </div>


    <x-slot name="script">

        <script type="text/javascript">
            function deleteuser(id){
                    if(confirm("Are You Sure you want to delete?")){
                        $.ajax({
            url: '{{route("users.delete")}}',
            type: 'POST', // ✅ change only this
            data: {
                id: id,
                _method: 'DELETE', // ✅ tell Laravel it's DELETE
                _token: '{{ csrf_token() }}'
            },
            dataType:'json',
                            success: function(response){
                                window.location.href='{{route("users.index")}}';
                            },
                            error: function (xhr) {
    console.log(xhr.responseText);
    alert(xhr.status + " : " + xhr.responseText);
}

                        });
                    }
                }
        </script>

    </x-slot>


</x-app-layout>