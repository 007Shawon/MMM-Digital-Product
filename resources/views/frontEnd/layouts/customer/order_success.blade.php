@extends('frontEnd.layouts.master')
@section('title','Order Success')
@section('content')

    <section class="customer-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-8">
                    <div class="success-img">
                        <img src="{{ asset('public/frontEnd/images/order-success.png') }}" alt="">
                    </div>
                    <div class="success-title">
                        <h2>আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে। আমাদের প্রতিনিধি শীঘ্রই আপনার সাথে যোগাযোগ করবেন।</h2>
                    </div>

                    @php
                        $orderAmount = floatval($order->amount);
                        $orderDiscount = floatval($order->discount ?? 0);
                        $orderShipping = floatval($order->shipping_charge ?? 0);
                        $payments = $order->payment ?? null;
                    @endphp

                    <h5 class="my-3">Your Order Details</h5>
                    <table class="table table-bordered">
                        <tbody>
                        <tr>
                            <td>Invoice ID: <strong>{{ $order->invoice_id }}</strong></td>
                            <td>Date: <strong>{{ $order->created_at->format('d-m-Y') }}</strong></td>
                            <td>Phone: <strong>{{ $order->customer?->phone ?? 'N/A' }}</strong></td>
                            <td>Email: <strong>{{ $order->customer?->email ?? 'N/A' }}</strong></td>
                        </tr>
                        {{--<tr>
                            <td colspan="4">Payment Method: <strong>{{ $payments?->payment_method ?? 'N/A' }}</strong></td>
                        </tr>--}}
                        </tbody>
                    </table>

                    <h5 class="my-4">Billing Details</h5>
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Product</th>
                            <th>Total</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($order->orderdetails as $item)
                            <tr>
                                <td>{{ $item->product_name }} x {{ $item->qty }}
                                    @if($item->product_size) (Size: {{ $item->product_size }}) @endif
                                    @if($item->product_color) (Color: {{ $item->product_color }}) @endif
                                </td>
                                <td>৳{{ number_format(floatval($item->sale_price) * $item->qty, 2) }}</td>
                            </tr>
                        @endforeach
                        {{--<tr>
                            <th class="text-end">Net Total</th>
                            <td>৳{{ number_format($netTotal, 2) }}</td>
                        </tr>--}}
                        <tr>
                            <th class="text-end">Grand Total</th>
                            <td>৳{{ number_format($orderAmount, 2) }}</td>
                        </tr>
                        </tbody>
                    </table>

                    <h5 class="my-4">Billing Address</h5>
                    <p>{{ $order->customer?->name ?? '' }}</p>
                    <p>{{ $order->customer?->phone ?? '' }}</p>
                    <p>{{ $order->customer?->address ?? '' }}</p>

                    <a href="{{ route('home') }}" class="btn btn-primary my-3">Go To Home</a>
                    <button onclick="showTotalAndDownload()" class="btn btn-success">Save PDF</button>
                </div>
            </div>
        </div>
    </section>

    <section id="customer-invoice" style="display:none;">
        <div class="container">
            <div class="invoice-innter" style="width:760px;margin:0 auto;background:#fff;padding:30px;">
                <table style="width:100%">
                    <tr>
                        <td style="width:40%">
                            <img src="{{ asset($generalsetting->white_logo) }}" width="190" alt="">
                            <p><strong>Payment Method:</strong> {{ $payments?->payment_method ?? 'N/A' }}</p>
                            <p><strong>Invoice From:</strong> {{ $generalsetting->name }}</p>
                            <p>{{ $contact->phone }}</p>
                            <p>{{ $contact->email }}</p>
                            <p>{{ $contact->address }}</p>
                        </td>
                        <td style="width:60%">
                            <p style="text-align:right;">Invoice ID: #{{ $order->invoice_id }}</p>
                            <p style="text-align:right;">Date: {{ $order->created_at->format('d-m-Y') }}</p>
                            <p style="text-align:right;"><strong>Invoice To:</strong></p>
                            <p style="text-align:right;">{{ $order->shipping?->name ?? '' }}</p>
                            <p style="text-align:right;">{{ $order->shipping?->phone ?? '' }}</p>
                            <p style="text-align:right;">{{ $order->shipping?->address ?? '' }}</p>
                            <p style="text-align:right;">{{ $order->shipping?->area ?? '' }}</p>
                        </td>
                    </tr>
                </table>

                <table class="table" style="margin-top:30px;">
                    <thead style="background:#4DBC60;color:#fff;">
                    <tr>
                        <th>SL</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Total</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($order->orderdetails as $key=>$value)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $value->product_name }}</td>
                            <td>৳{{ number_format($value->sale_price,2) }}</td>
                            <td>{{ $value->qty }}</td>
                            <td>৳{{ number_format($value->sale_price*$value->qty,2) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

@endsection

@push('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
    <script>
        function showTotalAndDownload() {
            document.getElementById('customer-invoice').style.display = 'block';
            var element = document.querySelector('.invoice-innter');
            html2pdf().from(element).set({ margin:1, filename:'invoice.pdf', html2canvas:{scale:2}, jsPDF:{orientation:'portrait',unit:'mm',format:'a4'} }).save();
            setTimeout(()=>{ document.getElementById('customer-invoice').style.display='none'; }, 100);
        }
    </script>
@endpush
