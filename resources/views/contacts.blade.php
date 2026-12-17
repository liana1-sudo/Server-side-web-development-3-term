@extends('layouts.app')

@section('title', 'Контакты')

@section('content')
<div class="bg-white p-8 rounded-xl shadow-md max-w-xl mx-auto border border-gray-100">
    <h1 class="text-3xl font-extrabold text-indigo-900 mb-6">Контакты</h1>
    
    <div class="space-y-4">
        @foreach($contactData as $key => $value)
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg border border-gray-200">
                <span class="font-semibold text-gray-700 capitalize">{{ $key }}:</span>
                <span class="text-indigo-600 font-medium">{{ $value }}</span>
            </div>
        @endforeach
    </div>
</div>
@endsection
