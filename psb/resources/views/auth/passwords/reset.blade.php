@extends('auth.layouts.app')
@section('title')
    Reset Password
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="tbr_auth_wrap">
                    <div class="card tbr_card">
                        <div class="card-header">
                            <h5 class="tbr_title tbr_weight-bold">Reset Password</h5>
                        </div>
                        <div class="card-body py-4">
                            
                            <div class="text-center mb-4">
                                <p>
                                    Silakan membuat password baru dan
                                    pastikan kamu selalu mengingatnya.
                                </p>
                            </div>

                            <form method="POST" action="{{ route('password.update') }}">
                                @csrf
                                <input type="hidden" name="token" value="{{ $token }}">
                                <div class="form-group">
                                    <input
                                        type="email" 
                                        id="email" 
                                        class="form-control @error('email') is-invalid @enderror" 
                                        name="email" 
                                        value="{{ $email ?? old('email') }}" 
                                        autocomplete="email"
                                        spellcheck="false"
                                        required
                                        readonly
                                    >
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <input
                                        type="password" 
                                        id="password" 
                                        class="form-control @error('password') is-invalid @enderror" 
                                        name="password" 
                                        autocomplete="new-password"
                                        spellcheck="false"
                                        required
                                        autofocus
                                    >
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group mb-4">
                                    <input 
                                        type="password" 
                                        id="password-confirm" 
                                        class="form-control" 
                                        name="password_confirmation" 
                                        autocomplete="new-password"
                                        spellcheck="false"
                                        required 
                                    >
                                </div>

                                <button type="submit" anim="ripple" class="btn tbr_btn tbr_btn-primary mx-auto">Simpan</button>
                                <div class="text-center">
                                    <p class="pt-2 mt-4 mb-0">
                                        Anda sudah ingat?
                                        <a href="{{ url('/login') }}">Login</a>
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection