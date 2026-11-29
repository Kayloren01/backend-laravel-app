@extends ('layouts.app')

@section ('title', 'Галерея')

@push ('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/gallery.css') }}" />
@endpush

@section ('content')
    <img class="full_image" src="{{  asset("images/" . $image_name) }}" />
@endsection
