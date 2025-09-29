<h2 class="text-2xl font-bold mb-2">Gestión de Citas</h2>
<?php include __DIR__ . '/_menu.php'; ?>

<?php if(!empty($mensaje)): ?>
  <div class="mb-4 bg-blue-50 border border-blue-200 text-blue-800 rounded p-3"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<div class="bg-white rounded-xl shadow overflow-x-auto">
  <table class="min-w-full text-sm">
    <thead class="bg-gray-100">
      <tr>
        <th class="p-3 text-left">#</th>
        <th class="p-3 text-left">Paciente</th>
        <th class="p-3 text-left">Médico</th>
        <th class="p-3 text-left">Especialidad</th>
        <th class="p-3 text-left">Fecha</th>
        <th class="p-3 text-left">Hora</th>
        <th class="p-3 text-left">Estado</th>
        <th class="p-3 text-left">Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($citas as $c): ?>
      <tr class="border-t">
        <td class="p-3"><?= (int)$c['id'] ?></td>
        <td class="p-3">
          <div class="font-medium"><?= htmlspecialchars($c['paciente']) ?></div>
          <div class="text-xs text-gray-500"><?= htmlspecialchars($c['email']) ?></div>
        </td>
        <td class="p-3"><?= htmlspecialchars($c['medico']) ?></td>
        <td class="p-3"><?= htmlspecialchars($c['especialidad']) ?></td>
        <td class="p-3"><?= date('d/m/Y', strtotime($c['fecha'])) ?></td>
        <td class="p-3"><?= substr($c['hora'],0,5) ?></td>
        <td class="p-3">
          <span class="px-2 py-1 rounded text-xs
            <?php
              echo $c['estado']==='confirmada' ? 'bg-green-100 text-green-700' :
                   ($c['estado']==='cancelada' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700');
            ?>">
            <?= htmlspecialchars($c['estado']) ?>
          </span>
        </td>
        <td class="p-3">
          <form method="POST" action="<?= BASE ?>/admin/citas" class="inline">
            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
            <button name="accion" value="confirmar"
              class="px-3 py-1 rounded bg-green-600 text-white text-xs hover:bg-green-700"
              <?= $c['estado']==='confirmada' ? 'disabled' : '' ?>>Confirmar</button>
          </form>
          <form method="POST" action="<?= BASE ?>/admin/citas" class="inline ml-1">
            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
            <button name="accion" value="cancelar"
              class="px-3 py-1 rounded bg-red-600 text-white text-xs hover:bg-red-700"
              <?= $c['estado']==='cancelada' ? 'disabled' : '' ?>>Cancelar</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
