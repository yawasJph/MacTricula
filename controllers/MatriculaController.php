<?php

require_once __DIR__ . '/../models/Matricula.php';
require_once __DIR__ . '/../models/Estudiante.php';
require_once __DIR__ . '/../models/Curso.php';
require_once __DIR__ . '/../models/ProgramaEstudio.php';
require_once __DIR__ . '/../helpers/AuthHelper.php';

class MatriculaController
{
    public function index()
    {
        AuthHelper::requireAnyRole(['admin', 'docente']);

        $db = Database::connect();
        $busqueda = $_GET['busqueda'] ?? '';
        $programa = $_GET['programa'] ?? '';
        $ciclo = $_GET['ciclo'] ?? '';
        $estado = $_GET['estado'] ?? '';
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 10;

        $programaModel = new ProgramaEstudio();
        $programas = $programaModel->listar();

        $joins = "INNER JOIN estudiantes e ON m.id_estudiante = e.id
                  INNER JOIN personas pe ON e.id_persona = pe.id
                  INNER JOIN cursos c ON m.id_curso = c.id
                  INNER JOIN programas_estudio pg ON c.id_programa = pg.id";
        $params = [];
        $conditions = [];

        if (AuthHelper::isDocente()) {
            $conditions[] = "c.id_docente = ?";
            $params[] = $_SESSION['docente_id'];
        }

        if ($busqueda) {
            $conditions[] = "(m.codigo_matricula LIKE ? OR pe.nombres LIKE ? OR pe.apellidos LIKE ?)";
            $kw = "%$busqueda%";
            $params = array_merge($params, [$kw, $kw, $kw]);
        }
        if ($programa) {
            $conditions[] = "c.id_programa = ?";
            $params[] = $programa;
        }
        if ($ciclo) {
            $conditions[] = "e.ciclo = ?";
            $params[] = $ciclo;
        }
        if ($estado) {
            $conditions[] = "m.estado = ?";
            $params[] = $estado;
        }

        $where = count($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";

        $countSql = "SELECT COUNT(*) FROM matriculas m {$joins} {$where}";
        $countStmt = $db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();
        $totalPages = max(1, (int)ceil($total / $perPage));

        if ($page > $totalPages) $page = $totalPages;
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT m.*,
                       CONCAT(pe.nombres, ' ', pe.apellidos) as estudiante_nombre,
                       e.codigo_estudiante as estudiante_codigo,
                       e.ciclo as estudiante_ciclo,
                       pg.nombre as programa_nombre,
                       c.nombre as curso_nombre,
                       c.codigo as curso_codigo
                FROM matriculas m
                {$joins}
                {$where}
                ORDER BY m.fecha_matricula DESC
                LIMIT {$perPage} OFFSET {$offset}";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $matriculas = $stmt->fetchAll();

        require_once __DIR__ . '/../views/matriculas/listar.php';
    }

    public function registrar()
    {
        AuthHelper::requireRole('admin');

        $estudianteModel = new Estudiante();
        $estudiantes = $estudianteModel->listar();
        $cursoModel = new Curso();
        $cursos = $cursoModel->listar();
        $matricula = new Matricula();
        $nuevoCodigo = $matricula->generarCodigo();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $matricula->setCodigoMatricula($_POST['codigo_matricula']);
            $matricula->setIdEstudiante($_POST['id_estudiante']);
            $matricula->setIdCurso($_POST['id_curso']);
            $matricula->setPeriodoAcademico($_POST['periodo_academico']);
            $matricula->setFechaMatricula($_POST['fecha_matricula']);
            $matricula->setEstado($_POST['estado']);
            $matricula->setObservaciones($_POST['observaciones']);

            if ($matricula->registrar()) {
                header('Location: index.php?controller=matricula&action=index&mensaje=registrado');
                exit;
            } else {
                $error = $matricula->getUltimoError() ?: "Error al registrar matrícula";
            }
        }
        require_once __DIR__ . '/../views/matriculas/registrar.php';
    }

    public function editar()
    {
        AuthHelper::requireRole('admin');

        $estudianteModel = new Estudiante();
        $estudiantes = $estudianteModel->listar();
        $cursoModel = new Curso();
        $cursos = $cursoModel->listar();
        $matriculaModel = new Matricula();
        $data = $matriculaModel->obtenerPorId($_GET['id']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $matricula = new Matricula();
            $matricula->setId($_GET['id']);
            $matricula->setCodigoMatricula($_POST['codigo_matricula']);
            $matricula->setIdEstudiante($_POST['id_estudiante']);
            $matricula->setIdCurso($_POST['id_curso']);
            $matricula->setPeriodoAcademico($_POST['periodo_academico']);
            $matricula->setFechaMatricula($_POST['fecha_matricula']);
            $matricula->setEstado($_POST['estado']);
            $matricula->setObservaciones($_POST['observaciones']);

            if ($matricula->modificar()) {
                header('Location: index.php?controller=matricula&action=index&mensaje=modificado');
                exit;
            } else {
                $error = $matricula->getUltimoError() ?: "Error al modificar matrícula";
            }
        }
        require_once __DIR__ . '/../views/matriculas/editar.php';
    }

    public function eliminar()
    {
        AuthHelper::requireRole('admin');

        $matricula = new Matricula();
        $matricula->eliminar($_GET['id']);
        header('Location: index.php?controller=matricula&action=index&mensaje=eliminado');
        exit;
    }
}
