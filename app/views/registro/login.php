<?php
/*
 * David Céspedes Camacho, Ronald Calderón, Susan Echavarría Céspedes, Sofía Loaiza Cabalceta
 * Ambiente Web Cliente/Servidor · SC-502
 * Universidad Fidélitas · Costa Rica
 *
 * Inicio de sesión (RF-01)
 */

/**
 * Pantalla: Iniciar sesión (Figma: iniciar_sesion · nodo 8:1320)
 * Ruta sugerida: auth/login  (GET muestra el formulario, POST lo procesa)
 *
 * Variables que puede enviar el controlador:
 *   $datos   ['correo' => '...']        para volver a llenar el campo si hubo error
 *   $errores ['correo' => '...', 'contrasena' => '...', 'general' => '...']
 */

$titulo      = 'Iniciar sesión';
$descripcion = 'Ingresá a tu cuenta de Ventica para comprar o gestionar tu vitrina.';
$estilos     = ['registro'];
$scripts     = ['validaciones'];
$navbar      = false;
$footer      = false;
$claseBody   = 'body-acceso';

if (!isset($datos)) {
    $datos = [];
}
if (!isset($errores)) {
    $errores = [];
}

// Cifras reales que envía el controlador (emprendimientos aprobados y provincias)
if (!isset($cifras)) {
    $cifras = ['emprendimientos' => 0, 'provincias' => 0];
}

require __DIR__ . '/../general/header.php';
?>

<main id="contenido" class="acceso">

    <!-- ===== Panel izquierdo: marca ===== -->
    <aside class="acceso__marca">
        <a class="marca-tile" href="<?php echo e(ruta('')); ?>">
            <span class="marca-tile__logo">
                <img src="<?php echo e(recurso('img/logo-mini.png')); ?>" alt="" width="30" height="30">
            </span>
            <span>
                <strong class="marca-tile__nombre">VENTICA</strong>
                <span class="marca-tile__pais">COSTA RICA</span>
            </span>
        </a>

        <div class="acceso__intro">
            <span class="pill"><?php echo icono('tienda'); ?> <?php echo e(t('login.mercado_local_de_costa')); ?> <span class="separador">•</span> <span class="pill__azul"><?php echo e(t('comun.100_pura_vida')); ?></span></span>
            <h1 class="acceso__titulo"><?php echo e(t('login.que_bueno_verte_de')); ?></h1>
            <p class="acceso__texto">
                <?php echo e(t('login.accede_a_tus_compras')); ?>
            </p>
        </div>

        <figure class="sticker">
            <img class="sticker__imagen" src="<?php echo e(recurso('img/colibri.png')); ?>" alt="Sticker de colibrí, símbolo de Ventica" width="360" height="366">

            <div class="flotante flotante--arriba">
                <span class="flotante__icono flotante__icono--azul"><?php echo icono('celular'); ?></span>
                <span><strong><?php echo e(t('comun.sinpe_movil')); ?></strong><small class="verde"><?php echo e(t('login.pago_directo_e_inmediato')); ?></small></span>
            </div>
            <div class="flotante flotante--derecha">
                <span class="flotante__icono flotante__icono--terracota"><?php echo icono('verificado'); ?></span>
                <span><strong><?php echo e(t('login.comercio_100_tico')); ?></strong><small><?php echo e(t('login.talento_y_diseno_local')); ?></small></span>
            </div>
            <div class="flotante flotante--abajo">
                <span class="flotante__icono flotante__icono--verde"><?php echo icono('trato'); ?></span>
                <span><strong><?php echo e(t('comun.trato_directo')); ?></strong><small><?php echo e(t('login.sin_intermediarios_abusivos')); ?></small></span>
            </div>
        </figure>

        <div class="acceso__pie">
            <p><?php echo icono('tienda'); ?> <?php echo (int) $cifras['emprendimientos']; ?> <?php echo e(t('login.marcas_independientes_impulsando_el')); ?></p>
            <span class="en-linea"><span class="punto"></span> <?php echo e(t('login.mercado_activo')); ?></span>
        </div>
    </aside>

    <!-- ===== Panel derecho: formulario ===== -->
    <section class="acceso__panel" aria-labelledby="tituloLogin">
        <p class="acceso__cambio">
            <?php echo e(t('login.aun_no_tenes_cuenta')); ?>
            <a href="<?php echo e(ruta('auth/registro')); ?>"><?php echo e(t('login.crea_tu_cuenta_gratis')); ?> <?php echo icono('flecha'); ?></a>
        </p>

        <div class="acceso__formulario">
            <span class="pill pill--gris"><?php echo icono('candado'); ?> <?php echo e(t('login.acceso_seguro')); ?></span>
            <h2 class="acceso__titulo-form" id="tituloLogin"><?php echo e(t('comun.iniciar_sesion')); ?></h2>
            <p class="texto-guia"><?php echo e(t('login.ingresa_a_tu_vitrina')); ?></p>
            <hr class="divisor">

            <?php if (!empty($errores['general'])): ?>
                <div class="mensaje mensaje--error" role="alert">
                    <?php echo icono('alerta'); ?>
                    <p><?php echo e($errores['general']); ?></p>
                </div>
            <?php endif; ?>

            <form class="formulario" id="formLogin" method="post" action="<?php echo e(ruta('auth/login')); ?>" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo e(valor($_SESSION, 'csrf_token', '')); ?>">

                <div id="campo-correo" class="campo <?php echo claseError($errores, 'correo'); ?>">
                    <label class="campo__etiqueta" for="correo"><?php echo e(t('comun.correo_electronico')); ?></label>
                    <div class="campo__control">
                        <input class="campo__entrada" id="correo" name="correo" type="email"
                               placeholder="mariana@ejemplo.cr" autocomplete="email" required
                               value="<?php echo e(valor($datos, 'correo', '')); ?>" aria-describedby="correoError">
                        <?php echo icono('correo', 'campo__icono'); ?>
                    </div>
                    <p class="campo__error" id="correoError"><?php echo e(valor($errores, 'correo', 'Ingresá un correo válido.')); ?></p>
                </div>

                <div id="campo-contrasena" class="campo <?php echo claseError($errores, 'contrasena'); ?>">
                    <div class="campo__cabecera">
                        <label class="campo__etiqueta" for="contrasena"><?php echo e(t('comun.contrasena')); ?></label>
                        <a class="enlace-sm" href="<?php echo e(ruta('auth/recuperar')); ?>"><?php echo e(t('login.olvidaste_tu_contrasena')); ?></a>
                    </div>
                    <div class="campo__control">
                        <input class="campo__entrada" id="contrasena" name="contrasena" type="password"
                               placeholder="••••••••" autocomplete="current-password" required
                               aria-describedby="contrasenaError">
                        <button class="campo__boton-icono" type="button" id="verContrasena" aria-label="<?php echo e(t('comun.mostrar_contrasena')); ?>">
                            <?php echo icono('ojo', 'icono-ver'); ?>
                            <?php echo icono('ojo-cerrado', 'icono-ocultar'); ?>
                        </button>
                    </div>
                    <p class="campo__error" id="contrasenaError"><?php echo e(valor($errores, 'contrasena', 'Ingresá tu contraseña.')); ?></p>
                </div>

                <label class="casilla">
                    <input type="checkbox" name="recordarme" value="1" <?php echo !empty($datos['recordarme']) ? 'checked' : ''; ?>>
                    <?php echo e(t('login.recordarme_en_este_dispositivo')); ?>
                </label>

                <button class="btn btn--primario btn--lg btn--bloque" type="submit">
                    <?php echo e(t('comun.iniciar_sesion')); ?> <?php echo icono('flecha'); ?>
                </button>
            </form>
        </div>

        <footer class="acceso__confianza">
            <p>
                <span><?php echo icono('escudo'); ?> <?php echo e(t('login.acceso_protegido_ssl')); ?></span>
                <span class="separador">•</span>
                <span><?php echo icono('candado'); ?> <?php echo e(t('login.sinpe_movil_seguro')); ?></span>
            </p>
            <p><?php echo e(t('login.apoyando_el_comercio_local')); ?></p>
        </footer>
    </section>
</main>

<?php require __DIR__ . '/../general/footer.php'; ?>
?>
