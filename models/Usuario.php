<?php

require_once __DIR__ . '/../config/database.php';

class Usuario
{
    private $id;
    private $usuario;
    private $passwordHash;
    private $idPersona;
    private $rol;
    private $estado;
    private $nombres;
    private $apellidos;
    private $estudianteId;
    private $docenteId;

    public function __construct() {}

    public function getId() { return $this->id; }
    public function getUsuario() { return $this->usuario; }
    public function setUsuario($usuario) { $this->usuario = $usuario; }
    public function getIdPersona() { return $this->idPersona; }
    public function getRol() { return $this->rol; }
    public function getNombres() { return $this->nombres; }
    public function getApellidos() { return $this->apellidos; }
    public function getEstudianteId() { return $this->estudianteId; }
    public function getDocenteId() { return $this->docenteId; }

    public function login($usuario, $password)
    {
        $db = Database::connect();
        $sql = "SELECT u.*, p.nombres, p.apellidos,
                       e.id as estudiante_id,
                       d.id as docente_id
                FROM usuarios u
                LEFT JOIN personas p ON u.id_persona = p.id
                LEFT JOIN estudiantes e ON e.id_persona = u.id_persona AND e.estado = 1
                LEFT JOIN docentes d ON d.id_persona = u.id_persona AND d.estado = 1
                WHERE u.usuario = ? AND u.estado = 1";
        $stmt = $db->prepare($sql);
        $stmt->execute([$usuario]);
        $row = $stmt->fetch();

        if ($row && password_verify($password, $row['password_hash'])) {
            $this->id = $row['id'];
            $this->usuario = $row['usuario'];
            $this->passwordHash = $row['password_hash'];
            $this->idPersona = $row['id_persona'];
            $this->rol = $row['rol'];
            $this->estado = $row['estado'];
            $this->nombres = $row['nombres'];
            $this->apellidos = $row['apellidos'];
            $this->estudianteId = $row['estudiante_id'];
            $this->docenteId = $row['docente_id'];
            return true;
        }
        return false;
    }
}
