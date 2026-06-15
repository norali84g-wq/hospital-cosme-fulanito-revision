<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SelectorSede extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->verificarSesion();
        $this->verificarPermiso();
    }

    private function verificarSesion()
    {
        if (!$this->session->userdata('logueado')) {
            redirect(site_url('auth'));
        }
    }

    private function verificarPermiso()
    {
        $rol = $this->session->userdata('rol');
        if ($rol !== 'administrador' && $rol !== 'personal') {
            redirect(site_url('panel'));
        }
    }

    public function index()
    {
        $datos['nombre_usuario']   = $this->session->userdata('nombre');
        $datos['apellido_usuario'] = $this->session->userdata('apellido');
        $datos['rol_usuario']      = $this->session->userdata('rol');

        $datos['sedes'] = [
            ['id' => 1, 'nombre' => 'La Plata',    'direccion' => 'Av. 51 N° 1120',  'icono' => 'bi-hospital'],
            ['id' => 2, 'nombre' => 'Quilmes',     'direccion' => 'Av. Mitre N° 842', 'icono' => 'bi-hospital'],
            ['id' => 3, 'nombre' => 'Berazategui', 'direccion' => 'Calle 14 N° 3020', 'icono' => 'bi-hospital'],
        ];

        $this->load->view('selector_sede', $datos);
    }

    public function elegir($id_sede)
    {
        $sedes = [
            1 => 'La Plata',
            2 => 'Quilmes',
            3 => 'Berazategui',
        ];

        if (!isset($sedes[$id_sede])) {
            redirect(site_url('selector_sede'));
            return;
        }

        $this->session->set_userdata('id_sede',     $id_sede);
        $this->session->set_userdata('nombre_sede', $sedes[$id_sede]);

        redirect(site_url('panel'));
    }
}