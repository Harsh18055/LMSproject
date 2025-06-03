@extends('layout.app')

@php
$slider = \App\Models\Slider::first();
@endphp

@section('content')
<!-- banner section start here -->
<section class="banner-section style-1" style="background-image: url('{{ asset($slider?->image ?? 'assets/images/bg-img/01.jpg') }}'); background-size: cover; background-position: center; padding-top: 170px;">
    <div class="container">
        <div class="section-wrapper">
            <div class="row align-items-center">
                <div class="col-xxl-5 col-xl-6 col-lg-10">
                    <div class="banner-content">
                        <h6 class="subtitle text-uppercase fw-medium">Online education</h6>
                        <h2 class="title" style="color: white;"><span class="d-lg-block">Learn The</span> Skills You Need <span class="d-lg-block">To Succeed</span></h2>
                        <p class="desc">Free online courses from the world’s Leading experts. join 18+ million Learners today.</p>
                        <form action="/">
                            <div class="banner-icon">
                                <i class="icofont-search"></i>
                            </div>
                            <input type="text" placeholder="Keywords of your course">
                            <button type="submit">Search Course</button>
                        </form>
                        <div class="banner-catagory d-flex flex-wrap">
                            <p>Most Popular : </p>
                            <ul class="lab-ul d-flex flex-wrap">
                                <li><a href="#">Figma</a></li>
                                <li><a href="#">Adobe XD</a></li>
                                <li><a href="#">illustration</a></li>
                                <li><a href="#">Photoshop</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="cbs-content-list d-none">
        <ul class="lab-ul">
            <li class="ccl-shape shape-1"><a href="#">16M Students Happy</a></li>
            <li class="ccl-shape shape-2"><a href="#">130K+ Total Courses</a></li>
            <li class="ccl-shape shape-3"><a href="#">89% Successful Students</a></li>
            <li class="ccl-shape shape-4"><a href="#">23M+ Learners</a></li>
            <li class="ccl-shape shape-5"><a href="#">36+ Languages</a></li>
        </ul>
    </div>
</section>
<!-- banner section ending here -->


<!-- sponsor section start here -->
<div class="sponsor-section section-bg">
    <div class="container">
        <div class="section-wrapper">
            <div class="sponsor-slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="sponsor-iten">
                            <div class="sponsor-thumb">
                                <img src="assets/images/sponsor/01.png" alt="sponsor">
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="sponsor-iten">
                            <div class="sponsor-thumb">
                                <img src="assets/images/sponsor/02.png" alt="sponsor">
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="sponsor-iten">
                            <div class="sponsor-thumb">
                                <img src="assets/images/sponsor/03.png" alt="sponsor">
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="sponsor-iten">
                            <div class="sponsor-thumb">
                                <img src="assets/images/sponsor/04.png" alt="sponsor">
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="sponsor-iten">
                            <div class="sponsor-thumb">
                                <img src="assets/images/sponsor/05.png" alt="sponsor">
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="sponsor-iten">
                            <div class="sponsor-thumb">
                                <img src="assets/images/sponsor/06.png" alt="sponsor">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- sponsor section ending here -->


@foreach($pageLayouts as $section)


    @if($section === 'category')
        <!-- category section start here -->
        <div class="category-section padding-tb">
            <div class="container">
                <div class="section-header text-center">
                    <span class="subtitle">Popular Category</span>
                    <h2 class="title">Popular Category For Learn</h2>
                </div>
                <div class="section-wrapper">
                    <div class="row g-2 justify-content-center row-cols-xl-6 row-cols-md-3 row-cols-sm-2 row-cols-1">
                        @foreach($categories as $category)
                            <div class="col">
                                <div class="category-item text-center">
                                    <div class="category-inner">
                                        <div class="category-thumb">
                                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" style="width: 100px; height: 100px; object-fit: cover;">
                                        </div>
                                        <div class="category-content">
                                            <a href="#"><h6>{{ $category->name }}</h6></a>
                                            <span>00 Course</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="text-center mt-5">
                        <a href="course.html" class="lab-btn"><span>Browse All Categories</span></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- category section end here -->
    @endif

    @if($section === 'product')
        <!-- product section start here -->
        <div class="category-section padding-tb">
            <div class="container">
                <div class="section-header text-center">
                    <span class="subtitle">Popular Products</span>
                    <h2 class="title">Top Products</h2>
                </div>
                <div class="section-wrapper">
                    <div class="row g-2 justify-content-center row-cols-xl-6 row-cols-md-3 row-cols-sm-2 row-cols-1">
                        @foreach($products as $product)
                            <div class="col">
                                <div class="category-item text-center">
                                    <div class="category-inner">
                                        <div class="category-thumb">
                                            <img src="{{ asset('storage/' . $product->product_photo) }}" alt="{{ $product->product_name }}" style="width: 100px; height: 100px; object-fit: cover;">
                                        </div>
                                        <div class="category-content">
                                            <a href="#"><h6>{{ $product->product_name }}</h6></a>
                                            <span>00 Details</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="text-center mt-5">
                        <a href="#" class="lab-btn"><span>Browse All Products</span></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- product section end here -->
    @endif

@endforeach



















@endsection 