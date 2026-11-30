<?php
/**
 * Pantalla: Home / Catálogo (Figma: home · nodo 10:2)
 * Ruta sugerida: catalogo
 * Filtros por GET: ?q=&provincia=&categoria[]=&min=&max=&pago=&entrega[]=&orden=&pagina=
 *
 * Variables que puede enviar CatalogoController:
 *   $productos      arreglo de productos (ver datos de muestra abajo para las llaves)
 *   $totalProductos total de resultados (para "8 de 342 productos")
 *   $paginaActual   número de página
 *   $totalPaginas   cantidad de páginas
 * Si no llegan, se usan datos de muestra para el Avance 2.
 */

$titulo       = 'Explorar Directorio';
$descripcion  = 'Descubrí productos hechos por emprendedores de las 7 provincias de Costa Rica.';
$estilos      = ['producto'];
$scripts      = ['producto'];
$paginaActiva = 'catalogo';

$provincias = ['San José', 'Alajuela', 'Cartago', 'Heredia', 'Guanacaste', 'Puntarenas', 'Limón'];

if (!isset($categoriasFiltro)) {
    $categoriasFiltro = [
        ['id' => 1, 'nombre' => 'Café de Especialidad', 'cantidad' => 128],
        ['id' => 2, 'nombre' => 'Artesanías y Maderas', 'cantidad' => 84],
        ['id' => 3, 'nombre' => 'Gourmet & Mieles',     'cantidad' => 62],
        ['id' => 4, 'nombre' => 'Cosmética & Jabones',  'cantidad' => 49],
        ['id' => 5, 'nombre' => 'Joyería Artesanal',    'cantidad' => 73],
    ];
}

$metodosPago = [
    'sinpe'    => t('cat.pago_sinpe'),
    'tarjeta'  => t('cat.pago_tarjeta'),
    'efectivo' => t('cat.pago_efectivo'),
];

$metodosEntrega = [
    'correos'    => t('cat.entrega_correos'),
    'taller'     => t('cat.entrega_taller'),
    'mensajeria' => t('cat.entrega_mensajeria'),
];

$opcionesOrden = [
    'recomendados' => t('cat.orden_recomendados'),
    'recientes'    => t('cat.orden_recientes'),
    'precio_asc'   => t('cat.orden_precio_asc'),
    'precio_desc'  => t('cat.orden_precio_desc'),
];

// Productos de muestra (las imágenes están en public/static/img/uploads/productos/)
if (!isset($productos)) {
    $productos = [
        ['id' => 1, 'nombre' => 'Café Geisha Reserva Especial',  'emprendimiento' => 'Beneficio La Pastora',        'ubicacion' => 'Dota, San José',       'precio' => 9500,  'etiqueta' => '100% Tico',         'sinpe' => true,  'imagen' => 'productos/cafe-geisha.jpg'],
        ['id' => 2, 'nombre' => 'Miel Cruda de Bosque Tropical', 'emprendimiento' => 'Apiario Montes del Aguacate', 'ubicacion' => 'San Ramón, Alajuela',  'precio' => 5800,  'etiqueta' => 'Cosecha Silvestre', 'sinpe' => false, 'imagen' => 'productos/miel-cruda.jpg'],
        ['id' => 3, 'nombre' => 'Aretes Precolombinos',          'emprendimiento' => 'Orfebrería Chibcha CR',       'ubicacion' => 'Curridabat, San José', 'precio' => 14500, 'etiqueta' => 'Edición Limitada',  'sinpe' => false, 'imagen' => 'productos/aretes-precolombinos.jpg'],
        ['id' => 4, 'nombre' => 'Tabla de Madera Teca Noble',    'emprendimiento' => 'Taller Baula Artesanos',      'ubicacion' => 'Nicoya, Guanacaste',   'precio' => 18500, 'etiqueta' => 'Madera Sostenible', 'sinpe' => false, 'imagen' => 'productos/tabla-teca.jpg'],
        ['id' => 5, 'nombre' => 'Salsa Maracuyá & Habanero',     'emprendimiento' => 'Chileras Don Chepe',          'ubicacion' => 'Atenas, Alajuela',     'precio' => 4200,  'etiqueta' => 'Picante Casero',    'sinpe' => false, 'imagen' => 'productos/salsa-maracuya.jpg'],
        ['id' => 6, 'nombre' => 'Tote Bag de Yute Cafetalero',   'emprendimiento' => 'ReciclaTico Estudio',         'ubicacion' => 'Heredia Centro',       'precio' => 16000, 'etiqueta' => 'Eco-Circular',      'sinpe' => false, 'imagen' => 'productos/tote-yute.jpg'],
        ['id' => 7, 'nombre' => 'Jabón Romero y Cera de Abeja',  'emprendimiento' => 'Botica Botánica del Valle',   'ubicacion' => 'Orosi, Cartago',       'precio' => 6500,  'etiqueta' => '100% Botánico',     'sinpe' => false, 'imagen' => 'productos/jabon-romero.jpg'],
        ['id' => 8, 'nombre' => 'Chocolate Fino 75% Bribri',     'emprendimiento' => 'Cacao Caribeño Ancestral',    'ubicacion' => 'Talamanca, Limón',     'precio' => 3800,  'etiqueta' => 'Cacao Ancestral',   'sinpe' => true,  'imagen' => 'productos/chocolate-bribri.jpg'],
    ];
}

if (!isset($totalProductos)) {
    $totalProductos = 342;
}
if (!isset($paginaActual)) {
    $paginaActual = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
}
if (!isset($totalPaginas)) {
    $totalPaginas = 14;
}

// Lo que la persona escogió en los filtros (para dejarlo marcado)
$busqueda           = isset($_GET['q']) ? $_GET['q'] : '';
$provinciaActual    = isset($_GET['provincia']) ? $_GET['provincia'] : '';
$categoriasMarcadas = isset($_GET['categoria']) ? $_GET['categoria'] : [];
if (!is_array($categoriasMarcadas)) {
    // Desde el inicio llega una sola categoría (?categoria=3)
    $categoriasMarcadas = [$categoriasMarcadas];
}
// Solo números (evita errores si alguien escribe otra cosa en la URL)
$categoriasLimpias = [];
foreach ($categoriasMarcadas as $categoriaMarcada) {
    if (is_string($categoriaMarcada) && ctype_digit($categoriaMarcada)) {
        $categoriasLimpias[] = $categoriaMarcada;
    }
}
$categoriasMarcadas = $categoriasLimpias;
$precioMinimo       = isset($_GET['min']) && is_numeric($_GET['min']) ? $_GET['min'] : '';
$precioMaximo       = isset($_GET['max']) && is_numeric($_GET['max']) ? $_GET['max'] : '';
$pagoActual         = isset($_GET['pago']) ? $_GET['pago'] : '';
// Solo se aceptan los métodos de entrega que existen (correos, taller, mensajeria)
$entregasMarcadas = [];
if (isset($_GET['entrega']) && is_array($_GET['entrega'])) {
    foreach ($_GET['entrega'] as $entrega) {
        if (is_string($entrega) && isset($metodosEntrega[$entrega])) {
            $entregasMarcadas[] = $entrega;
        }
    }
}

// Productos que el cliente tiene en favoritos (corazón lleno)
if (!isset($favoritosIds)) {
    $favoritosIds = [];
}
$ordenActual        = isset($_GET['orden']) ? $_GET['orden'] : 'recomendados';

// Parte de la URL que se repite en la paginación: todos los filtros activos,
// para que al pasar de página no se pierdan (categorías, precio, pago, entrega)
$filtrosUrl = http_build_query([
    'q'         => $busqueda,
    'provincia' => $provinciaActual,
    'categoria' => $categoriasMarcadas,
    'min'       => $precioMinimo,
    'max'       => $precioMaximo,
    'pago'      => $pagoActual,
    'entrega'   => $entregasMarcadas,
    'orden'     => $ordenActual,
]);

// Cifras reales que envía el controlador (emprendimientos aprobados y provincias)
if (!isset($cifras)) {
    $cifras = ['emprendimientos' => 0, 'provincias' => 0];
}

require __DIR__ . '/../general/header.php';
?>

<main id="contenido">

    <!-- ===== Hero con buscador ===== -->
    <section class="catalogo-hero">
        <div class="contenedor catalogo-hero__contenido">
            <span class="pill"><span class="punto"></span> <?php echo e(t('cat.mercado_nacional_autentico')); ?> <span class="separador">•</span> <?php echo (int) $cifras['emprendimientos']; ?> <?php echo e(t('cat.emprendimientos_verificados')); ?></span>
            <h1 class="catalogo-hero__titulo"><?php echo e(t('cat.descubri_lo_mejor_hecho')); ?></h1>
            <p class="texto-guia">
                <?php echo e(t('cat.conecta_directamente_con_artesanos')); ?>
            </p>

            <form class="buscador" method="get" action="<?php echo e(ruta('catalogo')); ?>" role="search">
                <label class="buscador__campo">
                    <span class="oculto-visual"><?php echo e(t('cat.buscar_productos')); ?></span>
                    <?php echo icono('buscar'); ?>
                    <input type="search" name="q" value="<?php echo e($busqueda); ?>" placeholder="<?php echo e(t('cat.busca_por_producto_artesano')); ?>">
                </label>
                <label class="buscador__provincia">
                    <span class="oculto-visual"><?php echo e(t('cat.provincia')); ?></span>
                    <?php echo icono('ubicacion'); ?>
                    <select name="provincia">
                        <option value=""><?php echo e(t('cat.todas_las_provincias')); ?></option>
                        <?php foreach ($provincias as $provincia): ?>
                            <option value="<?php echo e($provincia); ?>" <?php echo $provinciaActual === $provincia ? 'selected' : ''; ?>><?php echo e($provincia); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <button class="btn btn--oscuro" type="submit"><?php echo e(t('cat.explorar')); ?> <?php echo icono('flecha'); ?></button>
            </form>

            <nav class="provincias" aria-label="<?php echo e(t('cat.filtrar_por_provincia')); ?>">
                <span class="provincias__titulo"><?php echo e(t('cat.provincias')); ?></span>
                <a class="chip <?php echo $provinciaActual === '' ? 'es-activo' : ''; ?>" href="<?php echo e(ruta('catalogo')); ?>"><?php echo e(t('cat.todas')); ?></a>
                <?php foreach ($provincias as $provincia): ?>
                    <a class="chip <?php echo $provinciaActual === $provincia ? 'es-activo' : ''; ?>"
                       href="<?php echo e(ruta('catalogo') . '?provincia=' . urlencode($provincia)); ?>"><?php echo e($provincia); ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
    </section>

    <!-- ===== Catálogo ===== -->
    <section class="contenedor catalogo">

        <!-- Filtros -->
        <aside class="catalogo__lateral">
            <button class="btn btn--borde btn--bloque filtros__abrir" type="button" id="abrirFiltros" aria-expanded="false" aria-controls="formFiltros">
                <?php echo icono('filtros'); ?> <span id="textoFiltros"><?php echo e(t('cat.mostrar_filtros')); ?></span>
            </button>

            <form class="filtros tarjeta" id="formFiltros" method="get" action="<?php echo e(ruta('catalogo')); ?>">
                <input type="hidden" name="q" value="<?php echo e($busqueda); ?>">
                <input type="hidden" name="provincia" value="<?php echo e($provinciaActual); ?>">

                <div class="filtros__cabecera">
                    <h2><?php echo icono('filtros'); ?> <?php echo e(t('cat.filtros_ticos')); ?></h2>
                    <a href="<?php echo e(ruta('catalogo')); ?>"><?php echo e(t('cat.limpiar')); ?></a>
                </div>

                <fieldset class="filtros__grupo">
                    <legend><?php echo e(t('cat.categorias_populares')); ?></legend>
                    <?php foreach ($categoriasFiltro as $categoria): ?>
                        <label class="casilla filtros__opcion">
                            <input type="checkbox" name="categoria[]" value="<?php echo (int) $categoria['id']; ?>"
                                <?php echo in_array((string) $categoria['id'], $categoriasMarcadas) ? 'checked' : ''; ?>>
                            <span><?php echo e($categoria['nombre']); ?></span>
                            <small><?php echo (int) $categoria['cantidad']; ?></small>
                        </label>
                    <?php endforeach; ?>
                </fieldset>

                <fieldset class="filtros__grupo">
                    <legend><?php echo e(t('cat.rango_de_precio_colones')); ?></legend>
                    <div class="rango">
                        <label>
                            <span><?php echo e(t('cat.minimo')); ?></span>
                            <input type="number" name="min" min="0" step="500" placeholder="₡2,500" value="<?php echo e($precioMinimo); ?>">
                        </label>
                        <span class="rango__guion" aria-hidden="true">–</span>
                        <label>
                            <span><?php echo e(t('cat.maximo')); ?></span>
                            <input type="number" name="max" min="0" step="500" placeholder="₡25,000" value="<?php echo e($precioMaximo); ?>">
                        </label>
                    </div>
                </fieldset>

                <fieldset class="filtros__grupo">
                    <legend><?php echo e(t('cat.metodo_de_pago_preferido')); ?></legend>
                    <?php foreach ($metodosPago as $clave => $texto): ?>
                        <label class="casilla filtros__opcion <?php echo $pagoActual === $clave ? 'es-marcada' : ''; ?>">
                            <input type="radio" name="pago" value="<?php echo e($clave); ?>" <?php echo $pagoActual === $clave ? 'checked' : ''; ?>>
                            <span>
                                <?php echo e($texto); ?>
                                <?php if ($clave === 'sinpe'): ?>
                                    <small class="filtros__nota"><?php echo e(t('cat.pago_directo_al_artesano')); ?></small>
                                <?php endif; ?>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </fieldset>

                <fieldset class="filtros__grupo">
                    <legend><?php echo e(t('cat.entrega_y_envios')); ?></legend>
                    <?php foreach ($metodosEntrega as $clave => $texto): ?>
                        <label class="casilla filtros__opcion">
                            <input type="checkbox" name="entrega[]" value="<?php echo e($clave); ?>"
                                <?php echo in_array($clave, $entregasMarcadas) ? 'checked' : ''; ?>>
                            <span>
                                <?php echo e($texto); ?>
                                <?php if ($clave === 'mensajeria'): ?>
                                    <small class="filtros__nota"><?php echo e(t('cat.san_jose_alajuela_cartago')); ?></small>
                                <?php endif; ?>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </fieldset>

                <button class="btn btn--oscuro btn--bloque btn--sm" type="submit"><?php echo e(t('cat.aplicar_filtros')); ?></button>
            </form>

            <div class="cta-lateral">
                <?php echo icono('verificado'); ?>
                <h2><?php echo e(t('cat.tenes_un_emprendimiento')); ?></h2>
                <p><?php echo e(t('cat.suma_tu_catalogo_artesanal')); ?></p>
                <a class="btn btn--sm btn--blanco" href="<?php echo e(ruta('auth/registro-vendedor')); ?>"><?php echo e(t('cat.abrir_mi_vitrina')); ?> <?php echo icono('flecha'); ?></a>
            </div>
        </aside>

        <!-- Resultados -->
        <div class="catalogo__resultados">
            <div class="resultados__barra tarjeta">
                <h2>
                    <?php echo e(t('cat.catalogo_destacado')); ?>
                    <span class="insignia"><?php echo count($productos); ?> <?php echo e(t('cat.de')); ?> <?php echo (int) $totalProductos; ?> <?php echo e(t('comun.productos')); ?></span>
                </h2>
                <form class="ordenar" id="formOrden" method="get" action="<?php echo e(ruta('catalogo')); ?>">
                    <input type="hidden" name="q" value="<?php echo e($busqueda); ?>">
                    <input type="hidden" name="provincia" value="<?php echo e($provinciaActual); ?>">
                    <!-- Al cambiar el orden se mantienen los filtros que ya estaban marcados -->
                    <?php foreach ($categoriasMarcadas as $categoriaMarcada): ?>
                        <input type="hidden" name="categoria[]" value="<?php echo e($categoriaMarcada); ?>">
                    <?php endforeach; ?>
                    <input type="hidden" name="min" value="<?php echo e($precioMinimo); ?>">
                    <input type="hidden" name="max" value="<?php echo e($precioMaximo); ?>">
                    <input type="hidden" name="pago" value="<?php echo e($pagoActual); ?>">
                    <?php foreach ($entregasMarcadas as $entregaMarcada): ?>
                        <input type="hidden" name="entrega[]" value="<?php echo e($entregaMarcada); ?>">
                    <?php endforeach; ?>
                    <label for="orden"><?php echo e(t('cat.ordenar_por')); ?></label>
                    <select id="orden" name="orden">
                        <?php foreach ($opcionesOrden as $clave => $texto): ?>
                            <option value="<?php echo e($clave); ?>" <?php echo $ordenActual === $clave ? 'selected' : ''; ?>><?php echo e($texto); ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>

            <?php if (count($productos) === 0): ?>
                <div class="sin-resultados tarjeta">
                    <?php echo icono('buscar'); ?>
                    <h3><?php echo e(t('cat.no_encontramos_productos_con')); ?></h3>
                    <p class="texto-guia"><?php echo e(t('cat.proba_con_otra_provincia')); ?></p>
                    <a class="btn btn--borde" href="<?php echo e(ruta('catalogo')); ?>"><?php echo e(t('cat.ver_todo_el_catalogo')); ?></a>
                </div>
            <?php else: ?>
                <ul class="productos">
                    <?php foreach ($productos as $producto): ?>
                        <?php $urlDetalle = ruta('producto/detalle') . '?id=' . (int) $producto['id']; ?>
                        <li>
                            <article class="producto">
                                <div class="producto__media">
                                    <a href="<?php echo e($urlDetalle); ?>" tabindex="-1" aria-hidden="true">
                                        <img src="<?php echo e(recurso('img/uploads/' . $producto['imagen'])); ?>" alt="" width="206" height="206">
                                    </a>
                                    <div class="producto__etiquetas">
                                        <?php if ($producto['etiqueta'] !== ''): ?>
                                            <span class="producto__etiqueta"><?php echo e($producto['etiqueta']); ?></span>
                                        <?php endif; ?>
                                        <?php if ($producto['sinpe']): ?>
                                            <span class="producto__sinpe"><?php echo icono('check'); ?> SINPE</span>
                                        <?php endif; ?>
                                    </div>
                                    <form class="producto__favorito-form" method="post" action="<?php echo e(ruta('favoritos/alternar')); ?>">
                                    <input type="hidden" name="csrf_token" value="<?php echo e(valor($_SESSION, 'csrf_token', '')); ?>">
                                    <input type="hidden" name="id_producto" value="<?php echo (int) $producto['id']; ?>">
                                    <?php $esFavorito = in_array((int) $producto['id'], $favoritosIds, true); ?>
                                    <button class="producto__favorito <?php echo $esFavorito ? 'es-favorito' : ''; ?>" type="submit" aria-pressed="<?php echo $esFavorito ? 'true' : 'false'; ?>" aria-label="<?php echo $esFavorito ? 'Quitar de favoritos' : 'Agregar a favoritos'; ?>">
                                            <?php echo icono('corazon'); ?>
                                        </button>
                                    </form>
                                </div>

                                <div class="producto__cuerpo">
                                    <p class="producto__ubicacion"><?php echo icono('ubicacion'); ?> <?php echo e($producto['ubicacion']); ?></p>
                                    <h3 class="producto__nombre">
                                        <a href="<?php echo e($urlDetalle); ?>"><?php echo e($producto['nombre']); ?></a>
                                    </h3>
                                    <p class="producto__emprendimiento"><?php echo e($producto['emprendimiento']); ?></p>

                                    <div class="producto__pie">
                                        <p class="producto__precio"><small><?php echo e(t('comun.precio')); ?></small> <?php echo colones($producto['precio']); ?></p>
                                        <form method="post" action="<?php echo e(ruta('carrito/agregar')); ?>">
                                            <input type="hidden" name="csrf_token" value="<?php echo e(valor($_SESSION, 'csrf_token', '')); ?>">
                                            <input type="hidden" name="id_producto" value="<?php echo (int) $producto['id']; ?>">
                                            <input type="hidden" name="cantidad" value="1">
                                            <button class="btn btn--oscuro btn--sm" type="submit" aria-label="Pedir <?php echo e($producto['nombre']); ?>">
                                                <?php echo e(t('comun.pedir')); ?> <?php echo icono('rayo'); ?>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <!-- Paginación: 1 2 3 … 14  (con un for, como en los ejemplos de clase) -->
                <?php if ($totalPaginas > 1): ?>
                    <nav class="paginacion" aria-label="<?php echo e(t('cat.paginacion_del_catalogo')); ?>">
                        <?php if ($paginaActual > 1): ?>
                            <a href="<?php echo e(ruta('catalogo') . '?' . $filtrosUrl . '&pagina=' . ($paginaActual - 1)); ?>" aria-label="<?php echo e(t('cat.pagina_anterior')); ?>"><?php echo icono('izquierda'); ?></a>
                        <?php endif; ?>

                        <?php
                        for ($i = 1; $i <= $totalPaginas; $i++) {
                            // Se muestran las 3 primeras, la actual y la última; el resto se resume con "…"
                            if ($i <= 3 || $i === $paginaActual || $i === $totalPaginas) {
                                $clase = ($i === $paginaActual) ? 'es-activo' : '';
                                $url = ruta('catalogo') . '?' . $filtrosUrl . '&pagina=' . $i;
                                echo '<a class="' . $clase . '" href="' . e($url) . '">' . $i . '</a>';
                            } elseif ($i === 4 || $i === $totalPaginas - 1) {
                                echo '<span class="paginacion__puntos">…</span>';
                            }
                        }
                        ?>

                        <?php if ($paginaActual < $totalPaginas): ?>
                            <a href="<?php echo e(ruta('catalogo') . '?' . $filtrosUrl . '&pagina=' . ($paginaActual + 1)); ?>" aria-label="<?php echo e(t('cat.pagina_siguiente')); ?>"><?php echo icono('derecha'); ?></a>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- ===== CTA comunidad ===== -->
    <section class="contenedor">
        <div class="cta-comunidad">
            <div>
                <p class="sobretitulo sobretitulo--lima"><?php echo e(t('cat.comunidad_artesanal')); ?></p>
                <h2><?php echo e(t('cat.apoyemos_el_talento_de')); ?></h2>
                <p>
                    <?php echo e(t('cat.cada_compra_en_ventica')); ?>
                </p>
            </div>
            <div class="cta-comunidad__acciones">
                <a class="btn btn--lima" href="<?php echo e(ruta('auth/registro-vendedor')); ?>"><?php echo e(t('cat.registrar_mi_taller_gratis')); ?></a>
                <a class="btn btn--transparente" href="<?php echo e(ruta('historias')); ?>"><?php echo e(t('cat.conocer_mas_historias')); ?></a>
            </div>
        </div>
    </section>

</main>

<?php require __DIR__ . '/../general/footer.php'; ?>
