<?php

class AdminController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        
        // Verificar se o usuário está logado
        if (!$this->getCurrentUserId()) {
            $this->redirect('/auth/login');
            return;
        }
        
        // Para simplificar, qualquer usuário logado pode acessar
        // Em produção, você pode adicionar verificação de role/permissão
    }

    public function syncTools()
    {
        // Funcionalidade de sync removida - sistema agora usa apenas SQLite
        $this->view('admin/sync_disabled', [
            'message' => 'Funcionalidade de sincronização foi removida. O sistema agora utiliza apenas SQLite.',
            'title' => 'Sincronização Desabilitada'
        ]);
    }
    
    public function syncStatus()
    {
        // Funcionalidade de sync removida
        if (isset($_GET['json'])) {
            $this->json([
                'success' => false,
                'message' => 'Sincronização foi removida do sistema'
            ]);
            return;
        }
        
        $this->view('admin/sync_disabled', [
            'message' => 'Status de sincronização não está disponível. Sistema usa apenas SQLite.',
            'title' => 'Status de Sincronização Desabilitado'
        ]);
    }
    
    public function syncAction()
    {
        // Todas as ações de sincronização foram removidas
        $this->json([
            'success' => false, 
            'message' => 'Funcionalidades de sincronização foram removidas. Sistema usa apenas SQLite.'
        ], 404);
    }
}