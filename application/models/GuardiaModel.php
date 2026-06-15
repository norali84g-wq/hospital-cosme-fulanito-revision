<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class GuardiaModel extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function obtenerColaActiva($id_sede)
    {
        $this->db->select('
            g.id_guardia,
            g.prioridad,
            g.motivo,
            g.estado,
            g.hora_ingreso,
            g.hora_atencion,
            g.observaciones,
            CONCAT(p.nombre, " ", p.apellido) AS paciente,
            p.dni,
            pa.obra_social,
            CONCAT(pu.nombre, " ", pu.apellido) AS medico
        ');
        $this->db->from('guardia g');
        $this->db->join('pacientes pa',  'g.id_paciente   = pa.id_paciente');
        $this->db->join('personas p',    'pa.id_persona   = p.id_persona');
        $this->db->join('usuarios u',    'g.id_usuario_med = u.id_usuario', 'left');
        $this->db->join('personas pu',   'u.id_persona    = pu.id_persona', 'left');
        $this->db->where('g.id_sede', $id_sede);
        $this->db->where_in('g.estado', ['en_espera', 'en_atencion']);
        $this->db->order_by('FIELD(g.prioridad, "rojo", "amarillo", "verde")', NULL, FALSE);
        $this->db->order_by('g.hora_ingreso', 'ASC');
        return $this->db->get()->result();
    }

    public function obtenerHistorial($id_sede, $fecha)
    {
        $this->db->select('
            g.id_guardia,
            g.prioridad,
            g.motivo,
            g.estado,
            g.hora_ingreso,
            g.hora_atencion,
            g.hora_egreso,
            CONCAT(p.nombre, " ", p.apellido) AS paciente,
            p.dni
        ');
        $this->db->from('guardia g');
        $this->db->join('pacientes pa', 'g.id_paciente = pa.id_paciente');
        $this->db->join('personas p',   'pa.id_persona = p.id_persona');
        $this->db->where('g.id_sede', $id_sede);
        $this->db->where('DATE(g.hora_ingreso)', $fecha);
        $this->db->order_by('g.hora_ingreso', 'DESC');
        return $this->db->get()->result();
    }

    public function ingresarPaciente($datos)
    {
        $datos['hora_ingreso'] = date('Y-m-d H:i:s');
        $datos['estado']       = 'en_espera';
        return $this->db->insert('guardia', $datos);
    }

    public function cambiarEstado($id_guardia, $estado)
    {
        $actualizacion = ['estado' => $estado];

        if ($estado === 'en_atencion') {
            $actualizacion['hora_atencion'] = date('Y-m-d H:i:s');
        }
        if ($estado === 'finalizado' || $estado === 'cancelado') {
            $actualizacion['hora_egreso'] = date('Y-m-d H:i:s');
        }

        $this->db->where('id_guardia', $id_guardia);
        return $this->db->update('guardia', $actualizacion);
    }

    public function asignarMedico($id_guardia, $id_usuario_med)
    {
        $this->db->where('id_guardia', $id_guardia);
        return $this->db->update('guardia', ['id_usuario_med' => $id_usuario_med]);
    }
}