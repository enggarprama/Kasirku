@extends('layout')

@section('content')
<div class="max-w-sm mx-auto mt-12">
  <div class="text-center mb-4">
    <div class="text-4xl">🧾</div>
    <h1 class="text-xl font-bold">KasirKu</h1>
    <p class="text-sm text-slate-500">Silakan login untuk melanjutkan</p>
  </div>

  <form method="POST" action="{{ route('login') }}" class="bg-white rounded-xl shadow-sm border p-5 space-y-3">
    @csrf
    <label class="block text-xs">Email
      <input type="email" name="email" value="{{ old('email') }}" autofocus
             class="w-full border rounded-lg px-3 py-2 text-sm mt-1">
    </label>
    <label class="block text-xs">Password
      <input type="password" name="password" class="w-full border rounded-lg px-3 py-2 text-sm mt-1">
    </label>
    <label class="flex items-center gap-2 text-xs">
      <input type="checkbox" name="remember"> Ingat saya
    </label>
    <button class="w-full py-2.5 rounded-lg font-semibold bg-emerald-600 text-white">Masuk</button>
  </form>

  <div class="mt-4 text-xs text-slate-500 bg-white border rounded-xl p-3 space-y-1">
    <div class="font-semibold">Akun demo:</div>
    <div>Admin: admin@kasirku.test / password</div>
    <div>Kasir: kasir@kasirku.test / password</div>
  </div>
</div>
@endsection
