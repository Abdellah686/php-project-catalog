//dom elements
const mobileMenuButton = document.querySelector(".mobile-menu-button");
const mobileMenuFixed = document.querySelector(".mobile-menu-fixed");
const closeMenuButton = document.querySelector(".close-menu-button");

//open mobile menu
mobileMenuButton.addEventListener("click", () => {
    mobileMenuFixed.classList.add("is-open");
});

//close mobile menu
closeMenuButton.addEventListener("click", () => {
    mobileMenuFixed.classList.remove("is-open");
});