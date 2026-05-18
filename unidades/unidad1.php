<?php
$unidad_num    = 1;
$unidad_color  = "#F5A623";
$unidad_nombre = "Introducción a los Métodos Numéricos";
$unidad_desc   = "Los métodos numéricos son un conjunto de técnicas matemáticas diseñadas para obtener soluciones aproximadas a problemas que no pueden resolverse de manera exacta o cuya solución analítica resulta demasiado compleja.";
$video_id      = "7BeVJBjo5OY";

$subtemas = [
  ["num" => "1.1", "nombre" => "Conceptos Básicos: Teorema de Taylor y Órdenes de Convergencia",              "color" => "#F5A623", "archivo" => "../subtemas/u1/conceptos.php"],
  ["num" => "1.2", "nombre" => "Representación de Números Reales: Coma Flotante y Error de Redondeo",         "color" => "#4CAF82", "archivo" => "../subtemas/u1/representacion.php"],
  ["num" => "1.3", "nombre" => "Errores Absolutos y Relativos",                                               "color" => "#E05C8A", "archivo" => "../subtemas/u1/errores.php"],
  ["num" => "1.4", "nombre" => "Estabilidad: Cálculos Estables e Inestables, Condicionamiento",              "color" => "#4AABDB", "archivo" => "../subtemas/u1/estabilidad.php"],
  ["num" => "1.5", "nombre" => "Kahoot Unidad 1",                                                             "color" => "#7C5CBF", "archivo" => "../subtemas/u1/kahoot.php"],
];

$bloques = [
  [
    "layout" => "normal",
    "titulo" => "¿Qué son los métodos numéricos?",
    "p1" => "Los métodos numéricos son un conjunto de técnicas matemáticas diseñadas para obtener soluciones aproximadas a problemas que no pueden resolverse de manera exacta o cuya solución analítica resulta demasiado compleja. Se basan en el uso de procedimientos sistemáticos y algoritmos que permiten acercarse progresivamente al resultado deseado.",
    "p2" => "En muchos problemas científicos y de ingeniería surgen ecuaciones no lineales, sistemas de ecuaciones, integrales complicadas o modelos matemáticos que no admiten una solución cerrada. En estos casos, los métodos numéricos ofrecen una alternativa práctica, proporcionando resultados con un nivel de precisión controlado.",
    "imagen" => "../assets/img/u1/intro-conceptos.png",
    "alt"    => "Diagrama: discretización, métodos iterativos, aproximación local y comparación de trayectorias",
  ],
  [
    "layout" => "reverse",
    "titulo" => "Análisis del error, estabilidad y convergencia",
    "p1" => "Un aspecto fundamental dentro de este campo es el análisis del error, ya que toda aproximación implica cierta diferencia respecto al valor real. Por ello, además de obtener resultados, se estudia la estabilidad, convergencia y eficiencia de los algoritmos utilizados.",
    "p2" => "La notación O(h)ⁿ describe cómo disminuye el error al reducir el tamaño del paso h, donde n es el orden de convergencia. Un mayor orden significa que el método es más preciso con menos iteraciones.",
    "imagen" => "../assets/img/u1/intro-error.png",
    "alt"    => "Infografía sobre notación O(h)^n y orden de convergencia",
  ],
  [
    "layout" => "normal",
    "titulo" => "Aplicaciones en ingeniería y ciencia",
    "p1" => "En la actualidad, los métodos numéricos tienen una gran relevancia debido al uso de computadoras, que permiten ejecutar cálculos complejos de manera rápida y precisa. Gracias a ello, es posible resolver problemas reales en áreas como la ingeniería, la física, la economía y la informática, donde el cálculo manual sería insuficiente o demasiado lento.",
    "p2" => "En síntesis, los métodos numéricos constituyen una herramienta esencial para la solución de problemas matemáticos aplicados, combinando fundamentos teóricos con el apoyo de la tecnología.",
    "imagen" => "../assets/img/u1/intro-aplicaciones.png",
    "alt"    => "Aplicaciones: análisis de puentes, paneles solares, elementos finitos y flujo en tuberías",
  ],
];

$temas_lista = [
  "1.1 Conceptos Básicos: Teorema de Taylor y Órdenes de Convergencia",
  "1.2 Representación de Números Reales: Coma Flotante y Error de Redondeo",
  "1.3 Errores Absolutos y Relativos",
  "1.4 Estabilidad: Cálculos Estables e Inestables, Condicionamiento",
  "1.5 Kahoot Unidad 1",
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Unidad <?= $unidad_num ?> — <?= $unidad_nombre ?></title>
  <link rel="stylesheet" href="../assets/css/style.css"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <style>:root { --unit-color: <?= $unidad_color ?>; }</style>
</head>
<body>

  <?php include '../includes/header.php'; ?>

  <main>

    <!-- Hero -->
    <section class="unidad-hero">
      <div class="container">
        <span class="unidad-badge" style="background:<?= $unidad_color ?>">Unidad <?= $unidad_num ?></span>
        <h1 class="unidad-titulo"><?= $unidad_nombre ?></h1>
        <p class="unidad-desc"><?= $unidad_desc ?></p>
        <nav class="subtemas-nav">
          <?php foreach ($subtemas as $s): ?>
            <a href="<?= $s['archivo'] ?>" class="subtema-btn" style="background:<?= $s['color'] ?>">
              <?= $s['num'] ?> <?= $s['nombre'] ?>
            </a>
          <?php endforeach; ?>
        </nav>
      </div>
    </section>

    <!-- Bloques texto + imagen -->
    <section class="subtema-content" style="padding-top:64px;">
      <div class="container">
        <?php foreach ($bloques as $b): ?>
          <div class="content-block <?= $b['layout'] === 'reverse' ? 'reverse' : '' ?>">
            <div class="block-text">
              <h3><?= $b['titulo'] ?></h3>
              <p style="margin-bottom:.85rem;"><?= $b['p1'] ?></p>
              <p><?= $b['p2'] ?></p>
            </div>
            <div class="block-image">
              <img src="<?= $b['imagen'] ?>" alt="<?= $b['alt'] ?>"/>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Temas + video -->
    <section class="unidad-content" style="padding-top:24px;">
      <div class="container">
        <div class="content-layout">
          <div>
            <h2 class="section-title">Temas de la unidad</h2>
            <ul class="temas-lista">
              <?php foreach ($temas_lista as $t): ?><li><?= $t ?></li><?php endforeach; ?>
            </ul>
          </div>
          <div>
            <h2 class="section-title">Video introductorio</h2>
            <div class="video-embed">
              <iframe src="https://www.youtube.com/embed/<?= $video_id ?>"
                title="Video Unidad <?= $unidad_num ?>"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen></iframe>
            </div>
          </div>
        </div>
      </div>
    </section>

  </main>

  <?php include '../includes/footer.php'; ?>
  <script src="../assets/js/main.js"></script>
</body>
</html>
