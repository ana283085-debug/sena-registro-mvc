<?php
class InstructorModel
{
    private $db;

    public function __construct($conexion)
    {
        $this->db = $conexion;
    }

    // Trae todos los instructores
    public function obtenerTodos()
    {
        $sql = "SELECT * FROM instructores";
        return $this->db->query($sql)->fetchAll();
    }

    // Guarda un instructor nuevo
    public function crear($nombre, $correo)
    {
        $sql = "INSERT INTO instructores (nombre, correo) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nombre, $correo]);
    }
}