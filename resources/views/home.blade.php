@extends('layouts.app')

@section('title', 'Главная — Список статей')

@section('content')
<div class="max-w-6xl mx-auto">
    <h1 class="text-3xl font-extrabold text-indigo-900 mb-8 text-center">Новости и статьи</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($articles as $id => $article)
            <div class="bg-white rounded-xl shadow-md overflow-hidden flex flex-col border border-gray-100 hover:shadow-lg transition">
                <a href="{{ route('gallery', ['id' => $id]) }}" class="block overflow-hidden h-48 bg-gray-100 flex items-center justify-center">
                    <img src="{{ asset($article['preview_image']) }}"
                         alt="{{ $article['name'] }}"
                         class="w-full h-full object-cover hover:scale-105 transition duration-300"
                         onerror="this.src='https://via.placeholder.com/400x250?text=Preview';">
                </a>

                <div class="p-5 flex-grow flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full">
                            {{ $article['date'] }}
                        </span>
                        <h2 class="text-xl font-bold text-gray-900 mt-3 mb-2 leading-snug">
                            {{ $article['name'] }}
                        </h2>
                        <p class="text-gray-600 text-sm mb-4">
                            {{ $article['shortDesc'] ?? \Illuminate\Support\Str::limit($article['desc'], 100) }}
                        </p>
                    </div>

                    <a href="{{ route('gallery', ['id' => $id]) }}"
                       class="text-indigo-600 font-semibold hover:text-indigo-800 text-sm inline-flex items-center">
                        Подробнее (галерея) →
                    </a>
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-center col-span-3">Статей пока нет.</p>
        @endforelse
    </div>
</div>
@endsection
