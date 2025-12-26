<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Residuos | Comuna 14</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/Gestion_De_Residuos/public/css/styles.css">

    <style>
        /* Estilos para asegurar el cambio visual del header */
        :root {
            --verde-bosque: #064e3b;
            --verde-esmeralda: #10b981;
            --verde-claro: #f0fdf4;
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            background-color: #f9fafb;
        }

        .header {
            background: linear-gradient(135deg, var(--verde-bosque) 0%, #065f46 100%);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            color: white;
        }

        .header h1 {
            font-size: 1.3rem;
            margin: 0;
            font-weight: 700;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header nav {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .header nav a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .header nav a:hover {
            color: var(--verde-esmeralda);
        }

        /* Botón de Salir con estilo amigable */
        .btn-logout-header {
            background: rgba(255, 255, 255, 0.15);
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-size: 0.85rem !important;
        }

        .btn-logout-header:hover {
            background: #ef4444 !important;
            border-color: #ef4444 !important;
            color: white !important;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

<div class="app">

<header class="header">
    <h1>🌿 Gestión de Residuos Comunitarios de la Comuna 14</h1>

    <nav>
        <?php if (isset($_SESSION["user"])): ?>

            <?php if ($_SESSION["user"]["rol"] == 2): ?>
                <a href="/Gestion_De_Residuos/dashboard/admin.php">Panel Control</a>
            <?php endif; ?>

            <?php if ($_SESSION["user"]["rol"] == 1): ?>
                <a href="/Gestion_De_Residuos/dashboard/usuario.php">Mi Inicio</a>
            <?php endif; ?>

            <a href="/Gestion_De_Residuos/auth/logout.php" class="btn-logout-header">Cerrar Sesión</a>

        <?php else: ?>
            <a href="/Gestion_De_Residuos/auth/login.php">Iniciar Sesión</a>
        <?php endif; ?>
    </nav>
</header>

<main class="content">