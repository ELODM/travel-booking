<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? APP_NAME ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="<?= APP_URL ?>/css/style.css">
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

    <nav class="bg-gradient-to-r from-orange-400 via-pink-500 to-purple-500 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="<?= APP_URL ?>/" class="text-2xl font-bold flex items-center gap-3">
                    <img src="<?= APP_URL ?>/images/icons/plane.png" alt="TravelEase" class="w-12 h-12 rounded-xl object-cover shadow-md border-2 border-white/40"> 
                    <span class="text-white drop-shadow-md"><?= APP_NAME ?></span>
                </a>

                <div class="hidden md:flex space-x-8">
                    <a href="<?= APP_URL ?>/" class="text-white/90 hover:text-white transition-colors font-medium">Home</a>
                    <a href="<?= APP_URL ?>/hotels" class="text-white/90 hover:text-white transition-colors font-medium">Hotels</a>
                    <a href="<?= APP_URL ?>/flights" class="text-white/90 hover:text-white transition-colors font-medium">Flights</a>
                    <a href="<?= APP_URL ?>/activities" class="text-white/90 hover:text-white transition-colors font-medium">Activities</a>
                    <a href="<?= APP_URL ?>/packages" class="text-white/90 hover:text-white transition-colors font-medium">Packages</a>
                </div>

                <div class="flex items-center space-x-4">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php
                        $userName = $_SESSION['user_name'] ?? 'U';
                        $nameParts = explode(' ', $userName);
                        $initials = '';
                        if (count($nameParts) >= 2) {
                            $initials = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1));
                        } else {
                            $initials = strtoupper(substr($userName, 0, 2));
                        }
                        ?>
                        <span class="text-white/90 text-sm flex items-center gap-2">
                            <span class="w-8 h-8 bg-amber-600 rounded-full flex items-center justify-center text-white font-bold text-xs shadow-md">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
                            </span>
                            <?= ucfirst($_SESSION['user_tier'] ?? 'bronze') ?>
                        </span>
                        <a href="<?= APP_URL ?>/profile" class="text-white/90 hover:text-white flex items-center gap-2 transition-colors">
                            <span class="w-8 h-8 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-white font-bold text-sm border-2 border-white/40">
                                <?= $initials ?>
                            </span>
                            <?= htmlspecialchars($_SESSION['user_name'] ?? 'Profile') ?>
                        </a>
                        <a href="<?= APP_URL ?>/logout" class="bg-white/20 backdrop-blur-sm text-white px-4 py-2 rounded-lg hover:bg-white/30 transition-colors">
                            Logout
                        </a>
                    <?php else: ?>
                        <a href="<?= APP_URL ?>/login" class="text-white/90 hover:text-white transition-colors font-medium">Login</a>
                        <a href="<?= APP_URL ?>/register" class="bg-white text-purple-600 font-semibold px-5 py-2 rounded-lg hover:bg-gray-100 transition-all shadow-md">
                            Sign Up
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        <?php if (isset($flash)): ?>
            <div class="max-w-7xl mx-auto px-4 mt-4">
                <div class="flash-message flash-<?= $flash['type'] ?> fade-in">
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer class="bg-gray-800 text-white py-8 mt-auto">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4 flex items-center gap-2"><?= icon('plane', 'w-6 h-6') ?> <?= APP_NAME ?></h3>
                    <p class="text-gray-400">Your trusted travel partner for hotels, flights, and unforgettable experiences.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="<?= APP_URL ?>/hotels" class="hover:text-white">Hotels</a></li>
                        <li><a href="<?= APP_URL ?>/flights" class="hover:text-white">Flights</a></li>
                        <li><a href="<?= APP_URL ?>/packages" class="hover:text-white">Packages</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Support</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="<?= APP_URL ?>/about" class="hover:text-white">About Us</a></li>
                        <li><a href="<?= APP_URL ?>/contact" class="hover:text-white">Contact</a></li>
                        <li><a href="<?= APP_URL ?>/faq" class="hover:text-white">FAQ</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Contact</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            contact@travelease.com
                        </li>
                        <li class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            +1 234 567 890
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-4 text-center text-gray-400">
                <p>&copy; <?= date('Y') ?> <?= APP_NAME ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="<?= APP_URL ?>/js/main.js"></script>
</body>
</html>