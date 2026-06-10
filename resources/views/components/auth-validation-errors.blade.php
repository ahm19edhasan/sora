@props(['errors'])


<!-- <span aria-hidden="true">&times;</span> -->


@if ($errors->any())
<div {{ $attributes }} class="alert alert-warning alert-dismissible fade show" role="alert">
    <div class="font-medium text-red-600">
        {{ __('Whoops! Something went wrong.') }}
    </div>
    
    <ul class="mt-3 list-disc list-inside text-sm text-red-600" style="list-style: none;">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif