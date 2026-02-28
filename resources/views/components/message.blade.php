@if (Session::has('success'))

<div class="bg-green-200 border-green-600 p-4 mb-3 rounded-sm shadow-sm text-green-600">
    {{Session::get('success')}}
</div>
@endif
@if (Session::has('error'))

<div class="bg-red-200 border-red-600 p-4 mb-3 rounded-sm shadow-sm text-red-600">
    {{Session::get('error')}}
</div>
@endif