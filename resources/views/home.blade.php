@extends('layouts.kai')

@section('title', 'Dashboard')

@section('content')
<div class="container mt-5">

    <div class="row g-4">

        {{-- CATEGORY --}}
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>Categories</h5>
                    <p>Manage product categories</p>
                    <a href="{{ route('master-data.categories.index') }}" class="btn btn-primary">
                        View Categories
                    </a>
                </div>
            </div>
        </div>

        {{-- PRODUCTS --}}
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>Products</h5>
                    <p>Manage product data</p>
                    <a href="{{ route('master-data.products.index') }}" class="btn btn-success">
                        View Products
                    </a>
                </div>
            </div>
        </div>

        {{-- INVENTORY --}}
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>Inventory</h5>
                    <p>Check stock & product availability</p>
                    <a href="{{ route('master-data.inventories.index') }}" class="btn btn-warning">
                        View Inventory
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection