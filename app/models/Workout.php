<?php

class Workout extends Model
{
    protected static $table = 'treinos';

    protected $fillable = [
        'nome',
        'cliente_id',
        'avaliacao_id',
        'usuario_id',
        'objetivo',
        'treino',
        'duracao',
        'dias_semana',
        'observacoes',
        'data_inicio',
        'data_fim'
    ];

    /**
     * Busca todos os treinos de um usuário
     */
    public static function findByUser($userId)
    {
        static::initDb();
        $stmt = static::$db->prepare("
            SELECT t.*,
                   c.nome as cliente_nome,
                   c.foto as cliente_foto,
                   a.imc,
                   a.percentual_gordura
            FROM treinos t
            INNER JOIN clientes c ON t.cliente_id = c.id
            LEFT JOIN avaliacoes a ON t.avaliacao_id = a.id
            WHERE t.usuario_id = :usuario_id
            ORDER BY t.created_at DESC
        ");
        $stmt->bindValue(':usuario_id', $userId, SQLITE3_INTEGER);
        $result = $stmt->execute();

        $workouts = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $workouts[] = $row; // Retornar array em vez de objeto para compatibilidade com a view
        }

        return $workouts;
    }

    /**
     * Busca treinos de um cliente específico
     */
    public static function findByClient($clientId, $userId)
    {
        static::initDb();
        $stmt = static::$db->prepare("
            SELECT t.*, a.data_avaliacao, a.imc, a.percentual_gordura
            FROM treinos t
            LEFT JOIN avaliacoes a ON t.avaliacao_id = a.id
            WHERE t.cliente_id = :cliente_id AND t.usuario_id = :usuario_id
            ORDER BY t.created_at DESC
        ");
        $stmt->bindValue(':cliente_id', $clientId, SQLITE3_INTEGER);
        $stmt->bindValue(':usuario_id', $userId, SQLITE3_INTEGER);
        $result = $stmt->execute();

        $workouts = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $workouts[] = new static($row);
        }

        return $workouts;
    }

    /**
     * Busca treino com dados do cliente e avaliação
     */
    public static function findWithDetails($id)
    {
        static::initDb();
        $stmt = static::$db->prepare("
            SELECT t.*,
                   c.nome as cliente_nome, c.foto as cliente_foto, c.sexo as cliente_sexo,
                   c.data_nascimento, c.telefone, c.email,
                   a.data_avaliacao, a.peso, a.altura, a.imc, a.percentual_gordura,
                   a.massa_magra, a.massa_gorda, a.circunferencia_abdominal, a.rcq
            FROM treinos t
            INNER JOIN clientes c ON t.cliente_id = c.id
            LEFT JOIN avaliacoes a ON t.avaliacao_id = a.id
            WHERE t.id = :id
        ");
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $result = $stmt->execute();
        $data = $result->fetchArray(SQLITE3_ASSOC);

        return $data ? $data : null; // Retornar array em vez de objeto
    }

    /**
     * Verifica se já existe um treino para uma avaliação específica
     */
    public static function existsForEvaluation($evaluationId, $userId)
    {
        static::initDb();
        $stmt = static::$db->prepare("
            SELECT COUNT(*) as count
            FROM treinos
            WHERE avaliacao_id = :avaliacao_id AND usuario_id = :usuario_id
        ");
        $stmt->bindValue(':avaliacao_id', $evaluationId, SQLITE3_INTEGER);
        $stmt->bindValue(':usuario_id', $userId, SQLITE3_INTEGER);
        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        return $row['count'] > 0;
    }

    /**
     * Busca treino pela avaliação
     */
    public static function findByEvaluation($evaluationId, $userId)
    {
        static::initDb();
        $stmt = static::$db->prepare("
            SELECT t.*, c.nome as cliente_nome
            FROM treinos t
            INNER JOIN clientes c ON t.cliente_id = c.id
            WHERE t.avaliacao_id = :avaliacao_id AND t.usuario_id = :usuario_id
            ORDER BY t.created_at DESC
            LIMIT 1
        ");
        $stmt->bindValue(':avaliacao_id', $evaluationId, SQLITE3_INTEGER);
        $stmt->bindValue(':usuario_id', $userId, SQLITE3_INTEGER);
        $result = $stmt->execute();
        $data = $result->fetchArray(SQLITE3_ASSOC);

        return $data ? new static($data) : null;
    }

    /**
     * Gera sugestão de treino baseada na avaliação física
     */
    public static function generateSuggestion($evaluation, $clientGender = null)
    {
        $suggestion = "";
        $imc = $evaluation['imc'] ?? 0;
        $bodyFatPercentage = $evaluation['percentual_gordura'] ?? 0;
        $rcq = $evaluation['rcq'] ?? 0;

        // Baseado no IMC
        if ($imc > 30) {
            $suggestion = "🔥 TREINO PARA OBESIDADE (IMC > 30)\n\n";
            $suggestion .= "📋 FOCO PRINCIPAL:\n";
            $suggestion .= "• Exercícios aeróbicos de baixo impacto\n";
            $suggestion .= "• Priorizar queima de gordura e condicionamento cardiovascular\n\n";

            $suggestion .= "💪 PROGRAMA SUGERIDO:\n";
            $suggestion .= "• 5 sessões por semana, 30-45 minutos cada\n";
            $suggestion .= "• Caminhada, bicicleta estacionária, elíptico, natação\n";
            $suggestion .= "• Musculação leve 2-3x/semana (foco em técnica e mobilidade)\n";
            $suggestion .= "• Exercícios funcionais e de mobilidade articular\n\n";

            $suggestion .= "⚠️ CUIDADOS ESPECIAIS:\n";
            $suggestion .= "• Evitar exercícios de alto impacto\n";
            $suggestion .= "• Monitorar frequência cardíaca (60-70% FCM)\n";
            $suggestion .= "• Progressão gradual da intensidade\n";
        } elseif ($imc > 25) {
            $suggestion = "⚡ TREINO PARA SOBREPESO (IMC 25-30)\n\n";
            $suggestion .= "📋 ESTRATÉGIA:\n";
            $suggestion .= "• Combinação equilibrada de cardio e musculação\n";
            $suggestion .= "• Foco em composição corporal e condicionamento\n\n";

            $suggestion .= "💪 PROGRAMA SUGERIDO:\n";
            $suggestion .= "• 3-4 dias de musculação (treino em circuito inicial)\n";
            $suggestion .= "• 2-3 dias de cardio moderado (30-45 min)\n";
            $suggestion .= "• Exercícios compostos para maior gasto calórico\n";
            $suggestion .= "• HIIT 1-2x por semana (conforme condicionamento)\n\n";

            $suggestion .= "🎯 DIVISÃO SUGERIDA:\n";
            $suggestion .= "• Segunda: Corpo inteiro + cardio leve\n";
            $suggestion .= "• Terça: Cardio moderado\n";
            $suggestion .= "• Quarta: Membros superiores + core\n";
            $suggestion .= "• Quinta: Cardio + flexibilidade\n";
            $suggestion .= "• Sexta: Membros inferiores + cardio leve\n";
        } else {
            $suggestion = "💪 TREINO PARA NORMOPESO/HIPERTROFIA (IMC < 25)\n\n";
            $suggestion .= "📋 OBJETIVO:\n";
            $suggestion .= "• Foco em hipertrofia muscular e ganho de força\n";
            $suggestion .= "• Melhoria da composição corporal\n\n";

            $suggestion .= "💪 PROGRAMA SUGERIDO:\n";
            $suggestion .= "• Divisão ABC ou ABCD (4-5x/semana)\n";
            $suggestion .= "• Treinos de 45-60 minutos\n";
            $suggestion .= "• Foco em exercícios compostos + isoladores\n\n";

            $suggestion .= "🎯 DIVISÃO ABC SUGERIDA:\n";
            $suggestion .= "• A: PUSH (Peito, ombros, tríceps)\n";
            $suggestion .= "  - Supino, desenvolvimento, paralela, tríceps\n";
            $suggestion .= "• B: PULL (Costas, bíceps, posterior de ombro)\n";
            $suggestion .= "  - Puxada, remada, bíceps, face pull\n";
            $suggestion .= "• C: LEGS (Pernas, glúteos, panturrilha)\n";
            $suggestion .= "  - Agachamento, leg press, afundo, panturrilha\n\n";

            $suggestion .= "🏃 CARDIO:\n";
            $suggestion .= "• Opcional: 2-3x/semana (20-30 min)\n";
            $suggestion .= "• Preferencialmente pós-treino ou em dias separados\n";
        }

        // Ajustes baseados em percentual de gordura
        if ($bodyFatPercentage > 25) {
            $suggestion .= "\n🚨 OBSERVAÇÃO - % GORDURA ELEVADO:\n";
            $suggestion .= "• Incluir mais atividades aeróbicas\n";
            $suggestion .= "• Controle nutricional rigoroso é fundamental\n";
            $suggestion .= "• Considerar periodização com fases de cutting\n";
        } elseif ($bodyFatPercentage > 0 && $bodyFatPercentage < 10) {
            $suggestion .= "\n💡 OBSERVAÇÃO - % GORDURA BAIXO:\n";
            $suggestion .= "• Reduzir volume de cardio\n";
            $suggestion .= "• Priorizar hipertrofia e ganho de massa\n";
            $suggestion .= "• Atenção especial à recuperação\n";
        }

        // Ajustes baseados em RCQ (risco cardiovascular)
        if ($rcq > 0) {
            $isHighRisk = false;
            if ($clientGender === 'masculino' && $rcq >= 0.95) {
                $isHighRisk = true;
            } elseif ($clientGender === 'feminino' && $rcq >= 0.80) {
                $isHighRisk = true;
            }

            if ($isHighRisk) {
                $suggestion .= "\n⚠️ ALERTA - RCQ ELEVADO (Risco Cardiovascular):\n";
                $suggestion .= "• Monitoramento rigoroso da intensidade\n";
                $suggestion .= "• Aquecimento e desaquecimento prolongados\n";
                $suggestion .= "• Evitar exercícios muito intensos inicialmente\n";
                $suggestion .= "• Considerar acompanhamento médico\n";
            }
        }

        $suggestion .= "\n\n📝 RECOMENDAÇÕES GERAIS:\n";
        $suggestion .= "• Sempre realizar aquecimento (5-10 min)\n";
        $suggestion .= "• Respeitar os intervalos de descanso\n";
        $suggestion .= "• Progressão gradual das cargas\n";
        $suggestion .= "• Hidratação adequada durante o treino\n";
        $suggestion .= "• Sono de qualidade (7-9 horas/noite)\n";
        $suggestion .= "• Acompanhamento nutricional recomendado\n";

        return $suggestion;
    }

    /**
     * Retorna status do treino baseado nas datas
     */
    public function getStatus()
    {
        $now = date('Y-m-d');
        $startDate = $this->data_inicio;
        $endDate = $this->data_fim;

        if (!$endDate) {
            return $now >= $startDate ? 'ativo' : 'agendado';
        }

        if ($now < $startDate) {
            return 'agendado';
        } elseif ($now >= $startDate && $now <= $endDate) {
            return 'ativo';
        } else {
            return 'finalizado';
        }
    }

    /**
     * Retorna classe CSS para o status
     */
    public function getStatusClass()
    {
        $status = $this->getStatus();
        switch ($status) {
            case 'ativo':
                return 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300';
            case 'agendado':
                return 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300';
            case 'finalizado':
                return 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300';
            default:
                return 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300';
        }
    }

    /**
     * Retorna texto formatado do status
     */
    public function getStatusText()
    {
        $status = $this->getStatus();
        switch ($status) {
            case 'ativo':
                return 'Ativo';
            case 'agendado':
                return 'Agendado';
            case 'finalizado':
                return 'Finalizado';
            default:
                return 'Indefinido';
        }
    }

    /**
     * Obter exercícios do treino
     */
    public function getExercises()
    {
        require_once __DIR__ . '/WorkoutExercise.php';
        return WorkoutExercise::findByWorkout($this->id);
    }

    /**
     * Adicionar exercício ao treino
     */
    public function addExercise($exerciseId, $data = [])
    {
        require_once __DIR__ . '/WorkoutExercise.php';
        return WorkoutExercise::addToWorkout($this->id, $exerciseId, $data);
    }

    /**
     * Remover exercício do treino
     */
    public function removeExercise($exerciseId)
    {
        require_once __DIR__ . '/WorkoutExercise.php';
        return WorkoutExercise::removeFromWorkout($this->id, $exerciseId);
    }

    /**
     * Obter estatísticas do treino
     */
    public function getWorkoutStats()
    {
        require_once __DIR__ . '/WorkoutExercise.php';
        return WorkoutExercise::getWorkoutStats($this->id);
    }

    /**
     * Gerar treino automático baseado na avaliação
     */
    public function generateAutoWorkout($evaluation = null)
    {
        require_once __DIR__ . '/WorkoutExercise.php';

        $criteria = [
            'categoria' => 'forca',
            'nivel' => 'iniciante',
            'num_exercicios' => 8
        ];

        if ($evaluation) {
            $imc = $evaluation['imc'] ?? 0;

            // Ajustar critérios baseado no IMC
            if ($imc > 30) {
                $criteria['categoria'] = 'cardio';
                $criteria['nivel'] = 'iniciante';
                $criteria['num_exercicios'] = 6;
            } elseif ($imc > 25) {
                $criteria['categoria'] = 'forca';
                $criteria['nivel'] = 'iniciante';
                $criteria['num_exercicios'] = 8;
            } else {
                $criteria['categoria'] = 'forca';
                $criteria['nivel'] = 'intermediario';
                $criteria['num_exercicios'] = 10;
            }
        }

        return WorkoutExercise::generateAutoWorkout($this->id, $criteria);
    }
}