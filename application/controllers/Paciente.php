<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Paciente extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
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
            'modulo_activo'    => 'pacientes',
            'nombre_usuario'   => $this->session->userdata('nombre'),
            'apellido_usuario' => $this->session->userdata('apellido'),
            'rol_usuario'      => $this->session->userdata('rol'),
        ];
    }

    private function validarFormulario($id_paciente = null)
    {
        $errores  = [];
        $dni      = $this->input->post('dni');
        $nombre   = $this->input->post('nombre');
        $apellido = $this->input->post('apellido');

        if (empty($nombre)) {
            $errores[] = 'El nombre es obligatorio.';
        }
        if (empty($apellido)) {
            $errores[] = 'El apellido es obligatorio.';
        }
        if (empty($dni)) {
            $errores[] = 'El DNI es obligatorio.';
        } elseif (!is_numeric($dni)) {
            $errores[] = 'El DNI solo puede contener numeros.';
        } else {
            $id_persona = null;
            if ($id_paciente) {
                $paciente   = $this->PacienteModel->obtenerPorId($id_paciente);
                $id_persona = $paciente ? $paciente->id_persona : null;
            }
            if ($this->PacienteModel->dniExiste($dni, $id_persona)) {
                $errores[] = 'Ya existe un paciente con ese DNI.';
            }
        }

        return $errores;
    }

    public function index()
    {
        $busqueda = $this->input->get('buscar');
        $id_sede  = $this->session->userdata('id_sede');

        $datos              = $this->datosLayout();
        $datos['pacientes'] = $this->PacienteModel->obtenerTodos($id_sede, $busqueda);
        $datos['busqueda']  = $busqueda ?? '';

        $this->load->view('layouts/header',  $datos);
        $this->load->view('layouts/sidebar', $datos);
        $this->load->view('pacientes/lista', $datos);
        $this->load->view('layouts/footer');
    }

    public function ver($id_paciente)
    {
        $paciente = $this->PacienteModel->obtenerPorId($id_paciente);

        if (!$paciente) {
            redirect(site_url('pacientes'));
            return;
        }

        $datos             = $this->datosLayout();
        $datos['paciente'] = $paciente;

        $this->load->view('layouts/header',  $datos);
        $this->load->view('layouts/sidebar', $datos);
        $this->load->view('pacientes/ficha', $datos);
        $this->load->view('layouts/footer');
    }

    public function nuevo()
    {
        $datos            = $this->datosLayout();
        $datos['errores'] = [];

        $this->load->view('layouts/header',       $datos);
        $this->load->view('layouts/sidebar',      $datos);
        $this->load->view('pacientes/formulario', $datos);
        $this->load->view('layouts/footer');
    }

    public function guardar()
    {
        $errores = $this->validarFormulario();

        if (!empty($errores)) {
            $datos            = $this->datosLayout();
            $datos['errores'] = $errores;
            $this->load->view('layouts/header',       $datos);
            $this->load->view('layouts/sidebar',      $datos);
            $this->load->view('pacientes/formulario', $datos);
            $this->load->view('layouts/footer');
            return;
        }

        $datos_persona = [
            'dni'              => $this->input->post('dni'),
            'nombre'           => $this->input->post('nombre'),
            'apellido'         => $this->input->post('apellido'),
            'fecha_nacimiento' => $this->input->post('fecha_nacimiento'),
            'sexo'             => $this->input->post('sexo'),
            'telefono'         => $this->input->post('telefono'),
            'email'            => $this->input->post('email'),
            'calle'            => $this->input->post('calle'),
            'numero'           => $this->input->post('numero'),
            'localidad'        => $this->input->post('localidad'),
            'codigo_postal'    => $this->input->post('codigo_postal'),
            'provincia'        => $this->input->post('provincia') ?: 'Buenos Aires',
            'grupo_sanguineo'  => $this->input->post('grupo_sanguineo'),
        ];

        $datos_paciente = [
            'obra_social'  => $this->input->post('obra_social'),
            'nro_afiliado' => $this->input->post('nro_afiliado'),
        ];

        $resultado = $this->PacienteModel->crear($datos_persona, $datos_paciente);

        if ($resultado) {
            $this->session->set_flashdata('mensaje_exito', 'Paciente registrado correctamente.');
        } else {
            $this->session->set_flashdata('mensaje_error', 'Hubo un error al registrar el paciente.');
        }

        redirect(site_url('pacientes'));
    }

    public function editar($id_paciente)
    {
        $paciente = $this->PacienteModel->obtenerPorId($id_paciente);

        if (!$paciente) {
            redirect(site_url('pacientes'));
            return;
        }

        $datos             = $this->datosLayout();
        $datos['paciente'] = $paciente;
        $datos['errores']  = [];

        $this->load->view('layouts/header',       $datos);
        $this->load->view('layouts/sidebar',      $datos);
        $this->load->view('pacientes/formulario', $datos);
        $this->load->view('layouts/footer');
    }

    public function actualizar($id_paciente)
    {
        $errores = $this->validarFormulario($id_paciente);

        if (!empty($errores)) {
            $datos             = $this->datosLayout();
            $datos['errores']  = $errores;
            $datos['paciente'] = $this->PacienteModel->obtenerPorId($id_paciente);
            $this->load->view('layouts/header',       $datos);
            $this->load->view('layouts/sidebar',      $datos);
            $this->load->view('pacientes/formulario', $datos);
            $this->load->view('layouts/footer');
            return;
        }

        $datos_persona = [
            'nombre'           => $this->input->post('nombre'),
            'apellido'         => $this->input->post('apellido'),
            'fecha_nacimiento' => $this->input->post('fecha_nacimiento'),
            'sexo'             => $this->input->post('sexo'),
            'telefono'         => $this->input->post('telefono'),
            'email'            => $this->input->post('email'),
            'calle'            => $this->input->post('calle'),
            'numero'           => $this->input->post('numero'),
            'localidad'        => $this->input->post('localidad'),
            'codigo_postal'    => $this->input->post('codigo_postal'),
            'provincia'        => $this->input->post('provincia') ?: 'Buenos Aires',
            'grupo_sanguineo'  => $this->input->post('grupo_sanguineo'),
        ];

        $datos_paciente = [
            'obra_social'  => $this->input->post('obra_social'),
            'nro_afiliado' => $this->input->post('nro_afiliado'),
        ];

        $resultado = $this->PacienteModel->actualizar($id_paciente, $datos_persona, $datos_paciente);

        if ($resultado) {
            $this->session->set_flashdata('mensaje_exito', 'Paciente actualizado correctamente.');
        } else {
            $this->session->set_flashdata('mensaje_error', 'Hubo un error al actualizar el paciente.');
        }

        redirect(site_url('pacientes/ver/' . $id_paciente));
    }
}