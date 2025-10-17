<?php

require_once __DIR__ . '/../../config/DatabaseManager.php';

/**
 * SyncModel - Model com Sincronização Automática
 * 
 * Extende o Model base para suportar sincronização automática
 * entre SQLite e MySQL.
 */
abstract class SyncModel extends Model
{
    protected static $dbManager;
    
    public function __construct($attributes = [])
    {
        parent::__construct($attributes);
        if (!static::$dbManager) {
            static::$dbManager = DatabaseManager::getInstance();
            static::$db = static::$dbManager->getPrimaryConnection();
            static::$db->exec('PRAGMA foreign_keys = ON');
        }
    }

    /**
     * Salvar com sincronização automática
     */
    public function save()
    {
        $isUpdate = isset($this->attributes['id']) && $this->attributes['id'];
        $operation = $isUpdate ? 'update' : 'insert';
        
        // Adicionar timestamps
        if (!$isUpdate) {
            $this->attributes['created_at'] = date('Y-m-d H:i:s');
        }
        $this->attributes['updated_at'] = date('Y-m-d H:i:s');
        
        // Executar operação normal
        $result = parent::save();
        
        // Se salvou com sucesso, sincronizar
        if ($result && static::$dbManager->getSyncStats()['sync_enabled']) {
            $this->syncRecord($operation);
        }
        
        return $result;
    }

    /**
     * Deletar com sincronização automática
     */
    public function delete()
    {
        if (!isset($this->attributes['id'])) {
            return false;
        }
        
        $id = $this->attributes['id'];
        $result = parent::delete();
        
        // Se deletou com sucesso, sincronizar
        if ($result && static::$dbManager->getSyncStats()['sync_enabled']) {
            $this->syncRecord('delete', ['id' => $id]);
        }
        
        return $result;
    }

    /**
     * Deletar por ID com sincronização automática
     */
    public static function destroy($id)
    {
        $result = parent::destroy($id);
        
        // Se deletou com sucesso, sincronizar
        if ($result && static::$dbManager && static::$dbManager->getSyncStats()['sync_enabled']) {
            static::syncRecordStatic('delete', ['id' => $id]);
        }
        
        return $result;
    }

    /**
     * Sincronizar registro atual
     */
    private function syncRecord($operation, $customData = null)
    {
        $tableName = static::$table;
        $data = $customData ?: $this->attributes;
        
        static::$dbManager->syncQuery(
            $tableName,
            $operation,
            '', // SQL não é necessário para sync queue
            [],
            $data
        );
    }

    /**
     * Sincronizar registro (método estático)
     */
    private static function syncRecordStatic($operation, $data)
    {
        $tableName = static::$table;
        
        static::$dbManager->syncQuery(
            $tableName,
            $operation,
            '', // SQL não é necessário para sync queue
            [],
            $data
        );
    }

    /**
     * Buscar dados com suporte a fallback MySQL
     */
    public static function findWithFallback($id)
    {
        // Tentar buscar no SQLite primeiro
        $record = static::find($id);
        
        if (!$record && static::$dbManager) {
            $mysqlConnection = static::$dbManager->getSecondaryConnection();
            if ($mysqlConnection) {
                try {
                    $stmt = $mysqlConnection->prepare("SELECT * FROM " . static::$table . " WHERE id = :id");
                    $stmt->execute(['id' => $id]);
                    $data = $stmt->fetch();
                    
                    if ($data) {
                        return new static($data);
                    }
                } catch (Exception $e) {
                    // Log error but continue with null result
                    error_log("Erro ao buscar no MySQL: " . $e->getMessage());
                }
            }
        }
        
        return $record;
    }

    /**
     * Sincronização manual de um registro específico
     */
    public function syncToMySQL()
    {
        if (!static::$dbManager || !static::$dbManager->getSyncStats()['sync_enabled']) {
            throw new Exception('Sincronização não está habilitada');
        }
        
        $this->syncRecord('update');
        static::$dbManager->processSyncQueue();
        
        return true;
    }

    /**
     * Verificar se sincronização está ativa
     */
    public static function isSyncEnabled()
    {
        return static::$dbManager && static::$dbManager->getSyncStats()['sync_enabled'];
    }

    /**
     * Obter estatísticas de sincronização
     */
    public static function getSyncStats()
    {
        return static::$dbManager ? static::$dbManager->getSyncStats() : null;
    }

    /**
     * Forçar processamento da queue de sincronização
     */
    public static function processSync()
    {
        if (static::$dbManager) {
            static::$dbManager->processSyncQueue();
        }
    }

    /**
     * Executar sincronização completa
     */
    public static function fullSync()
    {
        if (!static::$dbManager) {
            throw new Exception('DatabaseManager não está disponível');
        }
        
        return static::$dbManager->fullSync();
    }
}