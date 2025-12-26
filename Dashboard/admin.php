<?php
session_start();
require_once "../config/db.php";

/* ================= VALIDACIÓN ADMIN ================= */
if (!isset($_SESSION["user"]) || $_SESSION["user"]["rol"] != 2) {
    header("Location: ../auth/login.php");
    exit;
}

$msg = "";
$msgType = "";

/* ================= ACCIÓN: BLOQUEAR/ACTIVAR USUARIO ================= */
if (isset($_POST['cambiar_estado_usuario'])) {
    $cedula = $_POST['cedula_user']; 
    $nuevo_estado = $_POST['nuevo_estado']; 
    try {
        $stmt = $pdo->prepare("UPDATE public.usuario SET activo = $nuevo_estado WHERE numero_identidad = ?");
        $stmt->execute([$cedula]);
        $msg = "Estado de cuenta actualizado correctamente.";
        $msgType = "success";
    } catch (Exception $e) { 
        $msg = "Error: " . $e->getMessage(); 
        $msgType = "error"; 
    }
}

/* ================= ACCIONES DE GESTIÓN DE REPORTES ================= */
if (isset($_POST['marcar_atendido'])) {
    $stmt = $pdo->prepare("UPDATE public.pto_arrojo_clandestino SET estado = 'Atendido' WHERE id_pto_arrojo_clandestino = ?");
    $stmt->execute([$_POST['id_punto']]);
}

if (isset($_POST["registrar_usuario"])) {
    $cedula = trim($_POST["numero_identidad"]);
    $nombre = trim($_POST["nombre"]);
    $email  = trim($_POST["email"]);
    $hash   = password_hash($_POST["password"], PASSWORD_BCRYPT);
    $rol    = $_POST["rol"];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO public.usuario (numero_identidad, nombre, email, password_hash, rol, activo) VALUES (?, ?, ?, ?, ?, TRUE)");
        $stmt->execute([$cedula, $nombre, $email, $hash, $rol]);
        $msg = "Usuario registrado con éxito.";
        $msgType = "success";
    } catch (Exception $e) {
        $msg = "Error al registrar: " . $e->getMessage();
        $msgType = "error";
    }
}

/* ================= CONSULTAS DE ESTADÍSTICAS ================= */
$total_historico = $pdo->query("SELECT COUNT(*) FROM public.pto_arrojo_clandestino")->fetchColumn();
$desglose_barrios = $pdo->query("SELECT nombre_barrio, COUNT(*) as total FROM public.pto_arrojo_clandestino GROUP BY nombre_barrio ORDER BY total DESC")->fetchAll(PDO::FETCH_ASSOC);
$puntos_gestion = $pdo->query("SELECT id_pto_arrojo_clandestino, nombre_barrio, estado FROM public.pto_arrojo_clandestino WHERE estado IN ('Pendiente', 'Programado') ORDER BY id_pto_arrojo_clandestino DESC")->fetchAll(PDO::FETCH_ASSOC);
$historial_reportes = $pdo->query("SELECT id_pto_arrojo_clandestino, nombre_barrio, estado FROM public.pto_arrojo_clandestino WHERE estado = 'Atendido' ORDER BY id_pto_arrojo_clandestino DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);

/* ================= CONSULTA: LISTA TOTAL DE USUARIOS ================= */
$usuarios_lista = $pdo->query("SELECT numero_identidad, nombre, activo, rol FROM public.usuario ORDER BY rol DESC, nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include "../includes/header.php"; ?>

<div class="page">
    <div class="header-main">
        <h1 class="title-admin">Panel de Administración</h1>
        <div class="summary-box green-soft-grad">
            <small>REPORTES TOTALES</small>
            <h2><?= $total_historico ?></h2>
        </div>
    </div>

    <?php if ($msg): ?>
        <div class="alert <?= $msgType === 'success' ? 'alert-success' : 'alert-error' ?>">
            <?= htmlspecialchars($msg) ?>
        </div>
    <?php endif; ?>

    <div class="card border-green">
        <h3 class="section-subtitle">Distribución por Barrios</h3>
        <div class="barrio-grid">
            <?php foreach ($desglose_barrios as $db): ?>
                <div class="barrio-stat">
                    <span class="barrio-name"><?= htmlspecialchars($db['nombre_barrio'] ?: 'Sin nombre') ?></span>
                    <strong class="barrio-count"><?= $db['total'] ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="main-grid">
        <div class="left-column">
            <div class="card">
                <h2 class="card-title">Reportes Activos</h2>
                <table class="table">
                    <thead><tr><th>ID</th><th>Barrio</th><th>Estado</th><th>Acción</th></tr></thead>
                    <tbody>
                        <?php foreach ($puntos_gestion as $pg): ?>
                        <tr>
                            <td>#<?= $pg['id_pto_arrojo_clandestino'] ?></td>
                            <td><?= htmlspecialchars($pg['nombre_barrio']) ?></td>
                            <td><span class="badge-status <?= strtolower($pg['estado']) ?>"><?= $pg['estado'] ?></span></td>
                            <td>
                                <?php if($pg['estado'] == 'Programado'): ?>
                                    <form method="POST">
                                        <input type="hidden" name="id_punto" value="<?= $pg['id_pto_arrojo_clandestino'] ?>">
                                        <button type="submit" name="marcar_atendido" class="btn-check">✓ Atender</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="card">
                <h2 class="card-title">Últimos Atendidos</h2>
                <table class="table table-historial">
                    <thead><tr><th>ID</th><th>Barrio</th><th>Estado</th></tr></thead>
                    <tbody>
                        <?php foreach ($historial_reportes as $hr): ?>
                        <tr><td>#<?= $hr['id_pto_arrojo_clandestino'] ?></td><td><?= htmlspecialchars($hr['nombre_barrio']) ?></td><td class="text-atendido">Finalizado ✓</td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="card map-container">
                <h2 class="card-title">Mapa de Gestión Comunal</h2>
                <iframe src="../Geovisor/qgis2web_2025_12_25-10_36_43_215563/index.html" style="width:100%; height:450px; border:none; border-radius: 12px;"></iframe>
            </div>
        </div>

        <div class="right-column">
            <div class="card border-green">
                <h2 class="card-title">Añadir Personal</h2>
                <form method="POST" class="form-green">
                    <input type="text" name="numero_identidad" placeholder="Cédula de identidad" required>
                    <input type="text" name="nombre" placeholder="Nombre completo" required>
                    <input type="email" name="email" placeholder="Correo electrónico" required>
                    <input type="password" name="password" placeholder="Asignar contraseña" required>
                    <select name="rol">
                        <option value="1">Rol: Usuario Vecino</option>
                        <option value="2">Rol: Administrador</option>
                    </select>
                    <button type="submit" name="registrar_usuario" class="btn-primary-green">Registrar Nuevo Perfil</button>
                </form>
            </div>

            <div class="card">
                <h2 class="card-title">Control de Accesos</h2>
                <div class="table-scroll">
                    <table class="table-compact">
                        <thead>
                            <tr class="sticky-header">
                                <th>Usuario / Función</th>
                                <th style="text-align: right;">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios_lista as $u): ?>
                            <tr class="row-user">
                                <td>
                                    <span class="user-name"><?= htmlspecialchars($u['nombre'] ?: $u['numero_identidad']) ?></span><br>
                                    <small class="rol-tag <?= $u['rol'] == 2 ? 'rol-admin' : 'rol-user' ?>">
                                        <?= $u['rol'] == 2 ? 'ADMIN' : 'VECINO' ?>
                                    </small>
                                </td>
                                <td style="text-align: right;">
                                    <?php 
                                    $mi_identidad = $_SESSION['user']['numero_identidad'] ?? null;
                                    if($u['numero_identidad'] !== $mi_identidad): ?>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="cedula_user" value="<?= $u['numero_identidad'] ?>">
                                            <input type="hidden" name="nuevo_estado" value="<?= $u['activo'] ? 'FALSE' : 'TRUE' ?>">
                                            <button type="submit" name="cambiar_estado_usuario" class="<?= $u['activo'] ? 'btn-lock' : 'btn-unlock' ?>">
                                                <?= $u['activo'] ? 'Bloquear' : 'Activar' ?>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <small class="self-label">Tú</small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --mint-green: #f0fdf4;
        --emerald: #10b981;
        --forest: #064e3b;
        --soft-border: #d1fae5;
        --text-main: #374151;
    }

    .page { padding: 30px; font-family: 'Inter', 'Segoe UI', sans-serif; background: #f9fafb; color: var(--text-main); }
    
    .header-main { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .title-admin { color: var(--forest); font-weight: 800; font-size: 1.8em; margin: 0; }
    
    .green-soft-grad { 
        background: linear-gradient(135deg, #059669 0%, #10b981 100%); 
        color: white; 
        padding: 15px 35px; 
        border-radius: 15px; 
        box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.2);
    }
    .summary-box h2 { margin: 0; font-size: 2.5em; letter-spacing: -1px; }
    .summary-box small { font-weight: 600; opacity: 0.9; text-transform: uppercase; font-size: 0.75em; }

    .main-grid { display: grid; grid-template-columns: 1.8fr 1.2fr; gap: 25px; }
    .card { background: white; padding: 25px; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 25px; border: 1px solid #f3f4f6; }
    .border-green { border-top: 5px solid var(--emerald); }
    
    .card-title { font-size: 1.1em; color: var(--forest); margin-bottom: 20px; font-weight: 700; border-bottom: 1px solid #f3f4f6; padding-bottom: 10px; }

    /* Barrios */
    .barrio-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 15px; }
    .barrio-stat { background: var(--mint-green); padding: 15px; border-radius: 12px; border: 1px solid var(--soft-border); transition: 0.2s; }
    .barrio-stat:hover { transform: translateY(-3px); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    .barrio-name { color: #065f46; font-size: 0.85em; font-weight: 600; }
    .barrio-count { color: var(--emerald); font-size: 1.4em; }

    /* Tablas */
    .table { width: 100%; border-collapse: collapse; }
    .table th { text-align: left; padding: 12px; color: #6b7280; font-size: 0.8em; text-transform: uppercase; border-bottom: 2px solid #f3f4f6; }
    .table td { padding: 14px 12px; border-bottom: 1px solid #f9fafb; font-size: 0.95em; }
    
    .text-atendido { color: var(--emerald); font-weight: 600; }

    /* Botones */
    .btn-primary-green { 
        width: 100%; padding: 14px; background: var(--emerald); color: white; border: none; 
        border-radius: 10px; cursor: pointer; font-weight: 700; transition: 0.3s;
    }
    .btn-primary-green:hover { background: var(--forest); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }

    .btn-check { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; padding: 6px 12px; border-radius: 8px; cursor: pointer; font-weight: 600; }
    .btn-lock { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; padding: 6px 12px; border-radius: 8px; cursor: pointer; }
    .btn-unlock { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; padding: 6px 12px; border-radius: 8px; cursor: pointer; }

    /* Alertas */
    .alert { padding: 15px; border-radius: 10px; margin-bottom: 25px; font-weight: 600; }
    .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

    /* Control Cuentas */
    .table-scroll { max-height: 550px; overflow-y: auto; }
    .sticky-header th { position: sticky; top: 0; background: white; padding: 10px 0; z-index: 2; }
    .row-user td { padding: 15px 0; }
    .user-name { font-weight: 700; color: var(--text-main); }
    .rol-tag { font-size: 0.65em; padding: 2px 8px; border-radius: 6px; font-weight: 800; }
    .rol-admin { background: #ede9fe; color: #5b21b6; }
    .rol-user { background: #e0f2fe; color: #075985; }
    .self-label { background: #f3f4f6; padding: 4px 10px; border-radius: 6px; color: #9ca3af; }

    /* Inputs */
    .form-green input, .form-green select { 
        width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #e5e7eb; 
        border-radius: 10px; background: #fcfdfd; transition: 0.2s;
    }
    .form-green input:focus { border-color: var(--emerald); outline: none; background: white; }
</style>