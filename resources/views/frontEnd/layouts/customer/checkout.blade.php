@extends('frontEnd.layouts.master')
@section('title', 'Customer Checkout')

@push('css')
    <link rel="stylesheet" href="{{ asset('public/frontEnd/css/select2.min.css') }}"/>
    <style>
        .checkout-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            background: #fff;
            margin-bottom: 20px;
        }

        .checkout-card h5 {
            margin-bottom: 15px;
            font-weight: bold;
        }

        .checkout-products {
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 15px;
            background: #fafafa;
            margin-bottom: 20px;
        }

        .checkout-products ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .checkout-products li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px dashed #ddd;
        }

        .checkout-products li:last-child {
            border-bottom: none;
        }

        .checkout-products .product-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .checkout-products img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
        }

        .checkout-products .quantity {
            font-weight: bold;
            margin-left: 5px;
        }

        .checkout-total {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 1.1rem;
            padding: 10px 0;
            border-top: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
            margin-top: 10px;
        }

        .order_place {
            width: 100%;
            padding: 12px;
            font-size: 1.1rem;
            background-color: #28a745;
            border: none;
            color: #fff;
            border-radius: 6px;
            cursor: pointer;
        }

        .order_place:hover {
            background-color: #218838;
        }
    </style>
@endpush

@section('content')
    <section class="checkout-section">
        @php
            $subtotal = 0;
            $cartItems = Cart::instance('shopping')->content();
            foreach($cartItems as $item) {
                $subtotal += $item->price * $item->qty;
            }
        @endphp

        <div class="container">
            <div class="row">
                <!-- Left Column: Order Info -->
                <div class="col-md-6">
                    <div class="checkout-card">
                        <h5>আপনার তথ্য</h5>
                        <form action="{{ route('customer.ordersave') }}" method="POST" data-parsley-validate="">
                            @csrf
                            <!-- Name -->
                            <div class="form-group mb-3">
                                <label for="name">আপনার নাম *</label>
                                <input type="text" id="name"
                                       class="form-control @error('name') is-invalid @enderror" name="name"
                                       value="@if(Auth::guard('customer')->user()){{ Auth::guard('customer')->user()->name }}@else{{ old('name') }} @endif"
                                       required />
                                @error('name')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div class="form-group mb-3">
                                <label for="phone">মোবাইল নাম্বার *</label>
                                <input type="text" minlength="11" maxlength="11" pattern="0[0-9]+"
                                       title="Please enter an 11-digit number." id="phone"
                                       class="form-control @error('phone') is-invalid @enderror" name="phone"
                                       value="@if(Auth::guard('customer')->user()){{ Auth::guard('customer')->user()->phone }}@else{{ old('phone') }}@endif"
                                       required />
                                @error('phone')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="form-group mb-3">
                                <label for="email">ইমেইল *</label>
                                <input type="email" id="email"
                                       class="form-control @error('email') is-invalid @enderror" name="email"
                                       value="@if(Auth::guard('customer')->user()){{ Auth::guard('customer')->user()->email }}@else{{ old('email') }} @endif"
                                       required />
                                @error('email')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <!-- Address -->
                            <div class="form-group mb-3">
                                <label for="address">ঠিকানা *</label>
                                <input type="address" id="address"
                                       class="form-control @error('address') is-invalid @enderror" name="address"
                                       value="@if(Auth::guard('customer')->user()){{ Auth::guard('customer')->user()->address }}@else{{ old('address') }} @endif"
                                       required />
                                @error('address')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="order_place">অর্ডার করুন</button>
                        </form>
                    </div>
                </div>

                <!-- Right Column: Selected Products + Total -->
                <div class="col-md-6">
                    <div class="checkout-products">
                        <h5>নির্বাচিত প্রোডাক্টসমূহ</h5>
                        <ul>
                            @foreach($cartItems as $item)
                                <li>
                                    <div class="product-info">
                                        <img src="{{ asset($item->options->image) }}" alt="{{ $item->name }}">
                                        <div>
                                            <div>{{ $item->name }}
                                                @if($item->options->product_size)
                                                    (Size: {{ $item->options->product_size }})
                                                @endif
                                                @if($item->options->product_color)
                                                    (Color: {{ $item->options->product_color }})
                                                @endif
                                            </div>
                                            <div>Quantity: <span class="quantity">{{ $item->qty }}</span></div>
                                        </div>
                                    </div>
                                    <span>৳ {{ $item->price * $item->qty }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <!-- Dynamic Total -->
                        <div class="checkout-total">
                            <span>মোট</span>
                            <span id="net_total">৳ {{ $subtotal }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script src="{{ asset('public/frontEnd/js/parsley.min.js') }}"></script>
    <script src="{{ asset('public/frontEnd/js/form-validation.init.js') }}"></script>
    <script src="{{ asset('public/frontEnd/js/select2.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            $(".select2").select2();
        });
    </script>
@endpush
