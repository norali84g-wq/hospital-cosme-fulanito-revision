<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TurnoModel extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function obtenerMedicosDisponibles($id_sede, $id_especialidad = null, $id_obra_social = null)
    {
        $this->db->select('
            u.id_usuario,
            CONCAT(p.nombre, " ", p.apellido) AS nombre_completo,
            GROUP_CONCAT(DISTINCT e.nombre ORDER BY e.nombre SEPARATOR ", ") AS especialidades,
            GROUP_CONCAT(DISTINCT os.nombre ORDER BY os.nombre SEPARATOR ", ") AS obras_sociales
        ');
        $this->db->from('usuarios u');
        $this->db->join('personas p',             'u.id_persona      = p.id_persona');
        $this->db->join('medico_especialidad me',  'u.id_usuario      = me.id_usuario');
        $this->db->join('especialidades e',        'me.id_especialidad = e.id_especialidad');
        $this->db->join('medico_obra_social mos',  'u.id_usuario      = mos.id_usuario');
        $this->db->join('obras_sociales os',       'mos.id_obra_social = os.id_obra_social');
        $this->db->join('horarios_medico hm',      'u.id_usuario      = hm.id_usuario');
        $this->db->where('u.id_rol',   4);
        $this->db->where('u.activo',   1);
        $this->db->where('hm.id_sede', $id_sede);
        $this->db->where('hm.activo',  1);

        if ($id_especialidad) {
            $this->db->where('me.id_especialidad', $id_especialidad);
        }
        if ($id_obra_social) {
            $this->db->where('mos.id_obra_social', $id_obra_social);
        }

        $this->db->group_by('u.id_usuario');
        $this->db->order_by('p.apellido', 'ASC');
        return $this->db->get()->result();
    }

    public function obtenerEspecialidades()
    {
        return $this->db
            ->where('activa', 1)
            ->order_by('nombre', 'ASC')
            ->get('especialidades')
            ->result();
    }

    public function obtenerObrasSociales()
    {
        return $this->db
            ->where('activa', 1)
            ->order_by('nombre', 'ASC')
            ->get('obras_sociales')
            ->result();
    }

    public function obtenerSlotsDisponibles($id_usuario, $id_sede, $fecha)
    {
        $dia_semana = date('N', strtotime($fecha));

        $horarios = $this->db
            ->where('id_usuario',  $id_usuario)
            ->where('id_sede',     $id_sede)
            ->where('dia_semana',  $dia_semana)
            ->where('activo',      1)
            ->get('horarios_medico')
            ->result();

        if (empty($horarios)) {
            return [];
        }

        $turnos_ocupados = $this->db->select('DATE_FORMAT(fecha_hora, "%H:%i") AS hora')
            ->where('id_usuario_med', $id_usuario)
            ->where('id_sede',        $id_sede)
            ->where('DATE(fecha_hora)', $fecha)
            ->where_in('estado', ['confirmado', 'en_espera', 'en_atencion'])
            ->get('turnos')
            ->result();

        $horas_ocupadas = array_column($turnos_ocupados, 'hora');

        $slots = [];
        foreach ($horarios as $horario) {
            $inicio = strtotime($fecha . ' ' . $horario->hora_inicio);
            $fin    = strtotime($fecha . ' ' . $horario->hora_fin);

            while ($inicio < $fin) {
                $hora_slot = date('H:i', $inicio);
                $slots[] = [
                    'hora'       => $hora_slot,
                    'disponible' => !in_array($hora_slot, $horas_ocupadas),
                ];
                $inicio += 30 * 60;
            }
        }

        return $slots;
    }

    public function obtenerTurnosDelDia($id_sede, $fecha, $id_medico = null)
    {
        $this->db->select('
            t.id_turno,
            TIME(t.fecha_hora) AS hora,
            CONCAT(pp.nombre, " ", pp.apellido) AS paciente,
            pp.dni,
            CONCAT(pu.nombre, " ", pu.apellido) AS medico,
            t.estado,
            t.motivo
        ');
        $this->db->from('turnos t');
        $this->db->join('pacientes pa',  't.id_paciente    = pa.id_paciente');
        $this->db->join('personas pp',   'pa.id_persona    = pp.id_persona');
        $this->db->join('usuarios u',    't.id_usuario_med = u.id_usuario');
        $this->db->join('personas pu',   'u.id_persona     = pu.id_persona');
        $this->db->where('t.id_sede',        $id_sede);
        $this->db->where('DATE(t.fecha_hora)', $fecha);

        if ($id_medico) {
            $this->db->where('t.id_usuario_med', $id_medico);
        }

        $this->db->order_by('t.fecha_hora', 'ASC');
        return $this->db->get()->result();
    }

    public function asignarTurno($id_usuario_med, $id_sede, $id_paciente, $fecha_hora, $motivo, $id_usuario_crea)
    {
        $this->db->trans_start();

        $ocupado = $this->db->query(
            'SELECT id_turno FROM turnos
             WHERE id_usuario_med = ?
             AND id_sede = ?
             AND fecha_hora = ?
             AND estado IN ("confirmado","en_espera","en_atencion")
             FOR UPDATE',
            [$id_usuario_med, $id_sede, $fecha_hora]
        )->row();

        if ($ocupado) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->insert('turnos', [
            'id_paciente'     => $id_paciente,
            'id_usuario_med'  => $id_usuario_med,
            'id_sede'         => $id_sede,
            'id_usuario_crea' => $id_usuario_crea,
            'fecha_hora'      => $fecha_hora,
            'estado'          => 'confirmado',
            'motivo'          => $motivo,
        ]);

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function cambiarEstado($id_turno, $estado)
    {
        $this->db->where('id_turno', $id_turno);
        return $this->db->update('turnos', ['estado' => $estado]);
    }

    public function obtenerMedicoDeSede($id_sede)
    {
        $this->db->select('u.id_usuario, CONCAT(p.nombre, " ", p.apellido) AS nombre_completo');
        $this->db->from('usuarios u');
        $this->db->join('personas p', 'u.id_persona = p.id_persona');
        $this->db->join('horarios_medico hm', 'u.id_usuario = hm.id_usuario');
        $this->db->where('u.id_rol',   4);
        $this->db->where('u.activo',   1);
        $this->db->where('hm.id_sede', $id_sede);
        $this->db->group_by('u.id_usuario');
        $this->db->order_by('p.apellido', 'ASC');
        return $this->db->get()->result();
    }
}