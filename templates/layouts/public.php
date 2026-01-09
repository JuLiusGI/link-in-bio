<?php
declare(strict_types=1);

/**
 * Public Profile Layout
 * 
 * Modern, responsive layout for public profile pages.
 * 
 * Required variables:
 * - $profile: array - Profile data
 * - $links: array - User's links
 */

$profile = $profile ?? null;
$links = $links ?? [];
$profilePic = $profile['profile_pic'] ?? null;
$fullName = $profile['full_name'] ?? 'Unknown';
$bio = $profile['bio'] ?? '';
$username = $profile['username'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($fullName) ?> - Links</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?= htmlspecialchars(substr($bio, 0, 160)) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($fullName) ?>">
    <meta property="og:description" content="<?= htmlspecialchars(substr($bio, 0, 160)) ?>">
    <meta property="og:type" content="profile">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-out forwards',
                        'slide-up': 'slideUp 0.5s ease-out forwards',
                    }
                }
            }
        }
    </script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .link-card {
            animation: slideUp 0.5s ease-out forwards;
            opacity: 0;
        }
        
        .link-card:nth-child(1) { animation-delay: 0.1s; }
        .link-card:nth-child(2) { animation-delay: 0.15s; }
        .link-card:nth-child(3) { animation-delay: 0.2s; }
        .link-card:nth-child(4) { animation-delay: 0.25s; }
        .link-card:nth-child(5) { animation-delay: 0.3s; }
        .link-card:nth-child(6) { animation-delay: 0.35s; }
        .link-card:nth-child(7) { animation-delay: 0.4s; }
        .link-card:nth-child(8) { animation-delay: 0.45s; }
        
        /* Gradient background animation */
        .bg-animated {
            background: linear-gradient(-45deg, #0f172a, #1e293b, #0c4a6e, #0f172a);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
        }
        
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        /* Glassmorphism card */
        .glass-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="bg-animated min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Profile Card -->
        <div class="glass-card rounded-3xl p-8 text-center animate-fade-in">
            <!-- Profile Picture -->
            <div class="relative inline-block mb-6">
                <?php if ($profilePic): ?>
                    <img src="assets/uploads/<?= htmlspecialchars($profilePic) ?>" 
                         alt="<?= htmlspecialchars($fullName) ?>"
                         class="w-28 h-28 rounded-full object-cover border-4 border-primary-400/30 shadow-lg shadow-primary-500/20">
                <?php else: ?>
                    <div class="w-28 h-28 rounded-full bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center border-4 border-primary-400/30 shadow-lg shadow-primary-500/20">
                        <span class="text-4xl font-bold text-white">
                            <?= strtoupper(substr($fullName, 0, 1)) ?>
                        </span>
                    </div>
                <?php endif; ?>
                
                <!-- Online indicator -->
                <div class="absolute bottom-1 right-1 w-5 h-5 bg-green-500 rounded-full border-3 border-dark-800"></div>
            </div>
            
            <!-- Name -->
            <h1 class="text-2xl font-bold text-white mb-2">
                <?= htmlspecialchars($fullName) ?>
            </h1>
            
            <!-- Username -->
            <p class="text-gray-400 text-sm mb-4">
                @<?= htmlspecialchars($username) ?>
            </p>
            
            <!-- Bio -->
            <?php if ($bio): ?>
                <p class="text-gray-300 text-sm leading-relaxed mb-8 max-w-sm mx-auto">
                    <?= nl2br(htmlspecialchars($bio)) ?>
                </p>
            <?php endif; ?>
            
            <!-- Links -->
            <div class="space-y-3">
                <?php if (empty($links)): ?>
                    <p class="text-gray-500 py-8">No links added yet</p>
                <?php else: ?>
                    <?php foreach ($links as $link): ?>
                        <a href="<?= htmlspecialchars($link['url']) ?>" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="link-card block w-full px-6 py-4 bg-white/5 hover:bg-white/10 border border-white/10 hover:border-primary-400/50 rounded-xl text-white font-medium transition-all duration-300 hover:scale-[1.02] hover:shadow-lg hover:shadow-primary-500/10 group">
                            <div class="flex items-center justify-between">
                                <span><?= htmlspecialchars($link['label']) ?></span>
                                <i data-lucide="arrow-up-right" class="w-5 h-5 text-gray-400 group-hover:text-primary-400 transition-colors"></i>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="text-center mt-8 space-y-1">
            <p class="text-gray-500 text-xs">
                Powered by <span class="text-primary-400">Link in Bio</span>
            </p>
            <p class="text-gray-600 text-xs">
                Built by <span class="text-gray-400">Julius Pelegrino</span>
            </p>
        </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
