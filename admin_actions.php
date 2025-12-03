<?php
session_start();
require_once "conn.php";
$conn = conectar();

/* ============================================================
   =============== PROCESADOR DE ACCIONES POST =================
   ============================================================ */

$mensaje = $mensaje ?? "";  // por si ya existe

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['accion'])) {

    switch($_POST['accion']) {

        /* -------------------------
           USUARIOS
        --------------------------*/

        case 'agregar_usuario':
            $matricula = $conn->real_escape_string($_POST['matricula']);
            $nombre    = $conn->real_escape_string($_POST['nombre']);
            $email     = $conn->real_escape_string($_POST['email']);
            $tipo      = $conn->real_escape_string($_POST['tipo']);
            $semestre  = isset($_POST['semestre']) ? (int)$_POST['semestre'] : NULL;

            $password = password_hash($matricula, PASSWORD_DEFAULT);

            $sql  = "INSERT INTO usuarios (matricula, nombre, email, password, tipo, semestre) 
                     VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssi", $matricula, $nombre, $email, $password, $tipo, $semestre);

            if ($stmt->execute()) {
                $mensaje = "<div class='alert alert-success'>Usuario agregado exitosamente</div>";

                // Si es profesor, sincronizar con tabla profesores (si la usas todavía)
                if ($tipo === 'profesor') {
                    $sql_prof  = "INSERT IGNORE INTO profesores (matricula, nombre, email) VALUES (?, ?, ?)";
                    $stmt_prof = $conn->prepare($sql_prof);
                    $stmt_prof->bind_param("sss", $matricula, $nombre, $email);
                    $stmt_prof->execute();
                    $stmt_prof->close();
                }

            } else {
                $mensaje = "<div class='alert alert-danger'>Error al agregar usuario</div>";
            }

            $stmt->close();
        break;


        case 'editar_usuario':
            $id       = (int)$_POST['id'];
            $matricula= $conn->real_escape_string($_POST['matricula']);
            $nombre   = $conn->real_escape_string($_POST['nombre']);
            $email    = $conn->real_escape_string($_POST['email']);
            $tipo     = $conn->real_escape_string($_POST['tipo']);
            $semestre = isset($_POST['semestre']) ? (int)$_POST['semestre'] : NULL;
            $activo   = isset($_POST['activo']) ? 1 : 0;

            $sql  = "UPDATE usuarios 
                     SET matricula=?, nombre=?, email=?, tipo=?, semestre=?, activo=? 
                     WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssii", $matricula, $nombre, $email, $tipo, $semestre, $activo, $id);

            if ($stmt->execute()) {

                if ($tipo === 'profesor') {
                    $sql_prof  = "INSERT INTO profesores (matricula, nombre, email) 
                                  VALUES (?, ?, ?) 
                                  ON DUPLICATE KEY UPDATE nombre=?, email=?";
                    $stmt_prof = $conn->prepare($sql_prof);
                    $stmt_prof->bind_param("sssss", $matricula, $nombre, $email, $nombre, $email);
                    $stmt_prof->execute();
                    $stmt_prof->close();
                }

                $mensaje = "<div class='alert alert-success'>Usuario actualizado</div>";
            } else {
                $mensaje = "<div class='alert alert-danger'>Error al actualizar usuario</div>";
            }

            $stmt->close();
        break;


        case 'cambiar_estado_usuario':
            $id     = (int)$_POST['id'];
            $activo = (int)$_POST['activo'];

            $stmt = $conn->prepare("UPDATE usuarios SET activo=? WHERE id=?");
            $stmt->bind_param("ii", $activo, $id);
            $stmt->execute();
            $stmt->close();

            $mensaje = "<div class='alert alert-success'>Estado de usuario actualizado</div>";
        break;


        case 'eliminar_usuario':
            $id = (int)$_POST['id'];

            $stmt = $conn->prepare("DELETE FROM usuarios WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

            $mensaje = "<div class='alert alert-success'>Usuario eliminado</div>";
        break;



        /* -------------------------
           LABORATORIOS
        --------------------------*/

        case 'agregar_laboratorio':
            $nombre      = $conn->real_escape_string($_POST['nombre']);
            $descripcion = $conn->real_escape_string($_POST['descripcion']);
            $capacidad   = (int)$_POST['capacidad'];
            $equipos     = $conn->real_escape_string($_POST['equipos']);
            $horario_lv  = $conn->real_escape_string($_POST['horario_lv']);
            $horario_sab = $conn->real_escape_string($_POST['horario_sab'] ?? '');
            $max_horas   = (int)$_POST['max_horas'];
            $max_personas= (int)$_POST['max_personas'];

            $sql  = "INSERT INTO laboratorios 
                     (nombre, descripcion, capacidad, equipos_disponibles, 
                      horario_lunes_viernes, horario_sabado, max_horas_reserva, max_personas) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param(
                "ssisssii",
                $nombre, $descripcion, $capacidad, $equipos,
                $horario_lv, $horario_sab, $max_horas, $max_personas
            );

            if ($stmt->execute()) {

                $mensaje = "<div class='alert alert-success'>Laboratorio agregado</div>";

                // Crear equipos pc01..pcN
                $id_lab = $conn->insert_id;

                for ($i = 1; $i <= $capacidad; $i++) {
                    $num           = str_pad($i, 2, "0", STR_PAD_LEFT);
                    $nombre_equipo = "pc".$num;

                    $sql_equipo  = "INSERT INTO equipos (id_laboratorio, nombre_equipo, disponible) 
                                    VALUES (?, ?, 1)";
                    $stmt2       = $conn->prepare($sql_equipo);
                    $stmt2->bind_param("is", $id_lab, $nombre_equipo);
                    $stmt2->execute();
                    $stmt2->close();
                }

            } else {
                $mensaje = "<div class='alert alert-danger'>Error al agregar laboratorio</div>";
            }

            $stmt->close();
        break;


        case 'editar_laboratorio':
            $id           = (int)$_POST['id'];
            $nombre       = $conn->real_escape_string($_POST['nombre']);
            $descripcion  = $conn->real_escape_string($_POST['descripcion']);
            $capacidad    = (int)$_POST['capacidad'];
            $equipos      = $conn->real_escape_string($_POST['equipos']);
            $horario_lv   = $conn->real_escape_string($_POST['horario_lv']);
            $horario_sab  = $conn->real_escape_string($_POST['horario_sab'] ?? '');
            $max_horas    = (int)$_POST['max_horas'];
            $max_personas = (int)$_POST['max_personas'];
            $activo       = isset($_POST['activo']) ? 1 : 0;

            $sql  = "UPDATE laboratorios 
                     SET nombre=?, descripcion=?, capacidad=?, equipos_disponibles=?, 
                         horario_lunes_viernes=?, horario_sabado=?, max_horas_reserva=?, 
                         max_personas=?, activo=? 
                     WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param(
                "ssisssiiii",
                $nombre, $descripcion, $capacidad, $equipos,
                $horario_lv, $horario_sab, $max_horas,
                $max_personas, $activo, $id
            );
            $stmt->execute();
            $stmt->close();

            $mensaje = "<div class='alert alert-success'>Laboratorio actualizado</div>";
        break;


        case 'cambiar_estado_laboratorio':
            $id     = (int)$_POST['id'];
            $activo = (int)$_POST['activo'];

            $stmt = $conn->prepare("UPDATE laboratorios SET activo=? WHERE id=?");
            $stmt->bind_param("ii", $activo, $id);
            $stmt->execute();
            $stmt->close();

            $mensaje = "<div class='alert alert-success'>Estado de laboratorio actualizado</div>";
        break;


        case 'eliminar_laboratorio':
            $id = (int)$_POST['id'];

            $stmt = $conn->prepare("DELETE FROM laboratorios WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

            $mensaje = "<div class='alert alert-success'>Laboratorio eliminado</div>";
        break;


        /* -------------------------
           MATERIAS
        --------------------------*/

        case 'agregar_materia':
            $nombre = $conn->real_escape_string($_POST['nombre']);
            $clave  = $conn->real_escape_string($_POST['clave']);

            $stmt = $conn->prepare("INSERT INTO materias (nombre, clave, activo) VALUES (?, ?, 1)");
            $stmt->bind_param("ss", $nombre, $clave);
            $stmt->execute();
            $stmt->close();

            $mensaje = "<div class='alert alert-success'>Materia agregada correctamente</div>";
        break;


        case 'editar_materia':
            $id     = (int)$_POST['id'];
            $nombre = $conn->real_escape_string($_POST['nombre']);
            $clave  = $conn->real_escape_string($_POST['clave']);
            $activo = isset($_POST['activo']) ? 1 : 0;

            $stmt = $conn->prepare("UPDATE materias SET nombre=?, clave=?, activo=? WHERE id=?");
            $stmt->bind_param("ssii", $nombre, $clave, $activo, $id);
            $stmt->execute();
            $stmt->close();

            $mensaje = "<div class='alert alert-info'>Materia actualizada correctamente</div>";
        break;


        case 'cambiar_estado_materia':
            $id     = (int)$_POST['id'];
            $activo = (int)$_POST['activo'];

            $stmt = $conn->prepare("UPDATE materias SET activo=? WHERE id=?");
            $stmt->bind_param("ii", $activo, $id);
            $stmt->execute();
            $stmt->close();

            $mensaje = "<div class='alert alert-warning'>Estado de la materia actualizado</div>";
        break;


        case 'eliminar_materia':
            $id = (int)$_POST['id'];

            $stmt = $conn->prepare("DELETE FROM materias WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

            $mensaje = "<div class='alert alert-danger'>Materia eliminada correctamente</div>";
        break;


        /* -------------------------
           PROFESORES (usando tabla usuarios)
        --------------------------*/

        case 'agregar_profesor':
            $matricula = $conn->real_escape_string($_POST['matricula']);
            $nombre    = $conn->real_escape_string($_POST['nombre']);
            $email     = $conn->real_escape_string($_POST['email']);

            $password = password_hash($matricula, PASSWORD_DEFAULT);

            $sql  = "INSERT INTO usuarios (matricula, nombre, email, password, tipo, activo)
                     VALUES (?, ?, ?, ?, 'profesor', 1)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $matricula, $nombre, $email, $password);
            $stmt->execute();
            $stmt->close();

            $mensaje = "<div class='alert alert-success'>Profesor agregado</div>";
        break;


        case 'editar_profesor':
            $id        = (int)$_POST['id'];
            $matricula = $conn->real_escape_string($_POST['matricula']);
            $nombre    = $conn->real_escape_string($_POST['nombre']);
            $email     = $conn->real_escape_string($_POST['email']);
            $activo    = isset($_POST['activo']) ? 1 : 0;

            $stmt = $conn->prepare("
                UPDATE usuarios 
                SET matricula=?, nombre=?, email=?, activo=?
                WHERE id=? AND tipo='profesor'
            ");
            $stmt->bind_param("sssii", $matricula, $nombre, $email, $activo, $id);
            $stmt->execute();
            $stmt->close();

            $mensaje = "<div class='alert alert-info'>Profesor actualizado</div>";
        break;


        case 'cambiar_estado_profesor':
            $id     = (int)$_POST['id'];
            $activo = (int)$_POST['activo'];

            $stmt = $conn->prepare("UPDATE usuarios SET activo=? WHERE id=? AND tipo='profesor'");
            $stmt->bind_param("ii", $activo, $id);
            $stmt->execute();
            $stmt->close();

            $mensaje = "<div class='alert alert-warning'>Estado del profesor actualizado</div>";
        break;


        case 'eliminar_profesor':
            $id = (int)$_POST['id'];

            $stmt = $conn->prepare("DELETE FROM usuarios WHERE id=? AND tipo='profesor'");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

            $mensaje = "<div class='alert alert-danger'>Profesor eliminado</div>";
        break;


        /* -------------------------
           ALTA MASIVA DE USUARIOS
        --------------------------*/

        case 'alta_masiva_usuarios':

            if (!isset($_FILES['archivo_csv']) || $_FILES['archivo_csv']['error'] !== 0) {
                $mensaje = "<div class='alert alert-danger'>Archivo inválido.</div>";
                break;
            }

            $archivo = $_FILES['archivo_csv']['tmp_name'];

            if (!file_exists($archivo)) {
                $mensaje = "<div class='alert alert-danger'>No se pudo leer el archivo.</div>";
                break;
            }

            $fp = fopen($archivo, "r");
            $header = fgets($fp); // encabezado

            $procesados = 0;
            $errores    = 0;

            while (($line = fgets($fp)) !== false) {

                $line = trim($line);
                if ($line === "") continue;

                // Detectar delimitador
                if (strpos($line, ";") !== false) {
                    $cols = explode(";", $line);
                } else {
                    $cols = explode(",", $line);
                }

                if (count($cols) < 4) {
                    $errores++;
                    continue;
                }

                $matricula = trim($cols[0]);
                $nombre    = trim($cols[1]);
                $email     = trim($cols[2]);
                $tipo      = trim($cols[3]);
                $semestre  = isset($cols[4]) ? trim($cols[4]) : "";

                if ($matricula === "" || $nombre === "" || $tipo === "") {
                    $errores++;
                    continue;
                }

                $semVal   = ($semestre === "" ? 0 : intval($semestre));
                $password = password_hash($matricula, PASSWORD_DEFAULT);

                $sql  = "INSERT IGNORE INTO usuarios 
                         (matricula, nombre, email, password, tipo, semestre, activo)
                         VALUES (?, ?, ?, ?, ?, ?, 1)";
                $stmt = $conn->prepare($sql);

                if (!$stmt) {
                    $errores++;
                    continue;
                }

                $stmt->bind_param("sssssi",
                    $matricula, $nombre, $email, $password, $tipo, $semVal
                );

                if ($stmt->execute() && $stmt->affected_rows > 0) {
                    $procesados++;
                } else {
                    $errores++;
                }

                $stmt->close();
            }

            fclose($fp);

            $mensaje = "
                <div class='alert alert-info'>
                    <strong>Alta Masiva completada</strong><br>
                    Insertados: <b>$procesados</b><br>
                    Errores / duplicados: <b>$errores</b>
                </div>";
        break;


        /* -------------------------
           INCIDENCIAS
        --------------------------*/

        case 'agregar_incidencia':
            // Aceptar tanto 'reservacion_id' como 'id_reservacion'
            $id_reservacion = 0;
            if (isset($_POST['reservacion_id'])) {
                $id_reservacion = (int)$_POST['reservacion_id'];
            } elseif (isset($_POST['id_reservacion'])) {
                $id_reservacion = (int)$_POST['id_reservacion'];
            }

            $descripcion = $conn->real_escape_string($_POST['descripcion']);
            $tipo        = $conn->real_escape_string($_POST['tipo']);
            $id_usuario  = $_SESSION['user_id'] ?? 0;

            $stmt = $conn->prepare("
                INSERT INTO incidencias (id_reservacion, id_usuario, descripcion, tipo) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt->bind_param("iiss", $id_reservacion, $id_usuario, $descripcion, $tipo);
            $stmt->execute();
            $stmt->close();

            $mensaje = "<div class='alert alert-success'>Incidencia registrada</div>";
        break;


        case 'marcar_incidencia_solucionada':
            $id = (int)$_POST['id'];

            $stmt = $conn->prepare("UPDATE incidencias SET solucionado=1 WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

            $mensaje = "<div class='alert alert-success'>Incidencia marcada como solucionada</div>";
        break;


        case 'eliminar_incidencia':
            $id = (int)$_POST['id'];

            $stmt = $conn->prepare("DELETE FROM incidencias WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

            $mensaje = "<div class='alert alert-success'>Incidencia eliminada</div>";
        break;

    } // fin switch
} // fin POST

// IMPORTANTE: Dejar $mensaje definido para que administrador.php y admin_tabs_part1.php lo usen
?>
