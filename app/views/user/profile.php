<?php

$tierColors = [
    'bronze' => 'from-orange-400 to-orange-600',
    'silver' => 'from-gray-400 to-gray-600',
    'gold' => 'from-yellow-400 to-yellow-600',
    'platinum' => 'from-purple-400 to-purple-600'
];

$tierIcons = [
    'bronze' => '🥉',
    'silver' => '🥈',
    'gold' => '🥇',
    'platinum' => '💎'
];
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">My Profile</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">
                        <div class="bg-gradient-to-r <?= $tierColors[$user['tier']] ?> rounded-2xl p-6 text-white">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <p class="text-white/80 text-sm">Loyalty Status</p>
                        <h2 class="text-2xl font-bold"><?= $tierIcons[$user['tier']] ?> <?= ucfirst($user['tier']) ?> Member</h2>
                    </div>
                    <div class="text-right">
                        <p class="text-white/80 text-sm">Available Points</p>
                        <p class="text-3xl font-bold"><?= number_format($user['points']) ?></p>
                    </div>
                </div>

                <?php if ($user['tier'] !== 'platinum'): ?>
                    <div class="bg-white/20 rounded-lg p-4">
                        <div class="flex justify-between text-sm mb-2">
                            <span><?= ucfirst($user['tier']) ?></span>
                            <span><?= $pointsToNext ?> points to next tier</span>
                        </div>
                        <?php
                        $nextTier = ['bronze' => 'silver', 'silver' => 'gold', 'gold' => 'platinum'][$user['tier']];
                        $progress = ($user['points'] / $thresholds[$nextTier]) * 100;
                        ?>
                        <div class="h-2 bg-white/30 rounded-full overflow-hidden">
                            <div class="h-full bg-white rounded-full" style="width: <?= min(100, $progress) ?>%"></div>
                        </div>
                    </div>
                <?php else: ?>
                    <p class="bg-white/20 rounded-lg p-4 text-center flex items-center justify-center gap-2">
                        <?= icon('party', 'w-6 h-6') ?> You've reached the highest tier! Enjoy exclusive benefits.
                    </p>
                <?php endif; ?>

                <div class="mt-4">
                    <a href="<?= APP_URL ?>/rewards" class="inline-block bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg">
                        View Rewards →
                    </a>
                </div>
            </div>

                        <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold mb-4">Personal Information</h2>
                
                <form action="<?= APP_URL ?>/profile/update" method="POST">
                    <?= Auth::csrfField() ?>
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <input 
                                type="text" 
                                name="name" 
                                value="<?= htmlspecialchars($user['name']) ?>"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                                required
                            >
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                            <input 
                                type="tel" 
                                name="phone" 
                                value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                            >
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input 
                            type="email" 
                            value="<?= htmlspecialchars($user['email']) ?>"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100"
                            disabled
                        >
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Update Profile
                    </button>
                </form>
            </div>

                        <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold mb-4">Travel Preferences</h2>
                
                <form action="<?= APP_URL ?>/profile/preferences" method="POST">
                    <?= Auth::csrfField() ?>
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Preferred Seat</label>
                            <select name="preferred_seat" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                                <option value="no_preference" <?= ($user['preferred_seat'] ?? '') === 'no_preference' ? 'selected' : '' ?>>No Preference</option>
                                <option value="window" <?= ($user['preferred_seat'] ?? '') === 'window' ? 'selected' : '' ?>>Window</option>
                                <option value="aisle" <?= ($user['preferred_seat'] ?? '') === 'aisle' ? 'selected' : '' ?>>Aisle</option>
                                <option value="middle" <?= ($user['preferred_seat'] ?? '') === 'middle' ? 'selected' : '' ?>>Middle</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Favorite Destination</label>
                            <input 
                                type="text" 
                                name="favorite_destination" 
                                value="<?= htmlspecialchars($user['favorite_destination'] ?? '') ?>"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                                placeholder="Paris, Tokyo..."
                            >
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="newsletter" <?= ($user['newsletter'] ?? 0) ? 'checked' : '' ?> class="mr-2">
                            <span>Receive newsletter and special offers</span>
                        </label>
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Save Preferences
                    </button>
                </form>
            </div>

                        <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold mb-4">Change Password</h2>
                
                <form action="<?= APP_URL ?>/profile/password" method="POST">
                    <?= Auth::csrfField() ?>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                            <input type="password" name="current_password" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                            <input type="password" name="new_password" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required minlength="8">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                        </div>
                    </div>

                    <button type="submit" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Change Password
                    </button>
                </form>
            </div>
        </div>

                <div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-semibold">Recent Bookings</h2>
                    <a href="<?= APP_URL ?>/bookings" class="text-blue-600 text-sm hover:underline">View All →</a>
                </div>

                <?php if (empty($recentBookings)): ?>
                    <p class="text-gray-500 text-center py-8">No bookings yet</p>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($recentBookings as $booking): ?>
                            <a href="<?= APP_URL ?>/bookings/<?= $booking['id'] ?>" class="block p-4 bg-gray-50 rounded-lg hover:bg-gray-100">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-medium"><?= htmlspecialchars($booking['item']['name'] ?? 'Booking') ?></p>
                                        <p class="text-sm text-gray-500"><?= ucfirst($booking['booking_type']) ?></p>
                                    </div>
                                    <span class="px-2 py-1 text-xs rounded
                                        <?php
                                        switch ($booking['status']) {
                                            case 'confirmed': echo 'bg-green-100 text-green-800'; break;
                                            case 'pending': echo 'bg-yellow-100 text-yellow-800'; break;
                                            case 'cancelled': echo 'bg-red-100 text-red-800'; break;
                                            default: echo 'bg-gray-100 text-gray-800';
                                        }
                                        ?>
                                    ">
                                        <?= ucfirst($booking['status']) ?>
                                    </span>
                                </div>
                                <p class="text-sm text-gray-500 mt-1">€<?= number_format($booking['total_price'], 2) ?></p>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

                        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
                <h2 class="text-xl font-semibold mb-4">Your Benefits</h2>
                <ul class="space-y-2">
                    <?php foreach ($tierBenefits[$user['tier']]['benefits'] as $benefit): ?>
                        <li class="flex items-start gap-2">
                            <span class="text-green-500">✓</span>
                            <span><?= $benefit ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>