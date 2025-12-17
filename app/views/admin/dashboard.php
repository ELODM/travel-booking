<?php
?>

<h1 class="text-3xl font-bold mb-8">Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="text-gray-500 text-sm">Total Users</div>
        <div class="text-3xl font-bold text-blue-600"><?= $stats['total_users'] ?></div>
    </div>
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="text-gray-500 text-sm">Total Bookings</div>
        <div class="text-3xl font-bold text-green-600"><?= $stats['total_bookings'] ?></div>
    </div>
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="text-gray-500 text-sm">Total Revenue</div>
        <div class="text-3xl font-bold text-purple-600">€<?= number_format($stats['total_revenue'], 0) ?></div>
    </div>
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="text-gray-500 text-sm">Confirmed Bookings</div>
        <div class="text-3xl font-bold text-orange-600"><?= $stats['bookings_by_status']['confirmed'] ?? 0 ?></div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold mb-4">Bookings by Status</h2>
        <div class="space-y-3">
            <?php 
            $statusColors = [
                'pending' => 'bg-yellow-500',
                'confirmed' => 'bg-green-500',
                'cancelled' => 'bg-red-500',
                'completed' => 'bg-blue-500'
            ];
            foreach ($stats['bookings_by_status'] as $status => $count): 
            ?>
                <div class="flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full <?= $statusColors[$status] ?? 'bg-gray-500' ?>"></span>
                        <?= ucfirst($status) ?>
                    </span>
                    <span class="font-semibold"><?= $count ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold mb-4">Quick Actions</h2>
        <div class="space-y-3">
            <a href="<?= APP_URL ?>/admin/users" class="block p-3 bg-gray-50 rounded-lg hover:bg-gray-100">
                👥 Manage Users
            </a>
            <a href="<?= APP_URL ?>/admin/bookings" class="block p-3 bg-gray-50 rounded-lg hover:bg-gray-100">
                📋 View All Bookings
            </a>
            <a href="<?= APP_URL ?>/admin/hotels/new" class="block p-3 bg-gray-50 rounded-lg hover:bg-gray-100">
                ➕ Add New Hotel
            </a>
            <a href="<?= APP_URL ?>/admin/loyalty" class="block p-3 bg-gray-50 rounded-lg hover:bg-gray-100">
                ⭐ Loyalty Settings
            </a>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold">Recent Bookings</h2>
        <a href="<?= APP_URL ?>/admin/bookings" class="text-blue-600 hover:underline text-sm">View All →</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">ID</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">User</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Type</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Item</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Amount</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Status</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach ($recentBookings as $booking): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">#<?= $booking['id'] ?></td>
                        <td class="px-4 py-3">
                            <div><?= htmlspecialchars($booking['user_name']) ?></div>
                            <div class="text-sm text-gray-500"><?= htmlspecialchars($booking['user_email']) ?></div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 bg-gray-100 rounded text-sm">
                                <?= ucfirst($booking['booking_type']) ?>
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <?= htmlspecialchars($booking['item']['name'] ?? 'N/A') ?>
                        </td>
                        <td class="px-4 py-3 font-semibold">€<?= number_format($booking['total_price'], 2) ?></td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded text-sm
                                <?php
                                switch ($booking['status']) {
                                    case 'confirmed': echo 'bg-green-100 text-green-800'; break;
                                    case 'pending': echo 'bg-yellow-100 text-yellow-800'; break;
                                    case 'cancelled': echo 'bg-red-100 text-red-800'; break;
                                    case 'completed': echo 'bg-blue-100 text-blue-800'; break;
                                }
                                ?>
                            ">
                                <?= ucfirst($booking['status']) ?>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-500 text-sm">
                            <?= date('M j, Y', strtotime($booking['created_at'])) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>