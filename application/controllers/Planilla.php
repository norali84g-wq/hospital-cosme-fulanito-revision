<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Planilla extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->model('PlanillaModel');
        $this->verificarSesion();
    }

    private function verificarSesion()
    {
        if (!$this->session->userdata('logueado')) {
            redirect(site_url('auth'));
        }
    }

    public function index()
    {
        $id_sede          = $this->session->userdata('id_sede');
        $id_turno_laboral = $this->input->get('turno') ?? 2;
        $fecha            = $this->input->get('fecha') ?? date('Y-m-d');

        $personal = $this->PlanillaModel->obtenerPersonalDelTurno($id_sede, $id_turno_laboral);

        $personal_con_estado = [];
        foreach ($personal as $empleado) {
            $planilla = $this->PlanillaModel->obtenerEstadoPlanilla(
                $empleado->id_usuario,
                $fecha,
                $id_turno_laboral
            );
            $empleado->estado        = $planilla ? $planilla->estado : 'presente';
            $empleado->observaciones = $planilla ? $planilla->observaciones : '';
            $personal_con_estado[]   = $empleado;
        }

        $datos['sede']             = $this->session->userdata('nombre_sede');
        $datos['id_sede']          = $id_sede;
        $datos['modulo_activo']    = 'planilla';
        $datos['nombre_usuario']   = $this->session->userdata('nombre');
        $datos['apellido_usuario'] = $this->session->userdata('apellido');
        $datos['rol_usuario']      = $this->session->userdata('rol');
        $datos['personal']         = $personal_con_estado;
        $datos['turnos_laborales'] = $this->PlanillaModel->obtenerTurnosLaborales();
        $datos['turno_activo']     = $id_turno_laboral;
        $datos['fecha']            = $fecha;

        $this->load->view('layouts/header',  $datos);
        $this->load->view('layouts/sidebar', $datos);
        $this->load->view('planilla/index',  $datos);
        $this->load->view('layouts/footer');
    }

    public function guardar()
    {
        $id_sede          = $this->session->userdata('id_sede');
        $id_turno_laboral = $this->input->post('id_turno_laboral');
        $fecha            = $this->input->post('fecha');
        $personal         = $this->input->post('personal');

        foreach ($personal as $id_usuario => $datos_empleado) {
            $datos = [
                'id_usuario'       => $id_usuario,
                'id_sede'          => $id_sede,
                'fecha'            => $fecha,
                'id_turno_laboral' => $id_turno_laboral,
                'estado'           => $datos_empleado['estado'],
                'observaciones'    => $datos_empleado['observaciones'] ?? '',
                'id_usuario_carga' => $this->session->userdata('id_usuario'),
            ];
            $this->PlanillaModel->guardarAsistencia($datos);
        }

        $this->session->set_flashdata('mensaje_exito', 'Planilla guardada correctamente.');
        redirect(site_url('planilla?turno=' . $id_turno_laboral . '&fecha=' . $fecha));
    }
    public function exportar()
{
    $id_sede          = $this->session->userdata('id_sede');
    $id_turno_laboral = $this->input->get('turno') ?? 2;
    $fecha            = $this->input->get('fecha') ?? date('Y-m-d');

    $personal = $this->PlanillaModel->obtenerPersonalDelTurno($id_sede, $id_turno_laboral);
    $personal_con_estado = [];
    foreach ($personal as $empleado) {
        $planilla = $this->PlanillaModel->obtenerEstadoPlanilla(
            $empleado->id_usuario, $fecha, $id_turno_laboral
        );
        $empleado->estado        = $planilla ? $planilla->estado : 'presente';
        $empleado->observaciones = $planilla ? $planilla->observaciones : '';
        $personal_con_estado[]   = $empleado;
    }

    $sede        = $this->session->userdata('nombre_sede');
    $turno_nombre = isset($personal_con_estado[0]) ? $personal_con_estado[0]->turno : 'Turno';
    $fecha_format = date('d/m/Y', strtotime($fecha));

    require_once APPPATH . '../vendor/tecnickcom/tcpdf/tcpdf.php';

    $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8');
    $pdf->SetCreator('Hospital Cosme Fulanito');
    $pdf->SetAuthor('Hospital Cosme Fulanito');
    $pdf->SetTitle('Planilla de personal');
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    $pdf->SetMargins(15, 15, 15);
    $pdf->AddPage();

    $pdf->SetFont('helvetica', 'B', 16);
    $pdf->Cell(0, 10, 'Hospital Cosme Fulanito', 0, 1, 'C');
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 8, 'Planilla de personal — ' . $sede, 0, 1, 'C');
    $pdf->SetFont('helvetica', '', 10);
    $pdf->Cell(0, 6, $turno_nombre . ' — ' . $fecha_format, 0, 1, 'C');
    $pdf->Ln(5);

    $pdf->SetFillColor(26, 39, 68);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetFont('helvetica', 'B', 9);
    $pdf->Cell(80, 8, 'Empleado',      1, 0, 'C', true);
    $pdf->Cell(50, 8, 'Rol',           1, 0, 'C', true);
    $pdf->Cell(50, 8, 'Estado',        1, 0, 'C', true);
    $pdf->Cell(80, 8, 'Observaciones', 1, 1, 'C', true);

    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('helvetica', '', 9);
    $fill = false;
    foreach ($personal_con_estado as $empleado) {
        $pdf->SetFillColor($fill ? 240 : 255, $fill ? 242 : 255, $fill ? 245 : 255);
        $pdf->Cell(80, 7, $empleado->nombre_completo,                    1, 0, 'L', $fill);
        $pdf->Cell(50, 7, ucfirst($empleado->rol),                       1, 0, 'L', $fill);
        $pdf->Cell(50, 7, ucfirst(str_replace('_', ' ', $empleado->estado)), 1, 0, 'C', $fill);
        $pdf->Cell(80, 7, $empleado->observaciones,                      1, 1, 'L', $fill);
        $fill = !$fill;
    }

    $pdf->Ln(5);
    $pdf->SetFont('helvetica', 'I', 8);
    $pdf->Cell(0, 6, 'Total de empleados: ' . count($personal_con_estado), 0, 1, 'L');
    $pdf->Cell(0, 6, 'Generado el: ' . date('d/m/Y H:i'), 0, 1, 'L');

    $nombre_archivo = 'planilla_' . $sede . '_' . $fecha . '.pdf';
    $pdf->Output($nombre_archivo, 'D');
}

public function exportar_excel()
{
    $id_sede          = $this->session->userdata('id_sede');
    $id_turno_laboral = $this->input->get('turno') ?? 2;
    $fecha            = $this->input->get('fecha') ?? date('Y-m-d');
    $sede             = $this->session->userdata('nombre_sede');

    $personal = $this->PlanillaModel->obtenerPersonalDelTurno($id_sede, $id_turno_laboral);
    $personal_con_estado = [];
    foreach ($personal as $empleado) {
        $planilla = $this->PlanillaModel->obtenerEstadoPlanilla(
            $empleado->id_usuario, $fecha, $id_turno_laboral
        );
        $empleado->estado        = $planilla ? $planilla->estado : 'presente';
        $empleado->observaciones = $planilla ? $planilla->observaciones : '';
        $personal_con_estado[]   = $empleado;
    }

    $nombre_archivo = 'planilla_' . $sede . '_' . $fecha . '.csv';

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $nombre_archivo . '"');

    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    fputcsv($output, ['Hospital Cosme Fulanito — Planilla de personal']);
    fputcsv($output, ['Sede: ' . $sede]);
    fputcsv($output, ['Fecha: ' . date('d/m/Y', strtotime($fecha))]);
    fputcsv($output, []);
    fputcsv($output, ['Empleado', 'Rol', 'Estado', 'Observaciones']);

    foreach ($personal_con_estado as $empleado) {
        fputcsv($output, [
            $empleado->nombre_completo,
            ucfirst($empleado->rol),
            ucfirst(str_replace('_', ' ', $empleado->estado)),
            $empleado->observaciones,
        ]);
    }

    fputcsv($output, []);
    fputcsv($output, ['Total empleados: ' . count($personal_con_estado)]);
    fputcsv($output, ['Generado: ' . date('d/m/Y H:i')]);

    fclose($output);
    exit;
}
}