<?php
// Variables esperadas: $errores (array), $contacto (objeto o null)
require 'view/plantilla/header.php';
?>

<section class="section">
    <div class="container">
        <div class="columns is-centered">
            <div class="column is-8-desktop is-10-tablet">

                <div class="box has-background-light">
                    <h3 class="title is-3 has-text-centered has-text-info">
                        <span class="icon"><i class="fas fa-envelope"></i></span>
                        Contacto
                    </h3>
                    <p class="subtitle is-6 has-text-centered has-text-grey mb-5">
                        ¿Tienes una noticia, sugerencia o comentario? Escríbenos.
                    </p>

                    <?php if (!empty($errores)): ?>
                    <div class="notification is-danger is-light">
                        <button class="delete" onclick="this.parentElement.remove()"></button>
                        <strong>Por favor corrige los siguientes errores:</strong>
                        <ul class="mt-2">
                            <?php foreach ($errores as $error): ?>
                            <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="index.php?action=contacto">
                        <div class="field">
                            <label class="label">Nombre completo</label>
                            <div class="control has-icons-left">
                                <input class="input is-medium" type="text" name="nombre" 
                                    value="<?php echo isset($contacto) ? $contacto->getNombre() : ''; ?>"
                                    placeholder="Tu nombre" required minlength="3">
                                <span class="icon is-small is-left"><i class="fas fa-user"></i></span>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Correo electrónico</label>
                            <div class="control has-icons-left">
                                <input class="input is-medium" type="email" name="email"
                                    value="<?php echo isset($contacto) ? $contacto->getEmail() : ''; ?>"
                                    placeholder="tu@email.com" required>
                                <span class="icon is-small is-left"><i class="fas fa-envelope"></i></span>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Mensaje</label>
                            <div class="control">
                                <textarea class="textarea" name="mensaje" rows="5" 
                                    placeholder="Escribe tu mensaje aquí..." required minlength="10"><?php echo isset($contacto) ? $contacto->getMensaje() : ''; ?></textarea>
                            </div>
                            <p class="help">Mínimo 10 caracteres</p>
                        </div>

                        <div class="field is-grouped is-grouped-centered mt-5">
                            <div class="control">
                                <button type="submit" class="button is-info is-medium">
                                    <span class="icon"><i class="fas fa-paper-plane"></i></span>
                                    <span>Enviar Mensaje</span>
                                </button>
                            </div>
                            <div class="control">
                                <a href="index.php" class="button is-light is-medium">
                                    Volver al inicio
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

<?php require 'view/plantilla/footer.php'; ?>
