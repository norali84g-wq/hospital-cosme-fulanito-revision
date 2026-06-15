<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guardia extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->model('GuardiaModel');
        $this->load->model('PacienteModel');
        $this->verificarSesion();
    }

    private function verificarSesion()
    {
        if (!$this->session->userdata('logueado')) {
            redirect(site_url('auth'));
        }
    }

    private function datosLayout()
    {
        return [
            'sede'             => $this->session->userdata('nombre_sede'),
            'id_sede'          => $this->session->userdata('id_sede'),
            'modulo_activo'    => 'guardia',
            'nombre_usuario'   => $this->session->userdata('nombre'),
            'apellido_usuario' => $this->session->userdata('apellido'),
            'rol_usuario'      => $this->session->userdata('rol'),
        ];
    }

    public function index()
    {
        $id_sede = $this->session->userdata('id_sede');
        $fecha   = $this->input->get('fecha') ?? date('Y-m-d');

        $datos             = $this->datosLayout();
        $datos['cola']     = $this->GuardiaModel->obtenerColaActiva($id_sede);
        $datos['historial']= $this->GuardiaModel->obtenerHistorial($id_sede, $fecha);
        $datos['fecha']    = $fecha;

        $this->load->view('layouts/header',  $datos);
        $this->load->view('layouts/sidebar', $datos);
        $this->load->view('guardia/index',   $datos);
        $this->load->view('layouts/footer');
    }

    public function nuevo()
    {
        $id_sede  = $this->session->userdata('id_sede');
        $busqueda = $this->input->get('buscar') ?? '';

        $pacientes = [];
        if ($busqueda) {
            $pacientes = $this->PacienteModel->obtenerTodos(null, $busqueda);
        }

        $datos              = $this->datosLayout();
        $datos['pacientes'] = $pacientes;
        $datos['busqueda']  = $busqueda;

        $this->load->view('layouts/header',  $datos);
        $this->load->view('layouts/sidebar', $datos);
        $this->load->view('guardia/nuevo',   $datos);
        $this->load->view('layouts/footer');
    }

    public function ingresar()
    {
        $id_sede     = $this->session->userdata('id_sede');
        $id_paciente = $this->input->post('id_paciente');
        $prioridad   = $this->input->post('prioridad');
        $motivo      = $this->input->post('motivo');

        if (empty($id_paciente) || empty($prioridad) || empty($motivo)) {
            $this->session->set_flashdata('mensaje_error', 'Completa todos los campos obligatorios.');
            redirect(site_url('guardia/nuevo'));
            return;
        }

        $datos = [
            'id_paciente' => $id_paciente,
            'id_sede'     => $id_sede,
            'prioridad'   => $prioridad,
            'motivo'      => $motivo,
        ];

        $resultado = $this->GuardiaModel->ingresarPaciente($datos);

        if ($resultado) {
            $this->session->set_flashdata('mensaje_exito', 'Paciente ingresado a guardia correctamente.');
        } else {
            $this->session->set_flashdata('mensaje_error', 'Hubo un error al ingresar el paciente.');
        }

        redirect(site_url('guardia'));
    }

    public function estado($id_guardia, $estado)
    {
        $estados_validos = ['en_espera', 'en_atencion', 'finalizado', 'cancelado'];

        if (!in_array($estado, $estados_validos)) {
            redirect(site_url('guardia'));
            return;
        }

        $this->GuardiaModel->cambiarEstado($id_guardia, $estado);
        $this->session->set_flashdata('mensaje_exito', 'Estado actualizado correctamente.');
        redirect(site_url('guardia'));
    }
}