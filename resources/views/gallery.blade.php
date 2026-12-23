@extends('layouts.app')

@section('title', $article['name'])

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-md overflow-hidden p-8 border border-gray-100">
    <a href="{{ route('home') }}" class="text-indigo-600 font-medium hover:underline inline-block mb-6">
        ← Вернуться на главную
    </a>

    <div class="mb-4">
        <span class="text-sm font-semibold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">
            {{ $article['date'] }}
        </span>
    </div>

    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-6">
        {{ $article['name'] }}
    </h1>

    <div class="mb-8 rounded-lg overflow-hidden bg-gray-100 shadow-inner flex items-center justify-center">
        <img src="{{ asset($article['full_image']) }}" 
             alt="{{ $article['name'] }}" 
             class="w-full max-h-[500px] object-cover"
             onerror="this.src='https://via.placeholder.com/800x450?text=Full+Image';">
    </div>

    <div class="prose max-w-none text-gray-700 leading-relaxed text-lg">
        <p>{{ $article['desc'] }}</p>
    </div>
</div>
@endsection
