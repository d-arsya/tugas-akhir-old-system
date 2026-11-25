<div class="row no-gutters justify-content-center">
    <div class="col-xl-9 col-lg-9 col-md-10 col-sm-12 col-12">
        {{-- Dynamic Form --}}
        @if (getInputVisibility($settings, 35))
            <div class="form-group">
                <textarea
                    class="summernote d-none @error('gift') is-invalid @enderror"
                    id="gift"
                    name="gift"
                >{{ $identity->gift }}</textarea>
                @error('gift')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        @endif
    </div>
</div>