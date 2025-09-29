<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>MediClinic</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="icon" type="image/png" href="<?= BASE ?>/img/logo.jpg">
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
<?php
  if (session_status() === PHP_SESSION_NONE) session_start();
  $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
  $isServicios = (strpos($path, '/servicios') === 0);

  // Clases dinámicas del navbar y enlaces
  $navClass  = $isServicios ? 'absolute inset-x-0 top-0 z-50 bg-transparent border-0' : 'bg-white/80 backdrop-blur border-b';
  $linkClass = $isServicios ? 'text-white hover:text-blue-100' : 'text-gray-800 hover:text-blue-700';
?>

  <!-- NAVBAR -->
  <nav class="<?= $navClass ?>">
    <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
      <a href="<?= BASE ?>/inicio" class="flex items-center gap-2">
        <img src="<?= BASE ?>/img/logo.jpg" alt="MediClinic" class="h-20 w-auto object-contain" loading="lazy">
        <span class="sr-only">MediClinic</span>
      </a>

      <div class="flex items-center gap-6">
        <a class="<?= $linkClass ?>" href="<?= BASE ?>/inicio">Inicio</a>
        <a class="<?= $linkClass ?>" href="<?= BASE ?>/nosotros">Nosotros</a>
        <a class="<?= $linkClass ?>" href="<?= BASE ?>/servicios">Servicios</a>
        <a class="<?= $linkClass ?>" href="<?= BASE ?>/contacto">Contacto</a>

        <?php if (!empty($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
          <a class="<?= $linkClass ?> font-semibold" href="<?= BASE ?>/admin/citas">Admin</a>
        <?php endif; ?>

        <a href="<?= BASE ?>/logout"
           class="px-3 py-1.5 rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
          Cerrar Sesión
        </a>
      </div>
    </div>
  </nav>

  <!-- CONTENIDO -->
  <main class="flex-1 max-w-6xl mx-auto w-full px-4 py-8">
    <?php echo $contenido; ?>
  </main>

  <!-- FOOTER -->
  <footer class="bg-gray-900 text-gray-200">
    <div class="max-w-6xl mx-auto px-4 py-10 grid md:grid-cols-2 gap-8">
      <div>
        <h3 class="font-semibold mb-2">MediClinic</h3>
        <p class="text-sm opacity-80">Conectamos pacientes con profesionales de la salud.</p>
      </div>
      <div class="md:text-right">
        <h4 class="font-semibold mb-2">Enlaces Rápidos</h4>
        <div class="space-x-4 text-sm">
          <a href="<?= BASE ?>/inicio" class="hover:underline">Inicio</a>
          <a href="<?= BASE ?>/servicios" class="hover:underline">Servicios</a>
          <a href="<?= BASE ?>/contacto" class="hover:underline">Contacto</a>
        </div>
      </div>
    </div>
    <div class="text-center text-xs py-4 border-t border-white/10">
      &copy; <?= date('Y') ?> MediClinic. Todos los derechos reservados.
    </div>
  </footer>
</body>
</html>
