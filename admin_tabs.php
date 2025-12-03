<div id="adminTabs" class="tab-content">

    <?php echo $mensaje; ?>

    <!-- Dashboard -->
    <div class="tab-screen active" id="dashboard">
        <?php require "admin_tabs_part1.php"; ?>
    </div>

    <!-- Usuarios -->
    <div class="tab-screen" id="usuarios">
        <?php require "admin_tabs_part2.php"; ?>
    </div>

    <!-- Laboratorios -->
    <div class="tab-screen" id="laboratorios">
        <?php require "admin_tabs_part3_labs.php"; ?>
    </div>

    <!-- Materias y Profesores -->
    <div class="tab-screen" id="materias">
        <?php require "admin_tabs_part3_mat.php"; ?>
    </div>

    <!-- Alta Masiva -->
    <div class="tab-screen" id="alta-masiva">
        <?php require "admin_tabs_part4_alta.php"; ?>
    </div>

    <!-- Estadísticas -->
    <div class="tab-screen" id="estadisticas">
        <?php require "admin_tabs_part4_stats.php"; ?>
    </div>

    <!-- Préstamos e Incidencias -->
    <div class="tab-screen" id="prestamos">
        <?php require "admin_tabs_part4_prestamos.php"; ?>
    </div>

</div>


<!-- ============================
     SISTEMA DE TABS SIN BOOTSTRAP
============================ -->

<script>
document.addEventListener("DOMContentLoaded", () => {

    // Encontrar todos los botones de la barra lateral
    const tabButtons = document.querySelectorAll("a[data-tab]");
    const screens = document.querySelectorAll(".tab-screen");

    tabButtons.forEach(btn => {
        btn.addEventListener("click", (e) => {
            e.preventDefault();

            const targetId = btn.getAttribute("data-tab");

            // Ocultar todas las pantallas
            screens.forEach(scr => scr.classList.remove("active"));

            // Mostrar la pantalla solicitada
            const targetScreen = document.getElementById(targetId);
            if (targetScreen) {
                targetScreen.classList.add("active");
            }

            // Remover "active" de los botones
            tabButtons.forEach(b => b.classList.remove("active"));

            // Marcar el botón actual
            btn.classList.add("active");
        });
    });

});
</script>
