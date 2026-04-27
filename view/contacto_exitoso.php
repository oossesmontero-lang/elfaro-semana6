<?php
// Variable esperada: $contacto (objeto Contacto válido)
require 'view/plantilla/header.php';
?>

<section class="section">
    <div class="container">
        <div class="columns is-centered">
            <div class="column is-6-desktop is-8-tablet">

                <div class="box has-text-centered has-background-success-light">
                    <span class="icon is-large has-text-success">
                        <i class="fas fa-check-circle fa-3x"></i>
                    </span>
                    <h2 class="title is-3 has-text-success mt-4">¡Mensaje enviado!</h2>
                    <p class="subtitle is-5">
                        Gracias, <strong><?php echo $contacto->getNombre(); ?></strong>. Tu mensaje ha sido recibido correctamente.
                    </p>

                    <div class="notification is-white has-text-left mt-4">
                        <p><strong>Correo:</strong> <?php echo $contacto->getEmail(); ?></p>
                        <p><strong>Fecha:</strong> <?php echo $contacto->getFecha(); ?></p>
                        <hr>
                        <p><strong>Mensaje:</strong></p>
                        <p><?php echo nl2br($contacto->getMensaje()); ?></p>
                    </div>

                    <div class="buttons is-centered mt-5">
                        <a href="index.php" class="button is-success is-medium">
                            <span class="icon"><i class="fas fa-home"></i></span>
                            <span>Volver al inicio</span>
                        </a>
                        <a href="index.php?action=contacto" class="button is-light is-medium">
                            Enviar otro mensaje
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php require 'view/plantilla/footer.php'; ?>
