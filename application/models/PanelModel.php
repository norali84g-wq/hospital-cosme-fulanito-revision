<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PanelModel extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function contarPacientes()
    {
        return $this->db
            ->where('activo', 1)
            ->count_all_results('pacientes');
    }

    public function contarMedicosActivos($id_sede)
    {
        return $this->db
            ->where('id_rol', 4)
            ->where('id_sede', $id_sede)
            ->where('activo', 1)
            ->count_all_results('usuarios');
    }

    public function contarAlertas($id_sede)
    {
        return $this->db
            ->where('id_sede', $id_sede)
            ->where('estado', 'confirmado')
            ->where('fecha_hora >=', date('Y-m-d 00:00:00'))
            ->where('fecha_hora <=', date('Y-m-d 23:59:59'))
            ->count_all_results('turnos');
    }

    public function obtenerTurnosDelDia($id_sede)
    {
        $this->db->select('
            t.id_turno,
            TIME(t.fecha_hora) AS hora,
            CONCAT(pp.nombre, " ", pp.apellido) AS paciente,
            CONCAT("Dr/a. ", pu.nombre, " ", pu.apellido) AS medico,
            t.estado,
            t.motivo
        ');
        $this->db->from('turnos t');
        $this->db->join('pacientes pa',  't.id_paciente    = pa.id_paciente');
        $this->db->join('personas pp',   'pa.id_persona    = pp.id_persona');
        $this->db->join('usuarios u',    't.id_usuario_med = u.id_usuario');
        $this->db->join('personas pu',   'u.id_persona     = pu.id_persona');
        $this->db->where('t.id_sede', $id_sede);
        $this->db->where('DATE(t.fecha_hora)', date('Y-m-d'));
        $this->db->order_by('t.fecha_hora', 'ASC');
        return $this->db->get()->result();
    }

    public function obtenerGuardiaActiva($id_sede)
    {
        $this->db->select('
            g.id_guardia,
            g.prioridad,
            g.motivo,
            g.estado,
            CONCAT(p.nombre, " ", p.apellido) AS paciente
        ');
        $this->db->from('guardia g');
        $this->db->join('pacientes pa', 'g.id_paciente = pa.id_paciente');
        $this->db->join('personas p',   'pa.id_persona = p.id_persona');
        $this->db->where('g.id_sede', $id_sede);
        $this->db->where_in('g.estado', ['en_espera', 'en_atencion']);
        $this->db->order_by('FIELD(g.prioridad, "rojo", "amarillo", "verde")', NULL, FALSE);
        return $this->db->get()->result();
    }
}