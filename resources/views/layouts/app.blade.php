<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>{{ $title ?? 'Learning' }}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
<nav class="bg-yellow-500 shadow mb-6">
  <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center flex-wrap">
   <a href="/" 
   class="font-bold text-white text-lg px-3 py-1 rounded hover:bg-yellow-600 transition shadow-sm">
   Learning
</a>


    @auth
      @php $u = auth()->user(); @endphp
      <div class="flex items-center gap-3 flex-wrap mt-2 md:mt-0">

        <span class="font-medium text-white">{{ $u->name }} 
          <span class="bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full text-xs">{{ $u->role }}</span>
        </span>

        {{-- Student --}}
        @if($u->isStudent())
          <a href="{{ route('exams.catalog') }}" class="text-white hover:text-yellow-200 transition">Thi trực tuyến</a>
          <a href="{{ route('attempts.index') }}" class="text-white hover:text-yellow-200 transition">Kết quả</a>
        @endif

        {{-- Teacher --}}
        @if($u->isTeacher())
          <a href="{{ route('questions.index') }}" class="text-white hover:text-yellow-200 transition">Ngân hàng câu hỏi</a>
          <a href="{{ route('exams.index') }}" class="text-white hover:text-yellow-200 transition">Đề thi</a>
          <a href="{{ route('exams.catalog') }}" class="text-white hover:text-yellow-200 transition">Thi (xem)</a>
          <a href="{{ route('subjects.index') }}" class="text-white hover:text-yellow-200 transition">Môn học</a>
          <a href="{{ route('topics.index') }}" class="text-white hover:text-yellow-200 transition">Chủ đề</a>
        @endif

        {{-- Admin --}}
        @if($u->isAdmin())
          <a href="{{ route('questions.index') }}" class="text-white hover:text-yellow-200 transition">Ngân hàng câu hỏi</a>
          <a href="{{ route('exams.index') }}" class="text-white hover:text-yellow-200 transition">Đề thi</a>
          <a href="{{ route('exams.catalog') }}" class="text-white hover:text-yellow-200 transition">Thi trực tuyến</a>
          <a href="{{ route('attempts.index') }}" class="text-white hover:text-yellow-200 transition">Kết quả</a>
        @endif

        <form method="post" action="/logout" class="inline">
          @csrf
          <button class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded transition">Đăng xuất</button>
        </form>
      </div>
    @endauth
  </div>
</nav>


{{-- Nền vàng nhạt bao quanh --}}
<div class="bg-yellow-100 min-h-screen w-full">
  <div class="max-w-6xl mx-auto px-4 py-6">
    @include('partials.alerts')
    @yield('content')
  </div>
</div>
{{-- Footer --}}
{{-- Footer đẹp hơn --}}
<footer class="bg-white rounded-t-2xl shadow-inner mt-12">
  <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col md:flex-row justify-between items-center gap-6">

    {{-- Logo / Tên website --}}
    <div class="flex items-center gap-2">
      <span class="font-bold text-yellow-600 text-lg">Learning</span>
      <span class="text-gray-500 text-sm">© 2025</span>
    </div>

    {{-- Liên hệ & Icon --}}
    <div class="flex items-center gap-6 flex-wrap justify-center md:justify-start">
      {{-- Facebook --}}
      <a href="https://www.facebook.com/yourpage" target="_blank"
         class="flex items-center gap-1 text-blue-600 hover:text-blue-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
          <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.876v-6.987h-2.54v-2.889h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.772-1.63 1.562v1.875h2.773l-.443 2.889h-2.33v6.987C18.343 21.128 22 16.991 22 12z"/>
        </svg>
        Facebook
      </a>

      {{-- Zalo --}}
      <a href="https://zalo.me/yourid" target="_blank"
         class="flex items-center gap-1 text-blue-500 hover:text-blue-700 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
          <path d="M12 2C6.486 2 2 6.025 2 11.25c0 3.6 2.3 6.676 5.515 7.985v4.182l4.192-2.314c.376.056.762.089 1.293.089 5.514 0 10-4.025 10-9.25S17.514 2 12 2z"/>
        </svg>
        Zalo
      </a>

      {{-- Điện thoại --}}
      <a href="tel:0123456789" class="flex items-center gap-1 text-gray-700 hover:text-yellow-600 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
          <path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.11-.21c1.2.48 2.5.74 3.85.74a1 1 0 011 1v3.75a1 1 0 01-1 1C10.48 22 2 13.52 2 3.75a1 1 0 011-1h3.75a1 1 0 011 1c0 1.35.26 2.65.74 3.85a1 1 0 01-.21 1.11l-2.66 2.08z"/>
        </svg>
        0123-456-789
      </a>
    </div>

    {{-- Slogan / Bản quyền phụ --}}
    <div class="text-gray-500 text-sm text-center md:text-right">
      Website học trực tuyến - Học mọi lúc, mọi nơi
    </div>

  </div>
</footer>


</body>
</html>
