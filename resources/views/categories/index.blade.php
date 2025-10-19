@extends('layouts.app')

@section('title', 'Catégories Vodoun')

@section('content')
<h1 class="text-2xl font-bold mb-4">Catégories Vodoun</h1>

<ul class="space-y-2">
    @foreach ($categories as $category)
        <li>
            <a href="{{ route('categories.songs', $category->id) }}" class="text-blue-600 hover:underline">
                {{ $category->name }}
            </a>
        </li>
    @endforeach
</ul>
@endsection
