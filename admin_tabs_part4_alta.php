<?php 
/* ============================================================
   =============== TABS — PARTE 4 (Alta / Stats / Incidencias)
   ============================================================ */
?>

<!-- ============================================================
     TAB : ALTA MASIVA
============================================================ -->

<div class="tab-screen" id="alta-masiva">

    <div class="d-flex justify-content-between 
                flex-wrap flex-md-nowrap align-items-center 
                pt-3 pb-2 mb-3 border-bottom">

        <h1 class="h2">Alta Masiva de Usuarios</h1>

    </div>

    <div class="row">

        <div class="col-md-8">
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">Cargar Archivo CSV</h5>
                </div>

                <div class="card-body">

                    <form method="POST" enctype="multipart/form-data" action="admin_actions.php">
                        <input type="hidden" name="accion" value="alta_masiva_usuarios">

                        <div class="mb-3">
                            <label class="form-label">Seleccionar archivo CSV</label>
                            <input type="file" class="form-control"
                                   id="archivo_csv" name="archivo_csv"
                                   accept=".csv" required>
                            <div class="form-text">
                                El archivo debe tener columnas: 
                                matricula, nombre, email, tipo, semestre
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload me-1"></i>Procesar Archivo
                        </button>

                    </form>

                </div>

            </div>
        </div>

        <div class="col-md-4">
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">Formato del CSV</h5>
                </div>

                <div class="card-body">

                    <p class="small">Ejemplo del formato requerido:</p>

                    <div class="bg-light p-3 rounded">
                        <code>
                            matricula,nombre,email,tipo,semestre<br>
                            123456,Juan Pérez,juan@email.com,estudiante,5<br>
                            789012,María García,maria@email.com,profesor,<br>
                            345678,Carlos López,carlos@email.com,laboratorista,
                        </code>
                    </div>

                </div>

            </div>
        </div>

    </div>
</div>




<!-- ============================================================
     TAB : ESTADÍSTICAS
============================================================ -->

<div class="tab-screen" id="estadisticas">

    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap 
                align-items-center pt-3 pb-2 mb-3 border-bottom">

        <h1 class="h2">Estadísticas de Uso</h1>

    </div>

    <div class="row">

        <div class="col-md-4">
            <div class="stat-card">
                <i class="fas fa-calendar-week fa-2x text-primary mb-3"></i>
                <div class="stat-number"><?php echo $estadisticas_semana['total_reservas']; ?></div>
                <p class="text-muted">Reservas Esta Semana</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <i class="fas fa-calendar-alt fa-2x text-success mb-3"></i>
                <div class="stat-number"><?php echo $estadisticas_mes['total_reservas']; ?></div>
                <p class="text-muted">Reservas Este Mes</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <i class="fas fa-calendar fa-2x text-warning mb-3"></i>
                <div class="stat-number"><?php echo $estadisticas_semestre['total_reservas']; ?></div>
                <p class="text-muted">Reservas Este Semestre</p>
            </div>
        </div>

    </div>

</div>






<!-- ============================================================
     TAB : PRÉSTAMOS E INCIDENCIAS
============================================================ -->

<div class="tab-screen" id="prestamos">

    <div class="d-flex justify-content-between 
                flex-wrap flex-md-nowrap align-items-center 
                pt-3 pb-2 mb-3 border-bottom">

        <h1 class="h2">Préstamos e Incidencias</h1>

        <div>
            <button class="btn btn-primary" data-bs-toggle="modal" 
                    data-bs-target="#modalAgregarIncidencia">
                <i class="fas fa-plus me-1"></i>Agregar Incidencia
            </button>
        </div>

    </div>


    <!-- =====================
         RESERVACIONES DEL DÍA
    ====================== -->

    <div class="row mb-4">
        <div class="col-md-12">

            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">
                        Reservaciones del Día - <?php echo date('d/m/Y'); ?>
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

                                    <td><?php echo $reserva['laboratorio_nombre']; ?></td>
                                    <td><?php echo $reserva['usuario_nombre']; ?></td>
                                    <td><?php echo $reserva['materia_nombre']; ?></td>
                                    <td><?php echo $reserva['profesor_nombre']; ?></td>

                                    <td>
                                        <?php echo date('H:i', strtotime($reserva['hora_inicio'])); ?>
                                        -
                                        <?php echo date('H:i', strtotime($reserva['hora_fin'])); ?>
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
                                            <?php echo ucfirst($reserva['estado']); ?>
                                        </span>
                                    </td>

                                    <td class="table-actions">

                                        <div class="btn-group btn-group-sm">

                                            <button class="btn btn-outline-info btn-ver-detalles"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalVerReserva"

                                                    data-id="<?php echo $reserva['id']; ?>"
                                                    data-usuario="<?php echo $reserva['usuario_nombre']; ?>"
                                                    data-laboratorio="<?php echo $reserva['laboratorio_nombre']; ?>"
                                                    data-materia="<?php echo $reserva['materia_nombre']; ?>"
                                                    data-profesor="<?php echo $reserva['profesor_nombre']; ?>"
                                                    data-fecha="<?php echo $reserva['fecha']; ?>"
                                                    data-horario="<?php echo date('H:i', strtotime($reserva['hora_inicio'])) . ' - ' . date('H:i', strtotime($reserva['hora_fin'])); ?>"
                                                    data-material="<?php echo $reserva['material_utilizar']; ?>"
                                                    data-companeros="<?php echo $reserva['companeros']; ?>"
                                                    data-estado="<?php echo $reserva['estado']; ?>">

                                                <i class="fas fa-eye"></i>
                                            </button>


                                            <button class="btn btn-outline-warning btn-agregar-incidencia"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalAgregarIncidencia"
                                                    data-reservacion_id="<?php echo $reserva['id']; ?>"
                                                    data-laboratorio="<?php echo $reserva['laboratorio_nombre']; ?>"
                                                    data-usuario="<?php echo $reserva['usuario_nombre']; ?>">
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

        </div>
    </div>



    <!-- =====================
         BITÁCORA DE INCIDENCIAS
    ====================== -->

    <div class="row">
        <div class="col-md-12">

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

                                    <td><?php echo date('d/m/Y H:i', strtotime($inc['fecha_incidencia'])); ?></td>
                                    <td><?php echo $inc['laboratorio_nombre'] ?: 'N/A'; ?></td>
                                    <td><?php echo $inc['usuario_nombre'] ?: 'N/A'; ?></td>

                                    <td>
                                        <span class="badge bg-<?php 
                                            switch($inc['tipo']) {
                                                case 'equipo': echo 'danger'; break;
                                                case 'infraestructura': echo 'warning'; break;
                                                case 'comportamiento': echo 'info'; break;
                                                default: echo 'secondary';
                                            }
                                        ?>">
                                            <?php echo ucfirst($inc['tipo']); ?>
                                        </span>
                                    </td>

                                    <td><?php echo $inc['descripcion']; ?></td>
                                    <td><?php echo $inc['reportado_por']; ?></td>

                                    <td>
                                        <span class="badge bg-<?php echo $inc['solucionado'] ? "success" : "warning"; ?>">
                                            <?php echo $inc['solucionado'] ? "Solucionado" : "Pendiente"; ?>
                                        </span>
                                    </td>

                                    <td class="table-actions">
                                        <div class="btn-group btn-group-sm">

                                            <?php if (!$inc['solucionado']): ?>
                                            <form method="POST" action="admin_actions.php">
                                                <input type="hidden" name="accion" value="marcar_incidencia_solucionada">
                                                <input type="hidden" name="id" value="<?php echo $inc['id']; ?>">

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
                                                <input type="hidden" name="id" value="<?php echo $inc['id']; ?>">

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
    </div>

</div> <!-- /TAB PRESTAMOS -->


<!-- ============================================================
     MODAL — VER DETALLES DE RESERVA
============================================================ -->

<div class="modal fade" id="modalVerReserva" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header bg-info text-white">
        <h5 class="modal-title">Detalles de la Reservación</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <p><strong>Usuario:</strong> <span id="det_usuario"></span></p>
        <p><strong>Laboratorio:</strong> <span id="det_laboratorio"></span></p>
        <p><strong>Materia:</strong> <span id="det_materia"></span></p>
        <p><strong>Profesor:</strong> <span id="det_profesor"></span></p>
        <p><strong>Fecha:</strong> <span id="det_fecha"></span></p>
        <p><strong>Horario:</strong> <span id="det_horario"></span></p>
        <p><strong>Material:</strong> <span id="det_material"></span></p>
        <p><strong>Compañeros:</strong> <span id="det_companeros"></span></p>
        <p><strong>Estado:</strong> <span id="det_estado"></span></p>

      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>

    </div>
  </div>
</div>


<!-- ============================================================
     MODAL — AGREGAR INCIDENCIA
============================================================ -->

<div class="modal fade" id="modalAgregarIncidencia" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST" action="admin_actions.php">
        <input type="hidden" name="accion" value="agregar_incidencia">
        <input type="hidden" id="inc_reservacion_id" name="reservacion_id">

        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Registrar Incidencia</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <p><strong>Laboratorio:</strong> <span id="inc_laboratorio"></span></p>
          <p><strong>Usuario:</strong> <span id="inc_usuario"></span></p>

          <div class="mb-3">
            <label class="form-label">Tipo</label>
            <select class="form-select" name="tipo" required>
              <option value="equipo">Equipo</option>
              <option value="infraestructura">Infraestructura</option>
              <option value="comportamiento">Comportamiento</option>
              <option value="otro">Otro</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea class="form-control" name="descripcion" rows="3" required></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Reportado por</label>
            <input type="text" class="form-control" name="reportado_por" required>
          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Guardar Incidencia</button>
        </div>

      </form>

    </div>
  </div>
</div>


<!-- ============================================================
     SCRIPTS DE FUNCIONAMIENTO
============================================================ -->

<script>
// =========================
// VER DETALLES RESERVA
// =========================
document.querySelectorAll(".btn-ver-detalles").forEach(btn => {
  btn.addEventListener("click", function() {

    document.getElementById("det_usuario").textContent = this.dataset.usuario;
    document.getElementById("det_laboratorio").textContent = this.dataset.laboratorio;
    document.getElementById("det_materia").textContent = this.dataset.materia;
    document.getElementById("det_profesor").textContent = this.dataset.profesor;
    document.getElementById("det_fecha").textContent = this.dataset.fecha;
    document.getElementById("det_horario").textContent = this.dataset.horario;
    document.getElementById("det_material").textContent = this.dataset.material;
    document.getElementById("det_companeros").textContent = this.dataset.companeros;
    document.getElementById("det_estado").textContent = this.dataset.estado;

  });
});

// =========================
// AGREGAR INCIDENCIA
// =========================
document.querySelectorAll(".btn-agregar-incidencia").forEach(btn => {
  btn.addEventListener("click", function() {

    document.getElementById("inc_reservacion_id").value = this.dataset.reservacion_id;
    document.getElementById("inc_laboratorio").textContent = this.dataset.laboratorio;
    document.getElementById("inc_usuario").textContent = this.dataset.usuario;

  });
});
</script>


