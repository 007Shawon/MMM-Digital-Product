@extends('frontEnd.layouts.master') @section('title', 'Home') @push('seo')
<meta name="app-url" content="" />
<meta name="robots" content="index, follow" />
<meta name="description" content="" />
<meta name="keywords" content="" />


<!-- Open Graph data -->
<meta property="og:title" content="" />
<meta property="og:type" content="website" />
<meta property="og:url" content="" />
<meta property="og:image" content="{{ asset($generalsetting->white_logo) }}" />
<meta property="og:description" content="" />
@endpush @push('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

<link rel="stylesheet" href="{{ asset('public/frontEnd/css/owl.carousel.min.css') }}" />
<link rel="stylesheet" href="{{ asset('public/frontEnd/css/owl.theme.default.min.css') }}" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@endpush @section('content')


<section class="slider-section bg-white d-none d-md-block" style="padding-top: 20px; padding-bottom: 20px;">
    <div class="heroSilderBox container m-auto">
        <div class="row">
            <div class="col-12 p-0" id="heroSlider">
                <div class="home-slider-container" style="height: 500px; border-radius: 20px;">
                    <div class="main_slider owl-carousel owl-theme">
                        @foreach ($sliders as $slider)
                            <div class="slider-item">
                                <img src="{{ asset($slider->image) }}" alt="Slider Image" />
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- slider end -->


{{-- <section class="bottoads_area">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="bottoads_inner">
                    @foreach ($sliderbottomads as $key => $value)
                        <div class="ads_item">
                            <a href="{{ $value->link }}">
                                <img src="{{ asset($value->image) }}" alt="" />
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section> --}}
<style>
    .homeproduct {
        padding: 60px 0;
    }

    /* Category card */
    .cat_item {
        background: #e6f7ff;
        border-radius: 20px;
        padding: 30px 20px;
        text-align: center;
        height: 220px;
        width: 280px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        transition: transform 0.3s ease;
    }

    .cat_item:hover {
        transform: translateY(-6px);
    }

    .cat_item {
        background: #e6f7ff;
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
        transition: transform 0.3s ease;
        max-width: 200px;
        height: auto;
    }

    .cat_img {
        width: 140px;
        height: 80px;
        margin: 0 auto 15px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cat_img img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    /* Category name */
    .cat_name a {
        font-size: 18px;
        font-weight: 600;
        color: #1f2937 !important;
        text-decoration: none;
    }

    .cat_name a:hover {
        color: #2563eb !important;
    }

    .section-title-name {
        font-size: 32px;
        font-weight: 700;
        display: inline-block;
        background: linear-gradient(to right, #111827, #111827);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 35px;
    }

    .elementor-217 .elementor-element.elementor-element-909ed1d .elementor-heading-title {
        font-family: "Aguafina Script", Sans-serif !important;
        font-size: 17px;
        color: var(--e-global-color-primary);
    }

    .owl-carousel .owl-stage {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .owl-nav {
    position: absolute;
    top: 50%;
    width: 100%;
    display: flex;
    justify-content: space-between;
    transform: translateY(-50%);
}

.owl-nav button {
    background: rgba(0,0,0,0.5);
    color: #fff;
    border: none;
    padding: 10px 15px;
    border-radius: 50%;
    font-size: 18px;
}

</style>



<section class="homeproduct">
    <div class="container">
        <div class="row">
            <div class="col-sm-12" style="text-align: center; font-size: 25px; font-weight: bold;">
                <span class="section-title-name">All Digital Product Categories</span>
                <h2 style="font-family: 'Akaya Kanadaka', sans-serif; font-size: 17px; color: #6EC1E4;">Digital E
                    Product BD – Buy Premium Digital Product BD at Low Price in Bangladesh</h2>
            </div>
            <div class="col-sm-12">
                <div class="category-slider owl-carousel">
                    @foreach ($menucategories as $value)
                        <div class="cat_item">
                            <div class="cat_img">
                                <a href="{{ route('category', $value->slug) }}">
                                    <img src="{{ asset($value->image) }}" alt="" />
                                </a>
                            </div>
                            <div class="cat_name">
                                <a href="{{ route('category', $value->slug) }}">{{ $value->name }}</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-sm-12">
                <div style="text-align: center; margin-top: 20px;">
                   <h2 style="font-family: 'Akaya Kanadaka', sans-serif; font-size: 17px; color: #6EC1E4;">Digital E Product BD is a reliable digital product BD website providing secure payment, instant delivery and customer support.</h2>
                </div>  
        </div>
    </div>
</section>


<section style="background: #DFF6FF">
    <div class="container" style="background: #DFF6FF">
        <div class="row">
            @foreach ($hitdealsbaner as $hotads)
                <div class="col-md-12">
                    <a href="{{ $hotads->link }}?sold=show">
                        <img class="img-fluid w-100" src="{{ $hotads->image }}" />
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>


<section class="homeproduct" style="padding-top: 10px; background:linear-gradient(to right, #f0f5f9 0%, #f0f5f9 100%)">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="sec_title">
                    <h3 class="section-title-header">
                        <div class="timer_inner">
                            <div class="" style="text-align: center; width: 100%; display: block; margin: 33px 11px;">
                                <span
                                    style="background: linear-gradient(to right, #a100ff, #f0f); -webkit-background-clip: text; -webkit-text-fill-color: transparent; padding-top: 10px;">
                                    সেরা অফারে ডিজিটাল টুলস ও সফটওয়্যার কিনুন শুধু – Digital E Product BD তেই! </span>
                                    <h4 style="font-family: 'Akaya Kanadaka', sans-serif; font-size: 17px; color: #6EC1E4;">Top Rated Digital Software Licenses for Professionals</h4>
                            </div>

                            {{-- <div class="">
                                <div class="offer_timer" id="simple_timer"></div>
                            </div> --}}
                        </div>
                    </h3>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="product_slider owl-carousel">
                    @foreach ($hotdeal_top as $key => $value)
                        <div class="product_item wist_item wow zoomIn" data-wow-duration="1.5s"
                            data-wow-delay="0.{{ $key }}s">
                            <div class="product_item_inner">
                                {{-- @if ($value->old_price)
                                    <div class="sale-badge">
                                        <div class="sale-badge-inner">
                                            <div class="sale-badge-box">
                                                <span class="sale-badge-text">
                                                    <p>@php $discount=(((($value->old_price)-($value->new_price))*100) / ($value->old_price)) @endphp {{ number_format($discount, 0) }}%</p>
                                                    ছাড়
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endif --}}
                                <div class="pro_img" style="display: flex; align-items: center; border-radius: 10%">
                                    <a href="{{ route('product', $value->slug) }}">
                                        <img src="{{ asset($value->image ? $value->image->image : '') }}"
                                            alt="{{ $value->name }}" style="border-radius: 10%;" />
                                    </a>
                                </div>
                                <div class="pro_des">
                                    <div class="pro_name">
                                        <a style="color: #4a00e0;" class="text-center"
                                            href="{{ route('product', $value->slug) }}">{{ Str::limit($value->name, 35) }}</a>
                                    </div>
                                </div>
                            </div>
                            <!-- @php
                                $averageRating = $value->reviews->avg('ratting');
                                $filledStars = floor($averageRating);
                                $hasHalfStar = $averageRating - $filledStars >= 0.5;
                                $emptyStars = 5 - $filledStars - ($hasHalfStar ? 1 : 0);
                            @endphp

                            @if ($averageRating >= 0 && $averageRating <= 5)
{{-- Filled stars --}}
                                @for ($i = 0; $i < $filledStars; $i++)
<i class="fas fa-star"></i>
@endfor

                                {{-- Half star --}}
                                @if ($hasHalfStar)
<i class="fas fa-star-half-alt"></i>
@endif

                                {{-- Empty stars --}}
                                @for ($i = 0; $i < $emptyStars; $i++)
<i class="far fa-star"></i>
@endfor
@else
<span>Invalid rating range</span>
@endif -->

                            <div class="pro_price">
                                <p class="text-center">
                                    <del>৳ {{ $value->old_price }}</del>
                                    <span style="color: #e67e22;">৳ {{ $value->new_price }}</span>
                                    @if ($value->old_price)
                                    @endif
                                </p>
                            </div>
                            @if (!$value->prosizes->isEmpty() || !$value->procolors->isEmpty())
                                <div class="pro_btn">
                                    <div class="cart_btn order_button">
                                        <a style="background: linear-gradient(135deg,#8e2de2,#4a00e0);"
                                            href="{{ route('product', $value->slug) }}" class="addcartbutton">
                                            <span>অর্ডার করুন</span>
                                        </a>
                                    </div>

                                </div>
                            @else
                                <div class="pro_btn">
                                    <div class="cart_btn order_button">
                                        <form action="{{ route('cart.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $value->id }}" />
                                            <input type="hidden" name="qty" value="1" />
                                            <button style="background: linear-gradient(135deg,#8e2de2,#4a00e0);"
                                                type="submit">অর্ডার করুন</button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- footertop_ads --}}
{{-- <section class="footer_top_ads_area">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="sec_title">
                    <h3 class="section-title-header">
                        <div class="timer_inner">
                            <div class="">
                                <span class="section-title-name"> New Collections </span>
                            </div>

                            <div class="">
                                <div class="offer_timer" id="simple_timer"></div>
                            </div>
                        </div>
                    </h3>
                </div>
            </div>

            <div class="col-sm-12">
                <div class="row g-3">
                    @foreach ($footertopads as $key => $value)
                        <div class="col-sm-12 col-md-6 footertop_ads_item">
                            <a href="{{ $value->link }}">
                                <img src="{{ asset($value->image) }}" alt="" class="img-fluid"
                                    style="border-radius: 10px" />
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section> --}}

{{-- all products --}}

<section class="homeproduct" style="padding-top: 10px;  background: linear-gradient(to right, #f0f5f9 0%, #f0f5f9 100%) ">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="sec_title">
                    <h3 class="section-title-header">
                        <div class="timer_inner">
                            <div class="" style="display: block;width: 100%; text-align: center; margin: 33px 11px;">
                                <span
                                    style="background: linear-gradient(to right, #a100ff, #f0f); -webkit-background-clip: text; -webkit-text-fill-color: transparent; padding-top: 10px;">
                                    আমাদের সকল ডিজিটাল প্রোডাক্ট সমূহ </span>

                                    <h3 style="font-family: 'Akaya Kanadaka', sans-serif; font-size: 17px; color: #6EC1E4;">Best Digital Product BD Shop | Buy Digital Product Online from Digital E Product BD</h3>
                            </div>

                            {{-- <div class="">
                                <div class="offer_timer" id="simple_timer"></div>
                            </div> --}}
                        </div>
                    </h3>
                </div>
            </div>

            <div class="col-sm-12">
                <div class="product_section">
                    <div class="row">
                        @foreach ($allProducts as $key => $value)
                            <div class=" col-xl-3 col-lg-3 col-md-2 col-sm-4 col-4 mb-4">
                                <div class="product_item wist_item wow zoomIn" data-wow-duration="1.5s"
                                    data-wow-delay="0.{{ $key }}s">
                                    <div class="product_item_inner">

                                        {{-- Discount badge  col-custom-5 --}}
                                        {{-- @if ($value->old_price)
                                            <div class="sale-badge">
                                                <div class="sale-badge-inner">
                                                    <div class="sale-badge-box">
                                                        <span class="sale-badge-text">
                                                            <p>
                                                                @php
                                                                    $discount =
                                                                        (($value->old_price - $value->new_price) *
                                                                            100) /
                                                                        $value->old_price;
                                                                @endphp
                                                                {{ number_format($discount, 0) }}%
                                                            </p>
                                                            ছাড়
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif --}}

                                        {{-- Product Image --}}
                                        <div>
                                            <a href="{{ route('product', $value->slug) }}" class="pro_img"
                                                style="display: flex; align-items: center; border-radius: 10%">
                                                <img src="{{ asset($value->image ? $value->image->image : '') }}"
                                                    alt="{{ $value->name }}" style="border-radius: 10%;" />
                                            </a>
                                        </div>

                                        {{-- Product Name --}}
                                        <div class="pro_des">
                                            <div class="pro_name">
                                                <a style="color: #4a00e0;"
                                                    href="{{ route('product', $value->slug) }}">
                                                    {{ Str::limit($value->name, 35) }}
                                                </a>
                                            </div>
                                        </div>

                                    </div>

                                    <!-- {{-- Star Rating --}}
                                    @php
                                        $averageRating = $value->reviews->avg('ratting');
                                        $filledStars = floor($averageRating);
                                        $hasHalfStar = $averageRating - $filledStars >= 0.5;
                                        $emptyStars = 5 - $filledStars - ($hasHalfStar ? 1 : 0);
                                    @endphp

                                    @if ($averageRating >= 0 && $averageRating <= 5)
<div class="rating mb-2" >
                                            {{-- Filled stars --}}
                                            @for ($i = 0; $i < $filledStars; $i++)
<i class="fas fa-star"></i>
@endfor

                                            {{-- Half star --}}
                                            @if ($hasHalfStar)
<i class="fas fa-star-half-alt"></i>
@endif

                                            {{-- Empty stars --}}
                                            @for ($i = 0; $i < $emptyStars; $i++)
<i class="far fa-star"></i>
@endfor
                                        </div>
@else
<span>Invalid rating range</span>
@endif -->

                                    {{-- Product Price --}}
                                    <div class="pro_price">
                                        <p>
                                            @if ($value->old_price)
                                                <del>৳ {{ $value->old_price }}</del>
                                            @endif
                                            <span style="color: #e67e22;">৳ {{ $value->new_price }}</span>
                                        </p>
                                    </div>

                                    {{-- Order Button --}}
                                    @if (!$value->prosizes->isEmpty() || !$value->procolors->isEmpty())
                                        <div class="pro_btn">
                                            <div class="cart_btn order_button">
                                                <a style="background: linear-gradient(135deg,#8e2de2,#4a00e0);"
                                                    href="{{ route('product', $value->slug) }}"
                                                    class="addcartbutton">
                                                    <span>অর্ডার করুন</span>
                                                </a>
                                            </div>
                                        </div>
                                    @else
                                        <div class="pro_btn">
                                            <div class="cart_btn order_button">
                                                <form action="{{ route('cart.store') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="id"
                                                        value="{{ $value->id }}" />
                                                    <input type="hidden" name="qty" value="1" />
                                                    <button
                                                        style="background: linear-gradient(135deg,#8e2de2,#4a00e0);"
                                                        type="submit">অর্ডার করুন</button>
                                                </form>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>


                {{-- Pagination --}}
                <div class="d-flex justify-content-end mt-3">
                    <ul class="pagination">
                        {{-- Previous Page Link --}}
                        @if ($allProducts->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link bg-orange text-white border-0">Previous</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link bg-orange text-white border-0"
                                    href="{{ $allProducts->previousPageUrl() }}" rel="prev">Previous</a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($allProducts->getUrlRange(1, $allProducts->lastPage()) as $page => $url)
                            <li class="page-item {{ $allProducts->currentPage() == $page ? 'active' : '' }}">
                                <a class="page-link {{ $allProducts->currentPage() == $page ? 'bg-dark text-white' : 'bg-orange text-white' }} border-0"
                                    href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($allProducts->hasMorePages())
                            <li class="page-item">
                                <a class="page-link bg-orange text-white border-0"
                                    href="{{ $allProducts->nextPageUrl() }}" rel="next">Next</a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link bg-orange text-white border-0">Next</span>
                            </li>
                        @endif
                    </ul>
                </div>

            </div>
        </div>
    </div>
</section>


{{-- <section>
    <div class="container">
        <div class="row">
            @foreach ($homepageads as $homeads)
                <div class="col-md-12">
                    <a href="{{ $homeads->link }}?sold=show">
                        <img class="img-fluid w-100" src="{{ $homeads->image }}" />
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="row">
            @foreach ($homepageads2 as $homeads2)
                <div class="col-md-12">
                    <a href="{{ $homeads2->link }}?sold=show">
                        <img class="img-fluid w-100" src="{{ $homeads2->image }}" />
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section> --}}


<style>
    /* Section background */
section {
    background: #f3f8fc;
    padding: 60px 0;
}

/* Center headings */
.elementor-widget-heading h2 {
    text-align: center;
    font-weight: 700;
    color: #1e293b;
}

.elementor-widget-heading h5 {
    text-align: center;
    color: #5db7e6;
    font-style: italic;
    margin-bottom: 40px;
}

/* MAIN BOX */
.elementor-element-847f70d {
    background: #ffffff;
    border-radius: 18px;
    border: 1px solid #1e293b;
    padding: 30px 0;
    display: flex;
    justify-content: space-between;
}

/* EACH ITEM */
.elementor-element-847f70d > .e-con {
    flex: 1;
    text-align: center;
    padding: 20px 10px;
    position: relative;
}

/* Vertical divider */
.elementor-element-847f70d > .e-con:not(:last-child)::after {
    content: "";
    position: absolute;
    right: 0;
    top: 15%;
    height: 70%;
    width: 1px;
    background: #1e293b;
}

/* ICON */
.elementor-widget-image img {
    width: 65px;
    height: auto;
    margin-bottom: 15px;
}

/* TEXT */
.elementor-widget-heading h2.elementor-size-default {
    font-size: 20px;
    font-weight: 600;
    color: #1e293b;
}

/* MOBILE */
@media (max-width: 768px) {
    .elementor-element-847f70d {
        flex-direction: column;
        padding: 0;
    }

    .elementor-element-847f70d > .e-con {
        border-bottom: 1px solid #1e293b;
    }

    .elementor-element-847f70d > .e-con:last-child {
        border-bottom: none;
    }

    .elementor-element-847f70d > .e-con::after {
        display: none;
    }
}

</style>


<section>
    <div class="container">
        <div class="row">
            <div class="elementor-element elementor-element-242bbcb e-flex e-con-boxed e-con e-parent e-lazyloaded"
                data-id="242bbcb" data-element_type="container">
                <div class="e-con-inner">
                    <div class="elementor-element elementor-element-e4704f3 elementor-widget elementor-widget-heading"
                        data-id="e4704f3" data-element_type="widget" data-widget_type="heading.default">
                        <div class="elementor-widget-container">
                            <h2 class="elementor-heading-title elementor-size-default">ডিজিটাল প্রোডাক্ট সেলিং এ আমরাই
                                সেরা:</h2>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-31c7706 elementor-widget elementor-widget-heading"
                        data-id="31c7706" data-element_type="widget" data-widget_type="heading.default">
                        <div class="elementor-widget-container">
                            <h5 class="elementor-heading-title elementor-size-default">Cheap Digital Product BD with
                                Instant Delivery | Digital E Product BD</h5>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-847f70d e-con-full e-flex e-con e-child"
                        data-id="847f70d" data-element_type="container"
                        data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                        <div class="elementor-element elementor-element-f349624 e-con-full e-flex e-con e-child"
                            data-id="f349624" data-element_type="container">
                            <div class="elementor-element elementor-element-0c324ac elementor-widget elementor-widget-image"
                                data-id="0c324ac" data-element_type="widget" data-widget_type="image.default">
                                <div class="elementor-widget-container">
                                    <img data-lazyloaded="1"
                                        src="https://digitaleproductbd.shop/wp-content/uploads/2025/04/AUTHENTIC-PRODUCT.png.webp"
                                        loading="lazy" decoding="async" width="65" height="65"
                                        data-src="https://digitaleproductbd.shop/wp-content/uploads/2025/04/AUTHENTIC-PRODUCT.png.webp"
                                        class="attachment-large size-large wp-image-532 entered litespeed-loaded"
                                        alt="Digital E-Product BD Logo – Trusted Online Shop for Digital Products in Bangladesh"
                                        data-ll-status="loaded"><noscript><img loading="lazy" decoding="async"
                                            width="65" height="65"
                                            src="https://digitaleproductbd.shop/wp-content/uploads/2025/04/AUTHENTIC-PRODUCT.png.webp"
                                            class="attachment-large size-large wp-image-532"
                                            alt="Digital E-Product BD Logo – Trusted Online Shop for Digital Products in Bangladesh" /></noscript>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-789a8e6 elementor-widget elementor-widget-heading"
                                data-id="789a8e6" data-element_type="widget" data-widget_type="heading.default">
                                <div class="elementor-widget-container">
                                    <h2 class="elementor-heading-title elementor-size-default">Authentic Product</h2>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-7323f50 e-con-full e-flex e-con e-child"
                            data-id="7323f50" data-element_type="container">
                            <div class="elementor-element elementor-element-995d8ed elementor-widget elementor-widget-image"
                                data-id="995d8ed" data-element_type="widget" data-widget_type="image.default">
                                <div class="elementor-widget-container">
                                    <img data-lazyloaded="1"
                                        src="https://digitaleproductbd.shop/wp-content/uploads/2025/04/FAST-DELIVERY.png.webp"
                                        loading="lazy" decoding="async" width="65" height="65"
                                        data-src="https://digitaleproductbd.shop/wp-content/uploads/2025/04/FAST-DELIVERY.png.webp"
                                        class="attachment-large size-large wp-image-533 entered litespeed-loaded"
                                        alt="Digital E-Product BD Logo – Trusted Online Shop for Digital Products in Bangladesh. Fast Delivery"
                                        data-ll-status="loaded"><noscript><img loading="lazy" decoding="async"
                                            width="65" height="65"
                                            src="https://digitaleproductbd.shop/wp-content/uploads/2025/04/FAST-DELIVERY.png.webp"
                                            class="attachment-large size-large wp-image-533"
                                            alt="Digital E-Product BD Logo – Trusted Online Shop for Digital Products in Bangladesh. Fast Delivery" /></noscript>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-ddb03c6 elementor-widget elementor-widget-heading"
                                data-id="ddb03c6" data-element_type="widget" data-widget_type="heading.default">
                                <div class="elementor-widget-container">
                                    <h2 class="elementor-heading-title elementor-size-default">Super Fast Delivery</h2>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-25ce205 e-con-full e-flex e-con e-child"
                            data-id="25ce205" data-element_type="container">
                            <div class="elementor-element elementor-element-2cf49fe elementor-widget elementor-widget-image"
                                data-id="2cf49fe" data-element_type="widget" data-widget_type="image.default">
                                <div class="elementor-widget-container">
                                    <img data-lazyloaded="1"
                                        src="https://digitaleproductbd.shop/wp-content/uploads/2025/04/10AM-12PM-SUPPORT.png.webp"
                                        loading="lazy" decoding="async" width="65" height="65"
                                        data-src="https://digitaleproductbd.shop/wp-content/uploads/2025/04/10AM-12PM-SUPPORT.png.webp"
                                        class="attachment-large size-large wp-image-535 entered litespeed-loaded"
                                        alt="Digital E-Product BD Logo – Trusted Online Shop for Digital Products in Bangladesh - 24/7 Support"
                                        data-ll-status="loaded"><noscript><img loading="lazy" decoding="async"
                                            width="65" height="65"
                                            src="https://digitaleproductbd.shop/wp-content/uploads/2025/04/10AM-12PM-SUPPORT.png.webp"
                                            class="attachment-large size-large wp-image-535"
                                            alt="Digital E-Product BD Logo – Trusted Online Shop for Digital Products in Bangladesh - 24/7 Support" /></noscript>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-74e0fef elementor-widget elementor-widget-heading"
                                data-id="74e0fef" data-element_type="widget" data-widget_type="heading.default">
                                <div class="elementor-widget-container">
                                    <h2 class="elementor-heading-title elementor-size-default">10AM-12PM Support</h2>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-ac46b68 e-con-full e-flex e-con e-child"
                            data-id="ac46b68" data-element_type="container">
                            <div class="elementor-element elementor-element-21b9efb elementor-widget elementor-widget-image"
                                data-id="21b9efb" data-element_type="widget" data-widget_type="image.default">
                                <div class="elementor-widget-container">
                                    <img data-lazyloaded="1"
                                        src="https://digitaleproductbd.shop/wp-content/uploads/2025/04/SECURE-CHECKOUT.png.webp"
                                        loading="lazy" decoding="async" width="65" height="65"
                                        data-src="https://digitaleproductbd.shop/wp-content/uploads/2025/04/SECURE-CHECKOUT.png.webp"
                                        class="attachment-large size-large wp-image-536 entered litespeed-loaded"
                                        alt="Digital E-Product BD Logo – Trusted Online Shop for Digital Products in Bangladesh - Secure Checkout"
                                        data-ll-status="loaded"><noscript><img loading="lazy" decoding="async"
                                            width="65" height="65"
                                            src="https://digitaleproductbd.shop/wp-content/uploads/2025/04/SECURE-CHECKOUT.png.webp"
                                            class="attachment-large size-large wp-image-536"
                                            alt="Digital E-Product BD Logo – Trusted Online Shop for Digital Products in Bangladesh - Secure Checkout" /></noscript>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-f48128f elementor-widget elementor-widget-heading"
                                data-id="f48128f" data-element_type="widget" data-widget_type="heading.default">
                                <div class="elementor-widget-container">
                                    <h2 class="elementor-heading-title elementor-size-default">Secure Checkout</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



@if ($reviews->count() > 0)
    <section class="homeproduct">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="sec_title">
                        <h5 class="text-center text-light py-2" style="background-color:#1d2224">
                            Positive reviews from valued customers
                        </h5>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="customer-review owl-carousel">
                        @foreach ($reviews as $review)
                            <div class="border rounded">
                                <img class="img-fluid w-100" src="{{ asset($review->image) }}" />
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </section>
@endif


{{-- <section class="homeproduct">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="sec_title">
                    <h3 class="section-title-header">
                        <div class="timer_inner">
                            <div class="">
                                <span class="section-title-name"> Top Brands </span>
                            </div>
                        </div>
                    </h3>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="brand-slider owl-carousel">
                    @foreach ($brands as $key => $value)
                        <div>
                            <div class="brand_img">
                                <img src="{{ asset($value->image) }}" alt="" />
                            </div>
                            <div class="cat_name">
                                {{ $value->name }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section> --}}

@endsection @push('script')
<script src="{{ asset('public/frontEnd/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('public/frontEnd/js/jquery.syotimer.min.js') }}"></script>



<script>
    $(document).ready(function() {
        var catCount = $(".category-slider .cat_item").length;
        $(".category-slider").owlCarousel({
            items: Math.min(catCount, 6),
            loop: catCount > 6,
            dots: true,
            autoplay: true,
            smartSpeed: 1000,
            autoplayTimeout: 5000,
            navText: [
                "<i class='fa-solid fa-angle-left'></i>",
                "<i class='fa-solid fa-angle-right'></i>"
            ],
        });

    });
</script>


<script>
    $(document).ready(function() {
        $(".main_slider").owlCarousel({
            items: 1,
            loop: true,
            dots: true,
            nav: true,
            rtl: true,
            autoplay: true,
            autoplayHoverPause: false,
            margin: 0,
            mouseDrag: true,
            smartSpeed: 1000,
            autoplayTimeout: 5000,
            animateOut: 'fadeOut',
            animateIn: 'fadeIn',
            navText: [
                "<i class='fa-solid fa-angle-left'></i>",
                "<i class='fa-solid fa-angle-right'></i>"
            ],
            responsive: {
                0: {
                    items: 1
                },
                576: {
                    items: 1
                },
                768: {
                    items: 1
                },
                992: {
                    items: 1
                },
                1200: {
                    items: 1
                }
            }
        });
    });
</script>



<script>
    $(document).ready(function() {
        $(".hotdeals-slider").owlCarousel({
            margin: 15,
            loop: true,
            dots: false,
            autoplay: true,
            autoplayTimeout: 6000,
            autoplayHoverPause: true,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 3,
                    nav: true,
                },
                600: {
                    items: 3,
                    nav: false,
                },
                1000: {
                    items: 4,
                    nav: true,
                    loop: false,
                },
            },
        });
    });
</script>
<script>
    $(document).ready(function() {
        $(".category-slider").owlCarousel({
            margin: 15,
            loop: true,
            dots: false,
            autoplay: true,
            autoplayTimeout: 6000,
            autoplayHoverPause: true,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 3,
                    nav: true,
                },
                600: {
                    items: 5,
                    nav: false,
                },
                1000: {
                    items: 8,
                    nav: true,
                    loop: false,
                },
            },
        });

        $(".product_slider").owlCarousel({
            margin: 15,
            items: 6,
            loop: true,
            dots: false,
            autoplay: true,
            autoplayTimeout: 6000,
            autoplayHoverPause: true,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 2,
                    nav: false,
                },
                600: {
                    items: 5,
                    nav: false,
                },
                1000: {
                    items: 5,
                    nav: false,
                },
            },
        });
        $(".customer-review").owlCarousel({
            margin: 8,
            items: 6,
            loop: true,
            dots: false,
            autoplay: true,
            autoplayTimeout: 6000,
            autoplayHoverPause: true,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 2,
                    nav: false,
                },
                600: {
                    items: 3,
                    nav: false,
                },
                1000: {
                    items: 5,
                    nav: false,
                },
            },
        });

        $(".brand-slider").owlCarousel({
            margin: 2,
            loop: true,
            dots: false,
            nav: false,
            autoplay: true,
            autoplayTimeout: 6000,
            autoplayHoverPause: true,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 5,
                    nav: true,
                },
                600: {
                    items: 10,
                    nav: false,
                },
                1000: {
                    items: 15,
                    nav: true,
                    loop: false,
                },
            },
        });
    });
</script>

<script>
    $("#simple_timer").syotimer({
        date: new Date(2015, 0, 1),
        layout: "hms",
        doubleNumbers: false,
        effectType: "opacity",

        periodUnit: "d",
        periodic: true,
        periodInterval: 1,
    });
</script>
@endpush
