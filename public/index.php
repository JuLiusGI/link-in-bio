<?php
declare(strict_types=1);

/**
 * Public Profile Page
 * 
 * Displays user profile by username slug.
 * Usage: index.php?u=username
 */

// Include required files
require_once __DIR__ . '/../src/controllers/ProfileController.php';
require_once __DIR__ . '/../src/controllers/LinkController.php';

// Get username from URL
$username = $_GET['u'] ?? '';

if (empty($username)) {
    // Show landing page or redirect to admin
    header('Location: admin/login.php');
    exit;
}

// Get profile
$profileController = new ProfileController();
$profile = $profileController->getPublicProfile($username);

if (!$profile) {
    // Profile not found
    http_response_code(404);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Profile Not Found</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://unpkg.com/lucide@latest"></script>
    </head>
    <body class="bg-slate-900 min-h-screen flex items-center justify-center">
        <div class="text-center">
            <div class="w-24 h-24 mx-auto mb-6 bg-slate-800 rounded-full flex items-center justify-center">
                <i data-lucide="user-x" class="w-12 h-12 text-slate-600"></i>
            </div>
            <h1 class="text-2xl font-bold text-white mb-2">Profile Not Found</h1>
            <p class="text-slate-400 mb-6">The user @<?= htmlspecialchars($username) ?> doesn't exist.</p>
            <a href="admin/login.php" class="text-sky-400 hover:text-sky-300 text-sm">
                Create your own profile →
            </a>
        </div>
        <script>lucide.createIcons();</script>
    </body>
    </html>
    <?php
    exit;
}

// Get links
$linkController = new LinkController();
$links = $linkController->getLinks((int)$profile['id']);

// Render public profile
include __DIR__ . '/../templates/layouts/public.php';
