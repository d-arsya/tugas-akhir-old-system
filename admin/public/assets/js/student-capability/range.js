const parent = document.querySelectorAll(".tbr_max_amount_range");

Array.from(parent).forEach((element) => {
    const range = element.querySelector(".range");
    const thumb = element.querySelector(".thumb");
    const track = element.querySelector(".track-inner");
    const initValue = range.value;

    const updateSlider = (value) => {
        value = (100 * value) / range.getAttribute("max");
        thumb.style.left = `${value}%`;
        thumb.style.transform = `translate(-${value}%, -50%)`;
        track.style.width = `${value}%`;
    };

    range.oninput = (e) => {
        updateSlider(e.target.value)
    };

    updateSlider(initValue);
});
