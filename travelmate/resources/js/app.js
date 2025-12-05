import './bootstrap';

// Scroll reveal
document.addEventListener("DOMContentLoaded", () => {
    const animated = document.querySelectorAll(".reveal");

    const observer = new IntersectionObserver((entries)=>{
        entries.forEach(entry => {
            if(entry.isIntersecting){
                entry.target.classList.add("active");
            }
        });
    }, { threshold: 0.2 });

    animated.forEach(el => observer.observe(el));
});

// Mobile menu
document.addEventListener("DOMContentLoaded", () => {
    const toggle = document.getElementById("menuToggle");
    const close = document.getElementById("closeMenu");
    const menu = document.getElementById("mobileMenu");

    if (toggle && close && menu) {
        toggle.addEventListener("click", () => menu.classList.remove("hidden"));
        close.addEventListener("click", () => menu.classList.add("hidden"));
    }
});
