<?php
/*
 * David Céspedes Camacho, Ronald Calderón, Susan Echavarría Céspedes, Sofía Loaiza Cabalceta
 * Ambiente Web Cliente/Servidor · SC-502
 * Universidad Fidélitas · Costa Rica
 */

/**
 * Barra superior del panel de administración
 */

if (!isset($hayNotificaciones)) {
    $hayNotificaciones = true;
}
if (!isset($perfilAdmin)) {
    $perfilAdmin = ['rol' => 'Superadmin', 'ubicacion' => 'San José, CR'];
}
?>
<header class="panel__barra">
    <p class="panel__consola"><?php echo icono('verificado'); ?> <?php echo e(t('portal.consola_admin')); ?></p>

    <form class="panel__buscador" role="search" method="get" action="<?php echo e(ruta('admin/buscar')); ?>">
        <label class="oculto-visual" for="busquedaGeneral"><?php echo e(t('portal.buscar_plataforma')); ?></label>
        <?php echo icono('buscar'); ?>
        <input id="busquedaGeneral" name="q" type="search" placeholder="<?php echo e(t('portal.buscar_placeholder')); ?>">
    </form>

    <div class="panel__barra-acciones">
        <?php require __DIR__ . '/selector_idioma.php'; ?>
        <a class="panel__boton-icono" href="<?php echo e(ruta('admin/solicitudes')); ?>" aria-label="<?php echo e(t('portal.notificaciones')); ?>">
            <?php echo icono('campana'); ?>
            <?php if ($hayNotificaciones): ?>
                <span class="panel__aviso" aria-hidden="true"></span>
            <?php endif; ?>
        </a>
        <div class="panel__perfil">
            <img src="<?php echo e(recurso('img/logo-mini.png')); ?>" alt="" width="34" height="34">
            <span>
                <strong><?php echo e($perfilAdmin['rol']); ?></strong>
                <small><?php echo e($perfilAdmin['ubicacion']); ?></small>
            </span>
        </div>
    </div>
</header>
