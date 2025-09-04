@extends('layouts.app')

@section('content')
{{-- Thanh nút Thi trực tuyến & Kết quả --}}
<div class="mb-6">
  <div class="rounded-full bg-yellow-500 text-white px-4 py-2 shadow flex flex-wrap items-center gap-4">
    <div class="font-semibold flex items-center gap-2">
      <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
        <path d="M3 6h18v2H3V6zm0 5h12v2H3v-2zm0 5h18v2H3v-2z"/>
      </svg>
      HỆ THỐNG
    </div>

    <!-- Nút Thi trực tuyến -->
    <a href="{{ route('exams.catalog') }}" 
       class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white font-semibold rounded shadow transition">
       Thi trực tuyến
    </a>

    <!-- Nút Kết quả -->
    <a href="{{ route('attempts.index') }}" 
       class="px-4 py-2 bg-yellow-100 hover:bg-yellow-200 text-yellow-800 font-semibold rounded shadow transition">
       Kết quả
    </a>

    <div class="ml-auto flex items-center gap-2">
      @guest
        <a href="{{ route('login') }}" class="px-3 py-1.5 bg-gray-900 text-white rounded">Đăng nhập</a>
        <a href="{{ route('register') }}" class="px-3 py-1.5 bg-yellow-300 text-gray-900 rounded">Đăng ký</a>
      @else
        <span class="text-white/90">{{ auth()->user()->name }}</span>
      @endguest
    </div>
  </div>
</div>

{{-- Banner --}}
<div class="mb-6">
  <div class="w-full h-36 md:h-44 rounded-xl bg-gradient-to-r from-yellow-400 to-orange-300 flex items-center justify-center shadow">
    <div class="text-white text-xl md:text-2xl font-semibold tracking-wide">
      <img src="{{ asset('banner-pc4.webp') }}" alt="">
    </div>
  </div>
</div>

{{-- Nội dung chính --}}
<div class="space-y-8">
  @forelse($sections as $title => $items)
    <section>
      <div class="text-yellow-600 font-bold mb-3 text-lg">{{ $title }}</div>
      <div class="grid md:grid-cols-2 gap-4">
        @foreach($items as $e)
          <div class="bg-white rounded-lg border shadow-sm p-4 hover:shadow-md transition">
            <div class="font-semibold mb-1 text-yellow-700">{{ $e->title }}</div>
            <div class="text-sm text-gray-600 mb-3">
              {{ $e->classroom->name ?? '—' }} · {{ $e->subject->name ?? '—' }} · {{ $e->duration_minutes }} phút
            </div>
            <div class="flex gap-2">
              <a href="{{ route('attempts.start',$e) }}"
                 class="px-3 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded font-semibold transition">
                Bắt đầu
              </a>
              <a href="{{ route('exams.catalog', ['classroom_id'=>$e->classroom_id,'subject_id'=>$e->subject_id]) }}"
                 class="px-3 py-2 bg-yellow-100 hover:bg-yellow-200 text-yellow-800 rounded font-semibold transition">
                Xem thêm
              </a>
            </div>
          </div>
        @endforeach
      </div>
    </section>
  @empty
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
      Chưa có đề thi public để hiển thị. Giáo viên có thể tạo đề và bật <b>Public</b>.
    </div>
  @endforelse
</div>
@endsection
