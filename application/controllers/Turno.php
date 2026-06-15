<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Turno extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->model('TurnoModel');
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
            'modulo_activo'    => 'turnos',
            'nombre_usuario'   => $this->session->userdata('nombre'),
            'apellido_usuario' => $this->session->userdata('apellido'),
            'rol_usuario'      => $this->session->userdata('rol'),
        ];
    }

    public function index()
    {
        $id_sede         = $this->session->userdata('id_sede');
        $fecha           = $this->input->get('fecha')    ?? date('Y-m-d');
        $id_medico       = $this->input->get('medico')   ?? null;

        $datos                    = $this->datosLayout();
        $datos['turnos']          = $this->TurnoModel->obtenerTurnosDelDia($id_sede, $fecha, $id_medico);
        $datos['medicos']         = $this->TurnoModel->obtenerMedicoDeSede($id_sede);
        $datos['fecha']           = $fecha;
        $datos['id_medico']       = $id_medico;

        $this->load->view('layouts/header',  $datos);
        $this->load->view('layouts/sidebar', $datos);
        $this->load->view('turnos/lista',    $datos);
        $this->load->view('layouts/footer');
    }

    public function buscar()
    {
        $id_sede         = $this->session->userdata('id_sede');
        $id_especialidad = $this->input->get('especialidad') ?? null;
        $id_obra_social  = $this->input->get('obra_social')  ?? null;

        $datos                     = $this->datosLayout();
        $datos['medicos']          = $this->TurnoModel->obtenerMedicosDisponibles($id_sede, $id_especialidad, $id_obra_social);
        $datos['especialidades']   = $this->TurnoModel->obtenerEspecialidades();
        $datos['obras_sociales']   = $this->TurnoModel->obtenerObrasSociales();
        $datos['id_especialidad']  = $id_especialidad;
        $datos['id_obra_social']   = $id_obra_social;

        $this->load->view('layouts/header',  $datos);
        $this->load->view('layouts/sidebar', $datos);
        $this->load->view('turnos/buscar',   $datos);
        $this->load->view('layouts/footer');
    }

    public function calendario($id_medico)
    {
        $id_sede = $this->session->userdata('id_sede');
        $fecha   = $this->input->get('fecha') ?? date('Y-m-d');

        $datos              = $this->datosLayout();
        $datos['slots']     = $this->TurnoModel->obtenerSlotsDisponibles($id_medico, $id_sede, $fecha);
        $datos['medicos']   = $this->TurnoModel->obtenerMedicosDisponibles($id_sede);
        $datos['id_medico'] = $id_medico;
        $datos['fecha']     = $fecha;

        $medico_info = null;
        foreach ($datos['medicos'] as $m) {
            if ($m->id_usuario == $id_medico) {
                $medico_info = $m;
                break;
            }
        }
        $datos['medico_info'] = $medico_info;

        $this->load->view('layouts/header',     $datos);
        $this->load->view('layouts/sidebar',    $datos);
        $this->load->view('turnos/calendario',  $datos);
        $this->load->view('layouts/footer');
    }

    public function nuevo($id_medico)
    {
        $id_sede  = $this->session->userdata('id_sede');
        $fecha    = $this->input->get('fecha') ?? date('Y-m-d');
        $hora     = $this->input->get('hora')  ?? '08:00';
        $busqueda = $this->input->get('buscar') ?? '';

        $pacientes = [];
        if ($busqueda) {
            $pacientes = $this->PacienteModel->obtenerTodos(null, $busqueda);
        }

        $datos              = $this->datosLayout();
        $datos['id_medico'] = $id_medico;
        $datos['fecha']     = $fecha;
        $datos['hora']      = $hora;
        $datos['busqueda']  = $busqueda;
        $datos['pacientes'] = $pacientes;

        $this->load->view('layouts/header',  $datos);
        $this->load->view('layouts/sidebar', $datos);
        $this->load->view('turnos/nuevo',    $datos);
        $this->load->view('layouts/footer');
    }

    public function guardar()
    {
        $id_sede         = $this->session->userdata('id_sede');
        $id_usuario_crea = $this->session->userdata('id_usuario');
        $id_medico       = $this->input->post('id_medico');
        $id_paciente     = $this->input->post('id_paciente');
        $fecha           = $this->input->post('fecha');
        $hora            = $this->input->post('hora');
        $motivo          = $this->input->post('motivo');
        $fecha_hora      = $fecha . ' ' . $hora . ':00';

        $resultado = $this->TurnoModel->asignarTurno(
            $id_medico, $id_sede, $id_paciente,
            $fecha_hora, $motivo, $id_usuario_crea
        );

        if ($resultado) {
            $this->session->set_flashdata('mensaje_exito', 'Turno asignado correctamente.');
        } else {
            $this->session->set_flashdata('mensaje_error', 'Ese horario ya no esta disponible. Elegí otro.');
        }

        redirect(site_url('turnos/calendario/' . $id_medico . '?fecha=' . $fecha));
    }

    public function cambiarEstado($id_turno, $estado)
    {
        $estados_validos = ['confirmado', 'en_espera', 'en_atencion', 'finalizado', 'cancelado'];
        if (!in_array($estado, $estados_validos)) {
            redirect(site_url('turnos'));
            return;
        }

        $this->TurnoModel->cambiarEstado($id_turno, $estado);
        $this->session->set_flashdata('mensaje_exito', 'Estado del turno actualizado.');
        redirect(site_url('turnos'));
    }
}