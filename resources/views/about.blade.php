@extends('layouts.app')

@section('title', 'О нас')

@section('content')
<div class="bg-white p-8 rounded-xl shadow-md max-w-3xl mx-auto border border-gray-100">
    <h1 class="text-3xl font-extrabold text-indigo-900 mb-4">О проекте</h1>
    <p class="text-gray-600 text-lg leading-relaxed mb-4">
        Данная платформа разработана в рамках лабораторных работ по серверной веб-разработке. 
        Мы изучаем работу с маршрутизатором (Route) и шаблонизатором Blade во фреймворке Laravel.
    </p>
    <p class="text-gray-600 text-lg leading-relaxed">
        Макет страницы включает единый Header с навигацией, Footer с данными студента и динамическую подгрузку страниц.
    </p>
</div>
@endsection
