<?php

require_once __DIR__ . '/../models/Estudiante.php';
require_once __DIR__ . '/../models/Curso.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/AuthHelper.php';

class DashboardController
{
    public function index()
    {
        AuthHelper::check();

        if (AuthHelper::isAdmin()) {
            $this->adminDashboard();
        } elseif (AuthHelper::isDocente()) {
            $this->docenteDashboard();
        } elseif (AuthHelper::isEstudiante()) {
            $this->estudianteDashboard();
        }
    }

    private function adminDashboard()
    {
        $db = Database::connect();

        $totalEstudiantes = $db->query("SELECT COUNT(*) as total FROM estudiantes WHERE estado = 1")->fetch()['total'];
        $totalCursos = $db->query("SELECT COUNT(*) as total FROM cursos WHERE estado = 1")->fetch()['total'];
        $totalMatriculas = $db->query("SELECT COUNT(*) as total FROM matriculas")->fetch()['total'];

        $matriculasPorPeriodo = $db->query(
            "SELECT periodo_academico, COUNT(*) as total FROM matriculas GROUP BY periodo_academico ORDER BY periodo_academico DESC LIMIT 5"
        )->fetchAll();

        $cursosMasEstudiantes = $db->query(
            "SELECT c.nombre, COUNT(m.id) as total
             FROM matriculas m
             INNER JOIN cursos c ON m.id_curso = c.id
             WHERE m.estado = 'Matriculado'
             GROUP BY m.id_curso
             ORDER BY total DESC
             LIMIT 5"
        )->fetchAll();

        require_once __DIR__ . '/../views/dashboard/admin.php';
    }

    private function docenteDashboard()
    {
        $db = Database::connect();
        $idDocente = $_SESSION['docente_id'];

        $misCursos = $db->prepare(
            "SELECT c.*, pg.nombre as programa_nombre,
                    (SELECT COUNT(*) FROM matriculas m WHERE m.id_curso = c.id AND m.estado = 'Matriculado') as total_estudiantes
             FROM cursos c
             INNER JOIN programas_estudio pg ON c.id_programa = pg.id
             WHERE c.id_docente = ? AND c.estado = 1"
        );
        $misCursos->execute([$idDocente]);
        $cursos = $misCursos->fetchAll();

        $totalEstudiantes = 0;
        foreach ($cursos as $c) {
            $totalEstudiantes += $c['total_estudiantes'];
        }

        require_once __DIR__ . '/../views/dashboard/docente.php';
    }

    private function estudianteDashboard()
    {
        $db = Database::connect();
        $idEstudiante = $_SESSION['estudiante_id'];

        $stmt = $db->prepare(
            "SELECT e.codigo_estudiante, e.ciclo, p.dni, p.nombres, p.apellidos, p.correo, p.telefono,
                    pg.nombre as programa_nombre
             FROM estudiantes e
             INNER JOIN personas p ON e.id_persona = p.id
             INNER JOIN programas_estudio pg ON e.id_programa = pg.id
             WHERE e.id = ?"
        );
        $stmt->execute([$idEstudiante]);
        $estudiante = $stmt->fetch();

        $stmtMat = $db->prepare(
            "SELECT m.codigo_matricula, m.periodo_academico, m.fecha_matricula, m.estado, m.observaciones,
                    c.nombre as curso_nombre, c.codigo as curso_codigo, c.creditos, c.horas_semanales
             FROM matriculas m
             INNER JOIN cursos c ON m.id_curso = c.id
             WHERE m.id_estudiante = ?
             ORDER BY m.periodo_academico DESC"
        );
        $stmtMat->execute([$idEstudiante]);
        $matriculas = $stmtMat->fetchAll();

        require_once __DIR__ . '/../views/dashboard/estudiante.php';
    }
}
