<h2 class="text-2xl font-bold mb-2">Historial de Pacientes</h2>
<?php include __DIR__ . '/_menu.php'; ?>

<?php if(!empty($mensaje)): ?>
  <div class="mb-4 bg-green-50 border border-green-200 text-green-800 rounded p-3">
    <?= htmlspecialchars($mensaje) ?>
  </div>
<?php endif; ?>
<?php if(!empty($errores)): ?>
  <div class="mb-4 bg-red-50 border border-red-200 text-red-800 rounded p-3">
    <ul class="list-disc ml-6">
      <?php foreach($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<!-- ====== FORMULARIO PARA AGREGAR HISTORIAL ====== -->
<div class="bg-white rounded-xl shadow p-6 mb-6">
  <h3 class="font-semibold mb-2">Agregar registro al historial</h3>
  <p class="text-sm text-gray-600 mb-4">
    El doctor solo aparecerá si existe una <b>cita confirmada</b> para el paciente en la <b>misma fecha y hora</b>.
    El historial solo puede registrarse <b>después</b> de la hora de la cita.
  </p>

  <form method="POST" action="/admin/historiales" class="grid md:grid-cols-2 gap-4">
    <input type="hidden" name="accion" value="crear">

    <div>
      <label class="block text-sm font-medium mb-1">Paciente</label>
      <select name="paciente_id" class="w-full border rounded px-3 py-2" required>
        <option value="">Selecciona un paciente</option>
        <?php foreach($pacientes as $p): ?>
          <option value="<?= (int)$p['id'] ?>" <?= (!empty($paciente_id) && (int)$paciente_id===(int)$p['id'])?'selected':'' ?>>
            <?= htmlspecialchars($p['nombre']) ?> (<?= htmlspecialchars($p['email']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Doctor</label>
      <select name="doctor_id" class="w-full border rounded px-3 py-2" <?= empty($doctoresElegibles) ? 'disabled' : '' ?> required>
        <?php if (empty($doctoresElegibles)): ?>
          <option value="">— Selecciona paciente, fecha y hora con cita confirmada —</option>
        <?php else: ?>
          <?php foreach($doctoresElegibles as $d): ?>
            <option value="<?= (int)$d['id'] ?>" <?= (!empty($doctor_id) && (int)$doctor_id===(int)$d['id'])?'selected':'' ?>>
              <?= htmlspecialchars($d['nombre']) ?>
            </option>
          <?php endforeach; ?>
        <?php endif; ?>
      </select>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Fecha</label>
      <input type="date" name="fecha" class="w-full border rounded px-3 py-2"
             value="<?= htmlspecialchars($fecha ?? '') ?>" required>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Hora</label>
      <input type="time" name="hora" class="w-full border rounded px-3 py-2"
             value="<?= htmlspecialchars($hora ?? '') ?>" required>
    </div>

    <div class="md:col-span-2">
      <label class="block text-sm font-medium mb-1">Descripción</label>
      <textarea name="descripcion" rows="4" class="w-full border rounded px-3 py-2"
                placeholder="Motivo, diagnóstico, indicaciones..." required><?= htmlspecialchars($descripcion ?? '') ?></textarea>
    </div>

    <div class="md:col-span-2">
      <button class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700"
              <?= empty($doctoresElegibles) ? 'disabled title="No hay cita confirmada para ese momento"' : '' ?>>
        Guardar
      </button>
    </div>
  </form>
</div>

<!-- ====== BUSCADOR POR NOMBRE ====== -->
<form method="GET" action="/admin/historiales" class="mb-4 flex gap-2 items-center">
  <input type="text" name="q" value="<?= htmlspecialchars($q ?? '') ?>"
         placeholder="Buscar por nombre del paciente"
         class="border rounded px-3 py-2 w-80">
  <button class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">Buscar</button>
  <?php if (!empty($q)): ?>
    <a href="/admin/historiales" class="px-3 py-2 text-sm border rounded hover:bg-gray-50">Limpiar</a>
  <?php endif; ?>
</form>

<!-- ====== TABLA DE RESULTADOS ====== -->
<div class="bg-white rounded-xl shadow overflow-x-auto">
  <table class="min-w-full text-sm">
    <thead class="bg-gray-100">
      <tr>
        <th class="p-3 text-left">Fecha</th>
        <th class="p-3 text-left">Hora</th>
        <th class="p-3 text-left">Paciente</th>
        <th class="p-3 text-left">Doctor</th>
        <th class="p-3 text-left">Descripción</th>
      </tr>
    </thead>
    <tbody>
      <?php if(empty($result)): ?>
        <tr><td class="p-3 text-center text-gray-500" colspan="5">Sin resultados</td></tr>
      <?php else: ?>
        <?php foreach($result as $r): ?>
          <tr class="border-t align-top">
            <td class="p-3"><?= date('d/m/Y', strtotime($r['fecha'])) ?></td>
            <td class="p-3"><?= $r['hora'] ? substr($r['hora'],0,5) : '—' ?></td>
            <td class="p-3">
              <div class="font-medium"><?= htmlspecialchars($r['paciente']) ?></div>
              <div class="text-xs text-gray-500"><?= htmlspecialchars($r['email']) ?></div>
            </td>
            <td class="p-3"><?= htmlspecialchars($r['doctor'] ?? '—') ?></td>
            <td class="p-3"><?= nl2br(htmlspecialchars($r['descripcion'])) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
