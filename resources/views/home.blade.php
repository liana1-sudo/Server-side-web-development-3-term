@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
<div class="bg-white p-8 rounded-xl shadow-md text-center max-w-2xl mx-auto border border-gray-100">
    <h1 class="text-3xl font-extrabold text-indigo-900 mb-4">Добро пожаловать!</h1>
    <p class="text-gray-600 text-lg leading-relaxed">
        Это главная страница учебного веб-сайта по предмету «Серверная веб-разработка».
        В будущем здесь будет отображаться актуальный список новостей.
    </p>
</div>
@endsection
