<?php
// vars recibidas: $especialidades, $medicos, $horas, $espSel, $errores, $exito
function sel($a,$b){ return ((string)$a === (string)$b) ? 'selected' : ''; }
?>
<section class="bg-white rounded-xl shadow p-8">
  <h2 class="text-3xl font-bold text-center">Agendar Cita Médica</h2>
  <p class="text-center text-gray-600 mt-1">Completa el formulario para programar tu consulta</p>

  <?php if(!empty($errores)): ?>
    <div class="mt-6 bg-red-50 border border-red-200 text-red-700 rounded p-4">
      <ul class="list-disc ml-6">
        <?php foreach($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if(!empty($exito)): ?>
    <div class="mt-6 bg-green-50 border border-green-200 text-green-700 rounded p-4">
      ¡Listo! Tu cita fue registrada como <strong>pendiente</strong>. Te confirmaremos por el medio de contacto.
    </div>
  <?php endif; ?>

  <form method="POST" class="mt-6 grid md:grid-cols-2 gap-6">
    <div>
      <label class="block text-sm font-medium mb-1">Especialidad</label>
      <select name="especialidad_id" class="w-full border rounded px-3 py-2" required
              onchange="location.href='<?= BASE ?>/servicios/agendar?especialidad_id='+this.value">
        <option value="">Selecciona una especialidad</option>
        <?php foreach($especialidades as $es): ?>
          <option value="<?= (int)$es['id'] ?>" <?= sel($espSel, $es['id']) ?>>
            <?= htmlspecialchars($es['nombre']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Médico</label>
      <select name="medico_id" class="w-full border rounded px-3 py-2" required>
        <option value="">Selecciona un médico</option>
        <?php foreach($medicos as $m): ?>
          <option value="<?= (int)$m['id'] ?>"><?= htmlspecialchars($m['nombre']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Fecha</label>
      <input type="date" name="fecha" class="w-full border rounded px-3 py-2" required
             min="<?= date('Y-m-d') ?>">
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Hora</label>
      <select name="hora" class="w-full border rounded px-3 py-2" required>
        <option value="">Selecciona una hora</option>
        <?php foreach($horas as $h): ?>
          <option value="<?= $h ?>"><?= $h ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="md:col-span-2">
      <label class="block text-sm font-medium mb-1">Motivo de Consulta</label>
      <textarea name="motivo" rows="4" class="w-full border rounded px-3 py-2"
        placeholder="Describe brevemente el motivo de su consulta (máx. 500 caracteres)"></textarea>
    </div>

    <div class="md:col-span-2">
      <button type="submit" class="px-5 py-2.5 rounded bg-blue-600 hover:bg-blue-700 text-white">
        Agendar Cita
      </button>
      <a href="<?= BASE ?>/servicios" class="ml-3 text-sm text-gray-600 hover:underline">Volver</a>
    </div>
  </form>
</section>
