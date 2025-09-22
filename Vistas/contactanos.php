<?php
session_start();

if (!isset($_SESSION['name'])) {
    include_once(__DIR__ . "/header.php");
} elseif ($_SESSION['role'] === 'admin') {
    include_once(__DIR__ . "/headerAdmin.php");
} else {
    include_once(__DIR__ . "/headerUser.php");
}
?>

<link rel="stylesheet" href="/VINOTERIA/Utilidades/CSS/styleLU.css" />

<div class="container mt-5 mb-5">
    <h2 class="text-center contact-title">CONTÁCTANOS</h2>

    <div class="row gy-4">
        <!-- Información de contacto -->
        <div class="col-md-6">
            <div class="contact-card text-center">
                <h4 class="mb-4">Teléfono & Correo</h4>
                <img src="../Utilidades/img/telefono.png" alt="Teléfono" class="img-fluid contact-icon mb-2">
                <p class="mb-3">+52 452 333 3333</p>

                <img src="../Utilidades/img/email.png" alt="Email" class="img-fluid contact-icon mb-2">
                <p>contacto@vinoteria.com</p>
            </div>
        </div>

        <!-- Comentarios -->
        <div class="col-md-6">
            <div class="contact-card">
                <h4 class="mb-4 text-center">Déjanos tu comentario</h4>
                <form method="get" action="/VINOTERIA/index.php">
                    <input type="hidden" name="idc" value="GUARDAR">

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" name="email" id="email" placeholder="tu@email.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="coment" class="form-label">Comentario</label>
                        <textarea class="form-control" name="coment" id="coment" rows="3" placeholder="Escribe tu comentario..." required></textarea>
                    </div>

                    <div class="text-center">
                        <input type="submit" class="btn btn-primary px-4" value="Enviar">
                    </div>
                </form>
            </div>
        </div>

        <!-- Mapa -->
        <div class="col-12">
            <div class="contact-card">
                <h4 class="text-center mb-4">Ubicación</h4>
                <div class="ratio ratio-16x9">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12566.913266278192!2d-102.08017759254668!3d19.48413304784038!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x842e0a75784c0bdb%3A0xb3dfcd4a882739ed!2sTecNM%20campus%20Uruapan!5e1!3m2!1ses-419!2smx!4v1739806786173!5m2!1ses-419!2smx"
                        style="border:0;" allowfullscreen loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</div>
