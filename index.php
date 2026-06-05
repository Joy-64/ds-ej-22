<?php

require_once 'modelo/alumno.php';
require_once 'modelo/curso.php';


$a=new Alumno();
$a->Nombre = 'TITO ';
$a->Apellido= 'BAMBINO';
$a->Documento = '56565656';

$a1=new Alumno();
$a1->Nombre = 'Fito ';
$a1->Apellido= 'Torrez';
$a1->Documento = '5575858';

$c=new Curso();
$c->NombreCurso = 'Lengua';
$c->Horas = '55';
$c->Alumnos[] = $a;
$c->Alumnos[] = $a1;

$c->MostrarCurso();