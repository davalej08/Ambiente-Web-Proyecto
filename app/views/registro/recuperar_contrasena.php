<?php
/*
 * David Céspedes Camacho, Ronald Calderón, Susan Echavarría Céspedes, Sofía Loaiza Cabalceta
 * Ambiente Web Cliente/Servidor · SC-502
 * Universidad Fidélitas · Costa Rica
 *
 * Recuperar contraseña (RF-02)
 */

/**
 * Pantalla: Recuperar contraseña
 * Ruta sugerida: auth/recuperar  (GET muestra el formulario, POST envía el correo)
 *
 * Variables que puede enviar el controlador:
 *   $enviado  true cuando ya se envió el correo con el enlace
 *   $datos    ['correo']
 *   $errores  ['correo', 'general']
 */

$titulo      = 'Recuperar contraseña';
$descripcion = 'Recuperá el acceso a tu cuenta de Ventica.';
$estilos     = ['registro'];
$scripts     = ['validaciones'];
$navbar      = false;
$footer      = false;
$claseBody   = 'body-acceso';

// Modo de prueba (sin servidor de correo): el controlador manda el enlace para mostrarlo aquí
if (!isset($enlaceDemo)) {
    $enlaceDemo = '';
}
if (!isset($enviado)) {
    $enviado = false;
}
if (!isset($datos)) {
    $datos = [];
}
if (!isset($errores)) {
    $errores = [];
}

require __DIR__ . '/../general/header.php';
?>

<main id="contenido" class="acceso-centrado">

    <a class="marca-tile" href="<?php echo e(ruta('')); ?>">
        <span class="marca-tile__logo">
            <img src="<?php echo e(recurso('img/logo-mini.png')); ?>" alt="" width="30" height="30">
        </span>
        <span>
            <strong class="marca-tile__nombre">VENTICA</strong>
            <span class="marca-tile__pais">COSTA RICA</span>
        </span>
    </a>

    <section class="tarjeta acceso-centrado__tarjeta" aria-labelledby="tituloRecuperar">

        <?php if ($enviado): ?>
            <!-- Estado: correo enviado -->
            <span class="acceso-centrado__icono acceso-centrado__icono--exito"><?php echo icono('correo'); ?></span>
            <h1 class="acceso__titulo-form" id="tituloRecuperar"><?php echo e(t('rec.revisa_tu_correo')); ?></h1>
            <p class="texto-guia">
                <?php echo e(t('rec.si')); ?> <strong><?php echo e(valor($datos, 'correo', 'tu correo')); ?></strong> <?php echo e(t('rec.esta_registrado_en_ventica')); ?>
            </p>
            <p class="campo__nota"><?php echo e(t('rec.no_te_llego_revisa')); ?></p>

            <?php if ($enlaceDemo !== ''): ?>
                <!-- Solo en modo de prueba: el correo se guardó en storage/correos/ en vez de enviarse -->
                <div class="mensaje mensaje--info aviso-demo">
                    <?php echo icono('info'); ?>
                    <p><strong><?php echo e(t('rec.modo_de_prueba')); ?></strong> <?php echo e(t('rec.todavia_no_hay_servidor')); ?>
                        <a href="<?php echo e($enlaceDemo); ?>"><?php echo e(t('rec.crear_contrasena_nueva')); ?></a></p>
                </div>
            <?php endif; ?>
            <div class="acceso-centrado__acciones">
                <a class="btn btn--primario btn--bloque" href="<?php echo e(ruta('auth/login')); ?>"><?php echo e(t('rec.volver_a_iniciar_sesion')); ?></a>
                <a class="btn btn--texto" href="<?php echo e(ruta('auth/recuperar')); ?>"><?php echo e(t('rec.usar_otro_correo')); ?></a>
            </div>

        <?php else: ?>
            <!-- Estado: formulario -->
            <span class="acceso-centrado__icono"><?php echo icono('candado'); ?></span>
            <h1 class="acceso__titulo-form" id="tituloRecuperar"><?php echo e(t('rec.olvidaste_tu_contrasena')); ?></h1>
            <p class="texto-guia"><?php echo e(t('rec.escribi_el_correo_de')); ?></p>

            <?php if (!empty($errores['general'])): ?>
                <div class="mensaje mensaje--error" role="alert">
                    <?php echo icono('alerta'); ?>
                    <p><?php echo e($errores['general']); ?></p>
                </div>
            <?php endif; ?>

            <form class="formulario" id="formRecuperar" method="post" action="<?php echo e(ruta('auth/recuperar')); ?>" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo e(valor($_SESSION, 'csrf_token', '')); ?>">

                <div id="campo-correo" class="campo <?php echo claseError($errores, 'correo'); ?>">
                    <label class="campo__etiqueta" for="correo"><?php echo e(t('rec.correo_electronico')); ?></label>
                    <div class="campo__control">
                        <input class="campo__entrada" id="correo" name="correo" type="email"
                               placeholder="<?php echo e(t('rec.mariana_ejemplo_cr')); ?>" autocomplete="email" required
                               value="<?php echo e(valor($datos, 'correo', '')); ?>" aria-describedby="correoError">
                        <?php echo icono('correo', 'campo__icono'); ?>
                    </div>
                    <p class="campo__error" id="correoError"><?php echo e(valor($errores, 'correo', 'Ingresá un correo válido.')); ?></p>
                </div>

                <button class="btn btn--primario btn--lg btn--bloque" type="submit">
                    <?php echo e(t('rec.enviar_enlace')); ?> <?php echo icono('flecha'); ?>
                </button>
            </form>

            <p class="acceso-centrado__volver">
                <a href="<?php echo e(ruta('auth/login')); ?>"><?php echo icono('izquierda'); ?> <?php echo e(t('rec.volver_a_iniciar_sesion')); ?></a>
            </p>
        <?php endif; ?>
    </section>

    <p class="acceso-centrado__pie"><?php echo icono('escudo'); ?> <?php echo e(t('rec.acceso_protegido_ventica_costa')); ?></p>
</main>

<?php require __DIR__ . '/../general/footer.php'; ?>
