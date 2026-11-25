/* ======================================
* Dark & light mode (intro)
====================================== */
const intro = document.querySelector('.tbr_btn_dark_intro');
const close = document.querySelector('.tbr_btn_close_intro');
const theme = document.querySelector('.theme-switch [type="checkbox"]');

intro.onclick = () => {
    document.documentElement.setAttribute('data-theme', 'dark');
    localStorage.setItem('theme', 'dark');
    theme.checked = true;
    window.location.reload();
}

close.onclick = () => {
    document.documentElement.setAttribute('data-theme', 'light');
    localStorage.setItem('theme', 'light');
}