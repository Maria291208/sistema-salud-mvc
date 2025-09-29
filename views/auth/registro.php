<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <div class="max-w-md mx-auto mt-16 bg-white p-8 rounded-lg shadow-lg">
    <h1 class="text-2xl font-bold mb-6 text-center text-gray-800">Crear cuenta</h1>

    <?php if(!empty($errores)): ?>
      <?php foreach ($errores as $e): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-3"><?= htmlspecialchars($e, ENT_QUOTES) ?></div>
      <?php endforeach; ?>
    <?php endif; ?>

    <form method="POST" class="space-y-5">
      <div>
        <label class="block text-gray-700 mb-2">Nombre completo</label>
        <input type="text" name="nombre" required class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>
      <div>
        <label class="block text-gray-700 mb-2">Email</label>
        <input type="email" name="email" required class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>
      <div>
        <label class="block text-gray-700 mb-2">Password</label>
        <input type="password" name="password" required class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>
      <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">Registrarme</button>
    </form>

    <p class="text-center mt-4">
      ¿Ya tienes cuenta?
      <a href="<?= BASE ?>/login" class="text-blue-600 hover:underline">Inicia sesión</a>
    </p>
  </div>
</body>
</html>
