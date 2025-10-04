document.querySelectorAll('.entregar-btn').forEach(button => {
    button.addEventListener('click', function() {
        const idTasca = this.dataset.id;

        // Desactivar el boto
        this.disabled = true;

        // afegir img amb tic
        const tick = document.createElement('img');
        tick.src = '../img/marca-de-verificacion.png';
        tick.alt = 'Entregada';
        tick.style.width = '40px';
        tick.style.height = '40px';
        this.parentNode.appendChild(tick);
    });
});