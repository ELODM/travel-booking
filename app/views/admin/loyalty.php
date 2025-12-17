<?php
?>

<h1 class="text-3xl font-bold mb-8">Loyalty Program Settings</h1>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold mb-6">Program Settings</h2>

        <form action="<?= APP_URL ?>/admin/loyalty" method="POST">
            <?= Auth::csrfField() ?>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Points per Euro spent</label>
                <input 
                    type="number" 
                    name="points_per_euro" 
                    value="<?= $settings['points_per_euro'] ?? 10 ?>"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                    min="1"
                >
                <p class="text-gray-500 text-sm mt-1">How many points users earn per €1 spent</p>
            </div>

            <h3 class="font-semibold mb-3 border-t pt-4">Tier Thresholds (points needed)</h3>
            
            <div class="grid grid-cols-3 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">🥈 Silver</label>
                    <input 
                        type="number" 
                        name="silver_threshold" 
                        value="<?= $settings['silver_threshold'] ?? 1000 ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">🥇 Gold</label>
                    <input 
                        type="number" 
                        name="gold_threshold" 
                        value="<?= $settings['gold_threshold'] ?? 5000 ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">💎 Platinum</label>
                    <input 
                        type="number" 
                        name="platinum_threshold" 
                        value="<?= $settings['platinum_threshold'] ?? 15000 ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                    >
                </div>
            </div>

            <h3 class="font-semibold mb-3 border-t pt-4">Tier Discounts (%)</h3>
            
            <div class="grid grid-cols-4 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">🥉 Bronze</label>
                    <input 
                        type="number" 
                        name="bronze_discount" 
                        value="<?= $settings['bronze_discount'] ?? 0 ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                        min="0" max="100"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">🥈 Silver</label>
                    <input 
                        type="number" 
                        name="silver_discount" 
                        value="<?= $settings['silver_discount'] ?? 5 ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                        min="0" max="100"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">🥇 Gold</label>
                    <input 
                        type="number" 
                        name="gold_discount" 
                        value="<?= $settings['gold_discount'] ?? 10 ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                        min="0" max="100"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">💎 Platinum</label>
                    <input 
                        type="number" 
                        name="platinum_discount" 
                        value="<?= $settings['platinum_discount'] ?? 15 ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                        min="0" max="100"
                    >
                </div>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Save Settings
            </button>
        </form>
    </div>

        <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold mb-6">Rewards Catalog</h2>

        <?php if (empty($rewards)): ?>
            <p class="text-gray-500">No rewards configured yet.</p>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($rewards as $reward): ?>
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <h3 class="font-semibold"><?= htmlspecialchars($reward['name']) ?></h3>
                            <p class="text-sm text-gray-500"><?= htmlspecialchars($reward['description']) ?></p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-blue-600"><?= number_format($reward['points_cost']) ?> pts</p>
                            <p class="text-sm <?= $reward['is_active'] ? 'text-green-600' : 'text-red-600' ?>">
                                <?= $reward['is_active'] ? 'Active' : 'Inactive' ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>