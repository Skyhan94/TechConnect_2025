<?php
    require_once 'config/db.php';

    class Estudiante{
        private $pdo;

        public function __construct(){
            $this ->pdo = $GLOBALS['pdo'];
        }

        public function crear($id_estudiante, $nombre_estudiante, $nombre_programa_formacion,
        $numero_celular, $email, $semestre_academico, $nombre_universidad){
            $stmt = $this->pdo->prepare("INSERT INTO estudiantes (id_estudiante, nombre_estudiante, nombre_programa_formacion, numero_celular, email, semestre_academico, nombre_universidad) values(?, ?, ?, ?, ?, ?, ?)");
            return $stmt->execute([$id_estudiante, $nombre_estudiante, $nombre_programa_formacion, 
            $numero_celular, $email, $semestre_academico, $nombre_universidad]);
        }

        public function leer(){
            $stmt = $this->pdo->query("SELECT * FROM estudiantes");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }


        public function actualizar($id_estudiante, $nombre_estudiante, $nombre_programa_formacion,
        $numero_celular, $email, $semestre_academico, $nombre_universidad){
            $stmt = $this->pdo->prepare("UPDATE estudiantes SET nombre_estudiante = ?, nombre_programa_formacion = ?, numero_celular = ?, email = ?, semestre_academico = ?, nombre_universidad = ? WHERE id_estudiante = ?");
            return $stmt->execute([$nombre_estudiante, $nombre_programa_formacion, 
            $numero_celular, $email, $semestre_academico, $nombre_universidad, $id_estudiante]);
        }

        public function eliminar($id_estudiante){
            $stmt = $this->pdo->prepare("DELETE FROM estudiantes WHERE id_estudiante = ?");
            return $stmt->execute([$id_estudiante]);
        }

        public function encontrar($id_estudiante){
            $stmt = $this->pdo->prepare("SELECT * FROM estudiantes WHERE id_estudiante = ?");
            $stmt->execute([$id_estudiante]);
            return $stmt->fetch();
        }
    }
?>