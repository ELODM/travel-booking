<?php
?>

<h1 class="text-3xl font-bold mb-8">Booking Management</h1>

<div class="bg-white rounded-lg shadow-md p-4 mb-6">
    <form action="<?= APP_URL ?>/admin/bookings" method="GET" class="flex gap-4">
        <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg">
            <option value="">All Statuses</option>
            <option value="pending" <?= $filters['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
            <option value="confirmed" <?= $filters['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
            <option value="cancelled" <?= $filters['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
            <option value="completed" <?= $filters['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
        </select>
        <select name="type" class="px-3 py-2 border border-gray-300 rounded-lg">
            <option value="">All Types</option>
            <option value="hotel" <?= $filters['type'] === 'hotel' ? 'selected' : '' ?>>Hotel</option>
            <option value="flight" <?= $filters['type'] === 'flight' ? 'selected' : '' ?>>Flight</option>
            <option value="activity" <?= $filters['type'] === 'activity' ? 'selected' : '' ?>>Activity</option>
            <option value="package" <?= $filters['type'] === 'package' ? 'selected' : '' ?>>Package</option>
        </select>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            Filter
        </button>
        <a href="<?= APP_URL ?>/admin/bookings" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">
            Reset
        </a>
    </form>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">ID</th>
                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">User</th>
                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Type</th>
                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Item</th>
                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Amount</th>
                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Points</th>
                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Status</th>
                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Date</th>
                <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            <?php foreach ($bookings as $booking): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">#<?= $booking['id'] ?></td>
                    <td class="px-4 py-3">
                        <div><?= htmlspecialchars($booking['user_name']) ?></div>
                        <div class="text-sm text-gray-500"><?= htmlspecialchars($booking['user_email']) ?></div>
                    </td>
                    <td class="px-4 py-3">
                        <span class="flex items-center gap-2">
                        <?php if ($booking['booking_type'] === 'hotel'): ?>
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        <?php elseif ($booking['booking_type'] === 'flight'): ?>
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                        <?php elseif ($booking['booking_type'] === 'activity'): ?>
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        <?php elseif ($booking['booking_type'] === 'package'): ?>
                            <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        <?php endif; ?>
                        <?= ucfirst($booking['booking_type']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3"><?= htmlspecialchars($booking['item']['name'] ?? 'N/A') ?></td>
                    <td class="px-4 py-3 font-semibold">€<?= number_format($booking['total_price'], 2) ?></td>
                    <td class="px-4 py-3 text-green-600">+<?= $booking['points_earned'] ?></td>
                    <td class="px-4 py-3">
                        <form action="<?= APP_URL ?>/admin/bookings/<?= $booking['id'] ?>/status" method="POST" class="inline">
                            <?= Auth::csrfField() ?>
                            <select name="status" onchange="this.form.submit()" class="text-sm border rounded px-2 py-1
                                <?php
                                switch ($booking['status']) {
                                    case 'confirmed': echo 'bg-green-100 text-green-800'; break;
                                    case 'pending': echo 'bg-yellow-100 text-yellow-800'; break;
                                    case 'cancelled': echo 'bg-red-100 text-red-800'; break;
                                    case 'completed': echo 'bg-blue-100 text-blue-800'; break;
                                }
                                ?>
                            ">
                                <option value="pending" <?= $booking['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="confirmed" <?= $booking['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                <option value="completed" <?= $booking['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                                <option value="cancelled" <?= $booking['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                        </form>
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-sm">
                        <?= date('M j, Y', strtotime($booking['created_at'])) ?>
                    </td>
                    <td class="px-4 py-3">
                        <a href="<?= APP_URL ?>/bookings/<?= $booking['id'] ?>" class="text-blue-600 hover:underline" target="_blank">
                            View
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>