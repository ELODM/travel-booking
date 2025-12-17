<?php
?>

<div class="max-w-4xl mx-auto px-4 py-8">
        <div class="mb-6">
        <a href="<?= APP_URL ?>/bookings" class="text-blue-600 hover:underline flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to My Bookings
        </a>
    </div>

        <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
                <?php
        $statusColors = [
            'confirmed' => 'bg-green-500',
            'pending' => 'bg-yellow-500',
            'cancelled' => 'bg-red-500',
            'completed' => 'bg-blue-500'
        ];
        $statusBg = $statusColors[$booking['status']] ?? 'bg-gray-500';
        ?>
        <div class="<?= $statusBg ?> text-white px-6 py-4">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm opacity-90">Booking #<?= $booking['id'] ?></p>
                    <h1 class="text-2xl font-bold"><?= ucfirst($booking['status']) ?></h1>
                </div>
                <div class="text-right">
                    <p class="text-sm opacity-90">Total Amount</p>
                    <p class="text-3xl font-bold">€<?= number_format($booking['total_price'], 2) ?></p>
                </div>
            </div>
        </div>

                <div class="p-6">
            <?php if ($booking['booking_type'] === 'hotel'): ?>
                                <div class="flex flex-col md:flex-row gap-6">
                    <div class="md:w-1/3">
                        <img src="<?= APP_URL ?>/images/hotel<?= $booking['item']['id'] ?>.jpg" 
                             alt="<?= htmlspecialchars($booking['item']['name'] ?? 'Hotel') ?>" 
                             class="w-full h-48 object-cover rounded-lg shadow-md"
                             onerror="this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?w=400'">
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M7 13c1.66 0 3-1.34 3-3S8.66 7 7 7s-3 1.34-3 3 1.34 3 3 3zm12-6h-8v7H3V5H1v15h2v-3h18v3h2v-9c0-2.21-1.79-4-4-4z"/></svg>
                            <span class="text-sm font-medium text-blue-600">HOTEL</span>
                        </div>
                        <h2 class="text-2xl font-bold mb-2"><?= htmlspecialchars($booking['item']['name'] ?? 'Unknown Hotel') ?></h2>
                        <p class="text-gray-600 flex items-center gap-1 mb-4">
                            <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                            <?= htmlspecialchars($booking['item']['location'] ?? '') ?>
                        </p>
                        
                                                <div class="grid grid-cols-2 gap-4 p-4 bg-gray-50 rounded-lg">
                            <div>
                                <p class="text-gray-500 text-sm">Check-in</p>
                                <p class="font-semibold"><?= date('D, M j, Y', strtotime($booking['check_in'])) ?></p>
                                <p class="text-sm text-gray-600">From 3:00 PM</p>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm">Check-out</p>
                                <p class="font-semibold"><?= date('D, M j, Y', strtotime($booking['check_out'])) ?></p>
                                <p class="text-sm text-gray-600">Until 11:00 AM</p>
                            </div>
                        </div>

                        <div class="flex gap-6 mt-4 text-sm">
                            <div>
                                <span class="text-gray-500">Guests:</span>
                                <span class="font-semibold"><?= $booking['guests'] ?? 1 ?></span>
                            </div>
                            <div>
                                <span class="text-gray-500">Nights:</span>
                                <?php
                                $checkIn = new DateTime($booking['check_in']);
                                $checkOut = new DateTime($booking['check_out']);
                                $nights = $checkIn->diff($checkOut)->days;
                                ?>
                                <span class="font-semibold"><?= $nights ?></span>
                            </div>
                            <div>
                                <span class="text-gray-500">Room Type:</span>
                                <span class="font-semibold">Standard</span>
                            </div>
                        </div>
                    </div>
                </div>

            <?php elseif ($booking['booking_type'] === 'flight'): ?>
                                <?php
                function getAirlineLogoBooking($airline) {
                    $logos = [
                        'Air France' => 'air-france.png',
                        'Emirates' => 'emirates.png',
                        'Lufthansa' => 'lufthansa.png',
                        'British Airways' => 'british-airways.png',
                        'Delta' => 'delta.png',
                        'United Airlines' => 'united.png',
                        'American Airlines' => 'american.png',
                        'Qatar Airways' => 'qatar.png',
                        'Turkish Airlines' => 'turkish.png',
                        'KLM' => 'klm.png',
                        'Swiss' => 'swiss.png',
                        'Singapore Airlines' => 'singapore.png',
                        'Japan Airlines' => 'japan-airlines.svg',
                        'Garuda Indonesia' => 'garuda.svg'
                    ];
                    return $logos[$airline] ?? null;
                }
                $airlineLogo = getAirlineLogoBooking($booking['item']['airline'] ?? '');
                ?>
                <div class="flex items-center gap-4 mb-4">
                    <?php if ($airlineLogo): ?>
                        <div class="w-16 h-16 bg-gray-100 rounded-lg p-2 flex items-center justify-center">
                            <img src="<?= APP_URL ?>/images/airlines/<?= $airlineLogo ?>" alt="<?= htmlspecialchars($booking['item']['airline'] ?? '') ?>" class="max-w-full max-h-full object-contain">
                        </div>
                    <?php else: ?>
                        <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-10 h-10 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                        </div>
                    <?php endif; ?>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                            <span class="text-sm font-medium text-blue-600">FLIGHT</span>
                        </div>
                        <h2 class="text-2xl font-bold"><?= htmlspecialchars($booking['item']['airline'] ?? 'Unknown Airline') ?></h2>
                        <p class="text-gray-600">Flight <?= htmlspecialchars($booking['item']['flight_number'] ?? '') ?></p>
                    </div>
                </div>

                                <div class="flex items-center justify-between p-6 bg-gray-50 rounded-lg">
                    <div class="text-center">
                        <p class="text-3xl font-bold"><?= date('H:i', strtotime($booking['item']['departure_time'] ?? '00:00')) ?></p>
                        <p class="text-lg font-semibold text-gray-700"><?= htmlspecialchars($booking['item']['origin'] ?? '') ?></p>
                        <p class="text-sm text-gray-500"><?= date('D, M j, Y', strtotime($booking['item']['departure_time'] ?? '')) ?></p>
                    </div>
                    <div class="flex-1 px-8">
                        <div class="relative">
                            <div class="h-0.5 bg-gray-300"></div>
                            <div class="absolute top-1/2 left-0 w-3 h-3 bg-blue-600 rounded-full -translate-y-1/2"></div>
                            <div class="absolute top-1/2 right-0 w-3 h-3 bg-blue-600 rounded-full -translate-y-1/2"></div>
                            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white p-1 rounded-full">
                                <svg class="w-6 h-6 text-blue-600 transform rotate-90" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                            </div>
                        </div>
                        <p class="text-center text-sm text-gray-500 mt-2">Direct Flight</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-bold"><?= date('H:i', strtotime($booking['item']['arrival_time'] ?? '00:00')) ?></p>
                        <p class="text-lg font-semibold text-gray-700"><?= htmlspecialchars($booking['item']['destination'] ?? '') ?></p>
                        <p class="text-sm text-gray-500"><?= date('D, M j, Y', strtotime($booking['item']['arrival_time'] ?? '')) ?></p>
                    </div>
                </div>

                <div class="flex gap-6 mt-4 text-sm">
                    <div>
                        <span class="text-gray-500">Passengers:</span>
                        <span class="font-semibold"><?= $booking['passengers'] ?? 1 ?></span>
                    </div>
                    <div>
                        <span class="text-gray-500">Class:</span>
                        <span class="font-semibold"><?= ucfirst($booking['item']['class'] ?? 'Economy') ?></span>
                    </div>
                    <div>
                        <span class="text-gray-500">Aircraft:</span>
                        <span class="font-semibold"><?= htmlspecialchars($booking['item']['aircraft'] ?? 'N/A') ?></span>
                    </div>
                </div>

            <?php elseif ($booking['booking_type'] === 'activity'): ?>
                                <div class="flex flex-col md:flex-row gap-6">
                    <div class="md:w-1/3">
                        <img src="<?= APP_URL ?>/images/activities/activity<?= $booking['item']['id'] ?>.jpg" 
                             alt="<?= htmlspecialchars($booking['item']['name'] ?? 'Activity') ?>" 
                             class="w-full h-48 object-cover rounded-lg shadow-md"
                             onerror="this.src='https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=400'">
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-6 h-6 text-orange-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                            <span class="text-sm font-medium text-orange-600">ACTIVITY</span>
                        </div>
                        <h2 class="text-2xl font-bold mb-2"><?= htmlspecialchars($booking['item']['name'] ?? 'Unknown Activity') ?></h2>
                        <p class="text-gray-600 flex items-center gap-1 mb-4">
                            <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                            <?= htmlspecialchars($booking['item']['location'] ?? '') ?>
                        </p>
                        
                        <div class="grid grid-cols-2 gap-4 p-4 bg-gray-50 rounded-lg">
                            <div>
                                <p class="text-gray-500 text-sm">Date</p>
                                <p class="font-semibold"><?= date('D, M j, Y', strtotime($booking['travel_date'] ?? $booking['created_at'])) ?></p>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm">Duration</p>
                                <p class="font-semibold"><?= htmlspecialchars($booking['item']['duration'] ?? 'N/A') ?></p>
                            </div>
                        </div>

                        <div class="flex gap-6 mt-4 text-sm">
                            <div>
                                <span class="text-gray-500">Participants:</span>
                                <span class="font-semibold"><?= $booking['participants'] ?? 1 ?></span>
                            </div>
                        </div>
                    </div>
                </div>

            <?php elseif ($booking['booking_type'] === 'package'): ?>
                                <div class="flex flex-col md:flex-row gap-6">
                    <div class="md:w-1/3">
                        <img src="<?= APP_URL ?>/images/packages/package<?= $booking['item']['id'] ?>.jpg" 
                             alt="<?= htmlspecialchars($booking['item']['name'] ?? 'Package') ?>" 
                             class="w-full h-48 object-cover rounded-lg shadow-md"
                             onerror="this.src='https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=400'">
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 24 24"><path d="M20 6h-2.18c.11-.31.18-.65.18-1 0-1.66-1.34-3-3-3-1.05 0-1.96.54-2.5 1.35l-.5.67-.5-.68C10.96 2.54 10.05 2 9 2 7.34 2 6 3.34 6 5c0 .35.07.69.18 1H4c-1.11 0-1.99.89-1.99 2L2 19c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2zm-5-2c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zM9 4c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm11 15H4v-2h16v2zm0-5H4V8h5.08L7 10.83 8.62 12 11 8.76l1-1.36 1 1.36L15.38 12 17 10.83 14.92 8H20v6z"/></svg>
                            <span class="text-sm font-medium text-purple-600">PACKAGE</span>
                        </div>
                        <h2 class="text-2xl font-bold mb-2"><?= htmlspecialchars($booking['item']['name'] ?? 'Unknown Package') ?></h2>
                        <p class="text-gray-600 flex items-center gap-1 mb-4">
                            <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                            <?= htmlspecialchars($booking['item']['destination'] ?? '') ?>
                        </p>
                        
                        <div class="grid grid-cols-2 gap-4 p-4 bg-gray-50 rounded-lg">
                            <div>
                                <p class="text-gray-500 text-sm">Start Date</p>
                                <p class="font-semibold"><?= date('D, M j, Y', strtotime($booking['travel_date'] ?? $booking['created_at'])) ?></p>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm">Duration</p>
                                <p class="font-semibold"><?= htmlspecialchars($booking['item']['duration'] ?? 'N/A') ?></p>
                            </div>
                        </div>

                        <div class="flex gap-6 mt-4 text-sm">
                            <div>
                                <span class="text-gray-500">Travelers:</span>
                                <span class="font-semibold"><?= $booking['travelers'] ?? 1 ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                Price Breakdown
            </h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Subtotal</span>
                    <span>€<?= number_format($booking['total_price'] * 0.9, 2) ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Taxes & Fees</span>
                    <span>€<?= number_format($booking['total_price'] * 0.1, 2) ?></span>
                </div>
                <div class="border-t pt-3 flex justify-between font-bold text-lg">
                    <span>Total</span>
                    <span class="text-blue-600">€<?= number_format($booking['total_price'], 2) ?></span>
                </div>
            </div>

                        <div class="mt-4 p-3 bg-green-50 rounded-lg">
                <div class="flex items-center gap-2 text-green-700">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                    <span class="font-semibold">+<?= $booking['points_earned'] ?> loyalty points earned!</span>
                </div>
            </div>
        </div>

                <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Actions
            </h3>
            
            <div class="space-y-3">
                                <button onclick="window.print()" class="w-full flex items-center justify-center gap-2 bg-gray-100 text-gray-700 px-4 py-3 rounded-lg hover:bg-gray-200 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Print Confirmation
                </button>

                                <a href="mailto:support@travelease.com?subject=Booking%20%23<?= $booking['id'] ?>" class="w-full flex items-center justify-center gap-2 bg-blue-100 text-blue-700 px-4 py-3 rounded-lg hover:bg-blue-200 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Contact Support
                </a>

                                <?php if ($booking['status'] !== 'cancelled' && $booking['status'] !== 'completed'): ?>
                    <form action="<?= APP_URL ?>/bookings/<?= $booking['id'] ?>/cancel" method="POST" 
                          onsubmit="return confirm('Are you sure you want to cancel this booking? This action cannot be undone.')">
                        <?= Auth::csrfField() ?>
                        <button type="submit" class="w-full flex items-center justify-center gap-2 bg-red-100 text-red-700 px-4 py-3 rounded-lg hover:bg-red-200 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Cancel Booking
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
        <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Booking Information
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
            <div>
                <p class="text-gray-500">Booking ID</p>
                <p class="font-semibold">#<?= $booking['id'] ?></p>
            </div>
            <div>
                <p class="text-gray-500">Booking Date</p>
                <p class="font-semibold"><?= date('M j, Y', strtotime($booking['created_at'])) ?></p>
            </div>
            <div>
                <p class="text-gray-500">Payment Method</p>
                <p class="font-semibold">Credit Card</p>
            </div>
            <div>
                <p class="text-gray-500">Confirmation Email</p>
                <p class="font-semibold text-green-600 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                    Sent
                </p>
            </div>
        </div>
    </div>
</div>
