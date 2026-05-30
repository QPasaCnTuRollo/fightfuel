window.addEventListener('load', function() {

    var overlay = document.getElementById('overlay-carga');

    if (overlay == null) {
        return;
    }

    var duracion = 800;

    if (window.location.search.indexOf('bienvenida=1') != -1) {
        duracion = 2500;
        overlay.classList.add('larga');

        var nuevaUrl = window.location.pathname;
        window.history.replaceState({}, '', nuevaUrl);
    }

    setTimeout(function() {
        overlay.classList.add('oculto');

        setTimeout(function() {
            overlay.style.display = 'none';
        }, 500);
    }, duracion);

});
