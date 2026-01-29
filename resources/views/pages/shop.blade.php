@extends('layouts.test')

@section('title', 'shop')

@section('content')
   

<!-- 2. Main Collection Section -->
<section class="collection-section mt-20">
    <div class="collection-grid ">
        
    
           @foreach ($products as $product )
           
          
        <!-- Product Card (appears next to hero on mobile) -->
        <a href="{{ route('singleproduct',$product->id) }}">
        <div class="product-card" data-product-name="{{ $product->name }}">
            <div class="card-image-container custom-shape">
                <img class="img-primary" src="{{ asset('storage/'.$product->images->first()->url) }}" alt="White Puffer Jacket Front">
                <img class="img-secondary" src="{{ asset('storage/'.$product->images->last()->url) }}">
                <button class="quick-view-btn">QUICK VIEW</button>
            </div>
            <div class="product-info">
                <div class="product-category">head out</div>
                <div class="product-name">{{ $product->name }}</div>
                <div class="product-price">{{ $product->price }}</div>
            </div>
        </div>
        </a>
        
         @endforeach

    </div>
</section>



@endsection