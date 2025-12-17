<?php
?>

<div class="max-w-4xl mx-auto px-4 py-8">
        <div class="mb-6">
        <a href="<?= APP_URL ?>/flights" class="text-blue-600 hover:underline">← Back to Flights</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                <?php
                function getAirlineLogoShow($airline) {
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
                $airlineLogo = getAirlineLogoShow($flight['airline']);
                ?>
                <div class="bg-blue-600 text-white p-6">
                    <div class="flex items-center gap-4">
                        <?php if ($airlineLogo): ?>
                            <div class="w-16 h-16 bg-white rounded-lg p-2 flex items-center justify-center">
                                <img src="/images/airlines/<?= $airlineLogo ?>" alt="<?= htmlspecialchars($flight['airline']) ?>" class="max-w-full max-h-full object-contain">
                            </div>
                        <?php else: ?>
                            <div class="w-16 h-16 bg-white/20 rounded-lg flex items-center justify-center">
                                <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
                                </svg>
                            </div>
                        <?php endif; ?>
                        <div>
                            <h1 class="text-2xl font-bold"><?= htmlspecialchars($flight['airline']) ?></h1>
                            <p class="text-blue-200">Flight <?= htmlspecialchars($flight['flight_number']) ?></p>
                        </div>
                    </div>
                </div>

                                <div class="p-6">
                    <div class="flex items-center justify-between mb-8">
                                                <div class="text-center">
                            <p class="text-4xl font-bold"><?= date('H:i', strtotime($flight['departure_time'])) ?></p>
                            <p class="text-xl font-semibold text-gray-700"><?= htmlspecialchars($flight['origin']) ?></p>
                            <p class="text-gray-500"><?= date('l, M j, Y', strtotime($flight['departure_time'])) ?></p>
                        </div>

                                                <div class="text-center flex-1 px-8">
                            <p class="text-gray-500 mb-2"><?= $flight['duration_formatted'] ?></p>
                            <div class="relative">
                                <div class="h-1 bg-gray-200 rounded"></div>
                                <div class="absolute top-1/2 left-0 w-3 h-3 bg-blue-600 rounded-full -translate-y-1/2"></div>
                                <div class="absolute top-1/2 right-0 w-3 h-3 bg-blue-600 rounded-full -translate-y-1/2"></div>
                                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white rounded-full p-1">
                                    <svg class="w-6 h-6 text-blue-600 transform rotate-90" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-gray-400 text-sm mt-2">Direct Flight</p>
                        </div>

                                                <div class="text-center">
                            <p class="text-4xl font-bold"><?= date('H:i', strtotime($flight['arrival_time'])) ?></p>
                            <p class="text-xl font-semibold text-gray-700"><?= htmlspecialchars($flight['destination']) ?></p>
                            <p class="text-gray-500"><?= date('l, M j, Y', strtotime($flight['arrival_time'])) ?></p>
                        </div>
                    </div>

                                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 border-t pt-6">
                        <div class="text-center p-4 bg-gray-50 rounded-lg">
                            <p class="text-gray-500 text-sm">Class</p>
                            <p class="font-semibold"><?= ucfirst($flight['class']) ?></p>
                        </div>
                        <div class="text-center p-4 bg-gray-50 rounded-lg">
                            <p class="text-gray-500 text-sm">Duration</p>
                            <p class="font-semibold"><?= $flight['duration_formatted'] ?></p>
                        </div>
                        <div class="text-center p-4 bg-gray-50 rounded-lg">
                            <p class="text-gray-500 text-sm">Available Seats</p>
                            <p class="font-semibold <?= $flight['seats_available'] < 10 ? 'text-red-600' : '' ?>">
                                <?= $flight['seats_available'] ?>
                            </p>
                        </div>
                        <div class="text-center p-4 bg-gray-50 rounded-lg">
                            <p class="text-gray-500 text-sm">Aircraft</p>
                            <p class="font-semibold">Boeing 737</p>
                        </div>
                    </div>

                                        <div class="border-t mt-6 pt-6">
                        <h3 class="font-semibold mb-4">What's Included</h3>
                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div class="flex items-center gap-2">
                                <span class="text-green-500">✓</span>
                                <span>1 carry-on bag (8kg)</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-green-500">✓</span>
                                <span>1 personal item</span>
                            </div>
                            <?php if ($flight['class'] !== 'economy'): ?>
                                <div class="flex items-center gap-2">
                                    <span class="text-green-500">✓</span>
                                    <span>Checked baggage (23kg)</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-green-500">✓</span>
                                    <span>Priority boarding</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-green-500">✓</span>
                                    <span>In-flight meals</span>
                                </div>
                            <?php else: ?>
                                <div class="flex items-center gap-2 text-gray-400">
                                    <span>✗</span>
                                    <span>Checked baggage (extra fee)</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

                <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                <div class="text-center mb-4">
                    <span class="text-3xl font-bold text-blue-600">€<?= number_format($flight['price'], 0) ?></span>
                    <span class="text-gray-500">/person</span>
                </div>

                <?php if ($flight['seats_available'] < 10): ?>
                    <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-4 text-center">
                        <span class="text-red-800 text-sm">⚠️ Only <?= $flight['seats_available'] ?> seats left!</span>
                    </div>
                <?php endif; ?>

                <?php if (Auth::check()): ?>
                    <?php 
                    $tier = $_SESSION['user_tier'] ?? 'bronze';
                    $discounts = ['bronze' => 0, 'silver' => 5, 'gold' => 10, 'platinum' => 15];
                    $discount = $discounts[$tier] ?? 0;
                    ?>
                    <?php if ($discount > 0): ?>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4 text-center">
                            <span class="text-yellow-800 text-sm flex items-center justify-center gap-1"><?= icon('party', 'w-4 h-4') ?> <?= ucfirst($tier) ?> member: <?= $discount ?>% off!</span>
                        </div>
                    <?php endif; ?>

                    <a href="<?= APP_URL ?>/flights/<?= $flight['id'] ?>/book" 
                       class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        Book This Flight
                    </a>

                <?php else: ?>
                    <div class="text-center">
                        <p class="text-gray-600 mb-4">Login to book this flight</p>
                        <a href="<?= APP_URL ?>/login" class="block bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                            Login to Book
                        </a>
                    </div>
                <?php endif; ?>

                                <div class="mt-6 pt-6 border-t text-sm text-gray-600">
                    <p class="mb-2">✓ Free cancellation up to 24h before</p>
                    <p class="mb-2">✓ Instant confirmation</p>
                    <p>✓ Earn loyalty points</p>
                </div>
            </div>
        </div>
    </div>
</div>