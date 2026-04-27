<?php
// Variable esperada: $usuario (objeto Usuario válido)
require 'view/plantilla/header.php';
?>

<section class="section">
    <div class="container">
        <div class="columns is-centered">
            <div class="column is-6-desktop is-8-tablet">

                <div class="box has-text-centered has-background-warning-light">
                    <span class="icon is-large has-text-warning">
                        <i class="fas fa-check-circle fa-3x"></i>
                    </span>
                    <h2 class="title is-3 has-text-warning-dark mt-4">¡Bienvenido a El Faro!</h2>
                    <p class="subtitle is-5">
                        Tu registro se completó exitosamente, <strong><?php echo $usuario->getNombreCompleto(); ?></strong>.
                    </p>

                    <div class="notification is-white has-text-left mt-4">
                        <p><strong>Correo registrado:</strong> <?php echo $usuario->getEmail(); ?></p>
                        <p><strong>Fecha de registro:</strong> <?php echo $usuario->getFechaRegistro(); ?></p>
                        <?php if ($usuario->getLocalidad()): ?>
                        <p><strong>Localidad:</strong> <?php echo $usuario->getLocalidad(); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="content has-text-grey">
                        <p>Desde ahora recibirás nuestras alertas de noticias y podrás participar como lector activo de la comunidad.</p>
                    </div>

                    <div class="buttons is-centered mt-5">
                        <a href="index.php" class="button is-warning is-medium has-text-weight-bold">
                            <span class="icon"><i class="fas fa-home"></i></span>
                            <span>Ir al inicio</span>
                        </a>
                        <a href="index.php?action=contacto" class="button is-light is-medium">
                            Contactar a la redacción
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php require 'view/plantilla/footer.php'; ?>
