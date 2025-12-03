<?php
/* ============================================================
   =============== TABS — PARTE 1 (Dashboard) ==================
   ============================================================ */
?>

<?php echo $mensaje; ?>

<div class="tab-screen active" id="dashboard">

    <div class="d-flex justify-content-between 
                flex-wrap flex-md-nowrap align-items-center 
                pt-3 pb-2 mb-3 border-bottom">

        <h1 class="h2">Dashboard de Administración</h1>

        <div class="btn-toolbar mb-2 mb-md-0">
            <span class="badge bg-primary"><?= date('d/m/Y') ?></span>
        </div>
    </div>

    <!-- ========== TARJETAS DE ESTADÍSTICAS ========== -->
    <div class="row">
        <div class="col-md-3">
            <div class="stat-card">
                <i class="fas fa-users fa-2x text-primary mb-3"></i>
                <div class="stat-number"><?= $usuarios->num_rows ?></div>
                <p class="text-muted">Usuarios Registrados</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <i class="fas fa-flask fa-2x text-success mb-3"></i>
                <div class="stat-number"><?= $laboratorios->num_rows ?></div>
                <p class="text-muted">Laboratorios Activos</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <i class="fas fa-calendar-check fa-2x text-warning mb-3"></i>
                <div class="stat-number"><?= $estadisticas_mes['total_reservas'] ?></div>
                <p class="text-muted">Reservas Este Mes</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <i class="fas fa-chart-line fa-2x text-info mb-3"></i>
                <div class="stat-number"><?= $estadisticas_mes['usuarios_activos'] ?></div>
                <p class="text-muted">Usuarios Activos</p>
            </div>
        </div>
    </div>

    <!-- ========== TOP LABS Y ACCIONES RÁPIDAS ========== -->
    <div class="row mt-4">

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Laboratorios Más Utilizados</h5>
                </div>

                <div class="card-body">
                    <?php if ($top_labs->num_rows > 0): ?>
                        <div class="list-group">
                            <?php while($lab = $top_labs->fetch_assoc()): ?>
                            <div class="list-group-item d-flex justify-content-between">
                                <?= $lab['nombre'] ?>
                                <span class="badge bg-primary"><?= $lab['total_reservas'] ?> reservas</span>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No hay reservaciones recientes</p>
                    <?php endif; ?>
                </div>

            </div>
        </div>

        <!-- ACCIONES RÁPIDAS -->
        <div class="col-md-6">
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">Acciones Rápidas</h5>
                </div>

                <div class="card-body">

                    <div class="d-grid gap-2">

                        <button data-tab="#usuarios" class="btn btn-outline-primary text-start">
                            <i class="fas fa-user-plus me-2"></i>Agregar Usuario
                        </button>

                        <button data-tab="#laboratorios" class="btn btn-outline-success text-start">
                            <i class="fas fa-flask me-2"></i>Agregar Laboratorio
                        </button>

                        <button data-tab="#alta-masiva" class="btn btn-outline-info text-start">
                            <i class="fas fa-upload me-2"></i>Alta Masiva de Usuarios
                        </button>

                    </div>

                </div>

            </div>
        </div>

    </div>

</div>
