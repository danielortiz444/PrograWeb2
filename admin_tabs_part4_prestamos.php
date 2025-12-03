<?php
/* ============================================================
   ========= TABS — PARTE 4C (Préstamos e Incidencias) ==========
   ============================================================ */
?>

<div class="p-3">

    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap 
                align-items-center pt-3 pb-2 mb-3 border-bottom">

        <h1 class="h2">Préstamos e Incidencias</h1>

        <div>
            <button class="btn btn-primary" data-bs-toggle="modal" 
                    data-bs-target="#modalAgregarIncidencia">
                <i class="fas fa-plus me-1"></i>Agregar Incidencia
            </button>
        </div>

    </div>

    <!-- ============================
         RESERVACIONES DEL DÍA
    ============================ -->

    <div class="card mb-4">

        <div class="card-header">
            <h5 class="card-title mb-0">
                Reservaciones del Día — <?= date('d/m/Y') ?>
            </h5>
        </div>

        <div class="card-body">

            <?php if ($reservas_hoy->num_rows > 0): ?>

            <div class="table-responsive">

                <table class="table table-striped table-hover">

                    <thead>
                        <tr>
                            <th>Laboratorio</th>
                            <th>Usuario</th>
                            <th>Materia</th>
                            <th>Profesor</th>
                            <th>Horario</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php while($reserva = $reservas_hoy->fetch_assoc()): ?>
                        <tr>

                            <td><?= $reserva['laboratorio_nombre'] ?></td>
                            <td><?= $reserva['usuario_nombre'] ?></td>
                            <td><?= $reserva['materia_nombre'] ?></td>
                            <td><?= $reserva['profesor_nombre'] ?></td>

                            <td>
                                <?= date('H:i', strtotime($reserva['hora_inicio'])) ?>
                                -
                                <?= date('H:i', strtotime($reserva['hora_fin'])) ?>
                            </td>

                            <td>
                                <span class="badge bg-<?php 
                                    switch($reserva['estado']) {
                                        case 'confirmada': echo 'success'; break;
                                        case 'pendiente': echo 'warning'; break;
                                        case 'cancelada': echo 'danger'; break;
                                        default: echo 'secondary';
                                    }
                                ?>">
                                    <?= ucfirst($reserva['estado']) ?>
                                </span>
                            </td>

                            <td>

                                <div class="btn-group btn-group-sm">

                                    <!-- Ver detalles -->
                                    <button class="btn btn-outline-info btn-ver-detalles"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalVerReserva"

                                            data-usuario="<?= $reserva['usuario_nombre'] ?>"
                                            data-laboratorio="<?= $reserva['laboratorio_nombre'] ?>"
                                            data-materia="<?= $reserva['materia_nombre'] ?>"
                                            data-profesor="<?= $reserva['profesor_nombre'] ?>"
                                            data-fecha="<?= $reserva['fecha'] ?>"
                                            data-horario="<?= date('H:i', strtotime($reserva['hora_inicio'])) . ' - ' . date('H:i', strtotime($reserva['hora_fin'])) ?>"
                                            data-material="<?= $reserva['material_utilizar'] ?>"
                                            data-companeros="<?= $reserva['companeros'] ?>"
                                            data-estado="<?= $reserva['estado'] ?>">

                                        <i class="fas fa-eye"></i>
                                    </button>

                                    <!-- Agregar incidencia -->
                                    <button class="btn btn-outline-warning btn-agregar-incidencia"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalAgregarIncidencia"

                                            data-reservacion_id="<?= $reserva['id'] ?>"
                                            data-laboratorio="<?= $reserva['laboratorio_nombre'] ?>"
                                            data-usuario="<?= $reserva['usuario_nombre'] ?>">

                                        <i class="fas fa-exclamation-triangle"></i>
                                    </button>

                                </div>

                            </td>

                        </tr>
                    <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

            <?php else: ?>

                <p class="text-muted text-center">
                    No hay reservaciones para hoy
                </p>

            <?php endif; ?>

        </div>

    </div>

    <!-- ============================
         BITÁCORA DE INCIDENCIAS
    ============================ -->

    <div class="card">

        <div class="card-header">
            <h5 class="card-title mb-0">Bitácora de Incidencias</h5>
        </div>

        <div class="card-body">

            <?php if ($incidencias->num_rows > 0): ?>

            <div class="table-responsive">

                <table class="table table-striped table-hover">

                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Laboratorio</th>
                            <th>Usuario</th>
                            <th>Tipo</th>
                            <th>Descripción</th>
                            <th>Reportado por</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php while($inc = $incidencias->fetch_assoc()): ?>
                        <tr>

                            <td><?= date('d/m/Y H:i', strtotime($inc['fecha_incidencia'])) ?></td>
                            <td><?= $inc['laboratorio_nombre'] ?: 'N/A' ?></td>
                            <td><?= $inc['usuario_nombre'] ?: 'N/A' ?></td>

                            <td>
                                <span class="badge bg-<?php 
                                    switch($inc['tipo']) {
                                        case 'equipo': echo 'danger'; break;
                                        case 'infraestructura': echo 'warning'; break;
                                        case 'comportamiento': echo 'info'; break;
                                        default: echo 'secondary';
                                    }
                                ?>">
                                    <?= ucfirst($inc['tipo']) ?>
                                </span>
                            </td>

                            <td><?= $inc['descripcion'] ?></td>
                            <td><?= $inc['reportado_por'] ?></td>

                            <td>
                                <span class="badge bg-<?= $inc['solucionado'] ? 'success' : 'warning' ?>">
                                    <?= $inc['solucionado'] ? 'Solucionado' : 'Pendiente' ?>
                                </span>
                            </td>

                            <td>

                                <div class="btn-group btn-group-sm">

                                    <?php if (!$inc['solucionado']): ?>
                                    <form method="POST" action="admin_actions.php">
                                        <input type="hidden" name="accion" value="marcar_incidencia_solucionada">
                                        <input type="hidden" name="id" value="<?= $inc['id'] ?>">

                                        <button class="btn btn-outline-success"
                                                onclick="return confirm('¿Marcar como solucionada?');">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>

                                    <form method="POST" 
                                          onsubmit="return confirm('¿Eliminar incidencia?');"
                                          action="admin_actions.php">

                                        <input type="hidden" name="accion" value="eliminar_incidencia">
                                        <input type="hidden" name="id" value="<?= $inc['id'] ?>">

                                        <button class="btn btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </div>

                            </td>

                        </tr>
                    <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

            <?php else: ?>

                <p class="text-muted text-center">No hay incidencias registradas</p>

            <?php endif; ?>

        </div>

    </div>

</div>
