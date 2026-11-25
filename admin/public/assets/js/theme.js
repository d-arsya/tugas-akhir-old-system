/* ======================================
* Dark & light mode (toggle)
====================================== */
const toggleSwitch = document.querySelector('.theme-switch input[type="checkbox"]');
const currentTheme = localStorage.getItem('theme');

if (currentTheme) {
    document.documentElement.setAttribute('data-theme', currentTheme);

    if (currentTheme === 'dark') {
        toggleSwitch.checked = true;
    }
}

function switchTheme(e) {
    if (e.target.checked) {
        document.documentElement.setAttribute('data-theme', 'dark');
        localStorage.setItem('theme', 'dark');
        window.location.reload();
    } else {        
        document.documentElement.setAttribute('data-theme', 'light');
        localStorage.setItem('theme', 'light');
        window.location.reload();
    }
}

toggleSwitch.addEventListener('change', switchTheme, false);

/* ======================================
* Reset when storage is more than ...
====================================== */
// const hours = 0.01;
// const now = new Date().getTime();
// const setupTime = localStorage.getItem('setupTime');

// if (setupTime == null) {
//     localStorage.setItem('setupTime', now)
// } else {
//     if(now-setupTime > hours*60*60*1000) {
//         localStorage.clear()
//         localStorage.setItem('setupTime', now);
//     }
// }