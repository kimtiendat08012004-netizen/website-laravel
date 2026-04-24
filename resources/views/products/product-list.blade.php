@extends('layouts.app')
@section('title', 'Trang chủ')
@section('content')
<link rel="stylesheet" type="text/css" href="css/style.css">
<div class="container my-5">
    <h1 class="text-center fw-bold text-primary mb-4">Danh sách sản phẩm nổi bật</h1>
    <div class="row g-4">
        @foreach ($products as $product)
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100 shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="position-relative d-flex justify-content-center">
                    <div class="image-container">
                        <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                        <div class="badge bg-gradient position-absolute top-0 start-0 m-2 p-2 text-uppercase">
                            Mới
                        </div>
                    </div>
                </div>
                <div class="card-body d-flex flex-column p-3">
                    <h5 class="card-title text-center fw-bold text-dark">{{ $product->name }}</h5>
                    <p class="text-muted text-center small">{{ $product->description ?? 'Không có mô tả.' }}</p>
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <p class="text-danger fw-bold mb-0">{{ number_format($product->price, 0, ',', '.') }} VNĐ</p>
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mb-0">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm shadow-sm">Thêm vào giỏ</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="d-flex justify-content-center mt-5">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
</div>

<style>
    .card:hover img {
        transform: scale(1.1);
    }

    .card {
        background: #f8f9fa;
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    .card-title {
        font-size: 1.2rem;
        text-transform: capitalize;
    }

    .btn-primary {
        background: linear-gradient(50deg, rgb(83, 151, 223), rgb(31, 110, 196));
        border: none;
    }

    .btn-primary:hover {
        background: linear-gradient(45deg, rgb(8, 104, 206), rgb(7, 64, 124));
        color: #fff;
    }

    .badge {
        background:rgb(208, 16, 16); 
        font-size: 0.8rem; 
        font-weight: bold;
        text-transform: uppercase;
        color: white; 
        border-radius: 20px;
        padding: 10px 15px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        position: absolute; 
        top: 10px; 
        left: 10px; 
        z-index: 1; 
        animation: pulse 1.5s infinite; 
    }
    @keyframes pulse {
        0% {
            transform: scale(1);
            opacity: 1;
        }
        50% {
            transform: scale(1.1);
            opacity: 0.8;
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    h1 {
        font-family: 'Roboto', sans-serif;
        letter-spacing: 1px;
    }

    .image-container {
        position: relative;
        width: 250px;
        height: 250px;
        overflow: hidden;
        border: 3px solid #f8f9fa;
        margin: 0 auto;
        margin-top: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease-in-out;
    }

    .card:hover .image-container img {
        transform: scale(1.1);
    }
</style>
@endsection