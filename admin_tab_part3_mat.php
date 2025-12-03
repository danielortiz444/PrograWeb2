<?php
/* ============================================================
   ============ TABS — PARTE 3B (Materias y Profesores) =======
   ============================================================ */
?>

<div class="p-3">

    <div class="d-flex justify-content-between 
                flex-wrap flex-md-nowrap align-items-center 
                pt-3 pb-2 mb-3 border-bottom">

        <h1 class="h2">Materias y Profesores</h1>

        <div>
            <button class="btn btn-primary me-2" data-bs-toggle="modal" 
                    data-bs-target="#modalAgregarMateria">
                <i class="fas fa-plus me-1"></i>Agregar Materia
            </button>

            <button class="btn btn-success" data-bs-toggle="modal"
                    data-bs-target="#modalAgregarProfesor">
                <i class="fas fa-plus me-1"></i>Agregar Profesor
            </button>
        </div>
    </div>

    <div class="row">

        <!-- ================== MATERIAS ================== -->
        <div class="col-md-6">

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Materias</h5>
                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-striped table-hover">

                            <thead>
                                <tr>
                                    <th>Clave</th>
                                    <th>Nombre</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php while($materia = $materias->fetch_assoc()): ?>
                                <tr>

                                    <td><?= $materia['clave'] ?></td>
                                    <td><?= $materia['nombre'] ?></td>

                                    <td>
                                        <span class="badge bg-<?= $materia['activo'] ? "success" : "danger" ?>">
                                            <?= $materia['activo'] ? "Activa" : "Inactiva" ?>
                                        </span>
                                    </td>

                                    <td class="table-actions">
                                        <div class="btn-group btn-group-sm">

                                            <!-- EDITAR MATERIA -->
                                            <button class="btn btn-outline-primary btn-editar-materia"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEditarMateria"
                                                    data-id="<?= $materia['id'] ?>"
                                                    data-clave="<?= $materia['clave'] ?>"
                                                    data-nombre="<?= $materia['nombre'] ?>"
                                                    data-activo="<?= $materia['activo'] ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            <!-- ACTIVAR/DESACTIVAR -->
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="accion" value="cambiar_estado_materia">
                                                <input type="hidden" name="id" value="<?= $materia['id'] ?>">
                                                <input type="hidden" name="activo" value="<?= $materia['activo'] ? 0 : 1 ?>">

                                                <button type="submit"
                                                        class="btn btn-outline-<?= $materia['activo'] ? "warning" : "success" ?>"
                                                        onclick="return confirm('¿<?= $materia['activo'] ? "Desactivar" : "Activar" ?> materia?')">
                                                    <i class="fas fa-<?= $materia['activo'] ? "ban" : "check" ?>"></i>
                                                </button>
                                            </form>

                                            <!-- ELIMINAR -->
                                            <form method="POST" class="d-inline"
                                                  onsubmit="return confirm('¿Eliminar materia?');">
                                                <input type="hidden" name="accion" value="eliminar_materia">
                                                <input type="hidden" name="id" value="<?= $materia['id'] ?>">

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

        <!-- ================== PROFESORES ================== -->
        <div class="col-md-6">

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Profesores</h5>
                </div>

                <div class="card-body">

                    <?php
                    $profesoresUsuarios = $conn->query("
                        SELECT id, matricula, nombre, email, activo
                        FROM usuarios
                        WHERE tipo = 'profesor'
                        ORDER BY nombre ASC
                    ");
                    ?>

                    <div class="table-responsive">

                        <table class="table table-striped table-hover">

                            <thead>
                                <tr>
                                    <th>Matrícula</th>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php while($prof = $profesoresUsuarios->fetch_assoc()): ?>
                                <tr>

                                    <td><?= htmlspecialchars($prof['matricula']) ?></td>
                                    <td><?= htmlspecialchars($prof['nombre']) ?></td>
                                    <td><?= htmlspecialchars($prof['email']) ?></td>

                                    <td>
                                        <span class="badge bg-<?= $prof['activo'] ? "success" : "danger" ?>">
                                            <?= $prof['activo'] ? "Activo" : "Inactivo" ?>
                                        </span>
                                    </td>

                                    <td class="table-actions">

                                        <div class="btn-group btn-group-sm">

                                            <!-- EDITAR PROFESOR -->
                                            <button class="btn btn-outline-primary btn-editar-profesor"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEditarProfesor"
                                                    data-id="<?= $prof['id'] ?>"
                                                    data-matricula="<?= $prof['matricula'] ?>"
                                                    data-nombre="<?= $prof['nombre'] ?>"
                                                    data-email="<?= $prof['email'] ?>"
                                                    data-activo="<?= $prof['activo'] ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            <!-- ACTIVAR/DESACTIVAR -->
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="accion" value="cambiar_estado_profesor">
                                                <input type="hidden" name="id" value="<?= $prof['id'] ?>">
                                                <input type="hidden" name="activo" value="<?= $prof['activo'] ? 0 : 1 ?>">

                                                <button type="submit"
                                                        class="btn btn-outline-<?= $prof['activo'] ? "warning" : "success" ?>"
                                                        onclick="return confirm('¿<?= $prof['activo'] ? "Desactivar" : "Activar" ?> profesor?');">
                                                    <i class="fas fa-<?= $prof['activo'] ? "ban" : "check" ?>"></i>
                                                </button>
                                            </form>

                                            <!-- ELIMINAR -->
                                            <form method="POST" class="d-inline"
                                                  onsubmit="return confirm('¿Eliminar profesor? Esta acción no se puede deshacer');">

                                                <input type="hidden" name="accion" value="eliminar_profesor">
                                                <input type="hidden" name="id" value="<?= $prof['id'] ?>">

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

    </div>

</div>


<!-- ============================================================
     MODALES PARA MATERIAS Y PROFESORES
============================================================ -->

<!-- MODAL: AGREGAR MATERIA -->
<div class="modal fade" id="modalAgregarMateria" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST" action="admin_actions.php">
        <input type="hidden" name="accion" value="agregar_materia">

        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Agregar Materia</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Clave</label>
            <input type="text" class="form-control" name="clave" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Nombre de la Materia</label>
            <input type="text" class="form-control" name="nombre" required>
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-primary">Guardar</button>
        </div>

      </form>

    </div>
  </div>
</div>

<!-- MODAL: EDITAR MATERIA -->
<div class="modal fade" id="modalEditarMateria" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST" action="admin_actions.php">
        <input type="hidden" name="accion" value="editar_materia">
        <input type="hidden" id="edit_id_materia" name="id">

        <div class="modal-header bg-warning text-dark">
          <h5 class="modal-title">Editar Materia</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <div class="mb-3">
            <label class="form-label">Clave</label>
            <input type="text" class="form-control" id="edit_clave" name="clave" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" class="form-control" id="edit_nombre" name="nombre" required>
          </div>

        </div>

        <div class="modal-footer">
          <button class="btn btn-warning">Actualizar</button>
        </div>

      </form>

    </div>
  </div>
</div>

<!-- MODAL: AGREGAR PROFESOR -->
<div class="modal fade" id="modalAgregarProfesor" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST" action="admin_actions.php">
        <input type="hidden" name="accion" value="agregar_profesor">

        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">Agregar Profesor</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <div class="mb-3">
            <label class="form-label">Matrícula</label>
            <input type="text" class="form-control" name="matricula" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Nombre Completo</label>
            <input type="text" class="form-control" name="nombre" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email">
          </div>

        </div>

        <div class="modal-footer">
          <button class="btn btn-success">Guardar</button>
        </div>

      </form>
    </div>
  </div>
</div>

<!-- MODAL: EDITAR PROFESOR -->
<div class="modal fade" id="modalEditarProfesor" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST" action="admin_actions.php">
        <input type="hidden" name="accion" value="editar_profesor">
        <input type="hidden" id="edit_id_profesor" name="id">

        <div class="modal-header bg-info text-dark">
          <h5 class="modal-title">Editar Profesor</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <div class="mb-3">
            <label class="form-label">Matrícula</label>
            <input type="text" class="form-control" id="edit_prof_matricula" name="matricula" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Nombre Completo</label>
            <input type="text" class="form-control" id="edit_prof_nombre" name="nombre" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" id="edit_prof_email" name="email">
          </div>

          <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="edit_prof_activo" name="activo" value="1">
            <label class="form-check-label" for="edit_prof_activo">Profesor Activo</label>
          </div>

        </div>

        <div class="modal-footer">
          <button class="btn btn-info">Actualizar</button>
        </div>

      </form>

    </div>
  </div>
</div>
