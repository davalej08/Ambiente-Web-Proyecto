<?php
/**
 * David Céspedes Camacho, Ronald Calderón, Susan Echavarría Céspedes, Sofía Loaiza Cabalceta
 * Ambiente Web Cliente/Servidor · SC-502
 * Universidad Fidélitas · Costa Rica
 *
 * Selector de idioma ES | EN (HU-08).
 * Se usa en la barra pública (navbar.php) y en las barras de los portales
 * del emprendedor y del administrador (defecto D-05 del QA).
 */

$idiomas = ['es' => 'ES', 'en' => 'EN'];
?>
<div class="navbar__idioma" role="group" aria-label="<?php echo e(t('nav.idioma')); ?>">
    <?php foreach ($idiomas as $codigoIdioma => $etiqueta): ?>
        <a class="<?php echo idioma() === $codigoIdioma ? 'es-activo' : ''; ?>" href="<?php echo e(ruta('idioma?l=' . $codigoIdioma)); ?>"
           lang="<?php echo $codigoIdioma; ?>" <?php echo idioma() === $codigoIdioma ? 'aria-current="true"' : ''; ?>><?php echo $etiqueta; ?></a>
    <?php endforeach; ?>
</div>
