<?php
/**
 * Under Construction Placeholder — AFMS
 */
declare(strict_types=1);
require_once __DIR__ . '/../bootstrap.php';
require_login();

$feature = htmlspecialchars($_GET['feature'] ?? 'This feature', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Under Construction — AFMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="h-full flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100 text-center p-8">
        
        <div class="mb-6 inline-block bg-amber-50 rounded-full p-6 ring-8 ring-amber-50/50">
            <img src="<?= BASE_URL ?>/assets/img/cat_construction.png" alt="Under Construction Cat" class="w-40 h-40 object-cover rounded-full shadow-inner border-4 border-amber-200">
        </div>

        <h1 class="text-2xl font-extrabold text-slate-800 mb-2">Pardon our dust!</h1>
        <p class="text-slate-500 mb-8 leading-relaxed">
            <span class="font-semibold text-brand-600"><?= $feature ?></span> is currently under development. Our team of highly trained cats is working hard to bring this feature to life. Please check back later!
        </p>

        <button onclick="window.history.back()" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-semibold py-3 px-6 rounded-xl transition-colors inline-flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Go Back
        </button>

    </div>

</body>
</html>
