<?php

require_once __DIR__ . '/../config/database.php';

class ProgramaEstudio
{
    private $id;
    private $codigo;
    private $nombre;
    private $estado;

    public function __construct() {}

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getCodigo() { return $this->codigo; }
    public function setCodigo($codigo) { $this->codigo = $codigo; }

    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }

    public function getEstado() { return $this->estado; }
    public function setEstado($estado) { $this->estado = $estado; }

    public function listar()
    {
        $db = Database::connect();
        $sql = "SELECT * FROM programas_estudio WHERE estado = 1 ORDER BY codigo";
        $stmt = $db->query($sql);
        return $stmt->fetchAll();
    }
}
