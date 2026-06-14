<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sede extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
    }

    public function la_plata()
    {
        $datos['sede']          = 'La Plata';
        $datos['id_sede']       = 1;
        $datos['modulo_activo'] = '';
        $this->load->view('layouts/header', $datos);
        $this->load->view('layouts/sidebar', $datos);
        $this->load->view('sede/seleccion', $datos);
        $this->load->view('layouts/footer');
    }

    public function quilmes()
    {
        $datos['sede']          = 'Quilmes';
        $datos['id_sede']       = 2;
        $datos['modulo_activo'] = '';
        $this->load->view('layouts/header', $datos);
        $this->load->view('layouts/sidebar', $datos);
        $this->load->view('sede/seleccion', $datos);
        $this->load->view('layouts/footer');
    }

    public function berazategui()
    {
        $datos['sede']          = 'Berazategui';
        $datos['id_sede']       = 3;
        $datos['modulo_activo'] = '';
        $this->load->view('layouts/header', $datos);
        $this->load->view('layouts/sidebar', $datos);
        $this->load->view('sede/seleccion', $datos);
        $this->load->view('layouts/footer');
    }

}