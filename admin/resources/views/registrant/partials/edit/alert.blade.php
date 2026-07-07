@if (session()->has('success'))
	<div class="mb-4">
        <div class="alert tbr_alert-success" role="alert">
            Anda berhasil menambahkan pendaftar baru dengan data di bawah ini.
        </div>
	</div>
@endif
@if ($data->registered_by_admin)
	<div class="mb-4">
        <div class="alert tbr_alert-warning" role="alert">
            Anda juga dapat menambahkan akun untuk pendaftar yang sudah didaftarkan
            agar pendaftar bisa melihat pengumuman pada halaman PSB. Silakan pilih tab
            atau menu account di bawah dengan icon kunci.
        </div>
	</div>
@endif
