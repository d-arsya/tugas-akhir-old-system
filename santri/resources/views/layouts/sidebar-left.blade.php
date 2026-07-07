<div>
    <div class="d-flex d-md-none my-4 my-md-4">
        <button class="btn tbr_btn tbr_btn-primary btn-block" id="responsive-sidebar-button">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32">
                <g id="Group_6658" data-name="Group 6658" opacity="0.5">
                    <rect id="Rectangle_2891" data-name="Rectangle 2891" width="32" height="32" fill="none">
                    </rect>
                    <rect id="Rectangle_3014" data-name="Rectangle 3014" width="20" height="4" rx="2"
                        transform="translate(6 8)" fill="#fff"></rect>
                    <rect id="Rectangle_3015" data-name="Rectangle 3015" width="20" height="4" rx="2"
                        transform="translate(6 14)" fill="#fff" opacity="0.3"></rect>
                    <rect id="Rectangle_3016" data-name="Rectangle 3016" width="20" height="4" rx="2"
                        transform="translate(6 20)" fill="#fff" opacity="0.3"></rect>
                </g>
            </svg>
            Menu Navigasi
        </button>
    </div>
    <ul class="list-group d-none d-md-flex mb-0 mt-5 mb-md-4">
        <a href="{{ route('paymentHistory') }}"
            class="tbr_list_item tbr_weight-medium {{ request()->segment(1) === 'payment-history' ? 'active' : '' }}">
            <span></span>
            <div class="d-flex">
                <img src="{{ asset('assets/svg/icons/icon_clipboard_pink.svg') }}" alt="clipboard" class="mr-3">
                Pembayaran Santri
            </div>
        </a>
        <a href="{{ route('profile') }}"
            class="tbr_list_item tbr_weight-medium mt-3 {{ request()->segment(1) === 'profile' ? 'active' : '' }}">
            <span></span>
            <div class="d-flex">
                <img src="{{ asset('assets/svg/icons/icon_user_yellow.svg') }}" alt="user" class="mr-3">
                Profil Saya
            </div>
        </a>
        <a href="{{ route('setting') }}"
            class="tbr_list_item tbr_weight-medium mt-3 {{ request()->segment(1) === 'setting' ? 'active' : '' }}">
            <span></span>
            <div class="d-flex">
                <img src="{{ asset('assets/svg/icons/icon_gear_green.svg') }}" alt="gear" class="mr-3">
                <div class="mr-2">
                    Pengaturan
                </div>
                @if (auth()->user()->hasVerifiedEmail() === false && auth()->user()->email != null)
                    <svg xmlns="http://www.w3.org/2000/svg" class="alert_svg float-right" width="32" height="32"
                        viewBox="0 0 32 32">
                        <g id="Group_4986" data-name="Group 4986" transform="translate(-3 -3)">
                            <circle id="Ellipse_171" data-name="Ellipse 171" cx="16" cy="16" r="16"
                                transform="translate(3 3)" fill="#FFA801" opacity="0.3" />
                            <g id="Group_4985" data-name="Group 4985">
                                <rect id="Rectangle_1468" data-name="Rectangle 1468" width="3" height="13"
                                    rx="1" transform="translate(18 11)" fill="#FFA801" />
                                <rect id="Rectangle_1469" data-name="Rectangle 1469" width="3" height="3"
                                    rx="1" transform="translate(18 26)" fill="#FFA801" />
                            </g>
                        </g>
                    </svg>
                @elseif (auth()->user()->email === null)
                    <svg xmlns="http://www.w3.org/2000/svg" class="alert_svg float-right" width="32" height="32"
                        viewBox="0 0 32 32">
                        <g id="Group_4986" data-name="Group 4986" transform="translate(-3 -3)">
                            <circle id="Ellipse_171" data-name="Ellipse 171" cx="16" cy="16" r="16"
                                transform="translate(3 3)" fill="#F8374B" opacity="0.3" />
                            <g id="Group_4985" data-name="Group 4985">
                                <rect id="Rectangle_1468" data-name="Rectangle 1468" width="3" height="13"
                                    rx="1" transform="translate(18 11)" fill="#F8374B" />
                                <rect id="Rectangle_1469" data-name="Rectangle 1469" width="3" height="3"
                                    rx="1" transform="translate(18 26)" fill="#F8374B" />
                            </g>
                        </g>
                    </svg>
                @endif
            </div>
        </a>
        <a href="{{ auth()->user()->ewallet()->exists()? route('ewallet.index'): route('ewallet.createPin') }}"
            class="tbr_list_item tbr_weight-medium my-3 {{ request()->segment(1) === 'e-wallet' ? 'active' : '' }}">
            <span></span>
            <div class="d-flex align-items-center">
                <div class="mr-3">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path opacity="0.3"
                            d="M10 2H4C2.89543 2 2 2.89543 2 4V12C2 13.1046 2.89543 14 4 14H10C11.1046 14 12 13.1046 12 12V4C12 2.89543 11.1046 2 10 2Z"
                            fill="#6866E9" />
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M4 6H20C20.5304 6 21.0391 6.21071 21.4142 6.58579C21.7893 6.96086 22 7.46957 22 8V20C22 20.5304 21.7893 21.0391 21.4142 21.4142C21.0391 21.7893 20.5304 22 20 22H4C3.46957 22 2.96086 21.7893 2.58579 21.4142C2.21071 21.0391 2 20.5304 2 20V8C2 7.46957 2.21071 6.96086 2.58579 6.58579C2.96086 6.21071 3.46957 6 4 6ZM18 16C18.3956 16 18.7822 15.8827 19.1111 15.6629C19.44 15.4432 19.6964 15.1308 19.8478 14.7654C19.9991 14.3999 20.0387 13.9978 19.9616 13.6098C19.8844 13.2219 19.6939 12.8655 19.4142 12.5858C19.1345 12.3061 18.7781 12.1156 18.3902 12.0384C18.0022 11.9613 17.6001 12.0009 17.2346 12.1522C16.8692 12.3036 16.5568 12.56 16.3371 12.8889C16.1173 13.2178 16 13.6044 16 14C16 14.5304 16.2107 15.0391 16.5858 15.4142C16.9609 15.7893 17.4696 16 18 16Z"
                            fill="#6866E9" />
                    </svg>
                </div>
                Dompet Digital
                {{-- <div class="d-flex justify-content-end flex-grow-1 align-items-center">
                    <svg class="arrow_down" width="20" height="18" viewBox="0 0 20 18" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M15.7311 7.89767C15.7316 8.00682 15.7051 8.11469 15.6534 8.21334C15.6017 8.31198 15.5262 8.39889 15.4324 8.46767L10.584 11.9957C10.4394 12.1033 10.258 12.1621 10.0707 12.1621C9.88346 12.1621 9.70201 12.1033 9.55745 11.9957L4.7101 8.34367C4.62839 8.28228 4.56085 8.20694 4.51135 8.12195C4.46184 8.03696 4.43134 7.94399 4.42158 7.84835C4.41182 7.7527 4.423 7.65626 4.45447 7.56452C4.48595 7.47278 4.5371 7.38754 4.60501 7.31367C4.67292 7.2398 4.75627 7.17875 4.85028 7.134C4.94429 7.08925 5.04714 7.06168 5.15294 7.05285C5.25874 7.04403 5.36542 7.05414 5.46691 7.08259C5.56839 7.11104 5.66268 7.15728 5.74439 7.21867L10.0751 10.4837L14.4037 7.32867C14.5221 7.23856 14.6667 7.18112 14.8203 7.16319C14.9738 7.14527 15.1298 7.16762 15.2697 7.22757C15.4095 7.28753 15.5274 7.38257 15.6092 7.50138C15.691 7.62018 15.7333 7.75774 15.7311 7.89767Z"
                            fill="#e4007e"></path>
                    </svg>
                </div> --}}
            </div>
        </a>
        {{-- <a href="{{ auth()->user()->ewallet()->exists()? route('ewallet.index'): route('ewallet.createPin') }}"
            class="tbr_list_item tbr_weight-medium shadow-none item-ewallet {{ request()->segment(1) === 'e-wallet' ? '' : 'd-none' }} {{ request()->segment(1) === 'e-wallet' && request()->segment(2) !== 'transaction-history' ? 'active' : '' }}"
            style="border-radius: 12px 12px 0 0 !important;">
            <span></span>
            <div class="d-flex">
                <svg width="23" height="20" viewBox="0 0 23 20" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.7788 0H0.654907V20H22.7788V0Z" fill="white" />
                    <path
                        d="M11.7169 14C14.1606 14 16.1416 12.2091 16.1416 10C16.1416 7.79086 14.1606 6 11.7169 6C9.27312 6 7.29208 7.79086 7.29208 10C7.29208 12.2091 9.27312 14 11.7169 14Z"
                        fill="#9C9595" />
                </svg>
                Riwayat Saldo
            </div>
        </a>
        <a href="{{ auth()->user()->ewallet()->exists()? route('transaction-history.index'): route('ewallet.createPin') }}"
            class="tbr_list_item tbr_weight-medium shadow-none item-ewallet {{ request()->segment(1) === 'e-wallet' ? '' : 'd-none' }} {{ request()->segment(1) === 'e-wallet' && request()->segment(2) === 'transaction-history' ? 'active' : '' }}"
            style="border-radius: 0 0 12px 12px !important;">
            <span></span>
            <div class="d-flex">
                <svg width="23" height="20" viewBox="0 0 23 20" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.7788 0H0.654907V20H22.7788V0Z" fill="white" />
                    <path
                        d="M11.7169 14C14.1606 14 16.1416 12.2091 16.1416 10C16.1416 7.79086 14.1606 6 11.7169 6C9.27312 6 7.29208 7.79086 7.29208 10C7.29208 12.2091 9.27312 14 11.7169 14Z"
                        fill="#9C9595" />
                </svg>
                Riwayat Transaksi
            </div>
        </a> --}}
    </ul>
</div>
<div class="tbr_member_aside">
    <ul class="list-group d-md-flex mb-4">
        <a href="{{ route('paymentHistory') }}"
            class="tbr_list_item {{ request()->segment(1) === 'payment-history' ? 'active' : '' }}">
            <span></span>
            <div class="d-flex">
                <img src="{{ asset('assets/svg/icons/icon_clipboard_pink.svg') }}" alt="clipboard" class="mr-3">
                Pembayaran Santri
            </div>
        </a>
        <a href="{{ route('profile') }}"
            class="tbr_list_item mt-3 {{ request()->segment(1) === 'profile' ? 'active' : '' }}">
            <span></span>
            <div class="d-flex">
                <img src="{{ asset('assets/svg/icons/icon_user_yellow.svg') }}" alt="user" class="mr-3">
                Profil Saya
            </div>
        </a>
        <a href="{{ route('setting') }}"
            class="tbr_list_item mt-3 {{ request()->segment(1) === 'setting' ? 'active' : '' }}">
            <span></span>
            <div class="d-flex">
                <img src="{{ asset('assets/svg/icons/icon_gear_green.svg') }}" alt="gear" class="mr-3">
                <div class="mr-2">
                    Pengaturan
                </div>
                @if (auth()->user()->hasVerifiedEmail() === false && auth()->user()->email != null)
                    <svg xmlns="http://www.w3.org/2000/svg" class="alert_svg float-right" width="32"
                        height="32" viewBox="0 0 32 32">
                        <g id="Group_4986" data-name="Group 4986" transform="translate(-3 -3)">
                            <circle id="Ellipse_171" data-name="Ellipse 171" cx="16" cy="16" r="16"
                                transform="translate(3 3)" fill="#FFA801" opacity="0.3" />
                            <g id="Group_4985" data-name="Group 4985">
                                <rect id="Rectangle_1468" data-name="Rectangle 1468" width="3" height="13"
                                    rx="1" transform="translate(18 11)" fill="#FFA801" />
                                <rect id="Rectangle_1469" data-name="Rectangle 1469" width="3" height="3"
                                    rx="1" transform="translate(18 26)" fill="#FFA801" />
                            </g>
                        </g>
                    </svg>
                @elseif (auth()->user()->email === null)
                    <svg xmlns="http://www.w3.org/2000/svg" class="alert_svg float-right" width="32"
                        height="32" viewBox="0 0 32 32">
                        <g id="Group_4986" data-name="Group 4986" transform="translate(-3 -3)">
                            <circle id="Ellipse_171" data-name="Ellipse 171" cx="16" cy="16" r="16"
                                transform="translate(3 3)" fill="#F8374B" opacity="0.3" />
                            <g id="Group_4985" data-name="Group 4985">
                                <rect id="Rectangle_1468" data-name="Rectangle 1468" width="3" height="13"
                                    rx="1" transform="translate(18 11)" fill="#F8374B" />
                                <rect id="Rectangle_1469" data-name="Rectangle 1469" width="3" height="3"
                                    rx="1" transform="translate(18 26)" fill="#F8374B" />
                            </g>
                        </g>
                    </svg>
                @endif
            </div>
        </a>
        <a href="{{ auth()->user()->ewallet()->exists()? route('ewallet.index'): route('ewallet.createPin') }}"
            class="tbr_list_item tbr_weight-medium my-3 {{ request()->segment(1) === 'e-wallet' ? 'active' : '' }}">
            <span></span>
            <div class="d-flex align-items-center">
                <div class="mr-3">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path opacity="0.3"
                            d="M10 2H4C2.89543 2 2 2.89543 2 4V12C2 13.1046 2.89543 14 4 14H10C11.1046 14 12 13.1046 12 12V4C12 2.89543 11.1046 2 10 2Z"
                            fill="#6866E9" />
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M4 6H20C20.5304 6 21.0391 6.21071 21.4142 6.58579C21.7893 6.96086 22 7.46957 22 8V20C22 20.5304 21.7893 21.0391 21.4142 21.4142C21.0391 21.7893 20.5304 22 20 22H4C3.46957 22 2.96086 21.7893 2.58579 21.4142C2.21071 21.0391 2 20.5304 2 20V8C2 7.46957 2.21071 6.96086 2.58579 6.58579C2.96086 6.21071 3.46957 6 4 6ZM18 16C18.3956 16 18.7822 15.8827 19.1111 15.6629C19.44 15.4432 19.6964 15.1308 19.8478 14.7654C19.9991 14.3999 20.0387 13.9978 19.9616 13.6098C19.8844 13.2219 19.6939 12.8655 19.4142 12.5858C19.1345 12.3061 18.7781 12.1156 18.3902 12.0384C18.0022 11.9613 17.6001 12.0009 17.2346 12.1522C16.8692 12.3036 16.5568 12.56 16.3371 12.8889C16.1173 13.2178 16 13.6044 16 14C16 14.5304 16.2107 15.0391 16.5858 15.4142C16.9609 15.7893 17.4696 16 18 16Z"
                            fill="#6866E9" />
                    </svg>
                </div>
                Dompet Digital
                {{-- <div class="d-flex justify-content-end flex-grow-1 align-items-center">
                    <svg class="arrow_down" width="20" height="18" viewBox="0 0 20 18" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M15.7311 7.89767C15.7316 8.00682 15.7051 8.11469 15.6534 8.21334C15.6017 8.31198 15.5262 8.39889 15.4324 8.46767L10.584 11.9957C10.4394 12.1033 10.258 12.1621 10.0707 12.1621C9.88346 12.1621 9.70201 12.1033 9.55745 11.9957L4.7101 8.34367C4.62839 8.28228 4.56085 8.20694 4.51135 8.12195C4.46184 8.03696 4.43134 7.94399 4.42158 7.84835C4.41182 7.7527 4.423 7.65626 4.45447 7.56452C4.48595 7.47278 4.5371 7.38754 4.60501 7.31367C4.67292 7.2398 4.75627 7.17875 4.85028 7.134C4.94429 7.08925 5.04714 7.06168 5.15294 7.05285C5.25874 7.04403 5.36542 7.05414 5.46691 7.08259C5.56839 7.11104 5.66268 7.15728 5.74439 7.21867L10.0751 10.4837L14.4037 7.32867C14.5221 7.23856 14.6667 7.18112 14.8203 7.16319C14.9738 7.14527 15.1298 7.16762 15.2697 7.22757C15.4095 7.28753 15.5274 7.38257 15.6092 7.50138C15.691 7.62018 15.7333 7.75774 15.7311 7.89767Z"
                            fill="#e4007e"></path>
                    </svg>
                </div> --}}
            </div>
        </a>
        {{-- <a href="{{ auth()->user()->ewallet()->exists()? route('ewallet.index'): route('ewallet.createPin') }}"
            class="tbr_list_item tbr_weight-medium shadow-none item-ewallet {{ request()->segment(1) === 'e-wallet' ? '' : 'd-none' }} {{ request()->segment(1) === 'e-wallet' && request()->segment(2) !== 'transaction-history' ? 'active' : '' }}"
            style="border-radius: 12px 12px 0 0 !important;">
            <span></span>
            <div class="d-flex">
                <svg width="23" height="20" viewBox="0 0 23 20" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.7788 0H0.654907V20H22.7788V0Z" fill="white" />
                    <path
                        d="M11.7169 14C14.1606 14 16.1416 12.2091 16.1416 10C16.1416 7.79086 14.1606 6 11.7169 6C9.27312 6 7.29208 7.79086 7.29208 10C7.29208 12.2091 9.27312 14 11.7169 14Z"
                        fill="#9C9595" />
                </svg>
                Riwayat Saldo
            </div>
        </a>
        <a href="{{ auth()->user()->ewallet()->exists()? route('transaction-history.index'): route('ewallet.createPin') }}"
            class="tbr_list_item tbr_weight-medium shadow-none item-ewallet {{ request()->segment(1) === 'e-wallet' ? '' : 'd-none' }} {{ request()->segment(1) === 'e-wallet' && request()->segment(2) === 'transaction-history' ? 'active' : '' }}"
            style="border-radius: 0 0 12px 12px !important;">
            <span></span>
            <div class="d-flex">
                <svg width="23" height="20" viewBox="0 0 23 20" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.7788 0H0.654907V20H22.7788V0Z" fill="white" />
                    <path
                        d="M11.7169 14C14.1606 14 16.1416 12.2091 16.1416 10C16.1416 7.79086 14.1606 6 11.7169 6C9.27312 6 7.29208 7.79086 7.29208 10C7.29208 12.2091 9.27312 14 11.7169 14Z"
                        fill="#9C9595" />
                </svg>
                Riwayat Transaksi
            </div>
        </a> --}}
    </ul>
</div>
