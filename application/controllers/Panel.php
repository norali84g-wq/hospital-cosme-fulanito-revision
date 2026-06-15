<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Panel extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->model('PanelModel');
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
        $id_sede = $this->session->userdata('id_sede');

        $datos['sede']             = $this->session->userdata('nombre_sede');
        $datos['id_sede']          = $id_sede;
        $datos['modulo_activo']    = 'panel';
        $datos['nombre_usuario']   = $this->session->userdata('nombre');
        $datos['apellido_usuario'] = $this->session->userdata('apellido');
        $datos['rol_usuario']      = $this->session->userdata('rol');

        $datos['kpis'] = [
            'pacientes' => $this->PanelModel->contarPacientes(),
            'medicos'   => $this->PanelModel->contarMedicosActivos($id_sede),
            'alertas'   => $this->PanelModel->contarAlertas($id_sede),
        ];

        $datos['turnos']    = $this->PanelModel->obtenerTurnosDelDia($id_sede);
        $datos['guardia']   = $this->PanelModel->obtenerGuardiaActiva($id_sede);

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