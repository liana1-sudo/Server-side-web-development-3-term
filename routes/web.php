<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;

//вызов метода index у MainController
Route::get('/', [MainController::class, 'index'])->name('home');

// Страница "О нас" 
Route::get('/about', function () {
    return view('about');
})->name('about');

// Страница "Контакты"
Route::get('/contacts', function () {
    $contactData = [
        'телефон' => '+7 (999) 123-45-67',
        'email' => 'kuznetsovaliana1@gmail.com',
        'адрес' => 'г. Москва, ул. Большая Семёновская, д. 38',
        'автор' => 'Кузнецова Лиана Эдуардовна (251-321)'
    ];
    return view('contacts', ['contactData' => $contactData]);
})->name('contacts');

// Маршрут для просмотра статьи / full_image
Route::get('/gallery/{id}', [MainController::class, 'gallery'])->name('gallery');