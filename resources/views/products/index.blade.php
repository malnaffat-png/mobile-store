@extends('layouts.app')
@section('title', 'المنتجات')
@section('content')
<h1 class="text-primary mb-4">قائمة المنتجات</h1>
<table class="table table-bordered bg-white text-center">
    <thead class="table-dark">
        <tr>
            <th>الرقم</th>
            <th>اسم المنتج</th>
            <th>التصنيف</th>
            <th>السعر</th>
            <th>العروض</th>
            <th>التفاصيل</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $product)
    <tr @class(['table-info' => $loop->first])>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $product['name'] }}</td>
    <td>{{ $product['category'] }}</td>
    <td>{{ $product['price'] }} شيكل</td>
    <td>
    @if($product['price'] < 50)
    <span class="badge bg-success">عرض خاص</span>
@else
    <span>لا يوجد عرض</span>
@endif
    </td>
    <td>
    <a href="{{ route('products.show', $product['id']) }}"
             class="btn btn-primary btn-sm">
             التفاصيل
    </a>
    </td>
    </tr>
        @empty
    <tr>
    <td colspan="6">لا يوجد عناصر حالياً</td>
    </tr>
        @endforelse
    </tbody>
</table>
@endsection