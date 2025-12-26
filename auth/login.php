<?php
require_once "../config/DB.php";
session_start();

$msg = "";
$msgType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $identificador = trim($_POST["email"] ?? "");
    $pass = $_POST["password"] ?? "";

    if ($identificador === "" || $pass === "") {
        $msg = "⚠️ Todos los campos son obligatorios.";
        $msgType = "error";
    } else {

        try {
            // Buscar usuario por email o cédula
            $sql = 'SELECT numero_identidad, nombre, email, password_hash, rol
                    FROM public.usuario
                    WHERE LOWER(email) = LOWER(:id)
                       OR CAST(numero_identidad AS TEXT) = :id';

            $stmt = $pdo->prepare($sql);
            $stmt->execute([":id" => $identificador]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($pass, $user["password_hash"])) {

                $_SESSION["user"] = [
                    "id"     => $user["numero_identidad"],
                    "nombre" => $user["nombre"],
                    "email"  => $user["email"],
                    "rol"    => (int)$user["rol"]
                ];

                // Redirección según rol
                if ((int)$user["rol"] === 2) {
                    header("Location: /Gestion_De_Residuos/dashboard/admin.php");
                } else {
                    header("Location: ../Dashboard/usuario.php");
                }
                exit;
            }

            $msg = "⚠️ Credenciales incorrectas.";
            $msgType = "error";

        } catch (Exception $e) {
            $msg = "❌ Error en el login: " . $e->getMessage();
            $msgType = "error";
        }
    }
}
?>

<?php include "../includes/header.php"; ?>

<div class="login-container">
    <div class="motivation-banner">
        <h3>🌿 ¡Comuna 14 Unida!</h3>
        <p>Tu reporte transforma nuestro barrio. Identifica los puntos críticos y ayúdanos a recuperar nuestros espacios limpios.</p>
    </div>

    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo">🍃</div>
            <h2 class="auth-title">Bienvenido</h2>
            <p class="auth-subtitle">Gestión de Residuos Comunitarios</p>
        </div>

        <?php if ($msg): ?>
            <div class="auth-message <?= $msgType === 'error' ? 'auth-message-error' : 'auth-message-success' ?>">
                <?= htmlspecialchars($msg) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="login-form">
            <div class="input-group">
                <label>Email o Cédula</label>
                <input type="text" name="email" placeholder="Ingresa tus datos" required>
            </div>

            <div class="input-group">
                <label>Contraseña</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-login">🔓 Iniciar Sesión</button>
        </form>

        <div class="auth-footer">
            <p>¿Eres nuevo en la comunidad? <a href="register.php">Regístrate aquí</a></p>
        </div>
    </div>
</div>

<style>
    /* Contenedor principal centrado */
    .login-container {
        min-height: 85vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #f0f4f1; /* Fondo suave */
        padding: 20px;
    }

    /* Banner Motivador */
    .motivation-banner {
        text-align: center;
        max-width: 450px;
        margin-bottom: 25px;
        background: #ffffff;
        padding: 15px 25px;
        border-radius: 15px;
        border-left: 6px solid #27ae60;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .motivation-banner h3 { color: #1e8449; margin-bottom: 5px; font-size: 1.3em; }
    .motivation-banner p { color: #555; font-size: 0.95em; line-height: 1.4; }

    /* Tarjeta de Login */
    .auth-card {
        background: white;
        width: 100%;
        max-width: 400px;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        position: relative;
        overflow: hidden;
    }

    /* Decoración de degradado superior */
    .auth-card::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 6px;
        background: linear-gradient(90deg, #2ecc71, #27ae60, #1e8449);
    }

    .auth-header { text-align: center; margin-bottom: 30px; }
    .auth-logo { font-size: 40px; margin-bottom: 10px; }
    .auth-title { color: #2d3436; font-size: 1.8em; margin: 0; font-weight: 700; }
    .auth-subtitle { color: #a0a0a0; font-size: 0.9em; margin-top: 5px; }

    /* Estilos de Formulario */
    .input-group { margin-bottom: 20px; text-align: left; }
    .input-group label { display: block; margin-bottom: 8px; color: #444; font-weight: 600; font-size: 0.9em; }
    .input-group input {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e1e8e1;
        border-radius: 10px;
        font-size: 1em;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }
    .input-group input:focus {
        border-color: #27ae60;
        outline: none;
        box-shadow: 0 0 8px rgba(39, 174, 96, 0.1);
    }

    /* Botón con degradado */
    .btn-login {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 1.1em;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
        margin-top: 10px;
    }
    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(39, 174, 96, 0.3);
    }

    /* Mensajes de error/éxito */
    .auth-message {
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 0.9em;
        text-align: center;
    }
    .auth-message-error { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
    .auth-message-success { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }

    .auth-footer { margin-top: 25px; text-align: center; color: #666; font-size: 0.9em; }
    .auth-footer a { color: #27ae60; font-weight: bold; text-decoration: none; }
    .auth-footer a:hover { text-decoration: underline; }
</style>

<?php include "../includes/footer.php"; ?>