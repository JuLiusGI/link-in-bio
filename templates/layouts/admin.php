<?php
declare(strict_types=1);

/**
 * Admin Layout Template
 * 
 * Provides consistent layout for all admin pages.
 * 
 * Required variables:
 * - $pageTitle: string - Page title
 * - $content: string - Page content HTML (use output buffering)
 * 
 * Optional variables:
 * - $username: string - Current user's username
 */

$username = $username ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Admin') ?> - Link in Bio</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Custom Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        },
                        dark: {
                            800: '#1e293b',
                            900: '#0f172a',
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #1e293b; }
        ::-webkit-scrollbar-thumb { background: #475569; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #64748b; }
    </style>
</head>
<body class="bg-dark-900 text-gray-100 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-dark-800 border-b border-gray-700 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-primary-400 to-primary-600 rounded-xl flex items-center justify-center">
                        <i data-lucide="link" class="w-5 h-5 text-white"></i>
                    </div>
                    <span class="text-xl font-bold">Link in Bio</span>
                </div>
                
                <!-- User Menu -->
                <div class="flex items-center gap-4">
                    <a href="../?u=<?= htmlspecialchars($username) ?>" 
                       target="_blank"
                       class="text-sm text-gray-400 hover:text-white flex items-center gap-2 transition-colors">
                        <i data-lucide="external-link" class="w-4 h-4"></i>
                        View Profile
                    </a>
                    <div class="flex items-center gap-2 text-sm">
                        <i data-lucide="user" class="w-4 h-4 text-gray-400"></i>
                        <span class="text-gray-300"><?= htmlspecialchars($username) ?></span>
                    </div>
                    <a href="logout.php" 
                       class="text-sm text-red-400 hover:text-red-300 flex items-center gap-2 transition-colors">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar & Main Content -->
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-dark-800 border-r border-gray-700 min-h-[calc(100vh-4rem)] p-4 hidden md:block">
            <nav class="space-y-2">
                <a href="index.php" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700/50 hover:text-white transition-all <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'bg-primary-600/20 text-primary-400 border border-primary-600/30' : '' ?>">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    Dashboard
                </a>
                <a href="profile.php" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700/50 hover:text-white transition-all <?= basename($_SERVER['PHP_SELF']) === 'profile.php' ? 'bg-primary-600/20 text-primary-400 border border-primary-600/30' : '' ?>">
                    <i data-lucide="user-circle" class="w-5 h-5"></i>
                    Edit Profile
                </a>
                <a href="links.php" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700/50 hover:text-white transition-all <?= basename($_SERVER['PHP_SELF']) === 'links.php' ? 'bg-primary-600/20 text-primary-400 border border-primary-600/30' : '' ?>">
                    <i data-lucide="link-2" class="w-5 h-5"></i>
                    Manage Links
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6 md:p-8">
            <div class="max-w-4xl mx-auto">
                <?= $content ?? '' ?>
            </div>
        </main>
    </div>

    <!-- Footer Credit -->
    <footer class="text-center py-4 text-gray-500 text-xs border-t border-gray-800">
        Built by <span class="text-primary-400 font-medium">Julius Pelegrino</span> • Practice Project 2026
    </footer>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
