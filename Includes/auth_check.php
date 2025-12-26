<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: /Gestion_De_Residuos/auth/login.php");
    exit();
}

function verificarRol($rol) {
    if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== $rol) {
        echo "Acceso no autorizado";
        exit();
    }
}
