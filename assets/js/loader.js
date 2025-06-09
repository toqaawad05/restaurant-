document.addEventListener("DOMContentLoaded", function () {
    window.addEventListener('load', function () {
    const loader = document.getElementById("loader");
    const content = document.getElementById("main-content");

    loader.classList.add("fade-out");
    setTimeout(() => {
        loader.style.display = "none";
        content.style.display = "block";
    }, 500);
    });
});