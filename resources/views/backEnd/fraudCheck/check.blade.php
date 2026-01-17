@extends('backEnd.layouts.master')
@section('title','Fraud Check')

@section('content')
<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Fraud Checker</h4>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Search Form -->
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">

                    <form action="{{ route('admin.fraud.check.submit') }}" method="GET">
                        <div class="mb-3">
                            <label class="form-label">Enter Mobile Number (BD)</label>
                            <input type="text" name="phone" class="form-control" value="{{ request('phone') }}" required>
                        </div>

                        <button class="btn btn-success">Check Now</button>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- Result Area -->
    @isset($result)
    <div class="row mt-4 justify-content-center">
        <div class="col-lg-8">

            <div class="card">
                <div class="card-body">

                    <h4 class="mb-3">Result for: {{ $result['mobile_number'] }}</h4>

                    <table class="table table-bordered">
                        <tr><th>Total Parcels</th><td>{{ $result['total_parcels'] }}</td></tr>
                        <tr><th>Total Delivered</th><td>{{ $result['total_delivered'] }}</td></tr>
                        <tr><th>Total Cancelled</th><td>{{ $result['total_cancel'] }}</td></tr>
                    </table>

                    <h5 class="mt-3">Courier Wise Breakdown</h5>

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Courier</th>
                                <th>Total</th>
                                <th>Delivered</th>
                                <th>Cancelled</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($result['apis'] as $courier => $data)
                            <tr>
                                <td>{{ $courier }}</td>
                                <td>{{ $data['total_parcels'] }}</td>
                                <td>{{ $data['total_delivered_parcels'] }}</td>
                                <td>{{ $data['total_cancelled_parcels'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </div>
    @endisset

</div>
@endsection
