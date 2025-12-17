<?php
?>

<div class="min-h-screen flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-lg shadow-lg p-8">
                        <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Welcome Back</h1>
                <p class="text-gray-600 mt-2">Login to your <?= APP_NAME ?> account</p>
            </div>

                        <?php if (!empty($errors)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

                        <form action="<?= APP_URL ?>/login" method="POST">
                <?= Auth::csrfField() ?>

                <div class="mb-4">
                    <label for="email" class="block text-gray-700 font-medium mb-2">Email Address</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email"
                        value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="john@example.com"
                        required
                    >
                </div>

                <div class="mb-6">
                    <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Your password"
                        required
                    >
                </div>

                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="mr-2">
                        <span class="text-gray-600 text-sm">Remember me</span>
                    </label>
                    <a href="#" class="text-blue-600 text-sm hover:underline">Forgot password?</a>
                </div>

                <button 
                    type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition"
                >
                    Login
                </button>
            </form>

                        <div class="text-center mt-6">
                <p class="text-gray-600">
                    Don't have an account? 
                    <a href="<?= APP_URL ?>/register" class="text-blue-600 hover:underline">Sign up here</a>
                </p>
            </div>

                        <div class="mt-8 pt-6 border-t border-gray-200">
                <p class="text-center text-gray-500 text-sm mb-3">Join our Loyalty Program</p>
                <div class="flex justify-center space-x-4 text-xs">
                    <span class="px-2 py-1 bg-orange-100 text-orange-700 rounded">🥉 Bronze</span>
                    <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded">🥈 Silver</span>
                    <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded">🥇 Gold</span>
                    <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded">💎 Platinum</span>
                </div>
            </div>
        </div>
    </div>
</div>