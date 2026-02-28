<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('roles') }}
            </h2>
            @can('create roles')
            <a href="{{route('role.create')}}" class="px-3 py-3 text-sm text-white rounded-md bg-slate-700">Create</a>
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
                        <th class="px-6 py-4 text-left">Permissions</th>
                        <th class="px-6 py-4 text-left" width=" 180">Created</th>
                        <th class="px-6 py-4 text-center" width=" 180">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @if ($roles->isNotEmpty())

                    @foreach ($roles as $role )
                    <tr class="border-b hover:bg-slate-50">
                        <td class="px-6 py-4 text-left">{{$roles->firstItem() + $loop->index }}</td>
                        <td class="px-6 py-4 text-left">{{$role->name}}</td>
                        <td class="px-6 py-4 text-left">
                            @foreach ($role->permissions as $pname)
                            <span>{{$pname->name}},</span>
                            @endforeach
                        </td>
                        <td class="px-6 py-4 text-left">{{ \Carbon\Carbon::parse($role->created_at)->format('d M,
                            Y')}}</td>
                        <td class="px-6 py-4 text-center ">
                            @can('edit roles')
                            <a href="{{route('role.edit',['id'=>$role->id])}}"
                                class="px-3 py-2 text-sm text-white rounded-md bg-slate-700 hover:bg-slate-500">Edit</a>
                            @endcan
                            @can('delete roles')
                            <a href="javascript:void(0);" onclick="deleterole({{$role->id}})"
                                class="px-3 py-2 text-sm text-white bg-red-600 rounded-md hover:bg-red-400 delete">Delete</a>
                            @endcan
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

                {{$roles->links('pagination::tailwind')}}
            </div>
        </div>
    </div>
    </div>
    </div>


    <x-slot name="script">

        <script type="text/javascript">
            function deleterole(id){
                    if(confirm("Are You Sure you want to delete?")){
                        $.ajax({
                            url: '{{route("role.delete")}}',
                            type: 'delete',
                            data: {id:id},
                            dataType:'json',
                            headers:{
                                'X-CSRF-TOKEN' : '{{ csrf_token() }}'
                            },
                            success: function(response){
                                window.location.href='{{route("role.index")}}';
                            },
                            error: function (xhr) {
                alert("Something went wrong!");
            }
                        });
                    }
                }
        </script>

    </x-slot>


</x-app-layout>