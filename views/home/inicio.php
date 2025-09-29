<?php

$nombre = $_SESSION['nombre'] ?? 'Paciente';
?>


<section class="relative overflow-hidden -mx-4 -mt-8">
  <div class="absolute inset-0">
 
    <img src="/img/inicio.jpg"
         alt="Hero Inicio" class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/45"></div>
  </div>

  <div class="relative z-10 px-6 py-20 md:py-28 text-white text-center">
    <h1 class="text-4xl md:text-5xl font-extrabold">
      Tu Salud, Nuestra <span class="text-blue-300">Prioridad</span>
    </h1>
    <p class="max-w-3xl mx-auto mt-3 opacity-95">
      Conectamos pacientes con profesionales de la salud para brindar atención médica de calidad,
      accesible y conveniente.
    </p>
    <div class="mt-6 flex justify-center gap-3">
      <a href="<?= BASE ?>/servicios/agendar"
         class="px-5 py-2.5 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium">
        Agendar Cita Ahora
      </a>
      <a href="<?= BASE ?>/contacto"
         class="px-5 py-2.5 rounded-md border border-white/30 hover:bg-white/10 text-white text-sm font-medium">
        Conocer más
      </a>
    </div>
  </div>
</section>


<!-- ¿Por qué elegir MediClinic? -->
<div class="grid md:grid-cols-4 gap-6 mt-8">
  <div class="bg-white rounded-xl shadow p-6">
    <img src="/img/agendar.jpg" alt="Agendar Citas" class="h-28 w-full object-cover rounded mb-4">
    <h3 class="font-semibold">Agendar Citas</h3>
    <p class="text-sm text-gray-600">Programa tu consulta de forma rápida y sencilla.</p>
  </div>

  <div class="bg-white rounded-xl shadow p-6">
    <img src="/img/especialistas.jpg" alt="Especialistas Certificados" class="h-28 w-full object-cover rounded mb-4">
    <h3 class="font-semibold">Especialistas Certificados</h3>
    <p class="text-sm text-gray-600">Amplia red de médicos especializados.</p>
  </div>

  <div class="bg-white rounded-xl shadow p-6">
    <img src="/img/historial.jpg" alt="Historial Clínico" class="h-28 w-full object-cover rounded mb-4">
    <h3 class="font-semibold">Historial Clínico</h3>
    <p class="text-sm text-gray-600">Registra consultas y tratamientos.</p>
  </div>

  <div class="bg-white rounded-xl shadow p-6">
    <img src="/img/online.jpg" alt="Consulta Online" class="h-28 w-full object-cover rounded mb-4">
    <h3 class="font-semibold">Consulta Online</h3>
    <p class="text-sm text-gray-600">Atención desde casa, segura y cómoda.</p>
  </div>
</div>


<!-- Nuestras Especialidades -->
<section class="mt-16">
  <h2 class="text-2xl md:text-3xl font-bold text-center mb-2">Nuestras Especialidades</h2>
  <p class="text-center text-gray-600 max-w-xl mx-auto">
    Contamos con profesionales especializados en diversas áreas de la medicina.
  </p>

  <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-5 mt-8">
    <?php
      $especialidades = [
        'Medicina General' => 'medicina-general.jpg',
        'Cardiología'      => 'cardiologia.jpg',
        'Pediatría'        => 'pediatria.jpg',
        'Ginecología'      => 'ginecologia.jpg',
        'Dermatología'     => 'dermatologia.jpg',
        'Psicología'       => 'psicologia.jpg',
      ];
      foreach ($especialidades as $nombre => $img):
    ?>
    <div class="border rounded-xl p-5 bg-white hover:shadow transition">
      <img src="/img/<?= htmlspecialchars($img) ?>"
           alt="<?= htmlspecialchars($nombre) ?>"
           class="h-28 w-full object-cover rounded mb-4">
      <div class="font-semibold"><?= htmlspecialchars($nombre) ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="mt-8 text-center">
    <a href="/servicios" class="inline-block px-5 py-2.5 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium">
      Ver todos los servicios
    </a>
  </div>
</section>

