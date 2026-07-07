<tbody>
    <tr id="tr_1">
        <td>
            <div class="custom-control custom-checkbox">
                <input
                    type="checkbox"
                    id="data_1"
                    class="custom-control-input tbr_data_check"
                    data-id="1"
                    onclick="checkCheckbox();"
                >
                <label class="custom-control-label" for="data_1"></label>
            </div>
        </td>
        <td>1</td>
        <td>
            <div class="tbr_dt_photo" style="background-image: url({{ asset('assets/svg/etc/No-Photo.svg') }});"></div>
        </td>
        <td>20200102</td>
        <td>Muhammad Fauzan Aldi Ramadhan</td>
        <td>06 Jan 2020</td>
        <td>Gilang Pratama</td>
        <td>IPA</td>
        <td>
            <div class="tbr_label_group d-flex align-items-center">
                <span class="tbr_label_dot tbr_label_dot-success mr-2" data-toggle="tooltip" data-placement="top" title="Status KBM : Active" data-html="true"></span>
                <div class="tbr_label tbr_label-primary">Pendaftaran</div>
            </div>
            <div class="tbr_label_group d-flex align-items-center">
                <span class="tbr_label_dot tbr_label_dot-danger mr-2" data-toggle="tooltip" data-placement="top" title="Status KBM : Deactive" data-html="true"></span>
                <div class="tbr_label tbr_label-success">Naik Kelas</div>
            </div>
            <div class="tbr_label_group d-flex align-items-center">
                <span class="tbr_label_dot tbr_label_dot-success mr-2" data-toggle="tooltip" data-placement="top" title="Status KBM : Active" data-html="true"></span>
                <div class="tbr_label tbr_label-warning">Tinggal Kelas</div>
            </div>
            <div class="dropdown">
                <div class="tbr_label_group tbr_label_group_do d-flex align-items-center">
                    <span class="tbr_label_dot tbr_label_dot-danger mr-2" data-toggle="tooltip" data-placement="top" title="Status KBM : Deactive" data-html="true"></span>
                    <div class="tbr_label tbr_label-danger">Keluar</div>
                    <span
                        id="dropOut"
                        class="tbr_label_read_more"
                        data-toggle="dropdown"
                        aria-haspopup="true"
                        aria-expanded="false"
                        anim="ripple"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="4" viewBox="0 0 18 4">
                            <g id="Group_6233" data-name="Group 6233" transform="translate(11928 4187)">
                                <circle id="Ellipse_360" data-name="Ellipse 360" cx="2" cy="2" r="2" transform="translate(-11928 -4187)" fill="#f8374b"/>
                                <circle id="Ellipse_361" data-name="Ellipse 361" cx="2" cy="2" r="2" transform="translate(-11921 -4187)" fill="#f8374b"/>
                                <circle id="Ellipse_362" data-name="Ellipse 362" cx="2" cy="2" r="2" transform="translate(-11914 -4187)" fill="#f8374b"/>
                            </g>
                        </svg>
                    </span>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropOut">
                        <p class="mb-1 tbr_weight-semi-bold">Muhammad Fauzan Aldi Ramadhan</p>
                        Telah mengundurkan diri sejak tanggal
                        28 Juni 2022. Dikarenakan santri ini
                        tidak mampu bla bla bla.
                    </div>
                </div>
            </div>
            <div class="tbr_label_group d-flex align-items-center">
                <span class="tbr_label_dot tbr_label_dot-success mr-2" data-toggle="tooltip" data-placement="top" title="Status KBM : Active" data-html="true"></span>
                <div class="tbr_label tbr_label-tertiary">Mutasi</div>
            </div>
            <div class="tbr_label_group d-flex align-items-center">
                <span class="tbr_label_dot tbr_label_dot-success mr-2" data-toggle="tooltip" data-placement="top" title="Status KBM : Active" data-html="true"></span>
                <div class="tbr_label tbr_label-info">Kenaikan Kelas</div>
            </div>
            <div class="tbr_label_group d-flex align-items-center">
                <span class="tbr_label_dot tbr_label_dot-danger mr-2" data-toggle="tooltip" data-placement="top" title="Status KBM : Deactive" data-html="true"></span>
                <div class="tbr_label tbr_label-secondary">Lulus</div>
            </div>
        </td>
        <td>
            <div class="tbr_label tbr_label-success">Active</div>
        </td>
        <td>
            <div class="actions">
                <a href="{{ route('student.edit') }}">
                    <img src="{{ asset('assets/svg/icons/data_detail.svg') }}" alt="Detail" >
                </a>
                <a
                    href="#modaDelete"
                    class="modal-with-zoom-anim ws-normal"
                    onclick="deleteData(event, 1, ``)">
                    <img src="{{ asset('assets/svg/icons/data_destroy.svg') }}" alt="Destroy" >
                </a>
            </div>
        </td>
    </tr>
    <tr id="tr_2">
        <td>
            <div class="custom-control custom-checkbox">
                <input
                    type="checkbox"
                    id="data_2"
                    class="custom-control-input tbr_data_check"
                    data-id="2"
                    onclick="checkCheckbox();"
                >
                <label class="custom-control-label" for="data_2"></label>
            </div>
        </td>
        <td>2</td>
        <td>
            <div class="tbr_dt_photo" style="background-image: url({{ asset('assets/svg/etc/No-Photo.svg') }});"></div>
        </td>
        <td>20200102</td>
        <td>Alexander Doe Junior</td>
        <td>06 Jan 2020</td>
        <td>Susan Doe Junior</td>
        <td>Tata Boga</td>
        <td>
            <div class="tbr_label_group d-flex align-items-center">
                <span class="tbr_label_dot tbr_label_dot-success mr-2" data-toggle="tooltip" data-placement="top" title="Status KBM : Active" data-html="true"></span>
                <div class="tbr_label tbr_label-primary">Pendaftaran</div>
            </div>
        </td>
        <td>
            <div class="tbr_label tbr_label-success">Active</div>
        </td>
        <td>
            <div class="actions">
                <a href="{{ route('student.edit') }}">
                    <img src="{{ asset('assets/svg/icons/data_detail.svg') }}" alt="Detail" >
                </a>
                <a
                    href="#modaDelete"
                    class="modal-with-zoom-anim ws-normal"
                    onclick="deleteData(event, 1, ``)">
                    <img src="{{ asset('assets/svg/icons/data_destroy.svg') }}" alt="Destroy" >
                </a>
            </div>
        </td>
    </tr>
    <tr id="tr_3">
        <td>
            <div class="custom-control custom-checkbox">
                <input
                    type="checkbox"
                    id="data_3"
                    class="custom-control-input tbr_data_check"
                    data-id="3"
                    onclick="checkCheckbox();"
                >
                <label class="custom-control-label" for="data_3"></label>
            </div>
        </td>
        <td>3</td>
        <td>
            <div class="tbr_dt_photo" style="background-image: url({{ asset('assets/svg/etc/No-Photo.svg') }});"></div>
        </td>
        <td>20200102</td>
        <td>Alexander Doe Junior</td>
        <td>06 Jan 2020</td>
        <td>Susan Doe Junior</td>
        <td>Tata Boga</td>
        <td>
            <div class="tbr_label_group d-flex align-items-center">
                <span class="tbr_label_dot tbr_label_dot-success mr-2" data-toggle="tooltip" data-placement="top" title="Status KBM : Active" data-html="true"></span>
                <div class="tbr_label tbr_label-primary">Pendaftaran</div>
            </div>
        </td>
        <td>
            <div class="tbr_label tbr_label-success">Active</div>
        </td>
        <td>
            <div class="actions">
                <a href="{{ route('student.edit') }}">
                    <img src="{{ asset('assets/svg/icons/data_detail.svg') }}" alt="Detail" >
                </a>
                <a
                    href="#modaDelete"
                    class="modal-with-zoom-anim ws-normal"
                    onclick="deleteData(event, 1, ``)">
                    <img src="{{ asset('assets/svg/icons/data_destroy.svg') }}" alt="Destroy" >
                </a>
            </div>
        </td>
    </tr>
    <tr id="tr_4">
        <td>
            <div class="custom-control custom-checkbox">
                <input
                    type="checkbox"
                    id="data_4"
                    class="custom-control-input tbr_data_check"
                    data-id="4"
                    onclick="checkCheckbox();"
                >
                <label class="custom-control-label" for="data_4"></label>
            </div>
        </td>
        <td>4</td>
        <td>
            <div class="tbr_dt_photo" style="background-image: url({{ asset('assets/svg/etc/No-Photo.svg') }});"></div>
        </td>
        <td>20200102</td>
        <td>Alexander Doe Junior</td>
        <td>06 Jan 2020</td>
        <td>Susan Doe Junior</td>
        <td>Tata Boga</td>
        <td>
            <div class="tbr_label_group d-flex align-items-center">
                <span class="tbr_label_dot tbr_label_dot-success mr-2" data-toggle="tooltip" data-placement="top" title="Status KBM : Active" data-html="true"></span>
                <div class="tbr_label tbr_label-primary">Pendaftaran</div>
            </div>
        </td>
        <td>
            <div class="tbr_label tbr_label-success">Active</div>
        </td>
        <td>
            <div class="actions">
                <a href="{{ route('student.edit') }}">
                    <img src="{{ asset('assets/svg/icons/data_detail.svg') }}" alt="Detail" >
                </a>
                <a
                    href="#modaDelete"
                    class="modal-with-zoom-anim ws-normal"
                    onclick="deleteData(event, 1, ``)">
                    <img src="{{ asset('assets/svg/icons/data_destroy.svg') }}" alt="Destroy" >
                </a>
            </div>
        </td>
    </tr>
    <tr id="tr_5">
        <td>
            <div class="custom-control custom-checkbox">
                <input
                    type="checkbox"
                    id="data_5"
                    class="custom-control-input tbr_data_check"
                    data-id="5"
                    onclick="checkCheckbox();"
                >
                <label class="custom-control-label" for="data_5"></label>
            </div>
        </td>
        <td>5</td>
        <td>
            <div class="tbr_dt_photo" style="background-image: url({{ asset('assets/svg/etc/No-Photo.svg') }});"></div>
        </td>
        <td>20200102</td>
        <td>Alexander Doe Junior</td>
        <td>06 Jan 2020</td>
        <td>Susan Doe Junior</td>
        <td>Tata Boga</td>
        <td>
            <div class="tbr_label_group d-flex align-items-center">
                <span class="tbr_label_dot tbr_label_dot-success mr-2" data-toggle="tooltip" data-placement="top" title="Status KBM : Active" data-html="true"></span>
                <div class="tbr_label tbr_label-primary">Pendaftaran</div>
            </div>
        </td>
        <td>
            <div class="tbr_label tbr_label-success">Active</div>
        </td>
        <td>
            <div class="actions">
                <a href="{{ route('student.edit') }}">
                    <img src="{{ asset('assets/svg/icons/data_detail.svg') }}" alt="Detail" >
                </a>
                <a
                    href="#modaDelete"
                    class="modal-with-zoom-anim ws-normal"
                    onclick="deleteData(event, 1, ``)">
                    <img src="{{ asset('assets/svg/icons/data_destroy.svg') }}" alt="Destroy" >
                </a>
            </div>
        </td>
    </tr>
</tbody>