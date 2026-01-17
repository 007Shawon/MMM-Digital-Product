@extends('backEnd.layouts.master')
@section('title','Fraud Checker API Settings')

@section('content')
<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Fraud Checker API Settings</h4>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">

                    <form action="{{ route('admin.fraud.check.setting') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label d-flex justify-content-between align-items-center">
                                <span>Fraud Checker API Key</span>

                                <a href="https://fraudchecker.link/panel/developer-api/" 
                                   target="_blank" 
                                   class="btn btn-sm btn-info">
                                   Get API Key
                                </a>
                            </label>
                            
                            <input type="text" name="fraud_check_bd_api" class="form-control" 
                                   value="{{ $setting->fraud_check_bd_api ?? '' }}" required>
                        </div>

                        <button class="btn btn-primary">Save API Key</button>

                    </form>

                </div>
            </div>
        </div>
    </div>

</div>
@endsection
