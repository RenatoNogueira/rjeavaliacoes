<?php

class ReportController extends Controller
{
    public function index()
    {
        $this->view('reports/index', [
            'user' => $this->user,
            'csrf_token' => $this->generateCSRF()
        ]);
    }

    public function clients()
    {
        $filters = $this->getFilters();
        $clientModel = new Client();
        
        // Get client statistics
        $stats = $this->getClientStats($clientModel, $filters);
        
        // Get clients list
        $clients = $clientModel->getAllWithFilters($filters);
        
        $this->view('reports/clients', [
            'clients' => $clients,
            'stats' => $stats,
            'filters' => $filters,
            'user' => $this->user,
            'csrf_token' => $this->generateCSRF()
        ]);
    }

    public function appointments()
    {
        $filters = $this->getFilters();
        $appointmentModel = new Appointment();
        
        // Get appointment statistics
        $stats = $this->getAppointmentStats($appointmentModel, $filters);
        
        // Get appointments list
        $appointments = $appointmentModel->getAllWithFilters($filters);
        
        $this->view('reports/appointments', [
            'appointments' => $appointments,
            'stats' => $stats,
            'filters' => $filters,
            'user' => $this->user,
            'csrf_token' => $this->generateCSRF()
        ]);
    }

    public function evaluations()
    {
        $filters = $this->getFilters();
        $evaluationModel = new Evaluation();
        
        // Get evaluation statistics
        $stats = $this->getEvaluationStats($evaluationModel, $filters);
        
        // Get evaluations list
        $evaluations = $evaluationModel->getAllWithFilters($filters);
        
        $this->view('reports/evaluations', [
            'evaluations' => $evaluations,
            'stats' => $stats,
            'filters' => $filters,
            'user' => $this->user,
            'csrf_token' => $this->generateCSRF()
        ]);
    }

    public function dashboard()
    {
        $clientModel = new Client();
        $appointmentModel = new Appointment();
        $evaluationModel = new Evaluation();

        // Get general statistics
        $stats = [
            'total_clients' => $clientModel->getTotalCount(),
            'active_clients' => $clientModel->getActiveCount(),
            'new_clients_this_month' => $clientModel->getNewClientsCount('month'),
            'total_appointments' => $appointmentModel->getTotalCount(),
            'appointments_today' => $appointmentModel->getTodayCount(),
            'appointments_this_week' => $appointmentModel->getThisWeekCount(),
            'appointments_this_month' => $appointmentModel->getThisMonthCount(),
            'total_evaluations' => $evaluationModel->getTotalCount(),
            'evaluations_this_month' => $evaluationModel->getThisMonthCount(),
        ];

        // Get chart data
        $chartData = [
            'appointments_by_month' => $this->getAppointmentsByMonth($appointmentModel),
            'clients_by_month' => $this->getClientsByMonth($clientModel),
            'evaluations_by_type' => $this->getEvaluationsByType($evaluationModel),
        ];

        $this->view('reports/dashboard', [
            'stats' => $stats,
            'chartData' => $chartData,
            'user' => $this->user
        ]);
    }

    public function export()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectWithMessage('/reports', 'error', 'Método inválido');
            return;
        }

        $data = $this->sanitize($_POST);
        $csrfToken = $_POST['csrf_token'] ?? '';

        // Validate CSRF token
        if (!$this->validateCSRF($csrfToken)) {
            $this->redirectWithMessage('/reports', 'error', 'Token de segurança inválido');
            return;
        }

        $type = $data['report_type'] ?? '';
        $format = $data['export_format'] ?? 'pdf';

        switch ($type) {
            case 'clients':
                $this->exportClients($format);
                break;
            case 'appointments':
                $this->exportAppointments($format);
                break;
            case 'evaluations':
                $this->exportEvaluations($format);
                break;
            default:
                $this->redirectWithMessage('/reports', 'error', 'Tipo de relatório inválido');
        }
    }

    private function getFilters()
    {
        return [
            'start_date' => $_GET['start_date'] ?? date('Y-m-01'), // First day of current month
            'end_date' => $_GET['end_date'] ?? date('Y-m-d'), // Today
            'status' => $_GET['status'] ?? '',
            'client_id' => $_GET['client_id'] ?? '',
            'type' => $_GET['type'] ?? ''
        ];
    }

    private function getClientStats($clientModel, $filters)
    {
        return [
            'total' => $clientModel->getTotalCount($filters),
            'active' => $clientModel->getActiveCount($filters),
            'inactive' => $clientModel->getInactiveCount($filters),
            'new_this_period' => $clientModel->getNewCount($filters),
            'by_gender' => $clientModel->getCountByGender($filters),
            'by_age_group' => $clientModel->getCountByAgeGroup($filters)
        ];
    }

    private function getAppointmentStats($appointmentModel, $filters)
    {
        return [
            'total' => $appointmentModel->getTotalCount($filters),
            'confirmed' => $appointmentModel->getByStatus('confirmado', $filters),
            'completed' => $appointmentModel->getByStatus('realizado', $filters),
            'cancelled' => $appointmentModel->getByStatus('cancelado', $filters),
            'pending' => $appointmentModel->getByStatus('agendado', $filters),
            'by_type' => $appointmentModel->getCountByType($filters),
            'by_time' => $appointmentModel->getCountByTimeSlot($filters)
        ];
    }

    private function getEvaluationStats($evaluationModel, $filters)
    {
        return [
            'total' => $evaluationModel->getTotalCount($filters),
            'by_type' => $evaluationModel->getCountByType($filters),
            'average_weight' => $evaluationModel->getAverageWeight($filters),
            'average_height' => $evaluationModel->getAverageHeight($filters),
            'weight_evolution' => $evaluationModel->getWeightEvolution($filters)
        ];
    }

    private function getAppointmentsByMonth($appointmentModel)
    {
        return $appointmentModel->getCountByMonth(12); // Last 12 months
    }

    private function getClientsByMonth($clientModel)
    {
        return $clientModel->getNewClientsByMonth(12); // Last 12 months
    }

    private function getEvaluationsByType($evaluationModel)
    {
        return $evaluationModel->getCountByType();
    }

    private function exportClients($format)
    {
        $filters = $this->getFilters();
        $clientModel = new Client();
        $clients = $clientModel->getAllWithFilters($filters);

        $filename = "relatorio_clientes_" . date('Y-m-d_H-i-s');

        if ($format === 'csv') {
            $this->exportToCSV($clients, $filename . '.csv', [
                'nome' => 'Nome',
                'email' => 'Email',
                'telefone' => 'Telefone',
                'data_nascimento' => 'Data de Nascimento',
                'sexo' => 'Sexo',
                'created_at' => 'Data de Cadastro'
            ]);
        } else {
            $this->exportToPDF($clients, $filename . '.pdf', 'Relatório de Clientes', [
                'nome' => 'Nome',
                'email' => 'Email',
                'telefone' => 'Telefone',
                'data_nascimento' => 'Data de Nascimento',
                'sexo' => 'Sexo',
                'created_at' => 'Data de Cadastro'
            ]);
        }
    }

    private function exportAppointments($format)
    {
        $filters = $this->getFilters();
        $appointmentModel = new Appointment();
        $appointments = $appointmentModel->getAllWithFilters($filters);

        $filename = "relatorio_agendamentos_" . date('Y-m-d_H-i-s');

        if ($format === 'csv') {
            $this->exportToCSV($appointments, $filename . '.csv', [
                'cliente_nome' => 'Cliente',
                'data_agendamento' => 'Data',
                'horario' => 'Horário',
                'tipo' => 'Tipo de Serviço',
                'status' => 'Status',
                'observacoes' => 'Observações'
            ]);
        } else {
            $this->exportToPDF($appointments, $filename . '.pdf', 'Relatório de Agendamentos', [
                'cliente_nome' => 'Cliente',
                'data_agendamento' => 'Data',
                'horario' => 'Horário',
                'tipo' => 'Tipo de Serviço',
                'status' => 'Status'
            ]);
        }
    }

    private function exportEvaluations($format)
    {
        $filters = $this->getFilters();
        $evaluationModel = new Evaluation();
        $evaluations = $evaluationModel->getAllWithFilters($filters);

        $filename = "relatorio_avaliacoes_" . date('Y-m-d_H-i-s');

        if ($format === 'csv') {
            $this->exportToCSV($evaluations, $filename . '.csv', [
                'cliente_nome' => 'Cliente',
                'data_avaliacao' => 'Data',
                'peso' => 'Peso (kg)',
                'altura' => 'Altura (cm)',
                'imc' => 'IMC',
                'tipo_avaliacao' => 'Tipo'
            ]);
        } else {
            $this->exportToPDF($evaluations, $filename . '.pdf', 'Relatório de Avaliações', [
                'cliente_nome' => 'Cliente',
                'data_avaliacao' => 'Data',
                'peso' => 'Peso (kg)',
                'altura' => 'Altura (cm)',
                'imc' => 'IMC',
                'tipo_avaliacao' => 'Tipo'
            ]);
        }
    }

    private function exportToCSV($data, $filename, $columns)
    {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');

        $output = fopen('php://output', 'w');
        
        // BOM for UTF-8
        fputs($output, "\xEF\xBB\xBF");
        
        // Headers
        fputcsv($output, array_values($columns), ';');
        
        // Data
        foreach ($data as $row) {
            $csvRow = [];
            foreach (array_keys($columns) as $key) {
                $csvRow[] = isset($row[$key]) ? $row[$key] : '';
            }
            fputcsv($output, $csvRow, ';');
        }
        
        fclose($output);
        exit;
    }

    private function exportToPDF($data, $filename, $title, $columns)
    {
        // Simple HTML to PDF conversion
        $html = $this->generatePDFContent($data, $title, $columns);
        
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        // For a real implementation, you would use a PDF library like TCPDF or mPDF
        // For now, we'll output HTML that can be converted to PDF
        echo $html;
        exit;
    }

    private function generatePDFContent($data, $title, $columns)
    {
        $html = '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>' . $title . '</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                h1 { color: #2563eb; text-align: center; margin-bottom: 30px; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f8f9fa; font-weight: bold; }
                tr:nth-child(even) { background-color: #f8f9fa; }
                .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <h1>' . $title . '</h1>
            <p>Gerado em: ' . date('d/m/Y H:i:s') . '</p>
            <table>
                <thead>
                    <tr>';
        
        foreach ($columns as $header) {
            $html .= '<th>' . $header . '</th>';
        }
        
        $html .= '</tr>
                </thead>
                <tbody>';
        
        foreach ($data as $row) {
            $html .= '<tr>';
            foreach (array_keys($columns) as $key) {
                $value = isset($row[$key]) ? htmlspecialchars($row[$key]) : '';
                $html .= '<td>' . $value . '</td>';
            }
            $html .= '</tr>';
        }
        
        $html .= '</tbody>
            </table>
            <div class="footer">
                <p>Sistema de Gestão DRM - Relatório gerado automaticamente</p>
            </div>
        </body>
        </html>';
        
        return $html;
    }
}