<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="grid grid-cols-1 lg:grid-cols-2 min-h-screen">
        <!-- Lado Esquerdo: Branding/Imagem -->
        <div class="relative hidden lg:block">
            <div class="absolute inset-0 bg-gradient-to-br from-green-600 via-emerald-600 to-teal-600"></div>
            <div class="relative h-full w-full flex items-center justify-center p-10">
                <div class="max-w-lg text-center text-white">
                    <div class="flex items-center justify-center mb-6">
                        <img src="<?= Router::url('/assets/images/rje.png') ?>" alt="Logo"
                            class="h-30 w-auto drop-shadow-lg" onerror="this.style.display='none'">
                    </div>
                    <h2 class="text-3xl font-extrabold tracking-tight drop-shadow">Sistema de Avaliações Físicas</h2>
                    <p class="mt-3 text-lg text-emerald-100">
                        Gerencie clientes, avaliações, treinos e relatórios em um só lugar. Segurança, praticidade e
                        foco nos resultados.
                    </p>
                    <div class="mt-8 grid grid-cols-3 gap-4 text-sm">
                        <div class="bg-white/10 backdrop-blur rounded-lg p-4">
                            <i class="fas fa-user-friends mb-2"></i>
                            <p>Clientes</p>
                        </div>
                        <div class="bg-white/10 backdrop-blur rounded-lg p-4">
                            <i class="fas fa-heartbeat mb-2"></i>
                            <p>Avaliações</p>
                        </div>
                        <div class="bg-white/10 backdrop-blur rounded-lg p-4">
                            <i class="fas fa-dumbbell mb-2"></i>
                            <p>Treinos</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lado Direito: Formulário de Login -->
        <div class="flex items-center justify-center py-12 px-6 sm:px-8 lg:px-10">
            <div class="w-full max-w-md">
                <div class="text-center lg:text-left lg:hidden mb-8">
                    <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white">Sistema de Avaliações Físicas</h2>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Entre com suas credenciais para acessar o
                        sistema</p>
                </div>

                <?php if (isset($error) && $error): ?>
                <div
                    class="bg-red-100 dark:bg-red-900 border-l-4 border-red-500 text-red-700 dark:text-red-200 p-4 rounded mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <span><?= htmlspecialchars($error) ?></span>
                    </div>
                </div>
                <?php endif; ?>

                <div
                    class="bg-white dark:bg-gray-800 shadow-xl rounded-xl p-8 ring-1 ring-gray-200/70 dark:ring-gray-700/50">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Acessar conta</h3>
                    <form method="POST" class="space-y-5">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                        <div>
                            <label for="username"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Usuário</label>
                            <input id="username" name="username" type="text" autocomplete="username" required
                                class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                placeholder="Digite seu usuário"
                                value="<?= isset($old_data['username']) ? htmlspecialchars($old_data['username']) : '' ?>">
                        </div>

                        <div>
                            <label for="password"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Senha</label>
                            <input id="password" name="password" type="password" autocomplete="current-password"
                                required
                                class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                placeholder="Digite sua senha">
                        </div>

                        <button type="submit"
                            class="w-full inline-flex justify-center items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-3 rounded-lg transition-colors">
                            <i class="fas fa-sign-in-alt"></i>
                            Entrar no Sistema
                        </button>

                        <p class="text-center text-sm text-gray-600 dark:text-gray-400">
                            Não tem uma conta?
                            <a href="<?= Router::url('/auth/register') ?>"
                                class="font-medium text-emerald-700 dark:text-emerald-400 hover:underline">Registre-se
                                aqui</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>