<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Panel extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->verificarSesion();
    }

    private function verificarSesion()
    {
        if (!$this->session->userdata('logueado')) {
            redirect(site_url('auth'));
        }
    }

    public function index()
    {
        $datos['sede']          = $this->session->userdata('nombre_sede');
        $datos['id_sede']       = $this->session->userdata('id_sede');
        $datos['modulo_activo'] = 'panel';
        $datos['nombre_usuario']= $this->session->userdata('nombre');
        $datos['apellido_usuario'] = $this->session->userdata('apellido');
        $datos['rol_usuario']   = $this->session->userdata('rol');

        $datos['kpis'] = [
            'pacientes' => 1540,
            'medicos'   => 24,
            'alertas'   => 3,
        ];

        $datos['turnos'] = [
            ['hora' => '08:00', 'paciente' => 'Cosme Fulanito',  'medico' => 'Dr. Juan Pérez',    'estado' => 'confirmado'],
            ['hora' => '08:30', 'paciente' => 'Ana Rodríguez',   'medico' => 'Dra. Laura Sosa',   'estado' => 'en_espera'],
            ['hora' => '09:00', 'paciente' => 'Roberto Gómez',   'medico' => 'Dr. Carlos Vega',   'estado' => 'en_atencion'],
            ['hora' => '09:15', 'paciente' => 'Sofía Herrera',   'medico' => 'Dr. Juan Pérez',    'estado' => 'finalizado'],
            ['hora' => '10:00', 'paciente' => 'Miguel Torres',   'medico' => 'Dra. Laura Sosa',   'estado' => 'cancelado'],
        ];

        $datos['guardia'] = [
            ['prioridad' => 'rojo',     'paciente' => 'Nora Villalba', 'motivo' => 'Dolor torácico',     'estado' => 'en_espera'],
            ['prioridad' => 'amarillo', 'paciente' => 'Pedro Almada',  'motivo' => 'Fractura sospechada', 'estado' => 'en_atencion'],
            ['prioridad' => 'amarillo', 'paciente' => 'Iris Montoya',  'motivo' => 'Fiebre alta',         'estado' => 'en_espera'],
            ['prioridad' => 'verde',    'paciente' => 'Tomás Rivero',  'motivo' => 'Corte superficial',   'estado' => 'finalizado'],
            ['prioridad' => 'verde',    'paciente' => 'Berta Cáceres', 'motivo' => 'Control post-op',     'estado' => 'cancelado'],
        ];

        $datos['actividad'] = [
            ['icono' => 'check-circle', 'texto' => 'Turno finalizado: Cosme Fulanito — Dr. Juan Pérez', 'hora' => '09:58'],
            ['icono' => 'person-plus',  'texto' => 'Paciente registrado: María González',               'hora' => '09:41'],
            ['icono' => 'check-circle', 'texto' => 'Turno finalizado: Roberto Gómez — Dr. Carlos Vega', 'hora' => '09:15'],
            ['icono' => 'calendar',     'texto' => 'Turno creado: Ana Rodríguez — Dra. Laura Sosa',     'hora' => '08:30'],
        ];

        $this->load->view('layouts/header',  $datos);
        $this->load->view('layouts/sidebar', $datos);
        $this->load->view('panel/index',     $datos);
        $this->load->view('layouts/footer');
    }
}