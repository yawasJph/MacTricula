<?php

require_once __DIR__ . '/../config/database.php';

class Curso
{
    private $id;
    private $codigo;
    private $nombre;
    private $creditos;
    private $horasSemanales;
    private $ciclo;
    private $idPrograma;
    private $idDocente;
    private $vacantes;
    private $estado;
    private $programaNombre;
    private $docenteNombre;

    public function __construct() {}

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getCodigo() { return $this->codigo; }
    public function setCodigo($codigo) { $this->codigo = $codigo; }

    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }

    public function getCreditos() { return $this->creditos; }
    public function setCreditos($creditos) { $this->creditos = $creditos; }

    public function getHorasSemanales() { return $this->horasSemanales; }
    public function setHorasSemanales($horasSemanales) { $this->horasSemanales = $horasSemanales; }

    public function getCiclo() { return $this->ciclo; }
    public function setCiclo($ciclo) { $this->ciclo = $ciclo; }

    public function getIdPrograma() { return $this->idPrograma; }
    public function setIdPrograma($idPrograma) { $this->idPrograma = $idPrograma; }

    public function getIdDocente() { return $this->idDocente; }
    public function setIdDocente($idDocente) { $this->idDocente = $idDocente; }

    public function getVacantes() { return $this->vacantes; }
    public function setVacantes($vacantes) { $this->vacantes = $vacantes; }

    public function getEstado() { return $this->estado; }
    public function setEstado($estado) { $this->estado = $estado; }

    public function getProgramaNombre() { return $this->programaNombre; }
    public function setProgramaNombre($programaNombre) { $this->programaNombre = $programaNombre; }

    public function getDocenteNombre() { return $this->docenteNombre; }
    public function setDocenteNombre($docenteNombre) { $this->docenteNombre = $docenteNombre; }

    public function listar()
    {
        $db = Database::connect();
        $sql = "SELECT c.*, pg.nombre as programa_nombre,
                       CONCAT(p.nombres, ' ', p.apellidos) as docente_nombre
                FROM cursos c
                INNER JOIN programas_estudio pg ON c.id_programa = pg.id
                LEFT JOIN docentes d ON c.id_docente = d.id
                LEFT JOIN personas p ON d.id_persona = p.id
                WHERE c.estado = 1
                ORDER BY c.codigo";
        $stmt = $db->query($sql);
        return $stmt->fetchAll();
    }

    public function registrar()
    {
        $db = Database::connect();
        $sql = "INSERT INTO cursos (codigo, nombre, creditos, horas_semanales, vacantes, ciclo, id_programa, id_docente, estado)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            $this->codigo, $this->nombre, $this->creditos, $this->horasSemanales,
            $this->vacantes, $this->ciclo, $this->idPrograma, $this->idDocente
        ]);
    }

    public function modificar()
    {
        $db = Database::connect();
        $sql = "UPDATE cursos SET codigo=?, nombre=?, creditos=?, horas_semanales=?, vacantes=?, ciclo=?, id_programa=?, id_docente=?
                WHERE id=?";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            $this->codigo, $this->nombre, $this->creditos, $this->horasSemanales,
            $this->vacantes, $this->ciclo, $this->idPrograma, $this->idDocente, $this->id
        ]);
    }

    public function eliminar($id)
    {
        $db = Database::connect();
        $sql = "UPDATE cursos SET estado = 0 WHERE id = ?";
        $stmt = $db->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function buscar($keyword)
    {
        $db = Database::connect();
        $sql = "SELECT c.*, pg.nombre as programa_nombre,
                       CONCAT(p.nombres, ' ', p.apellidos) as docente_nombre
                FROM cursos c
                INNER JOIN programas_estudio pg ON c.id_programa = pg.id
                LEFT JOIN docentes d ON c.id_docente = d.id
                LEFT JOIN personas p ON d.id_persona = p.id
                WHERE c.estado = 1 AND (c.codigo LIKE ? OR c.nombre LIKE ?)
                ORDER BY c.codigo";
        $kw = "%$keyword%";
        $stmt = $db->prepare($sql);
        $stmt->execute([$kw, $kw]);
        return $stmt->fetchAll();
    }

    public function obtenerPorId($id)
    {
        $db = Database::connect();
        $sql = "SELECT c.*, pg.nombre as programa_nombre,
                       CONCAT(p.nombres, ' ', p.apellidos) as docente_nombre
                FROM cursos c
                INNER JOIN programas_estudio pg ON c.id_programa = pg.id
                LEFT JOIN docentes d ON c.id_docente = d.id
                LEFT JOIN personas p ON d.id_persona = p.id
                WHERE c.id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function contarMatriculados($idCurso)
    {
        $db = Database::connect();
        $sql = "SELECT COUNT(*) as total FROM matriculas WHERE id_curso = ? AND estado = 'Matriculado'";
        $stmt = $db->prepare($sql);
        $stmt->execute([$idCurso]);
        return $stmt->fetch();
    }

    public function generarCodigo($idPrograma)
    {
        $db = Database::connect();
        $stmt = $db->prepare("SELECT codigo FROM programas_estudio WHERE id = ?");
        $stmt->execute([$idPrograma]);
        $prog = $stmt->fetch();
        $prefix = $prog['codigo'];

        $pos = strlen($prefix) + 1;
        $sql = "SELECT CONCAT(?, LPAD(COALESCE(MAX(CAST(SUBSTRING(codigo, ?) AS UNSIGNED)), 0) + 1, 2, '0')) as nuevo_codigo
                FROM cursos WHERE codigo LIKE ? AND estado = 1";
        $like = $prefix . '%';
        $stmt = $db->prepare($sql);
        $stmt->execute([$prefix, $pos, $like]);
        $row = $stmt->fetch();
        return $row['nuevo_codigo'];
    }
}
