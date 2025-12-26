<?php
session_start();

// 1. Verificación de sesión
if (!isset($_SESSION["user"]) || $_SESSION["user"]["rol"] !== 1) {
    header("Location: ../auth/login.php");
    exit;
}

include "../includes/header.php";

// ------------------------
// Conexión a PostgreSQL
// ------------------------
$host = "localhost";
$port = "5433";
$dbname = "intento_bckup"; 
$user = "postgres";           
$pass = "postgres";           

try {
    $conn = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// ------------------------
// Lógica de Guardado (RETURNING ID)
// ------------------------
$mensaje = "";
if (isset($_POST['crear'])) {
    $ubicacion = $_POST['direccion'] ?? '';
    $nombre_barrio = $_POST['nombre_barr'] ?? ''; 
    $descripcion_extra = $_POST['descripcion_extra'] ?? null;
    $lat = $_POST['latitud'] ?? null;
    $lng = $_POST['longitud'] ?? null;
    $imagen = null;

    if (!empty($_FILES['imagen']['name'])) {
        $targetDir = "../uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        
        $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $nombreArchivo = date("Ymd_His") . "_" . uniqid() . "." . $extension;
        $targetFile = $targetDir . $nombreArchivo;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $targetFile)) {
            $imagen = $targetFile;
        }
    }

    try {
        if (!empty($lat) && !empty($lng)) {
            $sql = "INSERT INTO pto_arrojo_clandestino (ubicacion, nombre_barrio, estado_imagen, estado, activo, descripcion, geometria) 
                    VALUES (:ubi, :barrio, :img, 'Activo', true, :desc, ST_Transform(ST_SetSRID(ST_MakePoint(:lng, :lat), 4326), 9377))
                    RETURNING id_pto_arrojo_clandestino";
        } else {
            $sql = "INSERT INTO pto_arrojo_clandestino (ubicacion, nombre_barrio, estado_imagen, estado, activo, descripcion) 
                    VALUES (:ubi, :barrio, :img, 'Activo', true, :desc)
                    RETURNING id_pto_arrojo_clandestino";
        }

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':ubi', $ubicacion);
        $stmt->bindParam(':barrio', $nombre_barrio);
        $stmt->bindParam(':img', $imagen);
        $stmt->bindParam(':desc', $descripcion_extra);
        
        if (!empty($lat) && !empty($lng)) {
            $stmt->bindParam(':lng', $lng);
            $stmt->bindParam(':lat', $lat);
        }

        $stmt->execute();
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        $_SESSION['ultimo_reporte_id'] = $resultado['id_pto_arrojo_clandestino'];
        $mensaje = "Reporte guardado con éxito.";
    } catch (PDOException $e) {
        $mensaje = "Error al guardar: " . $e->getMessage();
    }
}

$ultimo_reporte = null;
if (isset($_SESSION['ultimo_reporte_id'])) {
    $stmt = $conn->prepare("SELECT * FROM pto_arrojo_clandestino WHERE id_pto_arrojo_clandestino = :id");
    $stmt->execute(['id' => $_SESSION['ultimo_reporte_id']]);
    $ultimo_reporte = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<div class="page">
    <div class="welcome-container">
        <h1>¡Hola, <?= htmlspecialchars($_SESSION["user"]["nombre"]) ?>! 🌿</h1>
        <p class="welcome-text">Tu compromiso es el motor de cambio en la <strong>Comuna 14</strong>. Juntos podemos erradicar los puntos críticos de basura.</p>
    </div>

    <?php if (!empty($mensaje)): ?>
        <p class="exito">✅ <?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>

    <div class="guide-card">
        <div class="guide-info">
            <h3>¿Cómo reportar un punto crítico?</h3>
            <ol>
                <li>Escribe la <strong>dirección exacta</strong> para que el equipo de limpieza pueda llegar.</li>
                <li>Indica el <strong>barrio</strong> y describe brevemente la situación.</li>
                <li>Sube una <strong>foto</strong> (es vital para priorizar la atención).</li>
                <li>Espera a que el GPS se active para una precisión total.</li>
            </ol>
        </div>
        <div class="guide-geovisor">
            <h4>📍 Explora el mapa</h4>
            <p>En nuestro Geovisor puedes visualizar los puntos reportados por otros vecinos y ver el estado de la comuna en tiempo real.</p>
            <a href="../Geovisor/qgis2web_2025_12_25-10_36_43_215563/index.html" class="btn-geovisor">🌐 Abrir Geovisor</a>
        </div>
    </div>

    <div id="reportar" class="seccion">
        <h2 class="form-title">📝 Registrar Nuevo Punto</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="latitud" id="latitud">
            <input type="hidden" name="longitud" id="longitud">
            
            <div class="form-group">
                <label>Dirección / Ubicación:</label>
                <input type="text" name="direccion" required placeholder="Ej: Calle 70 # 2-15">
            </div>

            <div class="form-group">
                <label>Barrio:</label>
                <input type="text" name="nombre_barr" required placeholder="Nombre del barrio">
            </div>

            <div class="form-group">
                <label>Descripción del problema:</label>
                <textarea name="descripcion_extra" rows="3" placeholder="Ej: Escombros en la esquina, mucha basura acumulada..."></textarea>
            </div>

            <div class="form-group">
                <label>Foto de evidencia:</label>
                <input type="file" name="imagen" accept="image/*" class="file-input">
            </div>

            <p id="gps-status" class="gps-waiting">⌛ Esperando señal de GPS...</p>

            <button type="submit" name="crear" class="btn-enviar">🚀 Enviar Reporte Ciudadano</button>
        </form>
    </div>

    <?php if ($ultimo_reporte): ?>
    <div id="verPuntos" class="seccion reporte-exito">
        <h2 class="form-title">Tu Última Contribución</h2>
        <table class="tabla-reporte">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Barrio</th>
                    <th>Ubicación</th>
                    <th>Estado</th>
                    <th>Imagen</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#<?= htmlspecialchars($ultimo_reporte['id_pto_arrojo_clandestino']) ?></td>
                    <td><?= htmlspecialchars($ultimo_reporte['nombre_barrio']) ?></td>
                    <td><?= htmlspecialchars($ultimo_reporte['ubicacion']) ?></td>
                    <td><span class="badge"><?= htmlspecialchars($ultimo_reporte['estado']) ?></span></td>
                    <td>
                        <?php if ($ultimo_reporte['estado_imagen']): ?>
                            <img src="<?= htmlspecialchars($ultimo_reporte['estado_imagen']) ?>" class="img-preview">
                        <?php else: ?>
                            <em>Sin imagen</em>
                        <?php endif; ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<script>
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function(pos) {
        document.getElementById('latitud').value = pos.coords.latitude;
        document.getElementById('longitud').value = pos.coords.longitude;
        const status = document.getElementById('gps-status');
        status.innerText = "✅ Ubicación GPS vinculada correctamente.";
        status.className = "gps-ready";
    }, function(err) {
        document.getElementById('gps-status').innerText = "⚠️ GPS no disponible. El reporte se enviará con la dirección escrita.";
        document.getElementById('gps-status').className = "gps-error";
    });
}
</script>

<style>
    /* Estilos Generales */
    .page { padding: 20px; font-family: 'Segoe UI', Tahoma, sans-serif; max-width: 1000px; margin: auto; background-color: #f9fbf9; }
    
    .welcome-container { margin-bottom: 30px; text-align: center; }
    .welcome-container h1 { color: #1e8449; font-size: 2.2em; }
    .welcome-text { color: #555; font-size: 1.1em; }

    /* Tarjeta de Guía */
    .guide-card {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        background: linear-gradient(135deg, #ffffff 0%, #f0f9f4 100%);
        padding: 25px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        border: 1px solid #d5e8db;
    }
    .guide-info h3, .guide-geovisor h4 { color: #27ae60; margin-top: 0; }
    .guide-info ol { padding-left: 20px; color: #444; font-size: 0.95em; }
    .guide-info li { margin-bottom: 8px; }
    .guide-geovisor { text-align: center; border-left: 1px solid #d5e8db; padding-left: 20px; }

    /* Botones y Secciones */
    .btn-geovisor { 
        padding: 12px 25px; 
        background: linear-gradient(135deg, #27ae60 0%, #1e8449 100%); 
        color: white; 
        text-decoration: none; 
        border-radius: 8px; 
        font-weight: bold; 
        display: inline-block;
        transition: 0.3s;
        box-shadow: 0 4px 10px rgba(39, 174, 96, 0.3);
    }
    .btn-geovisor:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(39, 174, 96, 0.4); }

    .seccion { 
        background: #fff; 
        padding: 30px; 
        border-radius: 15px; 
        box-shadow: 0 8px 25px rgba(0,0,0,0.05); 
        margin-bottom: 30px; 
        border-top: 6px solid #2ecc71; 
    }
    .form-title { color: #2d5a27; margin-bottom: 25px; font-size: 1.5em; text-align: center; }

    .form-group { margin-bottom: 20px; }
    label { display: block; margin-bottom: 8px; font-weight: 600; color: #444; }
    input[type="text"], textarea { 
        width: 100%; padding: 12px; border: 1px solid #dce4dd; border-radius: 8px; 
        box-sizing: border-box; font-size: 1em; background: #fdfdfd;
    }
    input:focus, textarea:focus { border-color: #2ecc71; outline: none; box-shadow: 0 0 8px rgba(46, 204, 113, 0.1); }

    .btn-enviar { 
        width: 100%; padding: 15px; 
        background: #27ae60; color: white; border: none; 
        border-radius: 8px; cursor: pointer; font-size: 1.2em; font-weight: bold;
        transition: background 0.3s;
    }
    .btn-enviar:hover { background: #1e8449; }

    /* GPS Status */
    .gps-waiting { color: #e67e22; font-weight: bold; text-align: center; }
    .gps-ready { color: #27ae60; font-weight: bold; text-align: center; }
    .gps-error { color: #e74c3c; font-weight: bold; text-align: center; }

    /* Tabla y Otros */
    .tabla-reporte { width: 100%; border-collapse: collapse; }
    .tabla-reporte th { background: #f4f9f5; color: #1e8449; padding: 15px; text-align: left; }
    .tabla-reporte td { padding: 15px; border-bottom: 1px solid #eee; }
    .img-preview { width: 100px; height: auto; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    .exito { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; text-align: center; font-weight: bold; }
    .badge { background: #e8f5e9; color: #2e7d32; padding: 5px 12px; border-radius: 20px; font-weight: bold; font-size: 0.85em; }

    @media (max-width: 768px) {
        .guide-card { grid-template-columns: 1fr; }
        .guide-geovisor { border-left: none; border-top: 1px solid #d5e8db; padding-left: 0; padding-top: 20px; }
    }
</style>

<?php include "../includes/footer.php"; ?>