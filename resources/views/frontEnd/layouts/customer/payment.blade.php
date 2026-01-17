@extends('frontEnd.layouts.master')
@section('title','Add Balance')
@section('content')

<section class="auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-5">
                <div class="form-content">

                    <p class="auth-title"> ব্যালেন্স যুক্ত করুন </p>

                    <form action="{{ route('deposit.create') }}" method="POST" data-parsley-validate="">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="amount">টাকার পরিমাণ (BDT)</label>
                            <input type="number"
                                   id="amount"
                                   class="form-control @error('amount') is-invalid @enderror"
                                   name="amount"
                                   value="{{ old('amount') }}"
                                   required
                                   min="1"
                                   placeholder="যেমন: 100">
                            @error('amount')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <button class="submit-btn"> পেমেন্ট করুন </button>
                        </div>

                    </form>

                    <div class="register-now no-account">
                        <p> আপনার অ্যাকাউন্টের ব্যালেন্স যুক্ত করতে উপরের ফর্মটি পূরণ করুন </p>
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
@endpush
