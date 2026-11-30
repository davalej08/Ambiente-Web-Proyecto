<?php
/*
 * David Céspedes Camacho, Ronald Calderón, Susan Echavarría Céspedes, Sofía Loaiza Cabalceta
 * Ambiente Web Cliente/Servidor · SC-502
 * Universidad Fidélitas · Costa Rica
 *
 * Registro de cliente (RF-04)
 */

/**
 * Pantalla: Crear cuenta de cliente (Figma: crear_cuenta · nodo 8:1102)
 * Ruta sugerida: auth/registro  (GET muestra el formulario, POST lo procesa)
 *
 * La tarjeta "Emprendedor / Artesano" lleva a registro_vendedor.php (otra persona del grupo).
 *
 * Variables que puede enviar el controlador:
 *   $datos   ['cedula', 'nombre', 'primer_apellido', 'segundo_apellido', 'correo', 'telefono']
 *   $errores los mismos campos + 'contrasena', 'terminos', 'general'
 */

$titulo      = 'Crear cuenta';
$descripcion = 'Creá tu cuenta gratis en Ventica y comprá directo a emprendedores costarricenses.';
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

<main id="contenido" class="acceso acceso--registro">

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
            <span class="pill"><?php echo icono('destellos'); ?> <?php echo e(t('reg.mercado_digital_autoctono')); ?> <span class="separador">•</span> <span class="pill__azul"><?php echo e(t('comun.100_pura_vida')); ?></span></span>
            <h1 class="acceso__titulo acceso__titulo--grande">
                <?php echo e(t('reg.el_mercado_del')); ?> <span class="acento"><?php echo e(t('reg.talento')); ?></span> <?php echo e(t('reg.y_la_creatividad_costarricense')); ?>
            </h1>
            <p class="acceso__texto">
                <?php echo e(t('reg.conectate_con_cientos_de')); ?>
            </p>
        </div>

        <ul class="insignias-giradas" aria-label="<?php echo e(t('reg.beneficios_de_ventica')); ?>">
            <li class="insignia-girada insignia-girada--1">
                <span class="flotante__icono flotante__icono--azul"><?php echo icono('verificado'); ?></span>
                <span><strong><?php echo e(t('reg.100_hecho_en_cr')); ?></strong><small><?php echo e(t('reg.manos_ticas_creadoras')); ?></small></span>
            </li>
            <li class="insignia-girada insignia-girada--2">
                <span class="flotante__icono flotante__icono--verde"><?php echo icono('trato'); ?></span>
                <span><strong><?php echo e(t('comun.trato_directo')); ?></strong><small><?php echo e(t('reg.cero_comisiones_abusivas')); ?></small></span>
            </li>
            <li class="insignia-girada insignia-girada--3">
                <span class="flotante__icono flotante__icono--azul"><?php echo icono('celular'); ?></span>
                <span><strong><?php echo e(t('reg.sinpe_movil_seguro')); ?></strong><small class="verde"><?php echo e(t('reg.pago_directo_al_creador')); ?></small></span>
            </li>
        </ul>

        <div class="acceso__pie">
            <div class="comunidad">
                <div class="avatares" aria-hidden="true">
                    <span>SJ</span><span>AL</span><span>CT</span><span>+4</span>
                </div>
                <p><strong><?php echo (int) $cifras['emprendimientos']; ?> <?php echo e(t('reg.creadores_locales')); ?></strong><br><?php echo e(t('reg.creciendo_juntos_en')); ?> <?php echo (int) $cifras['provincias']; ?> <?php echo $cifras['provincias'] === 1 ? 'provincia' : 'provincias'; ?> <?php echo e(t('reg.de_costa_rica')); ?></p>
            </div>
            <span class="en-linea en-linea--caja"><?php echo icono('check'); ?> <?php echo e(t('reg.comunidad_verificada')); ?></span>
        </div>
    </aside>

    <!-- ===== Panel derecho: formulario ===== -->
    <section class="acceso__panel" aria-labelledby="tituloRegistro">
        <div class="acceso__barra">
            <span class="pill"><span class="punto"></span> <?php echo e(t('reg.registro_gratuito')); ?></span>
            <p class="acceso__cambio">
                <?php echo e(t('reg.ya_tenes_cuenta')); ?>
                <a href="<?php echo e(ruta('auth/login')); ?>"><?php echo e(t('comun.iniciar_sesion')); ?> <?php echo icono('flecha'); ?></a>
            </p>
        </div>

        <div class="acceso__formulario acceso__formulario--ancho">
            <h2 class="acceso__titulo-form" id="tituloRegistro"><?php echo e(t('reg.crea_tu_cuenta_en')); ?></h2>
            <p class="texto-guia"><?php echo e(t('reg.empeza_a_comprar_directo')); ?></p>

            <?php if (!empty($errores['general'])): ?>
                <div class="mensaje mensaje--error" role="alert">
                    <?php echo icono('alerta'); ?>
                    <p><?php echo e($errores['general']); ?></p>
                </div>
            <?php endif; ?>

            <!-- Elección de rol -->
            <p class="campo__etiqueta rol__titulo" id="tituloRol"><?php echo e(t('reg.elegi_como_queres_participar')); ?></p>
            <div class="roles" role="group" aria-labelledby="tituloRol">
                <div class="rol es-activo" aria-current="true">
                    <span class="rol__icono"><?php echo icono('bolsa'); ?></span>
                    <span class="rol__marca"><?php echo icono('check'); ?></span>
                    <strong><?php echo e(t('reg.comprador_cliente')); ?></strong>
                    <small><?php echo e(t('reg.quiero_descubrir_y_comprar')); ?></small>
                </div>
                <a class="rol" href="<?php echo e(ruta('auth/registro-vendedor')); ?>">
                    <span class="rol__icono"><?php echo icono('tienda'); ?></span>
                    <span class="rol__marca"></span>
                    <strong><?php echo e(t('reg.emprendedor_artesano')); ?></strong>
                    <small><?php echo e(t('reg.quiero_vender_mis_creaciones')); ?></small>
                </a>
            </div>

            <form class="formulario" id="formRegistro" method="post" action="<?php echo e(ruta('auth/registro')); ?>" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo e(valor($_SESSION, 'csrf_token', '')); ?>">
                <input type="hidden" name="rol" value="cliente">

                <?php require __DIR__ . '/datos_persona.php'; ?>

                <div class="rejilla-2">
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

                    <div id="campo-telefono" class="campo <?php echo claseError($errores, 'telefono'); ?>">
                        <label class="campo__etiqueta" for="telefono"><?php echo e(t('reg.telefono_whatsapp_sinpe')); ?></label>
                        <div class="campo__grupo">
                            <span class="campo__prefijo">+506</span>
                            <input class="campo__entrada" id="telefono" name="telefono" type="tel"
                                   placeholder="8888-0000" autocomplete="tel-national" required
                                   inputmode="numeric" maxlength="9"
                                   value="<?php echo e(valor($datos, 'telefono', '')); ?>" aria-describedby="telefonoError">
                        </div>
                        <p class="campo__error" id="telefonoError"><?php echo e(valor($errores, 'telefono', 'Usá 8 dígitos, ej. 8888-0000.')); ?></p>
                    </div>

                    <div id="campo-contrasena" class="campo <?php echo claseError($errores, 'contrasena'); ?>">
                        <div class="campo__cabecera">
                            <label class="campo__etiqueta" for="contrasena"><?php echo e(t('comun.contrasena')); ?></label>
                            <span class="campo__nota"><?php echo e(t('reg.minimo_8_caracteres')); ?></span>
                        </div>
                        <div class="campo__control">
                            <input class="campo__entrada" id="contrasena" name="contrasena" type="password"
                                   placeholder="••••••••" autocomplete="new-password" required minlength="8"
                                   aria-describedby="contrasenaError">
                            <button class="campo__boton-icono" type="button" id="verContrasena" aria-label="<?php echo e(t('comun.mostrar_contrasena')); ?>">
                                <?php echo icono('ojo', 'icono-ver'); ?>
                                <?php echo icono('ojo-cerrado', 'icono-ocultar'); ?>
                            </button>
                        </div>
                        <p class="campo__error" id="contrasenaError"><?php echo e(valor($errores, 'contrasena', 'La contraseña debe tener al menos 8 caracteres.')); ?></p>
                    </div>
                </div>

                <div id="campo-terminos" class="campo <?php echo claseError($errores, 'terminos'); ?>">
                    <label class="casilla">
                        <input type="checkbox" id="terminos" name="terminos" value="1" required <?php echo !empty($datos['terminos']) ? 'checked' : ''; ?> aria-describedby="terminosError">
                        <span>
                            <?php echo e(t('reg.acepto_los')); ?> <a href="<?php echo e(ruta('terminos')); ?>"><?php echo e(t('reg.terminos_de_uso')); ?></a><?php echo e(t('reg.la_politica_de_privacidad')); ?> <strong><?php echo e(t('reg.comercio_justo_local')); ?></strong> <?php echo e(t('reg.de_costa_rica_2')); ?>
                        </span>
                    </label>
                    <p class="campo__error" id="terminosError"><?php echo e(valor($errores, 'terminos', 'Tenés que aceptar los términos para continuar.')); ?></p>
                </div>

                <button class="btn btn--primario btn--lg btn--bloque" type="submit">
                    <?php echo e(t('reg.crear_mi_cuenta_gratis')); ?> <?php echo icono('flecha'); ?>
                </button>
            </form>
        </div>

        <footer class="acceso__confianza">
            <p>
                <span><?php echo icono('candado'); ?> <?php echo e(t('reg.tus_datos_estan_protegidos')); ?></span>
                <span><?php echo icono('trato'); ?> <?php echo e(t('reg.apoyo_directo_sin_intermediarios')); ?></span>
            </p>
            <p class="azul"><?php echo e(t('reg.hecho_con_orgullo_en')); ?></p>
        </footer>
    </section>
</main>

<?php require __DIR__ . '/../general/footer.php'; ?>
?>
