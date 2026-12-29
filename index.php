<?php 
  // Configuraciones iniciales si las necesitas
  $pagina_actual = 'inicio'; 
  include 'includes/layout/header.php'; 

  $banner = ui_banner();
?>

<?php if ($banner['activo']) { ?>
<section class="hero reveal" aria-labelledby="hero-title">
    <?php if ($banner['imagen'] !== '') { ?>
    <img class="hero-bg" src="<?= ui_e($banner['imagen']) ?>" alt="" loading="eager" decoding="async">
    <?php } ?>
    <div class="hero-overlay" aria-hidden="true"></div>
    <div class="container hero-inner">
        <h1 id="hero-title" class="hero-title"><?= ui_e($banner['titulo']) ?></h1>
        <?php if ($banner['subtitulo'] !== '') { ?>
        <p class="hero-sub"><?= ui_e($banner['subtitulo']) ?></p>
        <?php } ?>
        <a class="btn-brand-light hero-cta" href="<?= ui_e($banner['enlaceBoton']) ?>">
            <?= ui_e($banner['textoBoton']) ?>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"></line><polyline points="19 12 12 19 5 12"></polyline></svg>
        </a>
    </div>
</section>
<?php } else { ?>
<h1 class="sr-only"><?= ui_e(ui_store_name()) ?></h1>
<?php } ?>

<?php if (ui_trust_active()) { ?>
<section class="trust-strip" aria-label="Ventajas de comprar">
    <div class="container">
        <ul class="trust-list">
<?php foreach (ui_trust_items() as $item) { ?>
            <li class="trust-item reveal">
                <span class="trust-icon"><?= ui_icon($item['icono']) ?></span>
                <span class="trust-text"><?= ui_e($item['texto']) ?></span>
            </li>
<?php } ?>
        </ul>
    </div>
</section>
<?php } ?>

<section id="productos" class="products py-5">
    <div class="container">
        <h2 class="section-title">Nuestros productos</h2>
        <div id="cat-chips" class="cat-chips" role="toolbar" aria-label="Categorías" hidden></div>
        <div class="row" id="prods_availables">
            </div>

        <div class="row mt-5">
            <div class="col-md-12">
                <ul class="apple-pagination" id="ul_paginator">
                    </ul>
            </div>
        </div>
    </div>
</section>

<?php 
  include 'includes/layout/whatsapp.php'; 
  include 'includes/layout/footer.php'; 
?>
