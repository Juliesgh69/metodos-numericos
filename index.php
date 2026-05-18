<?php
  $titulo_materia = "Métodos Numéricos";
  $objetivo = "Aplicar los principales métodos numéricos para la resolución de problemas de ingeniería mediante la implementación de algoritmos computacionales, analizando la convergencia, estabilidad y precisión de los resultados obtenidos.";

  $unidades = [
    1 => ["nombre" => "Introducción a los Métodos Numéricos", "color" => "#F5A623"],
    2 => ["nombre" => "Solución de Ecuaciones No Lineales",   "color" => "#4CAF82"],
    3 => ["nombre" => "Sistemas de Ecuaciones Lineales",      "color" => "#E05C8A"],
    4 => ["nombre" => "Interpolación y Ajuste de Curvas",     "color" => "#4AABDB"],
    5 => ["nombre" => "Integración y Diferenciación Numérica","color" => "#7C5CBF"],
  ];

  $info_cards = [
    [
      "icon" => "🎯",
      "titulo" => "Conocimientos y Aptitudes",
      "texto" => "Desarrolla habilidades para modelar, analizar y resolver problemas matemáticos de ingeniería mediante métodos computacionales eficientes."
    ],
    [
      "icon" => "🔗",
      "titulo" => "Vínculo con la carrera",
      "texto" => "Base fundamental para simulación de sistemas, diseño asistido por computadora y análisis de datos en ingeniería."
    ],
    [
      "icon" => "📌",
      "titulo" => "Particulares",
      "texto" => "La materia se imparte en el tercer semestre. Requiere conocimientos previos de Cálculo Diferencial e Integral y Álgebra Lineal."
    ],
    [
      "icon" => "🏛️",
      "titulo" => "Área de Formación",
      "texto" => "Ciencias Básicas de la Ingeniería — Formación Básica Común."
    ],
  ];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $titulo_materia ?> — Repositorio</title>
  <link rel="stylesheet" href="assets/css/style.css"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
</head>
<body>

  <!-- ═══════════════ HEADER / NAV ═══════════════ -->
  <header class="site-header">
    <div class="header-inner">
      <div class="logo">
        <span class="logo-icon">∑</span>
        <div class="logo-text">
          <strong>Métodos Numéricos</strong>
          <small>Repositorio de la materia</small>
        </div>
      </div>
      <nav class="main-nav">
        <?php foreach ($unidades as $num => $u): ?>
          <a href="unidades/unidad<?= $num ?>.php" class="nav-link" style="--accent: <?= $u['color'] ?>">
            Unidad <?= $num ?>
          </a>
        <?php endforeach; ?>
      </nav>
      <button class="hamburger" id="hamburger" aria-label="Menú">
        <span></span><span></span><span></span>
      </button>
    </div>
    <!-- Mobile nav -->
    <div class="mobile-nav" id="mobileNav">
      <?php foreach ($unidades as $num => $u): ?>
        <a href="unidades/unidad<?= $num ?>.php" style="--accent: <?= $u['color'] ?>">
          <span class="unit-dot" style="background:<?= $u['color'] ?>"></span>
          Unidad <?= $num ?> — <?= $u['nombre'] ?>
        </a>
      <?php endforeach; ?>
    </div>
  </header>

  <main>

    <!-- ═══════════════ HERO ═══════════════ -->
    <section class="hero">
      <div class="hero-inner">
        <p class="hero-eyebrow">Repositorio académico</p>
        <h1 class="hero-title"><?= $titulo_materia ?></h1>
        <p class="hero-sub">Recursos, ejemplos y ejercicios organizados por unidad para apoyar tu aprendizaje.</p>
        <a href="#unidades" class="btn-primary">Ver unidades ↓</a>
      </div>
      <div class="hero-deco" aria-hidden="true">
        <div class="deco-circle c1"></div>
        <div class="deco-circle c2"></div>
        <div class="deco-formula">f(x) ≈ Σ aₙxⁿ</div>
      </div>
    </section>

    <!-- ═══════════════ OBJETIVO GENERAL ═══════════════ -->
    <section class="objetivo-section">
      <div class="container">
        <div class="objetivo-box">
          <span class="obj-label">Objetivo General</span>
          <p class="obj-text"><?= $objetivo ?></p>
        </div>
      </div>
    </section>

    <!-- ═══════════════ UNIDADES ═══════════════ -->
    <section class="unidades-section" id="unidades">
      <div class="container">
        <h2 class="section-title">Unidades del curso</h2>
        <div class="unidades-grid">
          <?php foreach ($unidades as $num => $u): ?>
            <a href="unidades/unidad<?= $num ?>.php" class="unidad-card" style="--color: <?= $u['color'] ?>">
              <div class="card-num" style="background:<?= $u['color'] ?>">U<?= $num ?></div>
              <div class="card-body">
                <h3><?= $u['nombre'] ?></h3>
                <span class="card-cta">Ver temas →</span>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ═══════════════ INFO CARDS ═══════════════ -->
    <section class="info-section">
      <div class="container">
        <div class="info-grid">
          <?php foreach ($info_cards as $card): ?>
            <div class="info-card">
              <div class="info-icon"><?= $card['icon'] ?></div>
              <h3><?= $card['titulo'] ?></h3>
              <p><?= $card['texto'] ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

  </main>

  <!-- ═══════════════ FOOTER ═══════════════ -->
  <footer class="site-footer">
    <div class="container">
      <p>Métodos Numéricos — Repositorio académico &nbsp;·&nbsp; <span id="year"></span></p>
    </div>
  </footer>

  <script src="assets/js/main.js"></script>
  <script>document.getElementById('year').textContent = new Date().getFullYear();</script>
</body>
</html>
