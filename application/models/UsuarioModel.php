<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UsuarioModel extends CI_Model {

    public function __construct()
{
    parent::__construct();
    $this->load->database();
}

    public function buscarPorUsuario($usuario)
    {
        $this->db->select('
            u.id_usuario,
            u.usuario,
            u.password_hash,
            u.id_sede,
            p.nombre,
            p.apellido,
            r.nombre AS rol,
            s.nombre AS nombre_sede
        ');
        $this->db->from('usuarios u');
        $this->db->join('personas p', 'u.id_persona = p.id_persona');
        $this->db->join('roles r',    'u.id_rol     = r.id_rol');
        $this->db->join('sedes s',    'u.id_sede    = s.id_sede', 'left');
        $this->db->where('u.usuario', $usuario);
        $this->db->where('u.activo',  1);

        return $this->db->get()->row();
    }
}