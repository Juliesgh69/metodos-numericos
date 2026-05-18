<?php
// ── Datos del subtema ──────────────────────────
$subtema_num    = "1.1";
$subtema_nombre = "Conceptos Básicos: Teorema de Taylor y Órdenes de Convergencia";
$subtema_color  = "#F5A623";   // naranja Unidad 1
$subtema_intro  = "Análisis Numérico, la disciplina que permite a las computadoras resolver problemas matemáticos que, en el papel, podrían ser imposibles o infinitamente tardados. Para entender el Teorema de Taylor y la Aritmética de Coma Flotante, primero debemos aceptar una verdad incómoda: las computadoras mienten. No por malicia, sino por limitación física.";

$bloques = [
  [
    "layout"  => "normal",
    "titulo"  => "El Teorema de Taylor: el «Traductor» Universal",
    "texto"   => "Imagina que quieres calcular cos(0.45) o ln(1.45). Tu calculadora no tiene una tabla infinita de valores guardada; lo que hace es usar el Teorema de Taylor. Este teorema es la piedra angular del análisis numérico porque permite convertir funciones complejas —trigonométricas, exponenciales— en polinomios simples: sumas, restas y multiplicaciones. El polinomio de Taylor nos da una aproximación local; entre más términos agreguemos, más se «pega» la curva del polinomio a la función real. El Resto de Lagrange es el término que nos dice exactamente cuánto nos estamos equivocando. En ingeniería, saber cuánto fallas es tan importante como la solución misma.",
    "imagen"  => "../../assets/img/u1/s1/conceptos-1.png",
    "alt"     => "Polinomio de Taylor aproximando una función y su resto de Lagrange",
  ],
  [
    "layout"  => "reverse",
    "titulo"  => "Coma Flotante: ¿por qué 0.1 + 0.2 ≠ 0.3?",
    "texto"   => "La Representación en Coma Flotante es el método que usan los procesadores para guardar números reales en una memoria finita (bits). Nosotros contamos en base 10, pero la computadora lo hace en base 2 (binario). Algunos números que son «limpios» en decimal, como el 0.1, se convierten en fracciones infinitas en binario. Debido a que la memoria no es infinita, la computadora debe cortar o redondear el número. Este pequeño error de redondeo parece insignificante, pero en cálculos repetitivos —como simulaciones de clima o trayectorias espaciales— los errores se acumulan hasta destruir el resultado.",
    "imagen"  => "../../assets/img/u1/s1/conceptos-2.png",
    "alt"     => "Diagrama de representación de un número en coma flotante binaria",
  ],
  [
    "layout"  => "normal",
    "titulo"  => "Órdenes de Convergencia: ¿qué tan rápido llegamos?",
    "texto"   => "Con la Notación O-grande O(hⁿ), en métodos numéricos no solo queremos llegar a la respuesta, queremos llegar rápido. Si un método tiene un orden de convergencia cuadrático, significa que cada vez que das un paso extra, ¡la precisión se duplica! Es la diferencia entre una computadora que tarda 1 segundo en darte un resultado y una que tarda 3 días. Comprender el orden de convergencia de un algoritmo es clave para elegir el método correcto según las restricciones de tiempo y recursos de cada problema.",
    "imagen"  => "../../assets/img/u1/s1/conceptos-3.png",
    "alt"     => "Comparativa de velocidades de convergencia: lineal, cuadrática y cúbica",
  ],
];

$docs = [
  [
    "titulo"      => "Conceptos Básicos",
    "descripcion" => "Introducción general a los fundamentos de los métodos numéricos.",
    "archivo"     => "../../assets/docs/u1/d1/conceptos-basicos.pdf",
  ],
  [
    "titulo"      => "Teorema de Taylor",
    "descripcion" => "Desarrollo formal del teorema, demostraciones y ejemplos resueltos.",
    "archivo"     => "../../assets/docs/u1/d1/teorema-taylor.pdf",
  ],
  [
    "titulo"      => "Ejercicios 1.1",
    "descripcion" => "Colección de ejercicios prácticos sobre Taylor y convergencia.",
    "archivo"     => "../../assets/docs/u1/d1/ejercicios-1-1.pdf",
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
          <div class="content-block <?= $bloque['layout'] === 'reverse' ? 'reverse' : '' ?>">
            <div class="block-text">
              <h3><?= $bloque['titulo'] ?></h3>
              <p><?= $bloque['texto'] ?></p>
            </div>
            <div class="block-image">
              <img src="<?= $bloque['imagen'] ?>" alt="<?= $bloque['alt'] ?>"/>
            </div>
          </div>
        <?php endforeach; ?>

      </div>
    </section>

    <!-- ── Material complementario ── -->
    <section class="docs-section">
      <div class="container">
        <h2 class="section-title">Material complementario</h2>
        <div class="docs-grid">
          <?php foreach ($docs as $doc): ?>
            <div class="doc-card">
              <div class="doc-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                  <polyline points="14 2 14 8 20 8"/>
                  <line x1="9" y1="13" x2="15" y2="13"/>
                  <line x1="9" y1="17" x2="13" y2="17"/>
                </svg>
              </div>
              <div class="doc-info">
                <span class="doc-title"><?= $doc['titulo'] ?></span>
                <span class="doc-desc"><?= $doc['descripcion'] ?></span>
              </div>
              <a href="<?= $doc['archivo'] ?>" download class="btn-download" style="--dl-color:<?= $subtema_color ?>">
                Descargar PDF
              </a>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ── Navegación entre subtemas ── -->
    <div class="container subtema-nav-bar">
      <a href="../../unidades/unidad1.php" class="btn-secondary">← Volver a Unidad 1</a>
      <a href="representacion.php" class="btn-secondary">Siguiente subtema →</a>
    </div>

  </main>

  <?php include '../../includes/footer.php'; ?>
  <script src="../../assets/js/main.js"></script>
</body>
</html>
