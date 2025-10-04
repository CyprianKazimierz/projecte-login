function mostrar() {
    var sel = document.getElementById("filtreMateries");
    var selVal = sel.value;
    var tascas = document.querySelectorAll('.col-md-3');

    tascas.forEach(function(tasca) {
        if (selVal === "" || tasca.classList.contains(selVal)) {
            tasca.style.display = "block"; 
        } else {
            tasca.style.display = "none"; 
        }
    });
}
    