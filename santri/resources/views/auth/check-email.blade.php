@extends('auth.layouts.app')
@section('title')
    Email
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="tbr_auth_wrap">
                    <div class="card tbr_card mb-2">
                        <div class="card-header">
                            <h5 class="tbr_title tbr_weight-bold">Tambahkan Email</h5>
                        </div>
                        <div class="card-body py-4">
                            <div class="text-center mb-4">
                                <p>
                                    Jika suatu saat kamu ingin memulihkan akun, kami memerlukan alamat email kamu.
                                </p>
                            </div>

                            <form method="POST" action="{{ route('checkEmail.update') }}">
                                {{ csrf_field() }}
                                @method('PATCH')
                                <div class="form-group mb-4">
                                    <input
                                        type="text"
                                        class="form-control {{ $errors->has('email') ? ' is-invalid' : '' }}"
                                        id="email"
                                        name="email"
                                        placeholder="Email"
                                        spellcheck="false"
                                        required
                                        autofocus
                                    >
                                    @if($errors->has('email'))
                                        <div class="invalid-feedback">
                                            {{ $errors->first('email') }}
                                        </div>
                                    @endif
                                </div>

                                <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary mx-auto">Selanjutnya</button>
                            </form>
                        </div>
                    </div>
                    <a class="text-center d-block tbr_text-grey" href="{{ route('paymentHistory') }}">Skip, lain kali saja</a>
                </div>
            </div>
        </div>
    </div>
@endsection