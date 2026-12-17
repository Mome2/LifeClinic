import "./localization";
import "@fortawesome/fontawesome-free/css/fontawesome.css";
import "@fortawesome/fontawesome-free/css/brands.css";
import "@fortawesome/fontawesome-free/css/solid.css";
const menuButton = document.querySelector(".menu-toggle");
const navigation = document.querySelector(".main-nav");

menuButton?.addEventListener("click", () => {
    const isOpen = menuButton.getAttribute("aria-expanded") === "true";
    menuButton.setAttribute("aria-expanded", String(!isOpen));
    navigation?.classList.toggle("hidden", isOpen);
});

navigation?.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
        menuButton?.setAttribute("aria-expanded", "false");
        navigation.classList.add("hidden");
    });
});

const lightbox = document.querySelector(".lightbox");
const lightboxImage = lightbox?.querySelector("img");

document.querySelectorAll("[data-lightbox-src]").forEach((button) => {
    button.addEventListener("click", () => {
        if (!lightbox || !lightboxImage) return;

        lightboxImage.src = button.dataset.lightboxSrc;
        lightbox.showModal();
    });
});

lightbox
    ?.querySelector(".lightbox-close")
    ?.addEventListener("click", () => lightbox.close());
lightbox?.addEventListener("click", (event) => {
    if (event.target === lightbox) lightbox.close();
});
