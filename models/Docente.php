<?php

require_once __DIR__ . '/Persona.php';
require_once __DIR__ . '/../config/database.php';

class Docente extends Persona
{
    private $codigoDocente;
    private $especialidad;
    private $estado;

    public function __construct($dni = '', $nombres = '', $apellidos = '', $correo = '')
    {
        parent::__construct($dni, $nombres, $apellidos, $correo);
    }

    public function getCodigoDocente() { return $this->codigoDocente; }
    public function setCodigoDocente($codigoDocente) { $this->codigoDocente = $codigoDocente; }

    public function getEspecialidad() { return $this->especialidad; }
    public function setEspecialidad($especialidad) { $this->especialidad = $especialidad; }

    public function getEstado() { return $this->estado; }
    public function setEstado($estado) { $this->estado = $estado; }

    public function listar()
    {
        $db = Database::connect();
        $sql = "SELECT d.*, p.dni, p.nombres, p.apellidos, p.correo
                FROM docentes d
                INNER JOIN personas p ON d.id_persona = p.id
                WHERE d.estado = 1
                ORDER BY d.codigo_docente";
        $stmt = $db->query($sql);
        return $stmt->fetchAll();
    }

    public function obtenerPorId($id)
    {
        $db = Database::connect();
        $sql = "SELECT d.*, p.id as persona_id, p.dni, p.nombres, p.apellidos, p.correo
                FROM docentes d
                INNER JOIN personas p ON d.id_persona = p.id
                WHERE d.id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
