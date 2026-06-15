<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Planilla extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->model('PlanillaModel');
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
        $id_sede          = $this->session->userdata('id_sede');
        $id_turno_laboral = $this->input->get('turno') ?? 2;
        $fecha            = $this->input->get('fecha') ?? date('Y-m-d');

        $personal = $this->PlanillaModel->obtenerPersonalDelTurno($id_sede, $id_turno_laboral);

        $personal_con_estado = [];
        foreach ($personal as $empleado) {
            $planilla = $this->PlanillaModel->obtenerEstadoPlanilla(
                $empleado->id_usuario,
                $fecha,
                $id_turno_laboral
            );
            $empleado->estado        = $planilla ? $planilla->estado : 'presente';
            $empleado->observaciones = $planilla ? $planilla->observaciones : '';
            $personal_con_estado[]   = $empleado;
        }

        $datos['sede']             = $this->session->userdata('nombre_sede');
        $datos['id_sede']          = $id_sede;
        $datos['modulo_activo']    = 'planilla';
        $datos['nombre_usuario']   = $this->session->userdata('nombre');
        $datos['apellido_usuario'] = $this->session->userdata('apellido');
        $datos['rol_usuario']      = $this->session->userdata('rol');
        $datos['personal']         = $personal_con_estado;
        $datos['turnos_laborales'] = $this->PlanillaModel->obtenerTurnosLaborales();
        $datos['turno_activo']     = $id_turno_laboral;
        $datos['fecha']            = $fecha;

        $this->load->view('layouts/header',  $datos);
        $this->load->view('layouts/sidebar', $datos);
        $this->load->view('planilla/index',  $datos);
        $this->load->view('layouts/footer');
    }

    public function guardar()
    {
        $id_sede          = $this->session->userdata('id_sede');
        $id_turno_laboral = $this->input->post('id_turno_laboral');
        $fecha            = $this->input->post('fecha');
        $personal         = $this->input->post('personal');

        foreach ($personal as $id_usuario => $datos_empleado) {
            $datos = [
                'id_usuario'       => $id_usuario,
                'id_sede'          => $id_sede,
                'fecha'            => $fecha,
                'id_turno_laboral' => $id_turno_laboral,
                'estado'           => $datos_empleado['estado'],
                'observaciones'    => $datos_empleado['observaciones'] ?? '',
                'id_usuario_carga' => $this->session->userdata('id_usuario'),
            ];
            $this->PlanillaModel->guardarAsistencia($datos);
        }

        $this->session->set_flashdata('mensaje_exito', 'Planilla guardada correctamente.');
        redirect(site_url('planilla?turno=' . $id_turno_laboral . '&fecha=' . $fecha));
    }
}