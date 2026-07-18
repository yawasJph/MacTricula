<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/AuthHelper.php';

class ReporteController
{
    public function index()
    {
        AuthHelper::check(); {
            $db = Database::connect();

            $totalEstudiantes = $db->query("SELECT COUNT(*) as total FROM estudiantes WHERE estado = 1")->fetch()['total'];
            $totalCursos = $db->query("SELECT COUNT(*) as total FROM cursos WHERE estado = 1")->fetch()['total'];
            $totalMatriculas = $db->query("SELECT COUNT(*) as total FROM matriculas")->fetch()['total'];

            $matriculadosPorPrograma = $db->query(
                "SELECT pg.nombre, COUNT(e.id) as total
             FROM estudiantes e
             INNER JOIN programas_estudio pg ON e.id_programa = pg.id
             WHERE e.estado = 1
             GROUP BY e.id_programa"
            )->fetchAll();

            $matriculadosPorCiclo = $db->query(
                "SELECT ciclo, COUNT(*) as total
             FROM estudiantes
             WHERE estado = 1
             GROUP BY ciclo
             ORDER BY ciclo"
            )->fetchAll();

            $matriculasPorPeriodo = $db->query(
                "SELECT periodo_academico, COUNT(*) as total
             FROM matriculas
             GROUP BY periodo_academico
             ORDER BY periodo_academico DESC"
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

            require_once __DIR__ . '/../views/reportes/index.php';
        }
    }
}