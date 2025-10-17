<?php

class DashboardController extends Controller
{
    public function index()
    {
        $userId = $this->getCurrentUserId();
        
        // Get statistics
        $totalClients = count(Client::whereUserId($userId));
        $totalEvaluations = count(Evaluation::whereUserId($userId));
        $totalAppointments = count(Appointment::getByStatus($userId, 'pendente'));
        $totalWorkouts = count(Workout::findByUser($userId));
        
        // Get recent evaluations with client info
        $recentEvaluations = Evaluation::getWithFilters(['usuario_id' => $userId], 5, 0);
        
        // Get upcoming appointments
        $upcomingAppointments = Appointment::getUpcoming($userId, 10);
        
        // Get today's date
        date_default_timezone_set('America/Sao_Paulo');
        $currentDate = $this->formatPortugueseDate(new DateTime());
        
        // Get chart data
        $weightEvolutionData = $this->getWeightEvolutionData($userId);
        $imcDistributionData = $this->getIMCDistributionData($userId);
        
        // Get alerts
        $alerts = Appointment::getAlertsForUser($userId);
        $alertsCount = count($alerts);
        
        // Sync removed - using only SQLite now
        $syncStatus = null;
        
        $this->view('dashboard/index', [
            'totalClients' => $totalClients,
            'totalEvaluations' => $totalEvaluations,
            'totalAppointments' => $totalAppointments,
            'totalWorkouts' => $totalWorkouts,
            'recentEvaluations' => $recentEvaluations,
            'upcomingAppointments' => $upcomingAppointments,
            'currentDate' => $currentDate,
            'weightEvolutionData' => $weightEvolutionData,
            'imcDistributionData' => $imcDistributionData,
            'syncStatus' => $syncStatus,
            'alerts' => $alerts,
            'alertsCount' => $alertsCount
        ]);
    }

    public function chartData()
    {
        $userId = $this->getCurrentUserId();
        $type = $_GET['type'] ?? 'weight';
        $clientId = $_GET['client_id'] ?? null;
        
        if ($clientId) {
            // Get evolution data for specific client
            $data = Evaluation::getEvolutionData($clientId, $type === 'weight' ? 'peso' : 'imc');
        } else {
            // Get general data for dashboard charts
            $data = $this->getGeneralChartData($userId, $type);
        }
        
        $this->json($data);
    }
    
    public function getAlerts()
    {
        $userId = $this->getCurrentUserId();
        $alerts = Appointment::getAlertsForUser($userId);
        
        $this->json([
            'alerts' => $alerts,
            'count' => count($alerts),
            'success' => true
        ]);
    }

    private function getGeneralChartData($userId, $type)
    {
        if ($type === 'weight') {
            return $this->getWeightEvolutionData($userId);
        } elseif ($type === 'imc') {
            return $this->getIMCDistributionData($userId);
        }
        
        return ['labels' => [], 'data' => []];
    }
    
    private function getWeightEvolutionData($userId)
    {
        // Buscar dados de peso dos últimos 6 meses das avaliações do usuário
        $db = Database::getInstance();
        $query = "SELECT 
                    DATE(a.data_avaliacao) as data,
                    AVG(a.peso) as peso_medio
                  FROM avaliacoes a 
                  INNER JOIN clientes c ON a.cliente_id = c.id 
                  WHERE c.usuario_id = :usuario_id 
                    AND a.peso IS NOT NULL 
                    AND a.data_avaliacao >= date('now', '-6 months')
                  GROUP BY DATE(a.data_avaliacao)
                  ORDER BY a.data_avaliacao ASC";
        
        $stmt = $db->prepare($query);
        $stmt->bindValue(':usuario_id', $userId, SQLITE3_INTEGER);
        $result = $stmt->execute();
        
        $labels = [];
        $data = [];
        
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $date = new DateTime($row['data']);
            $labels[] = $date->format('M/y');
            $data[] = round($row['peso_medio'], 1);
        }
        
        // Se não houver dados, retornar exemplo
        if (empty($labels)) {
            return [
                'labels' => ['Sem dados'],
                'data' => [0]
            ];
        }
        
        return ['labels' => $labels, 'data' => $data];
    }
    
    private function getIMCDistributionData($userId)
    {
        // Buscar distribuição de IMC das últimas avaliações dos clientes
        $db = Database::getInstance();
        $query = "SELECT a.imc
                  FROM avaliacoes a 
                  INNER JOIN clientes c ON a.cliente_id = c.id 
                  WHERE c.usuario_id = :usuario_id 
                    AND a.imc IS NOT NULL 
                    AND a.imc > 0
                  ORDER BY a.data_avaliacao DESC";
        
        $stmt = $db->prepare($query);
        $stmt->bindValue(':usuario_id', $userId, SQLITE3_INTEGER);
        $result = $stmt->execute();
        
        $categories = [
            'Abaixo do peso' => 0,  // IMC < 18.5
            'Peso normal' => 0,     // IMC 18.5-24.9
            'Sobrepeso' => 0,       // IMC 25-29.9
            'Obesidade' => 0        // IMC >= 30
        ];
        
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $imc = floatval($row['imc']);
            
            if ($imc < 18.5) {
                $categories['Abaixo do peso']++;
            } elseif ($imc < 25) {
                $categories['Peso normal']++;
            } elseif ($imc < 30) {
                $categories['Sobrepeso']++;
            } else {
                $categories['Obesidade']++;
            }
        }
        
        $labels = array_keys($categories);
        $data = array_values($categories);
        
        // Se não houver dados, retornar exemplo
        if (array_sum($data) === 0) {
            return [
                'labels' => ['Sem dados'],
                'data' => [0]
            ];
        }
        
        return ['labels' => $labels, 'data' => $data];
    }
    
    protected function formatPortugueseDate($dateTime)
    {
        $months = [
            'January' => 'Janeiro',
            'February' => 'Fevereiro', 
            'March' => 'Março',
            'April' => 'Abril',
            'May' => 'Maio',
            'June' => 'Junho',
            'July' => 'Julho',
            'August' => 'Agosto',
            'September' => 'Setembro',
            'October' => 'Outubro',
            'November' => 'Novembro',
            'December' => 'Dezembro'
        ];
        
        $days = [
            'Sunday' => 'Domingo',
            'Monday' => 'Segunda-feira',
            'Tuesday' => 'Terça-feira', 
            'Wednesday' => 'Quarta-feira',
            'Thursday' => 'Quinta-feira',
            'Friday' => 'Sexta-feira',
            'Saturday' => 'Sábado'
        ];
        
        $englishDate = $dateTime->format('l, F j, Y');
        $portugueseDate = str_replace(array_keys($days), array_values($days), $englishDate);
        $portugueseDate = str_replace(array_keys($months), array_values($months), $portugueseDate);
        
        return $portugueseDate;
    }
}
