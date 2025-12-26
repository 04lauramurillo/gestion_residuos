<?php
require_once "../config/DB.php";
session_start();

$msg = "";
$msgType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $cedula = trim($_POST["numero_identidad"] ?? "");
    $nombre = trim($_POST["nombre"] ?? "");
    $email  = trim($_POST["email"] ?? "");
    $pass   = $_POST["password"] ?? "";

    if ($cedula === "" || $nombre === "" || $email === "" || $pass === "") {
        $msg = "⚠️ Todos los campos son obligatorios.";
        $msgType = "error";
    } else {

        $hash = password_hash($pass, PASSWORD_BCRYPT);

        try {
            // Verificar si ya existe usuario
            $check = $pdo->prepare(
                'SELECT 1 FROM "public"."usuario"
                 WHERE numero_identidad = :c OR email = :e'
            );
            $check->execute([
                ":c" => $cedula,
                ":e" => $email
            ]);

            if ($check->fetch()) {
                $msg = "⚠️ La cédula o el correo ya están registrados.";
                $msgType = "error";
            } else {

                $sql = 'INSERT INTO "public"."usuario"
                        (numero_identidad, nombre, email, password_hash, rol)
                        VALUES (:c, :n, :e, :p, :r)';

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
    ":c" => $cedula,
    ":n" => $nombre,
    ":e" => $email,
    ":p" => $hash,
    ":r" => 1   // 1 = usuario
]);


                $msg = "✅ Registro exitoso. Ahora puedes iniciar sesión.";
                $msgType = "success";
            }

        } catch (Exception $e) {
            $msg = "❌ Error en el registro: " . $e->getMessage();
            $msgType = "error";
        }
    }
}
?>

<?php include "../includes/header.php"; ?>

<!-- ======================= REGISTRO ======================= -->
<div class="page">
    <div class="card auth-card">

        <div class="auth-header">
            <div class="auth-icon">📝</div>
            <h2 class="auth-title">Crear cuenta</h2>
            <p class="auth-subtitle">
                Regístrate como <strong>usuario</strong> para acceder al sistema.
            </p>
        </div>

        <?php if ($msg): ?>
            <div class="auth-message <?= $msgType ?>">
                <?= htmlspecialchars($msg) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="form">

            <label>Cédula
                <input type="text" name="numero_identidad" required>
            </label>

            <label>Nombre
                <input type="text" name="nombre" required>
            </label>

            <label>Email
                <input type="email" name="email" required>
            </label>

            <label>Contraseña
                <input type="password" name="password" required>
            </label>

            <button type="submit" name="registrar">
                ✅ Registrarme
            </button>
        </form>

        <div class="auth-footer">
            <p>¿Ya tienes cuenta?</p>
            <a href="login.php" class="auth-link">Iniciar sesión</a>
        </div>

    </div>
</div>

<?php include "../includes/footer.php"; ?>
