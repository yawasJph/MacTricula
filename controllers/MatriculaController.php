<?php

require_once __DIR__ . '/../models/Matricula.php';
require_once __DIR__ . '/../models/Estudiante.php';
require_once __DIR__ . '/../models/Curso.php';
require_once __DIR__ . '/../helpers/AuthHelper.php';

class MatriculaController
{
    public function index()
    {
        AuthHelper::requireAnyRole(['admin', 'docente']);

        $matricula = new Matricula();
        $busqueda = $_GET['busqueda'] ?? '';

        if (AuthHelper::isDocente()) {
            $db = Database::connect();
            $idDocente = $_SESSION['docente_id'];
            $sql = "SELECT m.*,
                           CONCAT(pe.nombres, ' ', pe.apellidos) as estudiante_nombre,
                           e.codigo_estudiante as estudiante_codigo,
                           c.nombre as curso_nombre,
                           c.codigo as curso_codigo
                    FROM matriculas m
                    INNER JOIN estudiantes e ON m.id_estudiante = e.id
                    INNER JOIN personas pe ON e.id_persona = pe.id
                    INNER JOIN cursos c ON m.id_curso = c.id
                    WHERE c.id_docente = ?";
            $params = [$idDocente];
            if ($busqueda) {
                $sql .= " AND (m.codigo_matricula LIKE ? OR pe.nombres LIKE ? OR pe.apellidos LIKE ? OR e.codigo_estudiante LIKE ?)";
                $kw = "%$busqueda%";
                $params = array_merge($params, [$kw, $kw, $kw, $kw]);
            }
            $sql .= " ORDER BY m.fecha_matricula DESC";
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $matriculas = $stmt->fetchAll();
        } else {
            if ($busqueda) {
                $matriculas = $matricula->buscar($busqueda);
            } else {
                $matriculas = $matricula->listar();
            }
        }

        $esSoloLectura = AuthHelper::isDocente();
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
                $error = "Error al registrar matrícula";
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
                $error = "Error al modificar matrícula";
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
