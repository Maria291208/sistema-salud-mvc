<?php
namespace Controllers;

use MVC\Router;
use Model\Especialidad;
use Model\Medico;
use Model\Cita;

class ServicioController {
    private static function requireLogin(): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['login'])) {
            header('Location: ' . BASE . '/login'); exit;
        }
    }

    public static function index(Router $router): void {
        self::requireLogin();
        $especialidades = Especialidad::todas();

        // Aviso al paciente según estado de su próxima cita
        $aviso = '';
        $aviso_tipo = ''; // success|danger
        $uid = (int)($_SESSION['usuario_id'] ?? 0);
        if ($uid > 0) {
            $proxima = Cita::proximaPorUsuario($uid);
            if ($proxima) {
                $fecha = date('d/m/Y', strtotime($proxima['fecha']));
                $hora  = substr($proxima['hora'],0,5);
                if ($proxima['estado'] === 'confirmada') {
                    $aviso = "Cita confirmada, lo esperamos el $fecha a horas $hora.";
                    $aviso_tipo = 'success';
                } elseif ($proxima['estado'] === 'cancelada') {
                    $aviso = "Su cita ha sido cancelada, por favor vuelva a agendar.";
                    $aviso_tipo = 'danger';
                }
                // si está pendiente, no mostramos (solo cuando admin actúa)
            }
        }

        $router->render('servicios/index', [
            'especialidades' => $especialidades,
            'aviso' => $aviso,
            'aviso_tipo' => $aviso_tipo
        ]);
    }

    


    public static function agendar(Router $router): void {
        self::requireLogin();

        $especialidades = Especialidad::todas();
        $espSel = isset($_GET['especialidad_id']) ? (int)$_GET['especialidad_id'] : 0;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $espSel = (int)($_POST['especialidad_id'] ?? 0);
        }
        $medicos = Medico::porEspecialidad($espSel ?: null);

        $horas = [];
        for ($h=8; $h<=18; $h++) foreach ([0,30] as $m) $horas[] = sprintf('%02d:%02d', $h, $m);

        $errores = [];
        $exito = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $uidSesion = (int)($_SESSION['usuario_id'] ?? 0);
            if ($uidSesion <= 0) {
                $errores[] = 'No se pudo identificar al usuario. Inicia sesión nuevamente.';
            }

            $data = [
                'especialidad_id' => (int)($_POST['especialidad_id'] ?? 0),
                'medico_id'       => (int)($_POST['medico_id'] ?? 0),
                'fecha'           => trim($_POST['fecha'] ?? ''),
                'hora'            => trim($_POST['hora'] ?? ''),
                'motivo'          => trim($_POST['motivo'] ?? '')
            ];

            if ($data['especialidad_id'] <= 0) $errores[] = 'Selecciona una especialidad.';
            if ($data['medico_id'] <= 0)       $errores[] = 'Selecciona un médico.';
            if ($data['fecha'] === '')         $errores[] = 'Selecciona una fecha.';
            if ($data['hora'] === '')          $errores[] = 'Selecciona una hora.';

            $dt = \DateTime::createFromFormat('Y-m-d', $data['fecha']);
            if(!$dt || $dt->format('Y-m-d') !== $data['fecha']) $errores[] = 'Fecha inválida (YYYY-MM-DD).';
            if(!in_array($data['hora'], $horas, true)) $errores[] = 'Hora no válida.';

            if (empty($errores) && Cita::existeConflicto($data['medico_id'], $data['fecha'], $data['hora'])) {
                $errores[] = 'Ese horario ya está reservado para ese médico.';
            }

            if (empty($errores)) {
                $cita = new Cita([
                    'usuario_id' => $uidSesion,         // ← USAMOS EL ID GARANTIZADO
                    'medico_id'  => $data['medico_id'],
                    'fecha'      => $data['fecha'],
                    'hora'       => $data['hora'],
                    'motivo'     => $data['motivo']
                ]);
                if ($cita->reservar()) {
                    $exito = true;
                    $espSel = 0;
                    $medicos = Medico::porEspecialidad(null);
                } else {
                    $errores[] = 'No se pudo registrar la cita.';
                }
            }
        }

        $router->render('servicios/agendar', [
            'especialidades' => $especialidades,
            'medicos'        => $medicos,
            'horas'          => $horas,
            'espSel'         => $espSel,
            'errores'        => $errores,
            'exito'          => $exito
        ]);
    }
}
