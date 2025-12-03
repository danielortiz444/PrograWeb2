<?php
/* ============================================================
   ============ TABS — PARTE 4B (Estadísticas) =================
   ============================================================ */
?>

<div class="p-3">

    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap 
                align-items-center pt-3 pb-2 mb-3 border-bottom">

        <h1 class="h2">Estadísticas de Uso</h1>

    </div>

    <div class="row">

        <!-- RESERVAS ESTA SEMANA -->
        <div class="col-md-4 mb-3">
            <div class="stat-card">
                <i class="fas fa-calendar-week fa-2x text-primary mb-3"></i>
                <div class="stat-number">
                    <?= $estadisticas_semana['total_reservas'] ?>
                </div>
                <p class="text-muted">Reservas Esta Semana</p>
            </div>
        </div>

        <!-- RESERVAS ESTE MES -->
        <div class="col-md-4 mb-3">
            <div class="stat-card">
                <i class="fas fa-calendar-alt fa-2x text-success mb-3"></i>
                <div class="stat-number">
                    <?= $estadisticas_mes['total_reservas'] ?>
                </div>
                <p class="text-muted">Reservas Este Mes</p>
            </div>
        </div>

        <!-- RESERVAS ESTE SEMESTRE -->
        <div class="col-md-4 mb-3">
            <div class="stat-card">
                <i class="fas fa-calendar fa-2x text-warning mb-3"></i>
                <div class="stat-number">
                    <?= $estadisticas_semestre['total_reservas'] ?>
                </div>
                <p class="text-muted">Reservas Este Semestre</p>
            </div>
        </div>

    </div>

</div>
