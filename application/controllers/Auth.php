<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->model('UsuarioModel');
    }

    public function index()
    {
        $this->load->view('login');
    }

    public function ingresar()
    {
        $usuario  = $this->input->post('usuario');
        $password = $this->input->post('password');

        if (empty($usuario) || empty($password)) {
            $datos['error']   = 'Completá todos los campos.';
            $datos['usuario'] = $usuario;
            $this->load->view('login', $datos);
            return;
        }

        $usuarioEncontrado = $this->UsuarioModel->buscarPorUsuario($usuario);

        if (!$usuarioEncontrado) {
            $datos['error']   = 'Usuario o contraseña incorrectos.';
            $datos['usuario'] = $usuario;
            $this->load->view('login', $datos);
            return;
        }

        if (!password_verify($password, $usuarioEncontrado->password_hash)) {
            $datos['error']   = 'Usuario o contraseña incorrectos.';
            $datos['usuario'] = $usuario;
            $this->load->view('login', $datos);
            return;
        }

        $this->session->set_userdata([
            'id_usuario'    => $usuarioEncontrado->id_usuario,
            'usuario'       => $usuarioEncontrado->usuario,
            'nombre'        => $usuarioEncontrado->nombre,
            'apellido'      => $usuarioEncontrado->apellido,
            'rol'           => $usuarioEncontrado->rol,
            'id_sede'       => $usuarioEncontrado->id_sede,
            'nombre_sede'   => $usuarioEncontrado->nombre_sede,
            'logueado'      => TRUE,
        ]);

        $this->redirigirSegunRol($usuarioEncontrado->rol);
    }

    public function salir()
    {
        $this->session->sess_destroy();
        redirect(site_url('auth'));
    }

    private function redirigirSegunRol($rol)
    {
        if ($rol === 'administrador' || $rol === 'personal') {
            redirect(site_url('selector_sede'));
            return;
        }
        redirect(site_url('panel'));
    }
}