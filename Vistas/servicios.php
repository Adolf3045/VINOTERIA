<?php
session_start();

// Si NO hay sesión iniciada, mostramos el header público
if (!isset($_SESSION['name'])) {
    include_once(__DIR__ . "/header.php");

// Si es ADMIN, mostramos el header de admin
} elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    include_once(__DIR__ . "/headerAdmin.php");

// Si es USUARIO normal, mostramos el header de usuario
} else {
    include_once(__DIR__ . "/headerUser.php");
}
?>