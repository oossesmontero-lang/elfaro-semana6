<?php
// Variables esperadas: $errores (array), $usuario (objeto o null)
require 'view/plantilla/header.php';
?>

<section class="section">
    <div class="container">
        <div class="columns is-centered">
            <div class="column is-8-desktop is-10-tablet">

                <div class="box has-background-light">
                    <h3 class="title is-3 has-text-centered has-text-warning">
                        <span class="icon"><i class="fas fa-user-plus"></i></span>
                        Suscríbete a El Faro
                    </h3>
                    <p class="subtitle is-6 has-text-centered has-text-grey mb-5">
                        Regístrate como lector y recibe las noticias más importantes directamente en tu correo.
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

                    <form method="POST" action="index.php?action=registro">
                        <div class="columns">
                            <div class="column is-6">
                                <div class="field">
                                    <label class="label">Nombre</label>
                                    <div class="control has-icons-left">
                                        <input class="input" type="text" name="nombre"
                                            value="<?php echo isset($usuario) ? $usuario->getNombre() : ''; ?>"
                                            placeholder="Tu nombre" required minlength="2">
                                        <span class="icon is-small is-left"><i class="fas fa-user"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="column is-6">
                                <div class="field">
                                    <label class="label">Apellido</label>
                                    <div class="control has-icons-left">
                                        <input class="input" type="text" name="apellido"
                                            value="<?php echo isset($usuario) ? $usuario->getApellido() : ''; ?>"
                                            placeholder="Tu apellido" required minlength="2">
                                        <span class="icon is-small is-left"><i class="fas fa-user-tag"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Correo electrónico</label>
                            <div class="control has-icons-left">
                                <input class="input" type="email" name="email"
                                    value="<?php echo isset($usuario) ? $usuario->getEmail() : ''; ?>"
                                    placeholder="tu@email.com" required>
                                <span class="icon is-small is-left"><i class="fas fa-envelope"></i></span>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Contraseña</label>
                            <div class="control has-icons-left">
                                <input class="input" type="password" name="password" 
                                    placeholder="Mínimo 6 caracteres" required minlength="6">
                                <span class="icon is-small is-left"><i class="fas fa-lock"></i></span>
                            </div>
                            <p class="help">Debe contener al menos 6 caracteres</p>
                        </div>

                        <div class="field">
                            <label class="label">Localidad (opcional)</label>
                            <div class="control has-icons-left">
                                <input class="input" type="text" name="localidad"
                                    value="<?php echo isset($usuario) ? $usuario->getLocalidad() : ''; ?>"
                                    placeholder="Ej: Talcahuano, Chile">
                                <span class="icon is-small is-left"><i class="fas fa-map-marker-alt"></i></span>
                            </div>
                        </div>

                        <div class="field is-grouped is-grouped-centered mt-5">
                            <div class="control">
                                <button type="submit" class="button is-warning is-medium has-text-weight-bold">
                                    <span class="icon"><i class="fas fa-user-check"></i></span>
                                    <span>Crear cuenta</span>
                                </button>
                            </div>
                            <div class="control">
                                <a href="index.php" class="button is-light is-medium">
                                    Cancelar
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
