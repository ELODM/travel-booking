<?php

$tierColors = [
    'bronze' => 'from-orange-400 to-orange-600',
    'silver' => 'from-gray-400 to-gray-600',
    'gold' => 'from-yellow-400 to-yellow-600',
    'platinum' => 'from-purple-400 to-purple-600'
];
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Loyalty Rewards</h1>

        <div class="bg-gradient-to-r <?= $tierColors[$user['tier']] ?> rounded-2xl p-6 text-white mb-8">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-white/80">Your Points Balance</p>
                <p class="text-4xl font-bold"><?= number_format($user['points']) ?> points</p>
            </div>
            <div class="text-right">
                <p class="text-white/80">Current Tier</p>
                <p class="text-2xl font-bold"><?= ucfirst($user['tier']) ?></p>
            </div>
        </div>
    </div>

        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-semibold mb-6">Tier Benefits</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <?php foreach ($tierBenefits as $tier => $info): ?>
                <div class="p-4 rounded-lg border-2 <?= $user['tier'] === $tier ? 'border-blue-500 bg-blue-50' : 'border-gray-200' ?>">
                    <div class="text-center mb-4">
                        <?= icon($tier, 'w-12 h-12 mx-auto') ?>
                        <h3 class="font-semibold text-lg mt-2"><?= ucfirst($tier) ?></h3>
                        <p class="text-sm text-gray-500">
                            <?= $tier === 'bronze' ? '0' : number_format($thresholds[$tier]) ?>+ points
                        </p>
                    </div>
                    <ul class="space-y-2 text-sm">
                        <?php foreach ($info['benefits'] as $benefit): ?>
                            <li class="flex items-start gap-2">
                                <?= icon('check', 'w-4 h-4 mt-0.5') ?>
                                <span><?= $benefit ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

        <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold mb-6">Rewards Catalog</h2>
        
        <?php if (empty($rewards)): ?>
            <p class="text-gray-500 text-center py-8">No rewards available at the moment.</p>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php foreach ($rewards as $reward): ?>
                    <div class="border rounded-lg p-6 <?= $user['points'] >= $reward['points_cost'] ? '' : 'opacity-60' ?>">
                        <div class="text-center mb-4">
                            <?= icon($reward['reward_type'] ?? 'reward', 'w-16 h-16 mx-auto') ?>
                        </div>
                        <h3 class="font-semibold text-lg text-center mb-2"><?= htmlspecialchars($reward['name']) ?></h3>
                        <p class="text-gray-500 text-sm text-center mb-4"><?= htmlspecialchars($reward['description']) ?></p>
                        
                        <div class="text-center">
                            <p class="text-2xl font-bold text-blue-600 mb-4"><?= number_format($reward['points_cost']) ?> pts</p>
                            
                            <?php if ($user['points'] >= $reward['points_cost']): ?>
                                <form action="<?= APP_URL ?>/rewards/<?= $reward['id'] ?>/redeem" method="POST">
                                    <?= Auth::csrfField() ?>
                                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700" onclick="return confirm('Redeem this reward for <?= number_format($reward['points_cost']) ?> points?');">
                                        Redeem
                                    </button>
                                </form>
                            <?php else: ?>
                                <p class="text-gray-500 text-sm">Need <?= number_format($reward['points_cost'] - $user['points']) ?> more points</p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>