@extends('layouts.app')

@section('title', 'Chi tiết sản phẩm')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Chi tiết sản phẩm</h5>
            <div>
                <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm">Sửa</a>
                <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">Quay lại</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>ID:</strong> {{ $product->id }}</p>
                    <p><strong>Tên sản phẩm:</strong> {{ $product->name }}</p>
                    <p><strong>Giá:</strong> {{ number_format($product->price) }} VND</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Số lượng:</strong> {{ $product->quantity }}</p>
                    <p><strong>Danh mục:</strong> {{ $product->category }}</p>
                    <p><strong>Ngày tạo:</strong> {{ $product->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            @if ($product->description)
                <div class="mt-3">
                    <strong>Mô tả:</strong>
                    <p class="mt-2">{{ $product->description }}</p>
                </div>
            @endif
        </div>
    </div>
@endsection
