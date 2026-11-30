<?php
/*
 * David Céspedes Camacho, Ronald Calderón, Susan Echavarría Céspedes, Sofía Loaiza Cabalceta
 * Ambiente Web Cliente/Servidor · SC-502
 * Universidad Fidélitas · Costa Rica
 */

/**
 * Pie de página común. Cierra el documento que abrió header.php.
 * Usa $footer = false en la vista para ocultarlo (login, registro, paneles).
 */

if (!isset($footer)) {
    $footer = true;
}
if (!isset($scripts)) {
    $scripts = [];
}
?>
<?php if ($footer): ?>
    <footer class="footer">
        <div class="contenedor footer__contenido">
            <div class="footer__marca">
                <a href="<?php echo e(ruta('')); ?>">
                    <img src="<?php echo e(recurso('img/logo-ventica.png')); ?>" alt="Ventica" width="92" height="32">
                </a>
                <p><?php echo e(t('pie.lema')); ?></p>
            </div>

            <nav class="footer__enlaces" aria-label="Enlaces del pie de página">
                <a href="<?php echo e(ruta('catalogo')); ?>"><?php echo e(t('pie.directorio')); ?></a>
                <a href="<?php echo e(ruta('ayuda')); ?>"><?php echo e(t('pie.ayuda')); ?></a>
                <a href="<?php echo e(ruta('terminos')); ?>"><?php echo e(t('pie.terminos')); ?></a>
                <a href="<?php echo e(ruta('contacto')); ?>"><?php echo e(t('pie.contacto')); ?></a>
            </nav>

            <div class="footer__legal">
                <p>&copy; <?php echo date('Y'); ?> Ventica.</p>
                <p><?php echo e(t('pie.orgullo')); ?></p>
            </div>
        </div>
    </footer>
<?php endif; ?>

    <!-- Pantalla de carga: general.js la muestra mientras se abre otra página o se envía un formulario -->
    <div class="carga" id="pantallaCarga" aria-hidden="true">
        <div class="carga__tarjeta" role="status">
            <span class="carga__logo">
                <span class="carga__anillo"></span>
                <img src="<?php echo e(recurso('img/colibri.png')); ?>" alt="" width="64" height="64">
            </span>
            <p class="carga__texto"><?php echo e(t('carga.texto')); ?><span class="carga__puntos"><span>.</span><span>.</span><span>.</span></span></p>
            <p class="carga__nota"><?php echo e(t('carga.nota')); ?></p>
        </div>
    </div>

    <!-- Plantillas que usa general.js: avisos y confirmaciones con el mismo diseño del toast
         (reemplazan alert() y confirm() del navegador) -->
    <template id="plantillaAvisoExito">
        <div class="toast toast--exito" role="status" data-cierre="auto">
            <span class="toast__icono"><?php echo icono('check'); ?></span>
            <div class="toast__cuerpo">
                <p class="toast__titulo"><?php echo e(t('msg.titulo_exito')); ?></p>
                <p class="toast__texto"></p>
            </div>
            <button class="toast__cerrar" type="button" aria-label="<?php echo e(t('msg.cerrar')); ?>"><?php echo icono('cerrar'); ?></button>
            <span class="toast__tiempo" aria-hidden="true"></span>
        </div>
    </template>
    <template id="plantillaAvisoError">
        <div class="toast toast--error" role="alert" data-cierre="manual">
            <span class="toast__icono"><?php echo icono('alerta'); ?></span>
            <div class="toast__cuerpo">
                <p class="toast__titulo"><?php echo e(t('msg.titulo_error')); ?></p>
                <p class="toast__texto"></p>
            </div>
            <button class="toast__cerrar" type="button" aria-label="<?php echo e(t('msg.cerrar')); ?>"><?php echo icono('cerrar'); ?></button>
        </div>
    </template>
    <template id="plantillaConfirmar">
        <div class="toast toast--aviso toast--confirmar" role="alertdialog" data-cierre="manual">
            <span class="toast__icono"><?php echo icono('alerta'); ?></span>
            <div class="toast__cuerpo">
                <p class="toast__titulo"><?php echo e(t('msg.titulo_confirmar')); ?></p>
                <p class="toast__texto"></p>
                <div class="toast__acciones">
                    <button class="btn btn--borde btn--sm toast__cancelar" type="button"><?php echo e(t('msg.cancelar')); ?></button>
                    <button class="btn btn--oscuro btn--sm toast__aceptar" type="button"><?php echo e(t('msg.aceptar')); ?></button>
                </div>
            </div>
        </div>
    </template>

    <!-- Scripts base compartidos (menú móvil, mensajes, mostrar contraseña, pantalla de carga) -->
    <script src="<?php echo e(recurso('js/general.js')); ?>"></script>

    <!-- Scripts propios de cada página -->
    <?php foreach ($scripts as $script): ?>
        <script src="<?php echo e(recurso('js/' . $script . '.js')); ?>"></script>
    <?php endforeach; ?>
</body>
</html>
