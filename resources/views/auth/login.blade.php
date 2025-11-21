@extends('layouts.app')

@section('title','Masuk')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-semibold mb-4">Masuk</h2>
    <form method="POST" action="{{ url('login') }}">
        @csrf
        <div class="mb-3">
            <label class="block text-sm">Email</label>
            <input type="email" name="email" required class="w-full border p-2 rounded" />
        </div>
        <div class="mb-3">
            <label class="block text-sm">Kata Sandi</label>
            <input type="password" name="password" required class="w-full border p-2 rounded" />
        </div>
        <div class="flex justify-end">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded">Masuk</button>
        </div>
    </form>
</div>
@endsection
