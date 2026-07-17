@extends('layouts.app')
@section('title', 'Profil')
@section('content')
<div class="max-w-2xl"><div class="mb-6"><h1 class="text-xl font-bold text-slate-900">Profil</h1><p class="mt-1 text-sm text-slate-500">Perbarui informasi akun Anda.</p></div><form method="post" action="{{ route('profile.update') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">@csrf @method('put')<label class="block text-sm font-medium text-slate-700">Nama<input name="name" value="{{ old('name', $user->name) }}" required class="mt-1.5 w-full rounded-xl border-slate-200 px-3 py-2.5"></label>@error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror<p class="mt-5 text-sm text-slate-500">Email: <span class="font-medium text-slate-700">{{ $user->email }}</span></p><button class="mt-6 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Simpan perubahan</button></form></div>
@endsection
