// Cambiar color del header al hacer scroll
document.addEventListener("scroll", () => {
    const header = document.querySelector("header");
    if(window.scrollY > 60){
        header.style.background = "#222";
    } else {
        header.style.background = "transparent";
    }
});
