<!-- Cierre de tab-content, main y wrapper -->
            </div>
        </main>
    </div>
</div>

<!-- JavaScript PURO PARA TABS (SIN BOOTSTRAP JS) -->
<script>
// Sistema de Tabs sin Bootstrap
document.querySelectorAll('.nav-link[data-tab]').forEach(link => {

    link.addEventListener('click', function(e) {
        e.preventDefault();

        // desactivar tabs activos
        document.querySelectorAll('.nav-link.active')
            .forEach(el => el.classList.remove('active'));

        document.querySelectorAll('.tab-screen.active')
            .forEach(el => el.classList.remove('active'));

        // obtener id correcto sin #
        let target = this.getAttribute('data-tab');

        // asegurarnos que tiene #
        if (!target.startsWith("#")) {
            target = "#" + target;
        }

        // activar sección correcta
        const screen = document.querySelector(target);
        if (screen) {
            screen.classList.add('active');
        }

        // marcar botón activo
        this.classList.add('active');

        // opcional: mover pantalla al inicio
        window.scrollTo(0, 0);
    });
});
</script>

</body>
</html>
