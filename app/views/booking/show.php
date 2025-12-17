<?php
?>

<div class="max-w-3xl mx-auto px-4 py-8">
        <div class="mb-6">
        <a href="<?= APP_URL ?>/bookings" class="text-blue-600 hover:underline">← Back to My Bookings</a>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-blue-600 text-white p-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold">Booking #<?= $booking['id'] ?></h1>
                    <p class="text-blue-200">
                        <?= ucfirst($booking['booking_type']) ?> booking • 
                        Created <?= date('M j, Y', strtotime($booking['created_at'])) ?>
                    </p>
                </div>
                <span class="px-4 py-2 rounded-full text-sm font-semibold
                    <?php
                    switch ($booking['status']) {
                        case 'confirmed': echo 'bg-green-500'; break;
                        case 'pending': echo 'bg-yellow-500'; break;
                        case 'cancelled': echo 'bg-red-500'; break;
                        case 'completed': echo 'bg-blue-400'; break;
                        default: echo 'bg-gray-500';
                    }
                    ?>
                ">
                    <?= ucfirst($booking['status']) ?>
                </span>
            </div>
        </div>

                <div class="p-6">
                        <div class="mb-6">
                <h2 class="font-semibold text-lg mb-3">
                    <?php
                    $icons = ['hotel' => '🏨', 'flight' => '✈️', 'activity' => '🎯', 'package' => '📦'];
                    echo $icons[$booking['booking_type']] ?? '📋';
                    ?>
                    <?php if ($booking['booking_type'] === 'flight' && $booking['item']): ?>
                        <?= htmlspecialchars($booking['item']['origin']) ?> → <?= htmlspecialchars($booking['item']['destination']) ?>
                    <?php else: ?>
                        <?= htmlspecialchars($booking['item']['name'] ?? 'Unknown') ?>
                    <?php endif; ?>
                </h2>
                
                <?php if ($booking['item']): ?>
                    <?php if ($booking['booking_type'] === 'flight'): ?>
                        <p class="text-gray-600">
                            <?= htmlspecialchars($booking['item']['airline']) ?> • 
                            Flight <?= htmlspecialchars($booking['item']['flight_number']) ?>
                        </p>
                    <?php else: ?>
                        <p class="text-gray-600 flex items-center gap-1">
                            <?= icon('location', 'w-4 h-4') ?> <?= htmlspecialchars($booking['item']['location'] ?? '') ?>
                        </p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

                        <div class="grid grid-cols-2 gap-4 mb-6">
                <?php if ($booking['booking_type'] === 'hotel'): ?>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-sm">Check-in</p>
                        <p class="font-semibold"><?= date('l, M j, Y', strtotime($booking['check_in'])) ?></p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-sm">Check-out</p>
                        <p class="font-semibold"><?= date('l, M j, Y', strtotime($booking['check_out'])) ?></p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-sm">Guests</p>
                        <p class="font-semibold"><?= $booking['guests'] ?> guest(s)</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-sm">Nights</p>
                        <?php 
                        $nights = (strtotime($booking['check_out']) - strtotime($booking['check_in'])) / 86400;
                        ?>
                        <p class="font-semibold"><?= $nights ?> night(s)</p>
                    </div>
                <?php elseif ($booking['booking_type'] === 'flight'): ?>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-sm">Departure</p>
                        <p class="font-semibold"><?= date('l, M j, Y', strtotime($booking['item']['departure_time'])) ?></p>
                        <p class="text-gray-600"><?= date('H:i', strtotime($booking['item']['departure_time'])) ?></p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-sm">Arrival</p>
                        <p class="font-semibold"><?= date('l, M j, Y', strtotime($booking['item']['arrival_time'])) ?></p>
                        <p class="text-gray-600"><?= date('H:i', strtotime($booking['item']['arrival_time'])) ?></p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-sm">Passengers</p>
                        <p class="font-semibold"><?= $booking['passengers'] ?> passenger(s)</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-sm">Seat Preference</p>
                        <p class="font-semibold"><?= ucfirst(str_replace('_', ' ', $booking['seat_preference'])) ?></p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-sm">Class</p>
                        <p class="font-semibold"><?= ucfirst($booking['item']['class']) ?></p>
                    </div>
                <?php elseif ($booking['booking_type'] === 'activity'): ?>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-sm">Date</p>
                        <p class="font-semibold"><?= date('l, M j, Y', strtotime($booking['travel_date'])) ?></p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-sm">Participants</p>
                        <p class="font-semibold"><?= $booking['guests'] ?> person(s)</p>
                    </div>
                    <?php if ($booking['item']): ?>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-500 text-sm">Duration</p>
                            <p class="font-semibold"><?= $booking['item']['duration_hours'] ?> hours</p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-500 text-sm">Category</p>
                            <p class="font-semibold"><?= ucfirst($booking['item']['category']) ?></p>
                        </div>
                    <?php endif; ?>
                    <?php elseif ($booking['booking_type'] === 'package'): ?>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-sm">Travel Date</p>
                        <p class="font-semibold"><?= date('l, M j, Y', strtotime($booking['check_in'])) ?></p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-sm">Return Date</p>
                        <p class="font-semibold"><?= date('l, M j, Y', strtotime($booking['check_out'])) ?></p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-sm">Travelers</p>
                        <p class="font-semibold"><?= $booking['guests'] ?> person(s)</p>
                    </div>
                    <?php if ($booking['item']): ?>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-500 text-sm">Duration</p>
                            <p class="font-semibold"><?= $booking['item']['duration_days'] ?> days</p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg col-span-2">
                            <p class="text-gray-500 text-sm">Destination</p>
                            <p class="font-semibold"><?= htmlspecialchars($booking['item']['destination']) ?></p>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-500 text-sm">Date</p>
                        <p class="font-semibold"><?= date('l, M j, Y', strtotime($booking['travel_date'] ?? $booking['created_at'])) ?></p>
                    </div>
                <?php endif; ?>
            </div>

                        <div class="border-t pt-6">
                <h3 class="font-semibold mb-4">Payment Summary</h3>
                
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total Price</span>
                        <span class="font-semibold">€<?= number_format($booking['total_price'], 2) ?></span>
                    </div>
                    <div class="flex justify-between text-green-600">
                        <span>Points Earned</span>
                        <span>+<?= $booking['points_earned'] ?> points</span>
                    </div>
                    <?php if ($booking['points_used'] > 0): ?>
                        <div class="flex justify-between text-blue-600">
                            <span>Points Used</span>
                            <span>-<?= $booking['points_used'] ?> points</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

                        <?php if ($booking['status'] === 'confirmed' || $booking['status'] === 'pending'): ?>
                <div class="border-t mt-6 pt-6">
                    <form action="<?= APP_URL ?>/bookings/<?= $booking['id'] ?>/cancel" method="POST" 
                          onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                        <?= Auth::csrfField() ?>
                        <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700">
                            Cancel Booking
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>