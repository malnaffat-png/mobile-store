@extends('layouts.app')
@section('title', 'تفاصيل المنتج')
@section('content')
<div class="bg-white p-4 rounded shadow-sm">
    <h1 class="text-primary">{{ $product['name'] }}</h1>
    <p>رقم المنتج: {{ $product['id'] }}</p>
    <p>التصنيف: {{ $product['category'] }}</p>
    <p>السعر: {{ $product['price'] }} شيكل</p>
    <p>الوصف: {{ $product['description'] }}</p>
    <a href="{{ route('products.index') }}" class="btn btn-primary">
        العودة إلى المنتجات
    </a>
</div>
@endsection