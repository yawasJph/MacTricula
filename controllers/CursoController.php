<?php

require_once __DIR__ . '/../models/Curso.php';
require_once __DIR__ . '/../models/ProgramaEstudio.php';
require_once __DIR__ . '/../models/Docente.php';
require_once __DIR__ . '/../helpers/AuthHelper.php';

class CursoController
{
    public function index()
    {
        AuthHelper::requireAnyRole(['admin', 'docente']);

        $db = Database::connect();
        $busqueda = $_GET['busqueda'] ?? '';
        $programa = $_GET['programa'] ?? '';
        $ciclo = $_GET['ciclo'] ?? '';
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 10;

        $programaModel = new ProgramaEstudio();
        $programas = $programaModel->listar();

        $joins = "INNER JOIN programas_estudio pg ON c.id_programa = pg.id
                  LEFT JOIN docentes d ON c.id_docente = d.id
                  LEFT JOIN personas p ON d.id_persona = p.id";
        $params = [];
        $conditions = ["c.estado = 1"];

        if (AuthHelper::isDocente()) {
            $conditions[] = "c.id_docente = ?";
            $params[] = $_SESSION['docente_id'];
        }

        if ($busqueda) {
            $conditions[] = "(c.codigo LIKE ? OR c.nombre LIKE ?)";
            $kw = "%$busqueda%";
            $params = array_merge($params, [$kw, $kw]);
        }
        if ($programa) {
            $conditions[] = "c.id_programa = ?";
            $params[] = $programa;
        }
        if ($ciclo) {
            $conditions[] = "c.ciclo = ?";
            $params[] = $ciclo;
        }

        $where = "WHERE " . implode(" AND ", $conditions);

        $countSql = "SELECT COUNT(*) FROM cursos c {$joins} {$where}";
        $countStmt = $db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();
        $totalPages = max(1, (int)ceil($total / $perPage));

        if ($page > $totalPages) $page = $totalPages;
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT c.*, pg.nombre as programa_nombre,
                       CONCAT(p.nombres, ' ', p.apellidos) as docente_nombre
                FROM cursos c
                {$joins}
                {$where}
                ORDER BY c.codigo
                LIMIT {$perPage} OFFSET {$offset}";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $cursos = $stmt->fetchAll();

        require_once __DIR__ . '/../views/cursos/listar.php';
    }

    public function registrar()
    {
        AuthHelper::requireRole('admin');

        $programaModel = new ProgramaEstudio();
        $programas = $programaModel->listar();
        $docenteModel = new Docente();
        $docentes = $docenteModel->listar();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $curso = new Curso();
            $codigoGenerado = $curso->generarCodigo($_POST['id_programa']);
            $curso->setCodigo($codigoGenerado);
            $curso->setNombre($_POST['nombre']);
            $curso->setCreditos($_POST['creditos']);
            $curso->setHorasSemanales($_POST['horas_semanales']);
            $curso->setCiclo($_POST['ciclo']);
            $curso->setIdPrograma($_POST['id_programa']);
            $curso->setIdDocente($_POST['id_docente']);
            $curso->setVacantes($_POST['vacantes']);

            try {
                if ($curso->registrar()) {
                    header('Location: index.php?controller=curso&action=index&mensaje=registrado');
                    exit;
                }
                $error = "Error al registrar curso";
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    $error = "Ya existe un curso con el código '" . htmlspecialchars($codigoGenerado) . "'";
                } else {
                    $error = "Error de base de datos: " . $e->getMessage();
                }
            }
        }
        require_once __DIR__ . '/../views/cursos/registrar.php';
    }

    public function editar()
    {
        AuthHelper::requireRole('admin');

        $programaModel = new ProgramaEstudio();
        $programas = $programaModel->listar();
        $docenteModel = new Docente();
        $docentes = $docenteModel->listar();
        $cursoModel = new Curso();
        $data = $cursoModel->obtenerPorId($_GET['id']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $curso = new Curso();
            $curso->setId($_GET['id']);
            $curso->setCodigo($_POST['codigo']);
            $curso->setNombre($_POST['nombre']);
            $curso->setCreditos($_POST['creditos']);
            $curso->setHorasSemanales($_POST['horas_semanales']);
            $curso->setCiclo($_POST['ciclo']);
            $curso->setIdPrograma($_POST['id_programa']);
            $curso->setIdDocente($_POST['id_docente']);
            $curso->setVacantes($_POST['vacantes']);

            try {
                if ($curso->modificar()) {
                    header('Location: index.php?controller=curso&action=index&mensaje=modificado');
                    exit;
                }
                $error = "Error al modificar curso";
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    $error = "Ya existe un curso con el código '" . htmlspecialchars($_POST['codigo']) . "'";
                } else {
                    $error = "Error de base de datos: " . $e->getMessage();
                }
            }
        }
        require_once __DIR__ . '/../views/cursos/editar.php';
    }

    public function eliminar()
    {
        AuthHelper::requireRole('admin');

        $curso = new Curso();
        $curso->eliminar($_GET['id']);
        header('Location: index.php?controller=curso&action=index&mensaje=eliminado');
        exit;
    }

    public function verEstudiantes()
    {
        AuthHelper::requireRole('docente');

        $db = Database::connect();
        $idDocente = $_SESSION['docente_id'];
        $idCurso = $_GET['id'];

        $stmt = $db->prepare(
            "SELECT c.*, pg.nombre as programa_nombre
             FROM cursos c
             INNER JOIN programas_estudio pg ON c.id_programa = pg.id
             WHERE c.id = ? AND c.id_docente = ? AND c.estado = 1"
        );
        $stmt->execute([$idCurso, $idDocente]);
        $curso = $stmt->fetch();

        if (!$curso) {
            header('Location: index.php?controller=curso&action=index');
            exit;
        }

        $stmtEst = $db->prepare(
            "SELECT e.codigo_estudiante, p.dni, p.nombres, p.apellidos, p.correo,
                    m.codigo_matricula, m.periodo_academico, m.fecha_matricula, m.estado as estado_matricula
             FROM matriculas m
             INNER JOIN estudiantes e ON m.id_estudiante = e.id
             INNER JOIN personas p ON e.id_persona = p.id
             WHERE m.id_curso = ?
             ORDER BY p.apellidos"
        );
        $stmtEst->execute([$idCurso]);
        $estudiantes = $stmtEst->fetchAll();

        require_once __DIR__ . '/../views/cursos/ver_estudiantes.php';
    }
}
