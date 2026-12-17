<?php

use Illuminate\Support\Facades\Route;

// Главная страница
Route::get('/', function () {
    return view('home');
})->name('home');

// Страница "О нас"
Route::get('/about', function () {
    return view('about');
})->name('about');

// Страница "Контакты" с отправкой массива данных методом view
Route::get('/contacts', function () {
    $contactData = [
        'телефон' => '+7 (999) 123-45-67',
        'email' => 'kuznetsovaliana1@gmail.com',
        'адрес' => 'г. Москва, ул. Большая Семёновская, д. 38',
        'автор' => 'Кузнецова Лиана Эдуардовна (251-321)'
    ];

    return view('contacts', ['contactData' => $contactData]);
})->name('contacts');
