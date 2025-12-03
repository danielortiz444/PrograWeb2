<?php
/* ============================================================
   =============== TABS — PARTE 3A (Laboratorios) ==============
   ============================================================ */
?>

<div class="p-3">

    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap 
                align-items-center pt-3 pb-2 mb-3 border-bottom">

        <h1 class="h2">Gestión de Laboratorios</h1>

        <button class="btn btn-primary" data-bs-toggle="modal" 
                data-bs-target="#modalAgregarLaboratorio">
            <i class="fas fa-plus me-1"></i>Agregar Laboratorio
        </button>

    </div>

    <div class="card">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Capacidad</th>
                            <th>Equipos</th>
                            <th>Horario L-V</th>
                            <th>Horario Sábado</th>
                            <th>Máx. Horas</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while($lab = $laboratorios->fetch_assoc()): ?>
                        <tr>
                            <td><?= $lab['nombre'] ?></td>
                            <td><?= $lab['descripcion'] ?></td>
                            <td><?= $lab['capacidad'] ?> personas</td>
                            <td><?= $lab['equipos_disponibles'] ?></td>
                            <td><?= $lab['horario_lunes_viernes'] ?></td>
                            <td><?= $lab['horario_sabado'] ?: 'No disponible' ?></td>
                            <td><?= $lab['max_horas_reserva'] ?> horas</td>

                            <td>
                                <span class="badge bg-<?= $lab['activo'] ? 'success' : 'danger' ?>">
                                    <?= $lab['activo'] ? 'Activo' : 'Inactivo' ?>
                                </span>
                            </td>

                            <td>
                                <div class="btn-group btn-group-sm">

                                    <!-- Editar -->
                                    <button class="btn btn-outline-primary btn-editar-laboratorio"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditarLaboratorio"
                                            data-id="<?= $lab['id'] ?>"
                                            data-nombre="<?= $lab['nombre'] ?>"
                                            data-descripcion="<?= $lab['descripcion'] ?>"
                                            data-capacidad="<?= $lab['capacidad'] ?>"
                                            data-equipos="<?= $lab['equipos_disponibles'] ?>"
                                            data-horario_lv="<?= $lab['horario_lunes_viernes'] ?>"
                                            data-horario_sab="<?= $lab['horario_sabado'] ?>"
                                            data-max_horas="<?= $lab['max_horas_reserva'] ?>"
                                            data-max_personas="<?= $lab['max_personas'] ?>"
                                            data-activo="<?= $lab['activo'] ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <!-- Activar/Desactivar -->
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="accion" value="cambiar_estado_laboratorio">
                                        <input type="hidden" name="id" value="<?= $lab['id'] ?>">
                                        <input type="hidden" name="activo" value="<?= $lab['activo'] ? 0 : 1 ?>">

                                        <button type="submit"
                                                class="btn btn-outline-<?= $lab['activo'] ? 'warning' : 'success' ?>"
                                                onclick="return confirm('¿<?= $lab['activo'] ? "Desactivar" : "Activar" ?> laboratorio?')">
                                            <i class="fas fa-<?= $lab['activo'] ? "ban" : "check" ?>"></i>
                                        </button>
                                    </form>

                                    <!-- Eliminar -->
                                    <form method="POST" class="d-inline" 
                                          onsubmit="return confirm('¿Eliminar laboratorio? No se puede deshacer.');">

                                        <input type="hidden" name="accion" value="eliminar_laboratorio">
                                        <input type="hidden" name="id" value="<?= $lab['id'] ?>">

                                        <button type="submit" class="btn btn-outline-danger">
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

        </div>
    </div>

</div>


<!-- ============================================================
     MODAL : AGREGAR LABORATORIO
============================================================ -->

<div class="modal fade" id="modalAgregarLaboratorio" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Agregar Nuevo Laboratorio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="admin_actions.php">
                <input type="hidden" name="accion" value="agregar_laboratorio">

                <div class="modal-body">
                    <div class="row">

                        <div class="col-md-6">

                            <div class="mb-3">
                                <label class="form-label">Nombre del Laboratorio</label>
                                <input type="text" class="form-control" name="nombre" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Capacidad (personas)</label>
                                <input type="number" class="form-control" name="capacidad" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Máximo de Horas de Reserva</label>
                                <input type="number" class="form-control" name="max_horas" value="2" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Máximo de Personas por Reserva</label>
                                <input type="number" class="form-control" name="max_personas" required>
                            </div>

                        </div>


                        <div class="col-md-6">

                            <div class="mb-3">
                                <label class="form-label">Descripción</label>
                                <textarea class="form-control" name="descripcion" rows="3"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Equipos Disponibles (texto)</label>
                                <textarea class="form-control" name="equipos" rows="3"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Horario L-V</label>
                                <input type="text" class="form-control" name="horario_lv" placeholder="08:00-16:00" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Horario Sábado</label>
                                <input type="text" class="form-control" name="horario_sab" placeholder="08:00-13:00">
                            </div>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Agregar Laboratorio</button>
                </div>

            </form>

        </div>
    </div>
</div>



<!-- ============================================================
     MODAL : EDITAR LABORATORIO
============================================================ -->

<div class="modal fade" id="modalEditarLaboratorio" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Editar Laboratorio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="admin_actions.php">

                <input type="hidden" name="accion" value="editar_laboratorio">
                <input type="hidden" name="id" id="editar_laboratorio_id">

                <div class="modal-body">
                    <div class="row">

                        <div class="col-md-6">

                            <div class="mb-3">
                                <label class="form-label">Nombre</label>
                                <input type="text" class="form-control" 
                                       name="nombre" id="editar_laboratorio_nombre" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Capacidad</label>
                                <input type="number" class="form-control" 
                                       name="capacidad" id="editar_laboratorio_capacidad" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Máx. Horas Reserva</label>
                                <input type="number" class="form-control" 
                                       name="max_horas" id="editar_laboratorio_max_horas" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Máx. Personas</label>
                                <input type="number" class="form-control" 
                                       name="max_personas" id="editar_laboratorio_max_personas" required>
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="mb-3">
                                <label class="form-label">Descripción</label>
                                <textarea class="form-control" rows="3"
                                          name="descripcion" 
                                          id="editar_laboratorio_descripcion"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Equipos (texto)</label>
                                <textarea class="form-control" rows="3"
                                          name="equipos"
                                          id="editar_laboratorio_equipos"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Horario L-V</label>
                                <input type="text" class="form-control" 
                                       name="horario_lv"
                                       id="editar_laboratorio_horario_lv" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Horario Sábado</label>
                                <input type="text" class="form-control" 
                                       name="horario_sab" 
                                       id="editar_laboratorio_horario_sab">
                            </div>

                        </div>

                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" 
                               name="activo" id="editar_laboratorio_activo" value="1">
                        <label class="form-check-label" for="editar_laboratorio_activo">Laboratorio Activo</label>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Actualizar Laboratorio</button>
                </div>

            </form>

        </div>
    </div>
</div>
