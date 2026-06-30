document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector(".header__row");
    const headerMenuBlock = document.querySelector(".open_header_menu-line");
    const itemsFilterLine = document.querySelector(".catalog-page_catalog-lines-filters");
    let lastScrollY = window.scrollY;
    const itemsBlock = document.getElementById("items");

    window.addEventListener("scroll", () => {
        const currentScrollY = window.scrollY;

        if (window.scrollY > headerMenuBlock.offsetHeight) {
            header.classList.add("header__fixed");
        } else {
            header.classList.remove("header__fixed");
        }

        if (itemsFilterLine) {
            if (currentScrollY > 150 && currentScrollY < lastScrollY) {
                itemsFilterLine.classList.add("fixed-filters");
                itemsBlock.style.marginTop = itemsFilterLine.offsetHeight + "px";
            } else {
                itemsFilterLine.classList.remove("fixed-filters");
                itemsBlock.style.marginTop = "";
            }
        }

        lastScrollY = currentScrollY;
    });

    const authBlock = document.querySelector(".open_main-page_header_logo-line-info-wrapper");
    
    if (authBlock) {
        header.classList.add("user__not-auth");
    }

});