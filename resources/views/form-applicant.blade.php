@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto mt-10 bg-white p-6 shadow rounded">
    <h2 class="text-xl font-bold mb-4">Form Input Pelamar</h2>
    <form action="{{ route('applicants.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block mb-1">Nama</label>
            <input type="text" name="name" class="w-full border p-2 rounded" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1">Posisi</label>
            <select name="position" class="w-full border p-2 rounded" required>
                <option value="operator">Operator</option>
                <option value="staff">Staff</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="block mb-1">Divisi</label>
            <input type="text" name="division" class="w-full border p-2 rounded" required>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Submit</button>
    </form>
</div>
@endsection
