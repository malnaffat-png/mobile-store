@extends('layouts.app')
@section('title', 'الصفحة غير موجودة')
@section('content')
<div class="bg-white p-5 rounded shadow-sm text-center">
    <h1 class="text-danger">404</h1>
    <h2>الصفحة غير موجودة</h2>
    <p>عذراً، الصفحة أو المنتج الذي تبحث عنه غير موجود.</p>
    <a href="{{ route('home') }}" class="btn btn-primary">
        العودة إلى الصفحة الرئيسية
    </a>
</div>
@endsection