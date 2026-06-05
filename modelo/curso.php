<?php

class Curso
{
    public $NombreCurso;
    public $Horas;
    public $Alumnos = [];
    public function MostrarCurso(){
        echo 'Nombre Curso: '.$this->NombreCurso .  '<br>';
        echo 'Horas: '.$this->Horas .  '<br>';

        foreach ($this->Alumnos as $alumno) {
            echo $alumno->Nombre. '<br>';
            echo $alumno->Apellido. '<br>';
            echo $alumno->Documento;
        }
      
    }
}