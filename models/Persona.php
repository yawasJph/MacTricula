<?php

abstract class Persona
{
    protected $id;
    protected $dni;
    protected $nombres;
    protected $apellidos;
    protected $correo;
    protected $telefono;
    protected $fechaNacimiento;
    protected $sexo;

    public function __construct($dni = '', $nombres = '', $apellidos = '', $correo = '')
    {
        $this->dni = $dni;
        $this->nombres = $nombres;
        $this->apellidos = $apellidos;
        $this->correo = $correo;
    }

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getDni() { return $this->dni; }
    public function setDni($dni) { $this->dni = $dni; }

    public function getNombres() { return $this->nombres; }
    public function setNombres($nombres) { $this->nombres = $nombres; }

    public function getApellidos() { return $this->apellidos; }
    public function setApellidos($apellidos) { $this->apellidos = $apellidos; }

    public function getCorreo() { return $this->correo; }
    public function setCorreo($correo) { $this->correo = $correo; }

    public function getTelefono() { return $this->telefono; }
    public function setTelefono($telefono) { $this->telefono = $telefono; }

    public function getFechaNacimiento() { return $this->fechaNacimiento; }
    public function setFechaNacimiento($fechaNacimiento) { $this->fechaNacimiento = $fechaNacimiento; }

    public function getSexo() { return $this->sexo; }
    public function setSexo($sexo) { $this->sexo = $sexo; }

    public function nombreCompleto()
    {
        return $this->nombres . ' ' . $this->apellidos;
    }
}
