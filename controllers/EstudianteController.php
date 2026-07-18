<?php

require_once __DIR__ . '/../models/Estudiante.php';
require_once __DIR__ . '/../models/ProgramaEstudio.php';
require_once __DIR__ . '/../helpers/AuthHelper.php';

class EstudianteController
{
    public function index()
    {
        AuthHelper::requireAnyRole(['admin', 'docente']);

        $db = Database::connect();
        $busqueda = $_GET['busqueda'] ?? '';
        $programa = $_GET['programa'] ?? '';
        $ciclo = $_GET['ciclo'] ?? '';
        $turno = $_GET['turno'] ?? '';
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 10;

        $programaModel = new ProgramaEstudio();
        $programas = $programaModel->listar();

        $joins = "INNER JOIN personas p ON e.id_persona = p.id
                  INNER JOIN programas_estudio pg ON e.id_programa = pg.id";
        $params = [];
        $conditions = ["e.estado = 1"];

        if (AuthHelper::isDocente()) {
            $joins .= " INNER JOIN matriculas m ON m.id_estudiante = e.id
                        INNER JOIN cursos c ON m.id_curso = c.id";
            $conditions[] = "c.id_docente = ?";
            $params[] = $_SESSION['docente_id'];
        }

        if ($busqueda) {
            $conditions[] = "(e.codigo_estudiante LIKE ? OR p.dni LIKE ? OR p.nombres LIKE ? OR p.apellidos LIKE ?)";
            $kw = "%$busqueda%";
            $params = array_merge($params, [$kw, $kw, $kw, $kw]);
        }
        if ($programa) {
            $conditions[] = "e.id_programa = ?";
            $params[] = $programa;
        }
        if ($ciclo) {
            $conditions[] = "e.ciclo = ?";
            $params[] = $ciclo;
        }
        if ($turno) {
            $conditions[] = "e.turno = ?";
            $params[] = $turno;
        }

        $where = "WHERE " . implode(" AND ", $conditions);

        $countSql = "SELECT COUNT(DISTINCT e.id) FROM estudiantes e {$joins} {$where}";
        $countStmt = $db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();
        $totalPages = max(1, (int)ceil($total / $perPage));

        if ($page > $totalPages) $page = $totalPages;
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT e.*, p.dni, p.nombres, p.apellidos, p.correo, p.telefono, p.fecha_nacimiento, p.sexo,
                       pg.nombre as programa_nombre
                FROM estudiantes e
                {$joins}
                {$where}
                ORDER BY e.codigo_estudiante
                LIMIT {$perPage} OFFSET {$offset}";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $estudiantes = $stmt->fetchAll();

        require_once __DIR__ . '/../views/estudiantes/listar.php';
    }

    public function registrar()
    {
        AuthHelper::requireRole('admin');

        $programaModel = new ProgramaEstudio();
        $programas = $programaModel->listar();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $estudiante = new Estudiante(
                $_POST['dni'],
                $_POST['nombres'],
                $_POST['apellidos'],
                $_POST['correo']
            );
            $estudiante->setTelefono($_POST['telefono']);
            $estudiante->setFechaNacimiento($_POST['fecha_nacimiento']);
            $estudiante->setSexo($_POST['sexo']);
            $estudiante->setCodigoEstudiante($_POST['codigo_estudiante']);
            $estudiante->setIdPrograma($_POST['id_programa']);
            $estudiante->setCiclo($_POST['ciclo']);
            $estudiante->setTurno($_POST['turno']);

            if ($estudiante->registrar()) {
                header('Location: index.php?controller=estudiante&action=index&mensaje=registrado');
                exit;
            } else {
                $error = "Error al registrar. Verifique que el código y DNI no estén duplicados.";
            }
        }
        require_once __DIR__ . '/../views/estudiantes/registrar.php';
    }

    public function editar()
    {
        AuthHelper::requireRole('admin');

        $programaModel = new ProgramaEstudio();
        $programas = $programaModel->listar();
        $estudianteModel = new Estudiante();
        $data = $estudianteModel->obtenerPorId($_GET['id']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $estudiante = new Estudiante(
                $_POST['dni'],
                $_POST['nombres'],
                $_POST['apellidos'],
                $_POST['correo']
            );
            $estudiante->setId($data['persona_id']);
            $estudiante->setTelefono($_POST['telefono']);
            $estudiante->setFechaNacimiento($_POST['fecha_nacimiento']);
            $estudiante->setSexo($_POST['sexo']);
            $estudiante->setCodigoEstudiante($_POST['codigo_estudiante']);
            $estudiante->setIdPrograma($_POST['id_programa']);
            $estudiante->setCiclo($_POST['ciclo']);
            $estudiante->setTurno($_POST['turno']);

            if ($estudiante->modificar()) {
                header('Location: index.php?controller=estudiante&action=index&mensaje=modificado');
                exit;
            } else {
                $error = "Error al modificar. Verifique que el código y DNI no estén duplicados.";
            }
        }
        require_once __DIR__ . '/../views/estudiantes/editar.php';
    }

    public function eliminar()
    {
        AuthHelper::requireRole('admin');

        $estudiante = new Estudiante();
        $estudiante->eliminar($_GET['id']);
        header('Location: index.php?controller=estudiante&action=index&mensaje=eliminado');
        exit;
    }
}
