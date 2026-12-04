<?php
require __DIR__ . '/includes/app.php';
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $nombre = trim($_POST['nombre'] ?? '');
    $tel = trim($_POST['telefono'] ?? '');
    if ($nombre === '' || $tel === '') {
        flash('Escribe tu nombre y tu teléfono para que podamos contactarte.');
    } else {
        $plan = (int)($_POST['plan_id'] ?? 0) ?: null;
        $pdo->prepare('INSERT INTO prospectos (nombre, telefono, email, plan_id, mensaje, creado) VALUES (?,?,?,?,?,?)')
            ->execute([mb_substr($nombre, 0, 120), mb_substr($tel, 0, 30), mb_substr(trim($_POST['email'] ?? ''), 0, 120),
                       $plan, mb_substr(trim($_POST['mensaje'] ?? ''), 0, 500), date('Y-m-d H:i:s')]);
        flash('Listo, ' . $nombre . '. Te llamamos pronto para confirmar tu inscripción.');
    }
    header('Location: index.php#inscripcion'); exit;
}
$planes = $pdo->query('SELECT * FROM planes ORDER BY duracion_dias')->fetchAll();
$aviso = flash();
?>
<!doctype html>
<html lang="es"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e(cfg('nombre')) ?> · Gimnasio</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700&family=Barlow:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head><body>
<header class="top">
  <a class="brand" href="index.php"><?= e(cfg('nombre')) ?></a>
  <nav><a href="#planes">Planes</a><a href="#incluye">Qué incluye</a><a href="#inscripcion">Inscríbete</a></nav>
</header>

<div class="hero"><div class="wrap">
  <div>
    <h1>Tu primera semana es la más difícil. Te acompañamos.</h1>
    <p>Pesas libres, cardio y clases en grupo. Elige un plan y empieza esta semana.</p>
    <a class="btn" href="#planes">Ver planes</a><a class="btn sec" href="#inscripcion">Quiero inscribirme</a>
  </div>
  <svg viewBox="0 0 300 300" role="img" aria-label="Discos de pesas apilados">
    <circle cx="150" cy="150" r="140" fill="#d7352b"/><circle cx="150" cy="150" r="108" fill="#1f4e9c"/>
    <circle cx="150" cy="150" r="76" fill="#f2c230"/><circle cx="150" cy="150" r="44" fill="#23272e"/>
    <circle cx="150" cy="150" r="14" fill="#f3f5f7"/>
  </svg>
</div></div>

<main class="wrap">
  <?php if ($aviso): ?><p class="aviso" id="aviso"><?= e($aviso) ?></p><?php endif; ?>

  <section class="bloque" id="planes" style="margin-top:0">
    <h2>Planes</h2>
    <div class="planes">
      <?php foreach ($planes as $p): ?>
        <article class="plan">
          <h3><?= e($p['nombre']) ?></h3>
          <div class="precio"><?= dinero($p['precio']) ?></div>
          <small><?= (int)$p['duracion_dias'] ?> días de acceso</small>
          <p><?= e($p['descripcion']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="bloque" id="incluye">
    <h2>Qué incluye tu membresía</h2>
    <ul class="incluye">
      <li>Zona de pesas libres y máquinas</li>
      <li>Área de cardio</li>
      <li>Clases en grupo por la mañana y la tarde</li>
      <li>Vestidores con regaderas y casilleros</li>
      <li>Una rutina inicial armada por un entrenador</li>
      <li>Registro de tus asistencias</li>
    </ul>
  </section>

  <section class="bloque" id="inscripcion">
    <h2>Déjanos tus datos y te llamamos</h2>
    <form class="grid" method="post" action="index.php#inscripcion">
      <?= csrf_campo() ?>
      <label>Nombre completo <input name="nombre" required maxlength="120"></label>
      <label>Teléfono <input name="telefono" type="tel" required maxlength="30"></label>
      <label>Correo (opcional) <input name="email" type="email" maxlength="120"></label>
      <label>Plan que te interesa
        <select name="plan_id"><option value="">Aún no lo sé</option>
          <?php foreach ($planes as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['nombre']) ?> — <?= dinero($p['precio']) ?></option><?php endforeach; ?>
        </select></label>
      <label class="full">Mensaje (opcional) <textarea name="mensaje" rows="3" maxlength="500"></textarea></label>
      <div class="full"><button class="btn" type="submit">Enviar mis datos</button></div>
    </form>
  </section>
</main>

<footer class="pie">
  <?= e(cfg('nombre')) ?> · Lunes a viernes 6:00–22:00 · Sábados 8:00–14:00 ·
  <a href="admin/login.php">Administración</a>
</footer>
</body></html>
