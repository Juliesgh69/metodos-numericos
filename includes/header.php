<?php
// includes/header.php
// Detecta la profundidad del archivo para armar rutas relativas correctas
$depth = substr_count($_SERVER['PHP_SELF'], '/') - 1;
$base  = str_repeat('../', max(0, $depth - 1));

$unidades_nav = [
  1 => ["nombre" => "Unidad 1", "color" => "#F5A623"],
  2 => ["nombre" => "Unidad 2", "color" => "#4CAF82"],
  3 => ["nombre" => "Unidad 3", "color" => "#E05C8A"],
  4 => ["nombre" => "Unidad 4", "color" => "#4AABDB"],
  5 => ["nombre" => "Unidad 5", "color" => "#7C5CBF"],
];
?>
<header class="site-header">
  <div class="header-inner">
    <a href="<?= $base ?>index.php" class="logo">
      <span class="logo-icon">∑</span>
      <div class="logo-text">
        <strong>Métodos Numéricos</strong>
        <small>Repositorio de la materia</small>
      </div>
    </a>

    <nav class="main-nav">
      <?php foreach ($unidades_nav as $num => $u): ?>
        <a href="<?= $base ?>unidades/unidad<?= $num ?>.php"
           class="nav-link"
           style="--accent: <?= $u['color'] ?>">
          Unidad <?= $num ?>
        </a>
      <?php endforeach; ?>
    </nav>

    <button class="hamburger" id="hamburger" aria-label="Menú" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
  </div>

  <div class="mobile-nav" id="mobileNav">
    <?php foreach ($unidades_nav as $num => $u): ?>
      <a href="<?= $base ?>unidades/unidad<?= $num ?>.php"
         style="--accent: <?= $u['color'] ?>">
        <span class="unit-dot" style="background:<?= $u['color'] ?>"></span>
        <?= $u['nombre'] ?>
      </a>
    <?php endforeach; ?>
  </div>
</header>
