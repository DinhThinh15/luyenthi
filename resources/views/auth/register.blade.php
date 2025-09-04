@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
        <h1 class="text-2xl font-bold text-yellow-500 text-center mb-6">Đăng ký</h1>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-yellow-100 text-yellow-700 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="post" action="/register" class="space-y-4">
            @csrf

            <input 
                type="text" 
                name="name" 
                value="{{ old('name') }}" 
                placeholder="Tên"
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                required
            >

            <input 
                type="email" 
                name="email" 
                value="{{ old('email') }}" 
                placeholder="Email"
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                required
            >

            <input 
                type="password" 
                name="password" 
                placeholder="Mật khẩu"
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                required
            >

            <input 
                type="password" 
                name="password_confirmation" 
                placeholder="Nhập lại mật khẩu"
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                required
            >

            <select 
                name="role" 
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400"
            >
                <option value="student" {{ old('role')=='student' ? 'selected' : '' }}>Student</option>
                <option value="teacher" {{ old('role')=='teacher' ? 'selected' : '' }}>Teacher</option>
            </select>

            <div class="flex items-center justify-between gap-3">
                <button type="submit" class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-4 py-2 rounded-lg transition">
                    Đăng ký
                </button>
                <a href="/login" class="flex-1 text-yellow-500 border border-yellow-500 hover:bg-yellow-50 text-center px-4 py-2 rounded-lg transition">
                    Đăng nhập
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
