<?php
// ── Datos del subtema ──────────────────────────
$subtema_num    = "1.2";
$subtema_nombre = "Representación de Números Reales: Coma Flotante y Error de Redondeo";
$subtema_color  = "#4CAF82";   // verde
$subtema_intro  = "El tema de Representación en Coma Flotante y Error de Redondeo es, básicamente, el estudio de las cicatrices que deja la imposibilidad de representar el infinito en un espacio finito. En el mundo de las matemáticas puras los números son perfectos e infinitos; en la computación, la memoria es finita. Para resolver esto, los ingenieros crearon el estándar IEEE 754.";
$video_id       = "QDclnh7BvpY";

$bloques = [
  [
    "layout"  => "normal",
    "titulo"  => "La Anatomía del Número: Representación en Coma Flotante",
    "texto"   => "Imagina escribir la distancia a una galaxia o el tamaño de un átomo en una etiqueta pequeña: no puedes escribir todos los ceros, así que usas notación científica. La computadora hace lo mismo usando tres componentes clave. El Signo: un bit que determina si el número es positivo o negativo. La Mantisa (o Significado): los dígitos significativos del número. El Exponente: el factor de escala que \"mueve\" la coma decimal —o binaria— hacia la izquierda o la derecha. Juntos, estos tres campos forman el estándar IEEE 754 que usan todos los procesadores modernos.",
    "imagen"  => "../../assets/img/u1/s2/representacion-1.png",
    "alt"     => "Diagrama de los tres componentes de un número en coma flotante: signo, exponente y mantisa",
  ],
  [
    "layout"  => "reverse",
    "titulo"  => "El «Pecado Original»: Errores de Corte y Redondeo",
    "texto"   => "Cuando convertimos un número real a este formato, a veces el número «no cabe». Aquí surgen dos técnicas críticas: Corte (Chopping), que simplemente ignora los dígitos sobrantes —rápido pero menos preciso—, y Redondeo (Rounding), que busca el número representable más cercano, más preciso pero con un pequeño costo de cálculo. Además existe la Precisión de la Máquina o Épsilon (ε): el número más pequeño que, sumado a 1, da un resultado diferente de 1. Por debajo de ese valor la máquina es «ciega» a los cambios; es, esencialmente, la resolución del hardware.",
    "imagen"  => "../../assets/img/u1/s2/representacion-2.png",
    "alt"     => "Comparación entre corte y redondeo en la representación de un número flotante",
  ],
  [
    "layout"  => "normal",
    "titulo"  => "Error Absoluto, Error Relativo y su Impacto en la IA",
    "texto"   => "Para medir qué tan grave es nuestra «mentira» numérica usamos dos reglas: el Error Absoluto (|p − p*|), que es la diferencia directa entre el valor real y la aproximación, y el Error Relativo, que expresa esa diferencia como proporción del valor real. En ingeniería el error relativo es el más importante: fallar un centímetro al medir una mesa es grave, pero fallar un centímetro al medir la distancia a la Luna es insignificante. En la era de la IA estos conceptos son vitales: muchos modelos modernos usan Media Precisión (FP16) en lugar de Precisión Simple (FP32) para procesar billones de datos por segundo, sacrificando un poco de exactitud a cambio de velocidad.",
    "imagen"  => "../../assets/img/u1/s2/representacion-3.png",
    "alt"     => "Comparativa de error absoluto y relativo, y uso de FP16 vs FP32 en modelos de IA",
  ],
];

$docs = [
  [
    "titulo"      => "Representación de Números Reales",
    "descripcion" => "Estándar IEEE 754, coma flotante y análisis de errores de redondeo.",
    "archivo"     => "../../assets/docs/u1/d2/representacion-numeros-reales.pdf",
  ],
  [
    "titulo"      => "Ejercicios 1.2",
    "descripcion" => "Ejercicios prácticos sobre coma flotante, corte y redondeo.",
    "archivo"     => "../../assets/docs/u1/d2/ejercicios1-2.pdf",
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

    <!-- ── Video complementario ── -->
    <section class="subtema-video-section">
      <div class="container">
        <h2 class="section-title">Video explicativo</h2>
        <div class="video-embed">
          <iframe src="https://www.youtube.com/embed/<?= $video_id ?>"
            title="Video Subtema <?= $subtema_num ?>"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen></iframe>
        </div>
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
      <a href="conceptos.php" class="btn-secondary">← 1.1 Conceptos Básicos</a>
      <a href="errores.php" class="btn-secondary">Siguiente subtema →</a>
    </div>

  </main>

  <?php include '../../includes/footer.php'; ?>
  <script src="../../assets/js/main.js"></script>
</body>
</html>
