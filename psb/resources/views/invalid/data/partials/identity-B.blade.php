<div class="row no-gutters justify-content-center">
    <div class="col-xl-9 col-lg-9 col-md-10 col-sm-12 col-12">
        @if (getInputVisibility($settings, 30))
            {{-- Dynamic Form --}}
            <div class="form-group mb-0">
                <textarea
                    class="summernote d-none"
                    id="learning_achievment"
                    name="learning_achievment"
                >{{ $identity->learning_achievment }}</textarea>
                @error('learning_achievment')
                    <span class="invalid-feedback" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        @endif
    </div>
</div>