@extends('layouts.app')
@section('title', 'الصفحة الرئيسية')
@section('content')

<div class="bg-white p-5 rounded shadow-sm text-center">
    <h1 class="text-primary">أهلاً بكم في متجر الجوالات</h1>
    <p class="lead mt-3">
        نوفر لكم مجموعة متنوعة من إكسسوارات الجوالات بأسعار مناسبة.
    </p>
    <a href="{{ route('services') }}" class="btn btn-primary">
        تعرف على خدماتنا
    </a>
</div>
@endsection