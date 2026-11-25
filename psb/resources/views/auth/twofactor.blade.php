@extends('auth.layouts.app')
@section('title')
    Two Factor Authentication
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="tbr_auth_wrap">
                    <div class="card tbr_card">
                        <div class="card-header">
                            <h5 class="tbr_title tbr_weight-bold">Verifikasi</h5>
                        </div>
                        <div class="card-body py-4">
                            <div class="text-center mb-4">
                                <p>
                                    Sebelum melanjutkan, harap periksa email Anda.
                                    Jika Anda tidak menerima kode two factor authentication silakan klik
                                    <a href="{{ route('verify.resend') }}">disini.</a>
                                </p>
                            </div>

                            @if(session()->has('message'))
                                <div class="alert tbr_alert-secondary text-center mb-4">
                                    {{ session()->get('message') }}
                                </div>
                            @endif

                            <form method="POST" action="{{ route('verify.store') }}">
                                {{ csrf_field() }}

                                <div class="form-group mb-4">
                                    <input
                                        type="text"
                                        class="form-control {{ $errors->has('two_factor_code') ? ' is-invalid' : '' }}"
                                        id="two_factor_code"
                                        name="two_factor_code"
                                        placeholder="Kode two factor authentication"
                                        spellcheck="false"
                                        required
                                        autofocus
                                    >
                                    @if($errors->has('two_factor_code'))
                                        <div class="invalid-feedback">
                                            {{ $errors->first('two_factor_code') }}
                                        </div>
                                    @endif
                                </div>

                                <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary mx-auto">Verifikasi</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection