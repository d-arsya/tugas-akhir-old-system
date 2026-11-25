<div class="tbr_vertical_tab mb-3 mb-lg-0">
    <div class="nav">
        <a class="nav-link active" anim="ripple" data-toggle="pill" href="#v-academic" aria-selected="false">Akademik</a>
        <a class="nav-link" anim="ripple" data-toggle="pill" href="#v-religion" aria-selected="true">Agama</a>
        <a class="nav-link" anim="ripple" data-toggle="pill" href="#v-gender" aria-selected="false">Jenis Kelamin</a>
        <a class="nav-link" anim="ripple" data-toggle="pill" href="#v-nationality" aria-selected="false">Kewarganegaraan</a>
        <a class="nav-link" anim="ripple" data-toggle="pill" href="#v-family" aria-selected="false">Keluarga</a>
        <a class="nav-link" anim="ripple" data-toggle="pill" href="#v-blood-type" aria-selected="false">Golongan Darah</a>
        <a class="nav-link" anim="ripple" data-toggle="pill" href="#v-health" aria-selected="false">Kesehatan</a>
        <a class="nav-link" anim="ripple" data-toggle="pill" href="#v-reading" aria-selected="false">Membaca</a>
        <a class="nav-link" anim="ripple" data-toggle="pill" href="#v-education" aria-selected="false">Pendidikan</a>
        <a class="nav-link" anim="ripple" data-toggle="pill" href="#v-location" aria-selected="false">Lokasi</a>
    </div>
    <div class="tab-content">
        <div class="tab-pane fade show active" id="v-academic">
            @include('cheatsheet.partials.v-academic')
        </div>
        <div class="tab-pane fade" id="v-religion">
            @include('cheatsheet.partials.v-religion')
        </div>
        <div class="tab-pane fade" id="v-gender">
            @include('cheatsheet.partials.v-gender')
        </div>
        <div class="tab-pane fade" id="v-nationality">
            @include('cheatsheet.partials.v-nationality')
        </div>
        <div class="tab-pane fade" id="v-family">
            @include('cheatsheet.partials.v-family')
        </div>
        <div class="tab-pane fade" id="v-blood-type">
            @include('cheatsheet.partials.v-blood-type')
        </div>
        <div class="tab-pane fade" id="v-health">
            @include('cheatsheet.partials.v-health')
        </div>
        <div class="tab-pane fade" id="v-reading">
            @include('cheatsheet.partials.v-reading')
        </div>
        <div class="tab-pane fade" id="v-education">
            @include('cheatsheet.partials.v-education')
        </div>
        <div class="tab-pane fade" id="v-location">
            @include('cheatsheet.partials.v-location')
        </div>
    </div>
</div>