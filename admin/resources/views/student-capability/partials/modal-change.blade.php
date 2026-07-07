<div id="modalChange" class="zoom-anim-dialog modal-block mfp-hide tbr_custom_modal tbr_modal_zoom_anim tbr_modal_confirm tbr_modal_confirm-warning">
    <section class="card">
        <div class="card-body px-2 py-4">
            <div class="tbr_confirm_icon text-center">
                <svg
                    xmlns="http://www.w3.org/2000/svg" id="Group_76" data-name="Group 76" width="69" height="69" viewBox="0 0 69 69">
                    <rect id="Rectangle_64" data-name="Rectangle 64" width="69" height="69" fill="none"/>
                    <circle id="Ellipse_5" data-name="Ellipse 5" cx="28.5" cy="28.5" r="28.5" transform="translate(6 6)" fill="#f8374b" opacity="0.2"/>
                    <path id="Path_6" data-name="Path 6" d="M20.745,34.9a2.875,2.875,0,1,1-2.875,2.875A2.875,2.875,0,0,1,20.745,34.9Zm-4.051-3.254v-4.77h3.623a7.792,7.792,0,0,0,7.909-8.09,7.792,7.792,0,0,0-7.909-8.09c-4.649,0-7.849,3.5-7.849,8.09H7.336A12.746,12.746,0,0,1,20.317,5.922a12.861,12.861,0,1,1,0,25.72Z" transform="translate(13.755 11.104)" fill="#f8374b" fill-rule="evenodd"/>
                </svg>
            </div>
            <div class="tbr_confirm_contents text-center">
                <div class="tbr_confirm_title">
                    Konfirmasi ubah kesepakatan
                </div>
            </div>
            <ul class="mb-4">
                <li class="mb-2">Tagihan yang sudah dibuat, <span class="tbr_text-primary font-weight-bold">sudah dibayarkan</span> dan/atau sudah <span class="tbr_text-primary font-weight-bold">melewati</span> tanggal jatuh tempo, maka tidak akan berubah nominal biayanya. Dengan demikian transaksi sebelumnya <span class="tbr_text-success font-weight-bold">tetap aman</span></li>
                <li>Tagihan yang sudah terlanjur dibuat dan <span class="tbr_text-primary font-weight-bold">belum dibayar</span>(belum melewati tanggal jatuh tempo), maka nominal biaya akan mengikuti nilai kesanggupan yang baru</li>
            </ul>
            <form action="{{ route('studentCapability.change', $student_grade->id) }}" class="change-main-form" method="POST">
                @csrf
                <div class="tbr_confirm_actions text-center">
                    <button type="button" anim="ripple" class="btn tbr_btn tbr_btn-light modal-dismiss d-inline-flex mr-2">
                        Batal
                    </button>
                    <button type="button" anim="ripple" class="btn tbr_btn tbr_btn-primary tbr_btn_change d-inline-flex mr-2" onclick="specificForm(event, '.change-main-form', '.tbr_btn_change')">
                        <span class="tbr_btn_text">Lanjut</span>
                    </button>
                </div>
                <div class="progress-wrapper d-none p-4">
                    <p class="m-0">Sedang proses menghapus tagihan.</p>
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar tbr_progress_bar_success" role="progressbar"></div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>