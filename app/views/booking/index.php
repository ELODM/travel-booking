<?php
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">My Bookings</h1>

    <?php if (empty($bookings)): ?>
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
            <h2 class="text-xl font-semibold text-gray-600 mb-2">No bookings yet</h2>
            <p class="text-gray-500 mb-4">Start planning your next adventure!</p>
            <a href="<?= APP_URL ?>/hotels" class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Browse Hotels
            </a>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($bookings as $booking): ?>
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
                        <div class="flex items-center gap-4">
                                                        <div class="w-14 h-14 rounded-lg flex items-center justify-center
                                <?php
                                switch($booking['booking_type']) {
                                    case 'hotel': echo 'bg-blue-100'; break;
                                    case 'flight': echo 'bg-sky-100'; break;
                                    case 'activity': echo 'bg-orange-100'; break;
                                    case 'package': echo 'bg-purple-100'; break;
                                    default: echo 'bg-gray-100';
                                }
                                ?>
                            ">
                                <?php if ($booking['booking_type'] === 'hotel'): ?>
                                    <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M7 13c1.66 0 3-1.34 3-3S8.66 7 7 7s-3 1.34-3 3 1.34 3 3 3zm12-6h-8v7H3V5H1v15h2v-3h18v3h2v-9c0-2.21-1.79-4-4-4z"/></svg>
                                <?php elseif ($booking['booking_type'] === 'flight'): ?>
                                    <svg class="w-8 h-8 text-sky-600" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                                <?php elseif ($booking['booking_type'] === 'activity'): ?>
                                    <svg class="w-8 h-8 text-orange-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                                <?php elseif ($booking['booking_type'] === 'package'): ?>
                                    <svg class="w-8 h-8 text-purple-600" fill="currentColor" viewBox="0 0 24 24"><path d="M20 6h-2.18c.11-.31.18-.65.18-1 0-1.66-1.34-3-3-3-1.05 0-1.96.54-2.5 1.35l-.5.67-.5-.68C10.96 2.54 10.05 2 9 2 7.34 2 6 3.34 6 5c0 .35.07.69.18 1H4c-1.11 0-1.99.89-1.99 2L2 19c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2zm-5-2c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zM9 4c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm11 15H4v-2h16v2zm0-5H4V8h5.08L7 10.83 8.62 12 11 8.76l1-1.36 1 1.36L15.38 12 17 10.83 14.92 8H20v6z"/></svg>
                                <?php else: ?>
                                    <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <?php endif; ?>
                            </div>
                            
                                                        <div>
                                <h3 class="font-semibold text-lg">
                                    <?= htmlspecialchars($booking['item']['name'] ?? 'Unknown') ?>
                                </h3>
                                <p class="text-gray-600 text-sm">
                                    <?= ucfirst($booking['booking_type']) ?> • 
                                    Booking #<?= $booking['id'] ?>
                                </p>
                                <p class="text-gray-500 text-sm">
                                    <?php if ($booking['booking_type'] === 'hotel'): ?>
                                        <?= date('M j', strtotime($booking['check_in'])) ?> - <?= date('M j, Y', strtotime($booking['check_out'])) ?>
                                        • <?= $booking['guests'] ?> guest(s)
                                    <?php else: ?>
                                        <?= date('M j, Y', strtotime($booking['travel_date'] ?? $booking['created_at'])) ?>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                                                        <span class="px-3 py-1 rounded-full text-sm font-medium
                                <?php
                                switch ($booking['status']) {
                                    case 'confirmed': echo 'bg-green-100 text-green-800'; break;
                                    case 'pending': echo 'bg-yellow-100 text-yellow-800'; break;
                                    case 'cancelled': echo 'bg-red-100 text-red-800'; break;
                                    case 'completed': echo 'bg-blue-100 text-blue-800'; break;
                                    default: echo 'bg-gray-100 text-gray-800';
                                }
                                ?>
                            ">
                                <?= ucfirst($booking['status']) ?>
                            </span>

                                                        <div class="text-right">
                                <div class="font-bold text-lg">€<?= number_format($booking['total_price'], 2) ?></div>
                                <div class="text-green-600 text-sm">+<?= $booking['points_earned'] ?> pts</div>
                            </div>

                                                        <a href="<?= APP_URL ?>/bookings/<?= $booking['id'] ?>" 
                               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                View
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>