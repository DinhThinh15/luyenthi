@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
        <h1 class="text-2xl font-bold text-yellow-500 text-center mb-6">Đăng nhập</h1>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-yellow-100 text-yellow-700 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="post" action="/login" class="space-y-4">
            @csrf

            <!-- Email -->
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-yellow-500">
                    <!-- Heroicon: Mail -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 12H8m0 0H5a2 2 0 00-2 2v6a2 2 0 002 2h14a2 2 0 002-2v-6a2 2 0 00-2-2h-3m0 0v6m0-6v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6" />
                    </svg>
                </span>
                <input 
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}"
                    placeholder="Email"
                    class="pl-10 pr-3 py-2 w-full border rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    required
                >
            </div>

            <!-- Password -->
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-yellow-500">
                    <!-- Heroicon: Lock Closed -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 11c1.104 0 2-.896 2-2V7a2 2 0 10-4 0v2c0 1.104.896 2 2 2zm-4 4h8v4H8v-4z" />
                    </svg>
                </span>
                <input 
                    type="password" 
                    name="password" 
                    placeholder="Mật khẩu"
                    class="pl-10 pr-3 py-2 w-full border rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    required
                >
            </div>

            <!-- Remember -->
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="remember" class="accent-yellow-500" {{ old('remember') ? 'checked' : '' }}> Ghi nhớ
            </label>

            <!-- Buttons -->
            <div class="flex items-center justify-between gap-3">
                <button type="submit" class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-4 py-2 rounded-lg transition">
                    Đăng nhập
                </button>
                <a href="/register" class="flex-1 text-yellow-500 border border-yellow-500 hover:bg-yellow-50 text-center px-4 py-2 rounded-lg transition">
                    Đăng ký
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
