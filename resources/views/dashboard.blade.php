@extends('layouts.app')
@section('content')
<div class="grid md:grid-cols-3 gap-6">
  <a href="{{ route('exams.index') }}"
     class="block p-6 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-xl shadow-lg text-center transition">
    Danh sách đề thi
  </a>

  @if(auth()->user()->isAdmin() || auth()->user()->isTeacher())
    <a href="{{ route('questions.index') }}"
       class="block p-6 bg-yellow-100 hover:bg-yellow-200 text-yellow-800 font-semibold rounded-xl shadow-lg text-center transition">
      Ngân hàng câu hỏi
    </a>

    <a href="{{ route('exams.create') }}"
       class="block p-6 bg-yellow-100 hover:bg-yellow-200 text-yellow-800 font-semibold rounded-xl shadow-lg text-center transition">
      Tạo đề
    </a>

    <a href="{{ route('classrooms.index') }}"
       class="block p-6 bg-yellow-100 hover:bg-yellow-200 text-yellow-800 font-semibold rounded-xl shadow-lg text-center transition">
      Quản lý lớp học
    </a>
  @endif

  <a href="{{ route('attempts.index') }}"
     class="block p-6 bg-yellow-100 hover:bg-yellow-200 text-yellow-800 font-semibold rounded-xl shadow-lg text-center transition">
    Kết quả của tôi
  </a>
</div>
@endsection
