<!DOCTYPE html>
<html lang="pt-BR" class="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - ' : '' ?>Sistema de Avaliações Físicas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script>
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                colors: {
                    primary: {
                        50: '#eff6ff',
                        100: '#dbeafe',
                        200: '#bfdbfe',
                        300: '#93c5fd',
                        400: '#60a5fa',
                        500: '#3b82f6',
                        600: '#2563eb',
                        700: '#1d4ed8',
                        800: '#1e40af',
                        900: '#1e3a8a',
                    },
                    dark: {
                        100: '#f3f4f6',
                        200: '#e5e7eb',
                        300: '#d1d5db',
                        400: '#9ca3af',
                        500: '#6b7280',
                        600: '#4b5563',
                        700: '#374151',
                        800: '#1f2937',
                        900: '#111827',
                    }
                },
                fontFamily: {
                    'sans': ['Inter', 'ui-sans-serif', 'system-ui']
                }
            }
        }
    }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
    <?php include __DIR__ . '/styles.css';
    ?>
    </style>
</head>

<body class="bg-gray-100 dark:bg-dark-900 text-gray-800 dark:text-gray-200 transition-colors duration-300">

    <?php if (isset($user) && $user): ?>
    <!-- Header with Navigation -->
    <header
        class="bg-white dark:bg-dark-800 shadow-md dark:shadow-dark-700/50 sticky top-0 z-30 transition-colors duration-300">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <!-- Logo -->
            <div class="flex items-center">
                <img src="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/assets/images/rje.png" alt="Logo claro"
                    class="h-10 w-40 object-contain dark:hidden">
                <img src="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/assets/images/rje_branco.png"
                    alt="Logo escuro" class="h-10 w-40 object-contain hidden dark:block">
            </div>

            <!-- Mobile Menu Button -->
            <button id="menu-toggle"
                class="md:hidden text-gray-700 dark:text-gray-300 focus:outline-none p-1 rounded-md hover:bg-gray-100 dark:hover:bg-dark-700 transition-colors"
                aria-label="Abrir menu">
                <i class="fas fa-bars text-xl"></i>
            </button>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex space-x-1">
                <a href="<?= Router::url('/dashboard') ?>"
                    class="px-4 py-2 text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 rounded-md transition-colors flex items-center gap-2 font-medium">
                    <i class="fas fa-home w-5 text-center"></i> Dashboard
                </a>
                <a href="<?= Router::url('/clients') ?>"
                    class="px-4 py-2 text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 rounded-md transition-colors flex items-center gap-2 font-medium">
                    <i class="fas fa-users w-5 text-center"></i> Clientes
                </a>
                <a href="<?= Router::url('/evaluations') ?>"
                    class="px-4 py-2 text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 rounded-md transition-colors flex items-center gap-2 font-medium">
                    <i class="fas fa-clipboard-check w-5 text-center"></i> Avaliações
                </a>
                <a href="<?= Router::url('/appointments') ?>"
                    class="px-4 py-2 text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 rounded-md transition-colors flex items-center gap-2 font-medium">
                    <i class="fas fa-calendar-alt w-5 text-center"></i> Agendamentos
                </a>
                <a href="<?= Router::url('/workouts') ?>"
                    class="px-4 py-2 text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 rounded-md transition-colors flex items-center gap-2 font-medium">
                    <i class="fas fa-dumbbell w-5 text-center"></i> Treinos
                </a>
            </nav>

            <div class="flex items-center gap-4">
                <!-- Alerts -->
                <div class="relative">
                    <button id="alerts-toggle"
                        class="p-2 rounded-md text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-dark-700 transition-colors relative"
                        aria-label="Notificações">
                        <i class="fas fa-bell text-lg"></i>
                        <span id="alerts-badge"
                            class="hidden absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-bold">0</span>
                    </button>
                    <div id="alerts-dropdown"
                        class="hidden absolute right-0 mt-2 w-96 bg-white dark:bg-dark-800 rounded-md shadow-lg py-1 z-50 border border-gray-200 dark:border-dark-700 max-h-96 overflow-y-auto">
                        <div class="px-4 py-2 border-b border-gray-200 dark:border-dark-700">
                            <h3 class="font-semibold text-gray-800 dark:text-gray-200">Notificações</h3>
                        </div>
                        <div id="alerts-content" class="p-2">
                            <div class="text-center py-4 text-gray-500 dark:text-gray-400">
                                <i class="fas fa-bell-slash text-2xl mb-2"></i>
                                <p>Nenhuma notificação</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Theme Toggle -->
                <button id="theme-toggle"
                    class="p-2 rounded-md text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-dark-700 transition-colors"
                    aria-label="Alternar tema">
                    <i id="theme-icon" class="fas fa-moon text-lg"></i>
                </button>

                <!-- User Menu -->
                <div class="relative">
                    <button id="user-menu"
                        class="flex items-center space-x-2 focus:outline-none p-1 rounded-md hover:bg-gray-100 dark:hover:bg-dark-700 transition-colors"
                        aria-label="Menu do usuário">
                        <?php if ($user->foto): ?>
                        <img src="/DRM/public/uploads/<?= htmlspecialchars($user->foto) ?>" alt=" Foto do usuário"
                            class="h-8 w-8 rounded-full object-cover border-2 border-gray-200 dark:border-dark-600">
                        <?php else: ?>
                        <div
                            class="h-8 w-8 bg-gray-100 dark:bg-dark-700 rounded-full flex items-center justify-center border-2 border-gray-200 dark:border-dark-600">
                            <i class="fas fa-user text-gray-400 dark:text-gray-500"></i>
                        </div>
                        <?php endif; ?>
                        <span
                            class="text-gray-700 dark:text-gray-300 font-medium hidden lg:block"><?= htmlspecialchars($user->username) ?></span>
                        <i class="fas fa-chevron-down text-gray-500 dark:text-gray-400 text-xs"></i>
                    </button>
                    <div id="user-menu-dropdown"
                        class="hidden absolute right-0 mt-2 w-48 bg-white dark:bg-dark-800 rounded-md shadow-lg py-1 z-50 border border-gray-200 dark:border-dark-700">
                        <a href="<?= Router::url('/settings') ?>"
                            class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700 transition-colors flex items-center gap-2">
                            <i class="fas fa-cog w-4 text-center"></i> Configurações
                        </a>
                        <div class="border-t border-gray-200 dark:border-dark-700 my-1"></div>
                        <a href="<?= Router::url('/auth/logout') ?>"
                            class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700 transition-colors flex items-center gap-2">
                            <i class="fas fa-sign-out-alt w-4 text-center"></i> Sair
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <nav id="mobile-menu"
            class="hidden md:hidden absolute top-full left-0 w-full bg-white dark:bg-dark-800 shadow-md border-t border-gray-200 dark:border-dark-700 py-2">
            <a href="<?= Router::url('/dashboard') ?>"
                class="block py-3 px-6 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700 transition-colors flex items-center gap-3">
                <i class="fas fa-home w-5 text-center"></i> Dashboard
            </a>
            <a href="<?= Router::url('/clients') ?>"
                class="block py-3 px-6 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700 transition-colors flex items-center gap-3">
                <i class="fas fa-users w-5 text-center"></i> Clientes
            </a>
            <a href="<?= Router::url('/evaluations') ?>"
                class="block py-3 px-6 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700 transition-colors flex items-center gap-3">
                <i class="fas fa-clipboard-check w-5 text-center"></i> Avaliações
            </a>
            <a href="<?= Router::url('/appointments') ?>"
                class="block py-3 px-6 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700 transition-colors flex items-center gap-3">
                <i class="fas fa-calendar-alt w-5 text-center"></i> Agendamentos
            </a>
            <a href="<?= Router::url('/workouts') ?>"
                class="block py-3 px-6 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700 transition-colors flex items-center gap-3">
                <i class="fas fa-dumbbell w-5 text-center"></i> Treinos
            </a>
        </nav>
    </header>
    <?php endif; ?>

    <!-- Flash Messages -->
    <?php if (isset($flash_message) && $flash_message): ?>
    <div class="container mx-auto px-4 pt-4">
        <div class="alert alert-<?= $flash_message['type'] ?> mb-4 p-4 rounded-lg">
            <?= htmlspecialchars($flash_message['message']) ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main>
        <?= $content ?? '' ?>
    </main>

    <!-- Footer -->
    <footer
        class="bg-white dark:bg-dark-800 border-t border-gray-200 dark:border-dark-700 mt-12 transition-colors duration-300">
        <div class="container mx-auto px-4 py-6 text-center text-gray-600 dark:text-gray-400">
            <p>&copy; <?= date('Y') ?> Sistema de Avaliações Físicas. Versão 2.0.0</p>
        </div>
    </footer>

    <!-- Global Scripts -->
    <script src="<?= Router::url('/public/js/global-modals.js') ?>"></script>

    <!-- // Scripts -->
    <script>
    // Theme Toggle Functionality
    const themeToggle = document.getElementById('theme-toggle');
    const themeIcon = document.getElementById('theme-icon');
    const htmlElement = document.documentElement;

    // Get saved theme from localStorage or default to 'light'
    const currentTheme = localStorage.getItem('theme') || 'light';
    htmlElement.classList.remove('light', 'dark');
    htmlElement.classList.add(currentTheme);

    // Update icon based on current theme
    function updateThemeIcon(theme) {
        if (theme === 'dark') {
            themeIcon.classList.remove('fa-moon');
            themeIcon.classList.add('fa-sun');
        } else {
            themeIcon.classList.remove('fa-sun');
            themeIcon.classList.add('fa-moon');
        }
    }

    // Initialize icon
    updateThemeIcon(currentTheme);

    // Theme toggle event listener
    themeToggle?.addEventListener('click', function() {
        const currentTheme = htmlElement.classList.contains('dark') ? 'dark' : 'light';
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

        // Update HTML class
        htmlElement.classList.remove('light', 'dark');
        htmlElement.classList.add(newTheme);

        // Save to localStorage
        localStorage.setItem('theme', newTheme);

        // Update icon
        updateThemeIcon(newTheme);
    });

    // Mobile menu toggle
    document.getElementById('menu-toggle')?.addEventListener('click', function() {
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenu.classList.toggle('hidden');

        const icon = this.querySelector('i');
        if (mobileMenu.classList.contains('hidden')) {
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        } else {
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-times');
        }
    });

    // User menu toggle
    document.getElementById('user-menu')?.addEventListener('click', function() {
        const dropdown = document.getElementById('user-menu-dropdown');
        dropdown.classList.toggle('hidden');
    });

    // Alerts toggle
    document.getElementById('alerts-toggle')?.addEventListener('click', function() {
        const dropdown = document.getElementById('alerts-dropdown');
        dropdown.classList.toggle('hidden');
    });

    // Close dropdowns when clicking outside
    document.addEventListener('click', function(event) {
        const userMenu = document.getElementById('user-menu');
        const dropdown = document.getElementById('user-menu-dropdown');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuToggle = document.getElementById('menu-toggle');
        const alertsToggle = document.getElementById('alerts-toggle');
        const alertsDropdown = document.getElementById('alerts-dropdown');

        if (userMenu && !userMenu.contains(event.target)) {
            dropdown?.classList.add('hidden');
        }

        if (alertsToggle && !alertsToggle.contains(event.target) && !alertsDropdown?.contains(event.target)) {
            alertsDropdown?.classList.add('hidden');
        }

        if (menuToggle && !menuToggle.contains(event.target) && !mobileMenu?.contains(event.target)) {
            mobileMenu?.classList.add('hidden');
            const icon = menuToggle.querySelector('i');
            icon?.classList.remove('fa-times');
            icon?.classList.add('fa-bars');
        }
    });

    // Theme toggle
    document.getElementById('themeToggle')?.addEventListener('click', function() {
        const html = document.documentElement;
        html.classList.toggle('dark');

        // Save preference
        localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
    });

    // Load theme preference
    if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.classList.add('dark');
    }

    // Alerts System
    class AlertsSystem {
        constructor() {
            this.alertsContent = document.getElementById('alerts-content');
            this.alertsBadge = document.getElementById('alerts-badge');
            this.alertsToggle = document.getElementById('alerts-toggle');

            if (this.alertsContent && this.alertsBadge && this.alertsToggle) {
                this.init();
            }
        }

        init() {
            // Load alerts on page load
            this.loadAlerts();

            // Check for new alerts every 30 seconds
            setInterval(() => {
                this.loadAlerts();
            }, 30000);
        }

        async loadAlerts() {
            try {
                const response = await fetch('<?= Router::url("/dashboard/alerts") ?>');
                const data = await response.json();

                if (data.success) {
                    this.updateAlertsDisplay(data.alerts, data.count);
                }
            } catch (error) {
                console.error('Erro ao carregar alertas:', error);
            }
        }

        updateAlertsDisplay(alerts, count) {
            // Update badge
            if (count > 0) {
                this.alertsBadge.textContent = count;
                this.alertsBadge.classList.remove('hidden');
                this.alertsToggle.classList.add('animate-pulse');
            } else {
                this.alertsBadge.classList.add('hidden');
                this.alertsToggle.classList.remove('animate-pulse');
            }

            // Update content
            if (alerts.length === 0) {
                this.alertsContent.innerHTML = `
                    <div class="text-center py-4 text-gray-500 dark:text-gray-400">
                        <i class="fas fa-bell-slash text-2xl mb-2"></i>
                        <p>Nenhuma notificação</p>
                    </div>
                `;
            } else {
                this.alertsContent.innerHTML = alerts.map(alert => this.createAlertHTML(alert)).join('');
            }
        }

        createAlertHTML(alert) {
            const priorityClass = alert.priority === 'high' ? 'border-l-red-500 bg-red-50 dark:bg-red-900/20' :
                alert.priority === 'medium' ? 'border-l-yellow-500 bg-yellow-50 dark:bg-yellow-900/20' :
                'border-l-blue-500 bg-blue-50 dark:bg-blue-900/20';

            const iconClass = alert.type === 'pending' ? 'fa-clock text-amber-600' :
                alert.type === 'today' ? 'fa-calendar-check text-green-600' :
                'fa-calendar-alt text-blue-600';

            const date = new Date(alert.data);
            const formattedDate = date.toLocaleDateString('pt-BR') + ' ' + date.toLocaleTimeString('pt-BR', {
                hour: '2-digit',
                minute: '2-digit'
            });

            return `
                <div class="p-3 mb-2 border-l-4 ${priorityClass} rounded-r-md">
                    <div class="flex items-start space-x-3">
                        <i class="fas ${iconClass} mt-1"></i>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-800 dark:text-gray-200">${alert.title}</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">${alert.message}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">${formattedDate}</p>
                        </div>
                    </div>
                </div>
            `;
        }
    }

    // Initialize alerts system when page loads
    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('alerts-content')) {
            new AlertsSystem();
        }
    });
    </script>

    <?= isset($scripts) ? $scripts : '' ?>

</body>

</html>