<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PlanillaModel extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function obtenerPersonalDelTurno($id_sede, $id_turno_laboral)
    {
        $this->db->select('
            u.id_usuario,
            CONCAT(p.nombre, " ", p.apellido) AS nombre_completo,
            r.nombre AS rol,
            tl.nombre AS turno,
            tl.hora_inicio,
            tl.hora_fin,
            tl.dias
        ');
        $this->db->from('asignaciones_turno at');
        $this->db->join('usuarios u',          'at.id_usuario       = u.id_usuario');
        $this->db->join('personas p',          'u.id_persona        = p.id_persona');
        $this->db->join('roles r',             'u.id_rol            = r.id_rol');
        $this->db->join('turnos_laborales tl', 'at.id_turno_laboral = tl.id_turno_laboral');
        $this->db->where('at.id_sede',          $id_sede);
        $this->db->where('at.id_turno_laboral', $id_turno_laboral);
        $this->db->where('at.activo',           1);
        $this->db->where('u.activo',            1);
        $this->db->order_by('r.nombre', 'ASC');
        return $this->db->get()->result();
    }

    public function obtenerTurnosLaborales()
    {
        return $this->db
            ->where('activo', 1)
            ->order_by('hora_inicio', 'ASC')
            ->get('turnos_laborales')
            ->result();
    }

    public function obtenerEstadoPlanilla($id_usuario, $fecha, $id_turno_laboral)
    {
        return $this->db
            ->where('id_usuario',       $id_usuario)
            ->where('fecha',            $fecha)
            ->where('id_turno_laboral', $id_turno_laboral)
            ->get('planillas_turno')
            ->row();
    }

    public function guardarAsistencia($datos)
    {
        $existente = $this->obtenerEstadoPlanilla(
            $datos['id_usuario'],
            $datos['fecha'],
            $datos['id_turno_laboral']
        );

        if ($existente) {
            $this->db->where('id_planilla', $existente->id_planilla);
            return $this->db->update('planillas_turno', $datos);
        }

        return $this->db->insert('planillas_turno', $datos);
    }
}