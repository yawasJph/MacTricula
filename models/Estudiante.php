<?php

require_once __DIR__ . '/Persona.php';
require_once __DIR__ . '/../config/database.php';

class Estudiante extends Persona
{
    private $codigoEstudiante;
    private $idPrograma;
    private $ciclo;
    private $estado;
    private $programaNombre;

    public function __construct($dni = '', $nombres = '', $apellidos = '', $correo = '')
    {
        parent::__construct($dni, $nombres, $apellidos, $correo);
    }

    public function getCodigoEstudiante() { return $this->codigoEstudiante; }
    public function setCodigoEstudiante($codigoEstudiante) { $this->codigoEstudiante = $codigoEstudiante; }

    public function getIdPrograma() { return $this->idPrograma; }
    public function setIdPrograma($idPrograma) { $this->idPrograma = $idPrograma; }

    public function getCiclo() { return $this->ciclo; }
    public function setCiclo($ciclo) { $this->ciclo = $ciclo; }

    public function getEstado() { return $this->estado; }
    public function setEstado($estado) { $this->estado = $estado; }

    public function getProgramaNombre() { return $this->programaNombre; }
    public function setProgramaNombre($programaNombre) { $this->programaNombre = $programaNombre; }

    public function listar()
    {
        $db = Database::connect();
        $sql = "SELECT e.*, p.dni, p.nombres, p.apellidos, p.correo, p.telefono, p.fecha_nacimiento, p.sexo,
                       pg.nombre as programa_nombre
                FROM estudiantes e
                INNER JOIN personas p ON e.id_persona = p.id
                INNER JOIN programas_estudio pg ON e.id_programa = pg.id
                WHERE e.estado = 1
                ORDER BY e.codigo_estudiante";
        $stmt = $db->query($sql);
        return $stmt->fetchAll();
    }

    public function registrar()
    {
        $db = Database::connect();
        try {
            $db->beginTransaction();

            $stmt = $db->prepare("INSERT INTO personas (dni, nombres, apellidos, correo, telefono, fecha_nacimiento, sexo) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$this->getDni(), $this->getNombres(), $this->getApellidos(), $this->getCorreo(), $this->getTelefono(), $this->getFechaNacimiento(), $this->getSexo()]);
            $idPersona = $db->lastInsertId();

            $stmt = $db->prepare("INSERT INTO estudiantes (codigo_estudiante, id_persona, id_programa, ciclo, estado) VALUES (?, ?, ?, ?, 1)");
            $stmt->execute([$this->codigoEstudiante, $idPersona, $this->idPrograma, $this->ciclo]);

            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            return false;
        }
    }

    public function modificar()
    {
        $db = Database::connect();
        try {
            $db->beginTransaction();

            $stmt = $db->prepare("UPDATE personas SET dni=?, nombres=?, apellidos=?, correo=?, telefono=?, fecha_nacimiento=?, sexo=? WHERE id=?");
            $stmt->execute([$this->getDni(), $this->getNombres(), $this->getApellidos(), $this->getCorreo(), $this->getTelefono(), $this->getFechaNacimiento(), $this->getSexo(), $this->getId()]);

            $stmt = $db->prepare("UPDATE estudiantes SET codigo_estudiante=?, id_programa=?, ciclo=? WHERE id_persona=?");
            $stmt->execute([$this->codigoEstudiante, $this->idPrograma, $this->ciclo, $this->getId()]);

            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            return false;
        }
    }

    public function eliminar($id)
    {
        $db = Database::connect();
        try {
            $db->beginTransaction();

            $stmt = $db->prepare("SELECT id_persona FROM estudiantes WHERE id = ?");
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            $idPersona = $row['id_persona'];

            $stmt = $db->prepare("UPDATE estudiantes SET estado = 0 WHERE id = ?");
            $stmt->execute([$id]);

            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            return false;
        }
    }

    public function buscar($keyword)
    {
        $db = Database::connect();
        $sql = "SELECT e.*, p.dni, p.nombres, p.apellidos, p.correo, p.telefono, p.fecha_nacimiento, p.sexo,
                       pg.nombre as programa_nombre
                FROM estudiantes e
                INNER JOIN personas p ON e.id_persona = p.id
                INNER JOIN programas_estudio pg ON e.id_programa = pg.id
                WHERE e.estado = 1 AND (e.codigo_estudiante LIKE ? OR p.dni LIKE ? OR p.nombres LIKE ? OR p.apellidos LIKE ?)
                ORDER BY e.codigo_estudiante";
        $kw = "%$keyword%";
        $stmt = $db->prepare($sql);
        $stmt->execute([$kw, $kw, $kw, $kw]);
        return $stmt->fetchAll();
    }

    public function obtenerPorId($id)
    {
        $db = Database::connect();
        $sql = "SELECT e.*, p.id as persona_id, p.dni, p.nombres, p.apellidos, p.correo, p.telefono, p.fecha_nacimiento, p.sexo,
                       pg.nombre as programa_nombre
                FROM estudiantes e
                INNER JOIN personas p ON e.id_persona = p.id
                INNER JOIN programas_estudio pg ON e.id_programa = pg.id
                WHERE e.id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function listarPorPrograma($idPrograma)
    {
        $db = Database::connect();
        $sql = "SELECT COUNT(*) as total FROM estudiantes WHERE id_programa = ? AND estado = 1";
        $stmt = $db->prepare($sql);
        $stmt->execute([$idPrograma]);
        return $stmt->fetch();
    }

    public function listarPorCiclo($ciclo)
    {
        $db = Database::connect();
        $sql = "SELECT COUNT(*) as total FROM estudiantes WHERE ciclo = ? AND estado = 1";
        $stmt = $db->prepare($sql);
        $stmt->execute([$ciclo]);
        return $stmt->fetch();
    }

    public function generarCodigo()
    {
        $db = Database::connect();
        $sql = "SELECT CONCAT('EST', LPAD(COALESCE(MAX(SUBSTRING(codigo_estudiante, 4)), 0) + 1, 3, '0')) as nuevo_codigo FROM estudiantes";
        $stmt = $db->query($sql);
        $row = $stmt->fetch();
        return $row['nuevo_codigo'];
    }
}
