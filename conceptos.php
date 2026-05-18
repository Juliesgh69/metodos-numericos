<?php
// ── Datos del subtema ──────────────────────────
$subtema_num    = "1.2";
$subtema_nombre = "Conceptos Básicos";
$subtema_color  = "#4CAF82";   // verde
$subtema_intro  = "Los conceptos básicos de los métodos numéricos establecen la base teórica para comprender cómo las computadoras representan y manipulan números, y qué limitaciones implica eso en nuestros cálculos.";

// Bloques de contenido: cada bloque tiene título, texto, imagen y orientación
// 'layout' => 'normal' (texto izq | img der) | 'reverse' (img izq | texto der) | 'full' (solo imagen ancha)
$bloques = [
  [
    "layout"  => "normal",
    "titulo"  => "¿Qué son los métodos numéricos?",
    "texto"   => "Los métodos numéricos son técnicas matemáticas que permiten obtener soluciones aproximadas a problemas que no pueden resolverse de forma analítica exacta. Se apoyan en operaciones aritméticas repetitivas que las computadoras pueden ejecutar eficientemente.",
    "imagen"  => "../../assets/img/u1/conceptos-1.png",
    "alt"     => "Diagrama de métodos numéricos",
  ],
  [
    "layout"  => "reverse",
    "titulo"  => "Representación en punto flotante",
    "texto"   => "Las computadoras almacenan números reales en formato de punto flotante (IEEE 754). Esto implica que solo se pueden representar un número finito de valores, lo cual introduce errores de redondeo inherentes a cada operación.",
    "imagen"  => "../../assets/img/u1/conceptos-2.png",
    "alt"     => "Esquema de punto flotante",
  ],
  [
    "layout"  => "normal",
    "titulo"  => "Algoritmos iterativos",
    "texto"   => "La mayoría de métodos numéricos son iterativos: parten de una aproximación inicial y la refinan repetidamente hasta que el error sea menor que una tolerancia predefinida. El criterio de parada y la velocidad de convergencia son factores críticos.",
    "imagen"  => "../../assets/img/u1/conceptos-3.png",
    "alt"     => "Esquema de iteración",
  ],
  [
    "layout"  => "full",
    "titulo"  => "",
    "texto"   => "",
    "imagen"  => "../../assets/img/u1/conceptos-tabla.png",
    "alt"     => "Tabla resumen de conceptos",
  ],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $subtema_num ?> <?= $subtema_nombre ?> — Métodos Numéricos</title>
  <link rel="stylesheet" href="../../assets/css/style.css"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <style>
    :root { --unit-color: <?= $subtema_color ?>; }
  </style>
</head>
<body>

  <?php include '../../includes/header.php'; ?>

  <main>

    <!-- ── Hero del subtema ── -->
    <section class="subtema-hero">
      <div class="container">
        <span class="subtema-title-bar" style="background:<?= $subtema_color ?>">
          <?= $subtema_num ?> — <?= $subtema_nombre ?>
        </span>
        <p class="subtema-intro"><?= $subtema_intro ?></p>
      </div>
    </section>

    <!-- ── Bloques de contenido ── -->
    <section class="subtema-content">
      <div class="container">

        <?php foreach ($bloques as $bloque): ?>

          <?php if ($bloque['layout'] === 'full'): ?>
            <div class="content-block full-width">
              <div class="block-image wide">
                <img src="<?= $bloque['imagen'] ?>" alt="<?= $bloque['alt'] ?>"/>
              </div>
            </div>

          <?php else: ?>
            <div class="content-block <?= $bloque['layout'] === 'reverse' ? 'reverse' : '' ?>">
              <div class="block-text">
                <h3><?= $bloque['titulo'] ?></h3>
                <p><?= $bloque['texto'] ?></p>
              </div>
              <div class="block-image">
                <img src="<?= $bloque['imagen'] ?>" alt="<?= $bloque['alt'] ?>"/>
              </div>
            </div>
          <?php endif; ?>

        <?php endforeach; ?>

      </div>
    </section>

    <!-- ── Navegación entre subtemas ── -->
    <div class="container" style="padding-bottom:3rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
      <a href="introduccion.php" class="btn-secondary">← Subtema anterior</a>
      <a href="representacion.php" class="btn-secondary">Siguiente subtema →</a>
    </div>

  </main>

  <?php include '../../includes/footer.php'; ?>
  <script src="../../assets/js/main.js"></script>
</body>
</html>
