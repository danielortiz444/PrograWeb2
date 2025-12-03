<?php
session_start();
require_once 'conn.php';

// Verificar si es administrador
if (!isset($_SESSION['user_tipo']) || $_SESSION['user_tipo'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

$conn = conectar();
//$mensaje = "";

/* ============================================================
   CONSULTAS DEL PANEL
   ============================================================ */

$sql_usuarios = $conn->query("SELECT * FROM usuarios ORDER BY tipo, nombre");
$sql_laboratorios = $conn->query("SELECT * FROM laboratorios ORDER BY nombre");
$sql_materias = $conn->query("SELECT * FROM materias ORDER BY nombre");
$sql_profesores = $conn->query("SELECT * FROM profesores ORDER BY nombre");

$estadisticas_mes = $conn->query("
    SELECT COUNT(*) AS total_reservas,
    COUNT(DISTINCT id_usuario) AS usuarios_activos
    FROM reservaciones
    WHERE MONTH(fecha)=MONTH(CURRENT_DATE())
    AND YEAR(fecha)=YEAR(CURRENT_DATE())
")->fetch_assoc();

$estadisticas_semana = $conn->query("
    SELECT COUNT(*) AS total_reservas
    FROM reservaciones
    WHERE WEEK(fecha)=WEEK(CURRENT_DATE())
    AND YEAR(fecha)=YEAR(CURRENT_DATE())
")->fetch_assoc();

$estadisticas_semestre = $conn->query("
    SELECT COUNT(*) AS total_reservas
    FROM reservaciones
")->fetch_assoc();

$top_labs = $conn->query("
    SELECT l.nombre, COUNT(r.id) AS total_reservas
    FROM laboratorios l
    LEFT JOIN reservaciones r ON l.id=r.id_laboratorio
    WHERE r.fecha >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY)
    GROUP BY l.id
    ORDER BY total_reservas DESC
    LIMIT 5
");

$reservas_hoy = $conn->query("
    SELECT r.*, u.nombre AS usuario_nombre, l.nombre AS laboratorio_nombre
    FROM reservaciones r
    LEFT JOIN usuarios u ON r.id_usuario=u.id
    LEFT JOIN laboratorios l ON r.id_laboratorio=l.id
    WHERE r.fecha = CURDATE()
    ORDER BY r.hora_inicio
");

$incidencias = $conn->query("
    SELECT i.*, l.nombre AS laboratorio_nombre, u.nombre AS usuario_nombre
    FROM incidencias i
    LEFT JOIN reservaciones r ON r.id=i.id_reservacion
    LEFT JOIN laboratorios l ON r.id_laboratorio=l.id
    LEFT JOIN usuarios u ON r.id_usuario=u.id
    ORDER BY i.fecha_incidencia DESC
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<link rel="icon" type="image/png" href="administrador.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    .sidebar {
        background: linear-gradient(135deg, #2c3e50, #34495e);
        color: white;
        min-height: 100vh;
        width: 250px;
        padding: 20px;
        border-radius: 10px;
    }
    .sidebar .nav-link {
        color: #ecf0f1;
        padding: 12px 15px;
        border-radius: 5px;
        margin: 3px 0;
        transition: .25s;
        cursor: pointer;
    }
    .sidebar .nav-link.active,
    .sidebar .nav-link:hover {
        background: #3498db;
        color: #fff;
    }
    .main-wrapper {
        display: flex;
        gap: 20px;
    }

    /* Tab Screens */
    .tab-screen { display: none; }
    .tab-screen.active { display: block; }
</style>
</head>

<body>

<div class="container-fluid">
    <div class="main-wrapper">

        <!-- SIDEBAR SIN BOOTSTRAP JS -->
        <div class="sidebar">

            <div class="text-center mb-4">
                <h4><i class="fas fa-cogs me-2"></i>Panel Admin</h4>
                <p class="small text-muted">Bienvenido, <?= $_SESSION['user_nombre'] ?></p>
            </div>

            <ul class="nav flex-column">

                <li class="nav-item">
                    <a class="nav-link active" data-tab="dashboard">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-tab="usuarios">Gestión de Usuarios</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-tab="laboratorios">Laboratorios</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-tab="materias">Materias y Profesores</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-tab="alta-masiva">Alta Masiva</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-tab="estadisticas">Estadísticas</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-tab="prestamos">Préstamos e Incidencias</a>
                </li>

                <li class="nav-item mt-4">
                    <a class="nav-link text-warning" href="login.php">Cerrar Sesión</a>
                </li>

            </ul>
        </div>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="flex-grow-1 p-4">

            <div class="tab-content">
