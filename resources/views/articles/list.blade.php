<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('articles') }}
            </h2>
            @can('create article')
            <a href="{{route('articles.create')}}"
                class="px-3 py-3 text-sm text-white rounded-md bg-slate-700">Create</a>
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
                        <th class="px-6 py-4 text-left">Title</th>
                        <th class="px-6 py-4 text-left">Text</th>
                        <th class="px-6 py-4 text-left">Author</th>
                        <th class="px-6 py-4 text-left" width=" 180">Created</th>
                        <th class="px-6 py-4 text-center" width=" 180">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @if ($articles->isNotEmpty())

                    @foreach ($articles as $article )
                    <tr class="border-b hover:bg-slate-50">
                        <td class="px-6 py-4 text-left">{{$articles->firstItem() + $loop->index }}</td>
                        <td class="px-6 py-4 text-left">{{$article->title}}</td>
                        <td class="px-6 py-4 text-left">{{$article->text}}</td>
                        <td class="px-6 py-4 text-left">{{$article->author}}</td>
                        <td class="px-6 py-4 text-left">{{ \Carbon\Carbon::parse($article->created_at)->format('d M,
                            Y')}}</td>
                        <td class="px-6 py-4 text-center ">
                            @can('edit article')
                            <a href="{{route('articles.edit',['id'=>$article->id])}}"
                                class="px-3 py-2 text-sm text-white rounded-md bg-slate-700 hover:bg-slate-500">Edit</a>
                            @endcan
                            @can('delete article')
                            <a href="javascript:void(0);" onclick="deletearticle({{$article->id}})"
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

                {{$articles->links('pagination::tailwind')}}
            </div>
        </div>
    </div>
    </div>
    </div>


    <x-slot name="script">

        <script type="text/javascript">
            function deletearticle(id){
                    if(confirm("Are You Sure you want to delete?")){
                        $.ajax({
                            url: '{{route("articles.delete")}}',
                            type: 'delete',
                            data: {id:id},
                            dataType:'json',
                            headers:{
                                'X-CSRF-TOKEN' : '{{ csrf_token() }}'
                            },
                            success: function(response){
                                window.location.href='{{route("articles.index")}}';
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