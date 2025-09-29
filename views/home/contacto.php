<?php
// Recibe desde el controlador: $errores (array), $exito (bool), $data (array con valores de formulario)
function v($key, $data){ return htmlspecialchars($data[$key] ?? '', ENT_QUOTES); }
?>

<section class="relative overflow-hidden -mx-4 -mt-8">
  <div class="absolute inset-0">
    <img src="/img/contacto.jpg"
         alt="Soporte" class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/50"></div>
  </div>
  <div class="relative z-10 px-6 py-20 text-white text-center">
    <h1 class="text-4xl md:text-5xl font-extrabold">Contáctanos</h1>
    <p class="max-w-2xl mx-auto mt-2 opacity-90">Estamos aquí para ayudarte con todas tus consultas médicas</p>
  </div>
</section>


<section class="mt-12">
  <h2 class="text-2xl md:text-3xl font-bold text-center mb-2">Informacion del Contacto</h2>
  <p class="text-center text-gray-600 max-w-2xl mx-auto">Múltiples formas de comunicarte con nosotros</p>

  <?php if (!empty($errores)): ?>
    <div class="max-w-4xl mx-auto mt-6 bg-red-50 border border-red-200 text-red-700 rounded p-4">
      <ul class="list-disc ml-6">
        <?php foreach($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if (!empty($exito)): ?>
    <div class="max-w-4xl mx-auto mt-6 bg-green-50 border border-green-200 text-green-700 rounded p-4">
      ¡Gracias! Tu mensaje fue enviado y quedó registrado. Te responderemos a la brevedad.
    </div>
  <?php endif; ?>

  <div class="grid md:grid-cols-5 gap-8 mt-8">
    <!-- FORM -->
    <div class="md:col-span-3 bg-white rounded-xl shadow p-6">
      <h3 class="text-xl font-semibold mb-4">Envíanos un mensaje</h3>
      <form method="POST" action="<?= BASE ?>/contacto" class="space-y-4">
        <div class="grid md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium mb-1">Nombre Completo:</label>
            <input name="nombre" type="text" value="<?= v('nombre',$data) ?>" required
                   class="w-full border rounded px-3 py-2">
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Correo Electrónico:</label>
            <input name="email" type="email" value="<?= v('email',$data) ?>" required
                   class="w-full border rounded px-3 py-2">
          </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium mb-1">Teléfono:</label>
            <input name="telefono" type="text" value="<?= v('telefono',$data) ?>" placeholder="+591 12345678"
                   class="w-full border rounded px-3 py-2">
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Asunto:</label>
            <select name="asunto" class="w-full border rounded px-3 py-2">
              <option value="" <?= v('asunto',$data)===''?'selected':''; ?>>Selecciona un asunto</option>
              <option value="Soporte"   <?= v('asunto',$data)==='Soporte'?'selected':''; ?>>Soporte</option>
              <option value="Citas"     <?= v('asunto',$data)==='Citas'?'selected':''; ?>>Citas</option>
              <option value="Pagos"     <?= v('asunto',$data)==='Pagos'?'selected':''; ?>>Pagos</option>
              <option value="Otros"     <?= v('asunto',$data)==='Otros'?'selected':''; ?>>Otros</option>
            </select>
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Mensaje *</label>
          <textarea name="mensaje" rows="6" required
                    placeholder="Describe brevemente tu consulta (máximo 1000 caracteres)"
                    class="w-full border rounded px-3 py-2"><?= v('mensaje',$data) ?></textarea>
        </div>

        <button type="submit" class="px-5 py-2.5 rounded bg-blue-600 hover:bg-blue-700 text-white">
          Enviar Mensaje
        </button>
      </form>

      <div class="mt-6">
        <p class="text-sm text-gray-600 mb-2">Síguenos en redes sociales</p>
        <div class="flex items-center gap-4 text-gray-600">
          <!-- iconos simples -->
          <a href="#" aria-label="Facebook" class="hover:text-blue-600">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12.07C22 6.48 17.52 2 11.93 2S2 6.48 2 12.07c0 4.99 3.66 9.13 8.44 9.93v-7.03H7.9v-2.9h2.54V9.41c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.47h-1.26c-1.24 0-1.63.77-1.63 1.56v1.87h2.78l-.44 2.9h-2.34V22c4.78-.8 8.44-4.94 8.44-9.93z"/></svg>
          </a>
          <a href="#" aria-label="Instagram" class="hover:text-pink-600">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M7 2C4.2 2 2 4.2 2 7v10c0 2.8 2.2 5 5 5h10c2.8 0 5-2.2 5-5V7c0-2.8-2.2-5-5-5H7zm10 2c1.7 0 3 1.3 3 3v10c0 1.7-1.3 3-3 3H7c-1.7 0-3-1.3-3-3V7c0-1.7 1.3-3 3-3h10zm-5 3.5A5.5 5.5 0 1 0 17.5 13 5.5 5.5 0 0 0 12 7.5zm0 2A3.5 3.5 0 1 1 8.5 13 3.5 3.5 0 0 1 12 9.5zm5.8-3.3a1 1 0 1 0 1 1 1 1 0 0 0-1-1z"/></svg>
          </a>
          <a href="#" aria-label="YouTube" class="hover:text-red-600">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.2s-.2-1.6-.8-2.3c-.8-.8-1.6-.8-2-0.8C17.6 3 12 3 12 3h0s-5.6 0-8.7.1c-.4 0-1.2 0-2 .8-.6.7-.8 2.3-.8 2.3S0 8.1 0 10v1.9c0 1.9.2 3.8.2 3.8s.2 1.6.8 2.3c.8.8 1.8.8 2.2.9 1.6.1 6.8.1 8.8.1s7.1 0 8.7-.1c.4 0 1.2 0 2-.8.6-.7.8-2.3.8-2.3s.2-1.9.2-3.8V10c0-1.9-.2-3.8-.2-3.8zM9.5 14.7v-5l5.2 2.5-5.2 2.5z"/></svg>
          </a>
        </div>
      </div>
    </div>

    <!-- INFO LATERAL -->
    <aside class="md:col-span-2 space-y-6">
      <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-lg font-semibold mb-2">Nuestra Ubicación</h3>
        <div class="h-44 bg-gray-200 rounded flex items-center justify-center text-gray-500"><img src="/img/ubi.jpg"></div>
      </div>

      <div class="bg-white rounded-xl shadow p-6">
        <h4 class="font-semibold mb-2">🕒 Horarios de Atención</h4>
        <div class="grid grid-cols-2 text-sm gap-y-1">
          <div>Lunes - Viernes</div><div class="text-right">8:00 AM - 6:00 PM</div>
          <div>Sábados</div><div class="text-right">9:00 AM - 2:00 PM</div>
          <div>Domingos</div><div class="text-right text-red-600 font-semibold">Cerrado</div>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow p-6">
        <h4 class="font-semibold mb-1">📞 Línea de Emergencia</h4>
        <p class="text-sm">Para urgencias llama a:</p>
        <p class="text-green-600 font-semibold text-lg mt-1">+591 74230523</p>
        <p class="text-xs text-gray-500">Disponible 24/7 para emergencias</p>
      </div>
    </aside>
  </div>
</section>
