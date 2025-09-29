<?php
// Recibe: $especialidades (array desde la BD)
$desc = [
  'Medicina General' => ['txt' => 'Consultas generales y chequeos preventivos.', 'min' => 30],
  'Cardiología'      => ['txt' => 'Corazón y sistema cardiovascular.',           'min' => 45],
  'Pediatría'        => ['txt' => 'Atención médica para niños y adolescentes.',  'min' => 40],
  'Ginecología'      => ['txt' => 'Salud femenina y planificación familiar.',     'min' => 35],
  'Dermatología'     => ['txt' => 'Cuidado de la piel, cabello y uñas.',          'min' => 30],
  'Psicología'       => ['txt' => 'Apoyo psicológico y terapia breve.',           'min' => 50],
];

/* Fallback si la BD está vacía (muestra 6 tarjetas que enlazan al form igual) */
$placeholder = [
  ['id' => null, 'nombre' => 'Medicina General'],
  ['id' => null, 'nombre' => 'Cardiología'],
  ['id' => null, 'nombre' => 'Pediatría'],
  ['id' => null, 'nombre' => 'Ginecología'],
  ['id' => null, 'nombre' => 'Dermatología'],
  ['id' => null, 'nombre' => 'Psicología'],
];

$items = (!empty($especialidades) ? $especialidades : $placeholder);
?>

<section class="relative overflow-hidden -mx-4 -mt-8">
  <div class="absolute inset-0">
    <img src="/img/servicios.jpg"
         class="w-full h-full object-cover" alt="Área clínica">
    <div class="absolute inset-0 bg-black/50"></div>
  </div>
  <div class="relative z-10 px-6 py-20 text-white text-center">
    <h1 class="text-4xl md:text-5xl font-extrabold">Nuestros Servicios</h1>
    <p class="max-w-2xl mx-auto mt-2 opacity-90">Especialidades médicas de alta calidad al alcance de tus manos</p>
    <div class="mt-6">
      <a href="<?= BASE ?>/servicios/agendar"
         class="inline-block px-5 py-2.5 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium">
        Agendar Cita
      </a>
    </div>
  </div>
</section>

<?php if (!empty($aviso)): ?>
  <div class="max-w-3xl mx-auto mt-6
              <?= $aviso_tipo==='success' ? 'bg-green-50 border-green-200 text-green-800' : 'bg-red-50 border-red-200 text-red-800' ?>
              border rounded p-4 text-center">
    <?= htmlspecialchars($aviso) ?>
  </div>
<?php endif; ?>

<section class="mt-12">
  <h2 class="text-2xl md:text-3xl font-bold text-center mb-2">Especialidades Disponible</h2>
  <p class="text-center text-gray-600 max-w-2xl mx-auto">
    Contamos con profesionales certificados en diversas áreas de la medicina
  </p>

  <?php if (empty($especialidades)): ?>
    <div class="mt-6 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded p-4 text-center">
      No encontramos especialidades en la base de datos. Se muestran ejemplos para que puedas continuar.
    </div>
  <?php endif; ?>

  <div class="grid md:grid-cols-2 gap-6 mt-8">
    <?php foreach ($items as $e):
      $nombre = $e['nombre'];
      $info = $desc[$nombre] ?? ['txt'=>'Atención especializada.','min'=>30];
      // Si NO hay id (placeholder), abrimos el form sin filtro; si hay id de BD, lo pasamos por GET
      $href = isset($e['id']) && $e['id'] ? (BASE . '/servicios/agendar?especialidad_id='.(int)$e['id'])
                                           : (BASE . '/servicios/agendar');
    ?>
    <div class="bg-white border rounded-xl p-6 flex flex-col justify-between">
      <div>
        <h3 class="text-xl font-bold"><?= htmlspecialchars($nombre) ?></h3>
        <p class="text-gray-600 mt-2"><?= htmlspecialchars($info['txt']) ?></p>
        <div class="flex justify-end items-center mt-4 text-sm">
  <span class="text-gray-500"><?= (int)$info['min'] ?> min</span>
</div>

      </div>
      <div class="mt-4">
        <a href="<?= $href ?>"
           class="inline-block px-4 py-2 rounded bg-blue-600 hover:bg-blue-700 text-white text-sm">
          Agendar Cita
        </a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
