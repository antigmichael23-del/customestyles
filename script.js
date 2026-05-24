console.log("MOTO//VOID Loaded");

document.querySelectorAll('.card').forEach(card => {

    card.addEventListener('mouseenter', () => {
        card.style.boxShadow = "0 0 25px #b3ff00";
    });

    card.addEventListener('mouseleave', () => {
        card.style.boxShadow = "none";
    });

});