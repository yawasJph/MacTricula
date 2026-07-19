<?php

require_once __DIR__ . '/../config/database.php';

class Matricula
{
    private $id;
    private $codigoMatricula;
    private $idEstudiante;
    private $idCurso;
    private $periodoAcademico;
    private $fechaMatricula;
    private $estado;
    private $observaciones;
    private $estudianteNombre;
    private $estudianteCodigo;
    private $cursoNombre;
    private $cursoCodigo;
    private $ultimoError;

    public function __construct() {}

    public function getUltimoError() { return $this->ultimoError; }

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getCodigoMatricula() { return $this->codigoMatricula; }
    public function setCodigoMatricula($codigoMatricula) { $this->codigoMatricula = $codigoMatricula; }

    public function getIdEstudiante() { return $this->idEstudiante; }
    public function setIdEstudiante($idEstudiante) { $this->idEstudiante = $idEstudiante; }

    public function getIdCurso() { return $this->idCurso; }
    public function setIdCurso($idCurso) { $this->idCurso = $idCurso; }

    public function getPeriodoAcademico() { return $this->periodoAcademico; }
    public function setPeriodoAcademico($periodoAcademico) { $this->periodoAcademico = $periodoAcademico; }

    public function getFechaMatricula() { return $this->fechaMatricula; }
    public function setFechaMatricula($fechaMatricula) { $this->fechaMatricula = $fechaMatricula; }

    public function getEstado() { return $this->estado; }
    public function setEstado($estado) { $this->estado = $estado; }

    public function getObservaciones() { return $this->observaciones; }
    public function setObservaciones($observaciones) { $this->observaciones = $observaciones; }

    public function getEstudianteNombre() { return $this->estudianteNombre; }
    public function setEstudianteNombre($estudianteNombre) { $this->estudianteNombre = $estudianteNombre; }

    public function getEstudianteCodigo() { return $this->estudianteCodigo; }
    public function setEstudianteCodigo($estudianteCodigo) { $this->estudianteCodigo = $estudianteCodigo; }

    public function getCursoNombre() { return $this->cursoNombre; }
    public function setCursoNombre($cursoNombre) { $this->cursoNombre = $cursoNombre; }

    public function getCursoCodigo() { return $this->cursoCodigo; }
    public function setCursoCodigo($cursoCodigo) { $this->cursoCodigo = $cursoCodigo; }

    public function listar()
    {
        $db = Database::connect();
        $sql = "SELECT m.*,
                       CONCAT(pe.nombres, ' ', pe.apellidos) as estudiante_nombre,
                       e.codigo_estudiante as estudiante_codigo,
                       c.nombre as curso_nombre,
                       c.codigo as curso_codigo
                FROM matriculas m
                INNER JOIN estudiantes e ON m.id_estudiante = e.id
                INNER JOIN personas pe ON e.id_persona = pe.id
                INNER JOIN cursos c ON m.id_curso = c.id
                ORDER BY m.fecha_matricula DESC";
        $stmt = $db->query($sql);
        return $stmt->fetchAll();
    }

    public function registrar()
    {
        $db = Database::connect();
        try {
            $db->beginTransaction();

            if ($this->estado === 'Matriculado') {
                $stmt = $db->prepare("SELECT vacantes FROM cursos WHERE id = ? AND estado = 1 FOR UPDATE");
                $stmt->execute([$this->idCurso]);
                $curso = $stmt->fetch();

                if (!$curso || (int)$curso['vacantes'] <= 0) {
                    $this->ultimoError = "El curso no tiene vacantes disponibles";
                    $db->rollBack();
                    return false;
                }

                $stmt = $db->prepare("UPDATE cursos SET vacantes = vacantes - 1 WHERE id = ? AND vacantes > 0");
                $stmt->execute([$this->idCurso]);
            }

            $sql = "INSERT INTO matriculas (codigo_matricula, id_estudiante, id_curso, periodo_academico, fecha_matricula, estado, observaciones)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                $this->codigoMatricula, $this->idEstudiante, $this->idCurso,
                $this->periodoAcademico, $this->fechaMatricula, $this->estado, $this->observaciones
            ]);

            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            $this->ultimoError = "Error al registrar matrícula";
            return false;
        }
    }

    public function modificar()
    {
        $db = Database::connect();
        try {
            $db->beginTransaction();

            $stmt = $db->prepare("SELECT estado, id_curso FROM matriculas WHERE id = ? FOR UPDATE");
            $stmt->execute([$this->id]);
            $old = $stmt->fetch();

            if (!$old) {
                $this->ultimoError = "Matrícula no encontrada";
                $db->rollBack();
                return false;
            }

            $oldEstado = $old['estado'];
            $oldCurso = $old['id_curso'];

            if ($oldCurso == $this->idCurso) {
                if ($oldEstado === 'Matriculado' && $this->estado !== 'Matriculado') {
                    $db->prepare("UPDATE cursos SET vacantes = vacantes + 1 WHERE id = ?")->execute([$oldCurso]);
                } elseif ($oldEstado !== 'Matriculado' && $this->estado === 'Matriculado') {
                    $stmt = $db->prepare("SELECT vacantes FROM cursos WHERE id = ? AND estado = 1 FOR UPDATE");
                    $stmt->execute([$this->idCurso]);
                    $curso = $stmt->fetch();
                    if (!$curso || (int)$curso['vacantes'] <= 0) {
                        $this->ultimoError = "El curso no tiene vacantes disponibles";
                        $db->rollBack();
                        return false;
                    }
                    $db->prepare("UPDATE cursos SET vacantes = vacantes - 1 WHERE id = ? AND vacantes > 0")->execute([$this->idCurso]);
                }
            } else {
                if ($oldEstado === 'Matriculado') {
                    $db->prepare("UPDATE cursos SET vacantes = vacantes + 1 WHERE id = ?")->execute([$oldCurso]);
                }
                if ($this->estado === 'Matriculado') {
                    $stmt = $db->prepare("SELECT vacantes FROM cursos WHERE id = ? AND estado = 1 FOR UPDATE");
                    $stmt->execute([$this->idCurso]);
                    $curso = $stmt->fetch();
                    if (!$curso || (int)$curso['vacantes'] <= 0) {
                        $this->ultimoError = "El curso nuevo no tiene vacantes disponibles";
                        $db->rollBack();
                        return false;
                    }
                    $db->prepare("UPDATE cursos SET vacantes = vacantes - 1 WHERE id = ? AND vacantes > 0")->execute([$this->idCurso]);
                }
            }

            $sql = "UPDATE matriculas SET codigo_matricula=?, id_estudiante=?, id_curso=?, periodo_academico=?, fecha_matricula=?, estado=?, observaciones=?
                    WHERE id=?";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                $this->codigoMatricula, $this->idEstudiante, $this->idCurso,
                $this->periodoAcademico, $this->fechaMatricula, $this->estado, $this->observaciones, $this->id
            ]);

            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            $this->ultimoError = "Error al modificar matrícula";
            return false;
        }
    }

    public function eliminar($id)
    {
        $db = Database::connect();
        try {
            $db->beginTransaction();

            $stmt = $db->prepare("SELECT estado, id_curso FROM matriculas WHERE id = ? FOR UPDATE");
            $stmt->execute([$id]);
            $old = $stmt->fetch();

            if ($old && $old['estado'] === 'Matriculado') {
                $db->prepare("UPDATE cursos SET vacantes = vacantes + 1 WHERE id = ?")->execute([$old['id_curso']]);
            }

            $stmt = $db->prepare("DELETE FROM matriculas WHERE id = ?");
            $stmt->execute([$id]);

            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            $this->ultimoError = "Error al eliminar matrícula";
            return false;
        }
    }

    public function buscar($keyword)
    {
        $db = Database::connect();
        $sql = "SELECT m.*,
                       CONCAT(pe.nombres, ' ', pe.apellidos) as estudiante_nombre,
                       e.codigo_estudiante as estudiante_codigo,
                       c.nombre as curso_nombre,
                       c.codigo as curso_codigo
                FROM matriculas m
                INNER JOIN estudiantes e ON m.id_estudiante = e.id
                INNER JOIN personas pe ON e.id_persona = pe.id
                INNER JOIN cursos c ON m.id_curso = c.id
                WHERE m.codigo_matricula LIKE ? OR pe.nombres LIKE ? OR pe.apellidos LIKE ? OR e.codigo_estudiante LIKE ?
                ORDER BY m.fecha_matricula DESC";
        $kw = "%$keyword%";
        $stmt = $db->prepare($sql);
        $stmt->execute([$kw, $kw, $kw, $kw]);
        return $stmt->fetchAll();
    }

    public function obtenerPorId($id)
    {
        $db = Database::connect();
        $sql = "SELECT m.*,
                       CONCAT(pe.nombres, ' ', pe.apellidos) as estudiante_nombre,
                       e.codigo_estudiante as estudiante_codigo,
                       c.nombre as curso_nombre,
                       c.codigo as curso_codigo
                FROM matriculas m
                INNER JOIN estudiantes e ON m.id_estudiante = e.id
                INNER JOIN personas pe ON e.id_persona = pe.id
                INNER JOIN cursos c ON m.id_curso = c.id
                WHERE m.id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function generarCodigo()
    {
        $db = Database::connect();
        $sql = "SELECT CONCAT('MAT', LPAD(COALESCE(MAX(SUBSTRING(codigo_matricula, 4)), 0) + 1, 3, '0')) as nuevo_codigo FROM matriculas";
        $stmt = $db->query($sql);
        $row = $stmt->fetch();
        return $row['nuevo_codigo'];
    }
}
