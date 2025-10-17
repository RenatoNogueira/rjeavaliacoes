<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Ajustar Layout</h1>
        <div class="flex items-center space-x-3">
            <span class="text-sm text-gray-500 dark:text-gray-400">Versão 2.0.0</span>
        </div>
    </div>

    <!-- Card principal com informações -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6 dark:bg-gray-800 transition-colors duration-200">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <div class="h-16 w-16 rounded-full bg-blue-100 dark:bg-blue-900/20 flex items-center justify-center">
                    <i class="fas fa-tools text-2xl text-blue-600 dark:text-blue-400"></i>
                </div>
            </div>
            <div class="ml-4">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-2">
                    Página de Ajuste de Layout
                </h2>
                <p class="text-gray-600 dark:text-gray-400">
                    Esta é uma página de exemplo criada para manter a mesma estrutura visual do sistema DRM.
                    Aqui você pode implementar funcionalidades de ajuste e configuração do layout.
                </p>
            </div>
        </div>
    </div>

    <!-- Grid com cards de informações -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        <!-- Card 1 -->
        <div class="bg-white rounded-lg shadow-md p-6 dark:bg-gray-800 transition-colors duration-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Layout Responsivo</h3>
                <i class="fas fa-mobile-alt text-blue-600 dark:text-blue-400 text-xl"></i>
            </div>
            <p class="text-gray-600 dark:text-gray-400 text-sm">
                Sistema otimizado para dispositivos móveis e desktop com design responsivo.
            </p>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-lg shadow-md p-6 dark:bg-gray-800 transition-colors duration-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Tema Escuro</h3>
                <i class="fas fa-moon text-purple-600 dark:text-purple-400 text-xl"></i>
            </div>
            <p class="text-gray-600 dark:text-gray-400 text-sm">
                Suporte completo ao modo escuro para melhor experiência noturna.
            </p>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-lg shadow-md p-6 dark:bg-gray-800 transition-colors duration-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Componentes</h3>
                <i class="fas fa-puzzle-piece text-green-600 dark:text-green-400 text-xl"></i>
            </div>
            <p class="text-gray-600 dark:text-gray-400 text-sm">
                Interface modular com componentes reutilizáveis e consistentes.
            </p>
        </div>
    </div>

    <!-- Seção de ações -->
    <div class="bg-white rounded-lg shadow-md p-6 dark:bg-gray-800 transition-colors duration-200">
        <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">Ações Disponíveis</h3>

        <div class="flex flex-wrap gap-3">
            <a href="<?= Router::url('/dashboard') ?>"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200 inline-flex items-center">
                <i class="fas fa-home mr-2"></i> Ir para Dashboard
            </a>

            <a href="<?= Router::url('/clients') ?>"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200 inline-flex items-center">
                <i class="fas fa-users mr-2"></i> Ver Clientes
            </a>

            <a href="<?= Router::url('/settings') ?>"
                class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200 inline-flex items-center">
                <i class="fas fa-cog mr-2"></i> Configurações
            </a>

            <button type="button" onclick="toggleTheme()"
                class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200 inline-flex items-center">
                <i class="fas fa-adjust mr-2"></i> Alternar Tema
            </button>
        </div>
    </div>

    <!-- Informações do sistema -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-6">
            <h4 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3">Informações Técnicas</h4>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-gray-400">Framework CSS:</span>
                    <span class="text-gray-800 dark:text-gray-200">Tailwind CSS</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-gray-400">Ícones:</span>
                    <span class="text-gray-800 dark:text-gray-200">Font Awesome 6</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-gray-400">Arquitetura:</span>
                    <span class="text-gray-800 dark:text-gray-200">MVC</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-gray-400">PHP Version:</span>
                    <span class="text-gray-800 dark:text-gray-200"><?= PHP_VERSION ?></span>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-6">
            <h4 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3">Navegação Rápida</h4>
            <div class="space-y-2">
                <a href="<?= Router::url('/evaluations') ?>"
                    class="flex items-center text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm">
                    <i class="fas fa-clipboard-check w-5 mr-2"></i> Avaliações
                </a>
                <a href="<?= Router::url('/appointments') ?>"
                    class="flex items-center text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm">
                    <i class="fas fa-calendar-alt w-5 mr-2"></i> Agendamentos
                </a>
                <a href="<?= Router::url('/workouts') ?>"
                    class="flex items-center text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm">
                    <i class="fas fa-dumbbell w-5 mr-2"></i> Treinos
                </a>
                <a href="<?= Router::url('/reports') ?>"
                    class="flex items-center text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm">
                    <i class="fas fa-chart-bar w-5 mr-2"></i> Relatórios
                </a>
            </div>
        </div>
    </div>
</div>

<script>
// Função para alternar tema
function toggleTheme() {
    const html = document.documentElement;
    html.classList.toggle('dark');

    // Salvar preferência
    localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');

    // Mostrar feedback visual
    const btn = event.target.closest('button');
    const icon = btn.querySelector('i');

    // Animação simples
    icon.classList.add('fa-spin');
    setTimeout(() => {
        icon.classList.remove('fa-spin');
    }, 500);
}
</script>