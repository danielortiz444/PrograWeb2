<?php
/* ============================================================
   =============== TABS — PARTE 2 (Usuarios) ===================
   ============================================================ */
?>

<div class="p-3">

    <div class="d-flex justify-content-between 
                flex-wrap flex-md-nowrap align-items-center 
                pt-3 pb-2 mb-3 border-bottom">

        <h1 class="h2">Gestión de Usuarios</h1>

        <button class="btn btn-primary" 
                data-bs-toggle="modal" 
                data-bs-target="#modalAgregarUsuario">
            <i class="fas fa-plus me-1"></i>Agregar Usuario
        </button>
    </div>

    <div class="card">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped table-hover">

                    <thead>
                        <tr>
                            <th>Matrícula</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Tipo</th>
                            <th>Semestre</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while($usuario = $usuarios->fetch_assoc()): ?>
                        <tr>

                            <td><?= $usuario['matricula'] ?></td>
                            <td><?= $usuario['nombre'] ?></td>
                            <td><?= $usuario['email'] ?></td>

                            <td>
                                <span class="badge bg-<?=
                                    $usuario['tipo'] == 'admin' ? 'danger' :
                                    ($usuario['tipo'] == 'profesor' ? 'warning' :
                                    ($usuario['tipo'] == 'laboratorista' ? 'info' : 'success'))
                                ?>">
                                    <?= ucfirst($usuario['tipo']) ?>
                                </span>
                            </td>

                            <td><?= $usuario['semestre'] ?: 'N/A' ?></td>

                            <td>
                                <span class="badge bg-<?= $usuario['activo'] ? 'success' : 'danger' ?>">
                                    <?= $usuario['activo'] ? 'Activo' : 'Inactivo' ?>
                                </span>
                            </td>

                            <td>
                                <div class="btn-group btn-group-sm">

                                    <!-- EDITAR USUARIO -->
                                    <button class="btn btn-outline-primary btn-editar-usuario"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditarUsuario"
                                            data-id="<?= $usuario['id'] ?>"
                                            data-matricula="<?= $usuario['matricula'] ?>"
                                            data-nombre="<?= $usuario['nombre'] ?>"
                                            data-email="<?= $usuario['email'] ?>"
                                            data-tipo="<?= $usuario['tipo'] ?>"
                                            data-semestre="<?= $usuario['semestre'] ?>"
                                            data-activo="<?= $usuario['activo'] ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <!-- ACTIVAR / DESACTIVAR -->
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="accion" value="cambiar_estado_usuario">
                                        <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
                                        <input type="hidden" name="activo" value="<?= $usuario['activo'] ? 0 : 1 ?>">

                                        <button type="submit" 
                                                class="btn btn-outline-<?= $usuario['activo'] ? 'warning' : 'success' ?>"
                                                onclick="return confirm('¿<?= $usuario['activo'] ? 'Desactivar' : 'Activar' ?> usuario?')">
                                            <i class="fas fa-<?= $usuario['activo'] ? 'ban' : 'check' ?>"></i>
                                        </button>
                                    </form>

                                    <!-- ELIMINAR -->
                                    <form method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Eliminar usuario? Esta acción no se puede deshacer.')">

                                        <input type="hidden" name="accion" value="eliminar_usuario">
                                        <input type="hidden" name="id" value="<?= $usuario['id'] ?>">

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
