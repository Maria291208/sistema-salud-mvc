<h2 class="text-2xl font-bold mb-2">Gestión de Médicos</h2>
<?php include __DIR__ . '/_menu.php'; ?>

<?php if(!empty($mensaje)): ?>
  <div class="mb-4 bg-green-50 border border-green-200 text-green-800 rounded p-3"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>
<?php if(!empty($errores)): ?>
  <div class="mb-4 bg-red-50 border border-red-200 text-red-800 rounded p-3">
    <ul class="list-disc ml-6">
      <?php foreach($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="grid md:grid-cols-2 gap-6">
  <div class="bg-white rounded-xl shadow p-6">
    <h3 class="font-semibold mb-3">Registrar Médico</h3>
    <form method="POST" class="space-y-4">
      <div>
        <label class="block text-sm font-medium mb-1">Nombre del Médico</label>
        <input type="text" name="nombre" class="w-full border rounded px-3 py-2" required>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Especialidad</label>
        <select name="especialidad_id" class="w-full border rounded px-3 py-2">
          <option value="">Selecciona</option>
          <?php foreach($especialidades as $e): ?>
            <option value="<?= (int)$e['id'] ?>"><?= htmlspecialchars($e['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
        <p class="text-xs text-gray-500 mt-1">O crea una nueva especialidad:</p>
        <input type="text" name="nueva_especialidad" placeholder="Nueva especialidad (opcional)" class="w-full border rounded px-3 py-2 mt-1">
      </div>
      <button class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">Guardar</button>
    </form>
  </div>

  <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
    <h3 class="font-semibold mb-3">Médicos registrados</h3>
    <table class="min-w-full text-sm">
      <thead class="bg-gray-100">
      <tr><th class="p-2 text-left">#</th><th class="p-2 text-left">Nombre</th><th class="p-2 text-left">Especialidad</th></tr>
      </thead>
      <tbody>
      <?php foreach($medicos as $m): ?>
        <?php
          $esp = array_values(array_filter($especialidades, fn($e)=>$e['id']==$m['especialidad_id']));
          $espNombre = $esp ? $esp[0]['nombre'] : '—';
        ?>
        <tr class="border-t">
          <td class="p-2"><?= (int)$m['id'] ?></td>
          <td class="p-2"><?= htmlspecialchars($m['nombre']) ?></td>
          <td class="p-2"><?= htmlspecialchars($espNombre) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
