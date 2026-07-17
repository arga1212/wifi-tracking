@extends('layouts.app')

@section('title', 'Edit Access Point')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-bold text-gray-800">Edit Access Point</h1>
</div>
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <form method="POST" action="{{ route('access-points.update', $accessPoint) }}">
            @csrf @method('PUT')
            @include('access-points._form')
            <div class="flex items-center space-x-3 mt-6 pt-4 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 text-white text-sm font-medium rounded-lg px-5 py-2.5 hover:bg-blue-700">
                    <i class="fas fa-save mr-2"></i>Perbarui
                </button>
                <a href="{{ route('access-points.index') }}" class="text-gray-600 text-sm font-medium px-4 py-2.5 hover:text-gray-800">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
