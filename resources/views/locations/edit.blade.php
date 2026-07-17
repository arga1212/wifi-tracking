@extends('layouts.app')

@section('title', 'Edit Lokasi')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-bold text-gray-800">Edit Lokasi</h1>
</div>
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <form method="POST" action="{{ route('locations.update', $location) }}">
            @csrf @method('PUT')
            @include('locations._form')
            <div class="flex items-center space-x-3 mt-6 pt-4 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 text-white text-sm font-medium rounded-lg px-5 py-2.5 hover:bg-blue-700">
                    <i class="fas fa-save mr-2"></i>Perbarui
                </button>
                <a href="{{ route('locations.index') }}" class="text-gray-600 text-sm font-medium px-4 py-2.5 hover:text-gray-800">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
