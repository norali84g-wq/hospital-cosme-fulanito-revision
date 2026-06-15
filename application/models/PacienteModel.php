<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PacienteModel extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function obtenerTodos($id_sede = null, $busqueda = null)
{
    $this->db->select('
        pa.id_paciente,
        p.dni,
        p.nombre,
        p.apellido,
        p.telefono,
        p.email,
        p.fecha_nacimiento,
        pa.obra_social,
        pa.nro_afiliado,
        p.activo
    ');
    $this->db->from('pacientes pa');
    $this->db->join('personas p', 'pa.id_persona = p.id_persona');

    if ($busqueda) {
        $busqueda_lower = strtolower($busqueda);
        $this->db->group_start();
        $this->db->like('LOWER(p.nombre)',   $busqueda_lower, 'both');
        $this->db->or_like('LOWER(p.apellido)', $busqueda_lower, 'both');
        $this->db->or_like('p.dni',             $busqueda, 'both');
        $this->db->or_like(
            "LOWER(CONCAT(p.nombre, ' ', p.apellido))", $busqueda_lower, 'both'
        );
        $this->db->or_like(
            "LOWER(CONCAT(p.apellido, ' ', p.nombre))", $busqueda_lower, 'both'
        );
        $this->db->group_end();
    }

    $this->db->where('p.activo', 1);
    $this->db->order_by('p.apellido', 'ASC');
    $this->db->order_by('p.nombre',   'ASC');
    return $this->db->get()->result();
}

    public function obtenerPorId($id_paciente)
    {
        $this->db->select('
            pa.id_paciente,
            p.id_persona,
            p.dni,
            p.nombre,
            p.apellido,
            p.fecha_nacimiento,
            p.sexo,
            p.telefono,
            p.email,
            p.calle,
            p.numero,
            p.piso,
            p.departamento,
            p.localidad,
            p.codigo_postal,
            p.provincia,
            p.grupo_sanguineo,
            pa.obra_social,
            pa.nro_afiliado
        ');
        $this->db->from('pacientes pa');
        $this->db->join('personas p', 'pa.id_persona = p.id_persona');
        $this->db->where('pa.id_paciente', $id_paciente);
        return $this->db->get()->row();
    }

    public function crear($datos_persona, $datos_paciente)
    {
        $this->db->trans_start();

        $this->db->insert('personas', $datos_persona);
        $id_persona = $this->db->insert_id();

        $datos_paciente['id_persona'] = $id_persona;
        $this->db->insert('pacientes', $datos_paciente);

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function actualizar($id_paciente, $datos_persona, $datos_paciente)
    {
        $this->db->trans_start();

        $paciente = $this->obtenerPorId($id_paciente);
        $this->db->where('id_persona', $paciente->id_persona);
        $this->db->update('personas', $datos_persona);

        $this->db->where('id_paciente', $id_paciente);
        $this->db->update('pacientes', $datos_paciente);

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function dniExiste($dni, $excluir_id = null)
    {
        $this->db->where('dni', $dni);
        if ($excluir_id) {
            $this->db->where('id_persona !=', $excluir_id);
        }
        return $this->db->count_all_results('personas') > 0;
    }
}