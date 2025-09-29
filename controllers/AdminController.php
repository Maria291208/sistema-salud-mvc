<?php
namespace Controllers;

use MVC\Router;
use Model\Cita;
use Model\Medico;
use Model\Especialidad;
use Model\Historial;

class AdminController {
    private static function requireAdmin(): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['login']) || ($_SESSION['rol'] ?? '') !== 'admin') {
            header('Location: ' . BASE . '/inicio'); // o /login
            exit;
        }
    }

    public static function index(Router $router): void {
        self::requireAdmin();
        header('Location: ' . BASE . '/admin/citas');
        exit;
    }

    //Gestión de Citas: confirmar/cancelar 
    public static function citas(Router $router): void {
        self::requireAdmin();
        $mensaje = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $accion = $_POST['accion'] ?? '';

            if ($id > 0 && in_array($accion, ['confirmar','cancelar'], true)) {
                $nuevo = $accion === 'confirmar' ? 'confirmada' : 'cancelada';
                if (Cita::actualizarEstado($id, $nuevo)) {
                    $mensaje = "Cita #$id actualizada a: $nuevo.";
                } else {
                    $mensaje = "No se pudo actualizar la cita #$id.";
                }
            } else {
                $mensaje = 'Solicitud inválida.';
            }
        }

        $citas = Cita::listarTodasConJoin();

        $router->render('admin/citas', [
            'citas' => $citas,
            'mensaje' => $mensaje
        ]);
    }

    // Gestión de Médicos y Especialidades
    public static function medicos(Router $router): void {
        self::requireAdmin();
        $mensaje = '';
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $especialidad_id = (int)($_POST['especialidad_id'] ?? 0);
            $nueva = trim($_POST['nueva_especialidad'] ?? '');

            if ($nueva !== '') {
                $eid = Especialidad::crearYObtenerId($nueva);
                if ($eid) $especialidad_id = $eid;
                else $errores[] = 'No se pudo crear la nueva especialidad.';
            }

            if ($nombre === '') $errores[] = 'El nombre del médico es obligatorio.';
            if ($especialidad_id <= 0) $errores[] = 'Debes seleccionar una especialidad.';

            if (empty($errores)) {
                if (Medico::crearMedico($nombre, $especialidad_id)) {
                    $mensaje = 'Médico registrado correctamente.';
                } else {
                    $errores[] = 'No se pudo registrar el médico.';
                }
            }
        }

        $especialidades = Especialidad::todas();
        $medicos = Medico::porEspecialidad(null);

        $router->render('admin/medicos', [
            'especialidades' => $especialidades,
            'medicos' => $medicos,
            'mensaje' => $mensaje,
            'errores' => $errores
        ]);
    }

    // Historial de pacientes (búsqueda por nombre)
   public static function historiales(\MVC\Router $router): void {
    self::requireAdmin();

    $q = isset($_GET['q']) ? trim($_GET['q']) : '';
    $mensaje = '';
    $errores = [];

    // Valores del formulario (para “pegar” datos y calcular doctores)
    $paciente_id = (int)($_POST['paciente_id'] ?? $_GET['paciente_id'] ?? 0);
    $doctor_id   = (int)($_POST['doctor_id']   ?? 0);
    $fecha       = trim($_POST['fecha'] ?? $_GET['fecha'] ?? '');
    $hora        = trim($_POST['hora']  ?? $_GET['hora']  ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');

    // Doctores elegibles: solo si ya tenemos paciente+fecha+hora válidos
    $doctoresElegibles = [];
    if ($paciente_id > 0 && preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha) && preg_match('/^\d{2}:\d{2}$/', $hora)) {
        $doctoresElegibles = \Model\Cita::doctoresElegiblesParaHistorial($paciente_id, $fecha, $hora);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $accion = $_POST['accion'] ?? '';
        if ($accion === 'crear') {
            // Validaciones básicas
            if ($paciente_id <= 0)                          $errores[] = 'Selecciona un paciente.';
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) $errores[] = 'Fecha inválida.';
            if (!preg_match('/^\d{2}:\d{2}$/', $hora))        $errores[] = 'Hora inválida (HH:MM).';
            if ($descripcion === '')                         $errores[] = 'La descripción es obligatoria.';

            // Debe existir una cita confirmada exacta para ese momento
            if (empty($errores)) {
                if (empty($doctoresElegibles)) {
                    $errores[] = 'No existe ninguna cita confirmada para ese paciente en esa fecha y hora.';
                } else {
                    // doctor_id debe pertenecer al conjunto elegible
                    $idsElegibles = array_map(fn($d) => (int)$d['id'], $doctoresElegibles);
                    if (!in_array($doctor_id, $idsElegibles, true)) {
                        $errores[] = 'El doctor seleccionado no coincide con la cita confirmada.';
                    }
                }
            }

            // Solo se permite llenar DESPUÉS de la hora programada
            if (empty($errores)) {
                $momentoCita = strtotime($fecha . ' ' . $hora . ':00');
                if ($momentoCita === false || time() < $momentoCita) {
                    $errores[] = 'Solo puedes registrar el historial después de la fecha y hora de la cita.';
                }
            }

            if (empty($errores)) {
                $ok = \Model\Historial::crearRegistro(
                    $paciente_id,
                    $doctor_id,
                    $fecha,
                    $hora,
                    $descripcion
                );
                if ($ok) {
                    $_SESSION['flash'] = 'Historial agregado correctamente.';
                    header('Location: ' . BASE . '/admin/historiales');
                    exit;
                } else {
                    $errores[] = 'No se pudo guardar el historial.';
                }
            }
        }
    }

    // Listas para selects
    $pacientes = [];
    $resP = \Model\ActivaModelo::$db->query("SELECT id, nombre, email FROM usuarios WHERE rol='paciente' ORDER BY nombre");
    if ($resP) $pacientes = $resP->fetch_all(MYSQLI_ASSOC);

    // Resultados de búsqueda
    $result = \Model\Historial::buscarPorNombre($q);

    $router->render('admin/historiales', [
        'q' => $q,
        'result' => $result,
        'pacientes' => $pacientes,
        // valores pegados
        'paciente_id' => $paciente_id,
        'doctor_id' => $doctor_id,
        'fecha' => $fecha,
        'hora' => $hora,
        'descripcion' => $descripcion,
        // doctores elegibles calculados
        'doctoresElegibles' => $doctoresElegibles,
        'mensaje' => $_SESSION['flash'] ?? '',
        'errores' => $errores
    ]);
    unset($_SESSION['flash']);
}


}
