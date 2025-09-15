<?php
    require_once 'models/Estudiante.php';

    class EstudianteController{
        private $estudiante;

        public function __construct(){
            $this->estudiante = new Estudiante();
        }

        public function crear(){
            if($_SERVER['REQUEST_METHOD'] === 'POST'){
                $this->estudiante->crear($_POST['id_estudiante'], $_POST['nombre_estudiante'], $_POST['nombre_programa_formacion'], 
                $_POST['numero_celular'], $_POST['email'], $_POST['semestre_academico'], $_POST['nombre_universidad']);
                header("Location: index.php?action=read");
            }

            require 'views/create.php';
        }


        public function leer(){
            $estudiantes = $this->estudiante->leer();
            require 'views/read.php';
        }


        public function actualizar($id_estudiante){
            $estudiante = $this->estudiante->encontrar($id_estudiante);
            if($_SERVER['REQUEST_METHOD'] === 'POST'){
                $this->estudiante->actualizar($id_estudiante, $_POST['nombre_estudiante'], $_POST['nombre_programa_formacion'], 
                $_POST['numero_celular'], $_POST['email'], $_POST['semestre_academico'], $_POST['nombre_universidad']);
                header("Location: index.php?action=read");
            }

            require 'views/update.php';
        }

        public function eliminar($id_estudiante){
            if($_SERVER['REQUEST_METHOD'] === 'POST'){
                $this->estudiante->eliminar($id_estudiante);
                header("Location: index.php?action=read");
            }
            $estudiante = $this->estudiante->encontrar($id_estudiante);
            require 'views/delete.php';
        }
        
    }
?>