<?php
function getAirlineLogoPackage($airline) {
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
        'JAL' => 'japan-airlines.svg',
        'Garuda Indonesia' => 'garuda.svg',
        'Garuda' => 'garuda.svg',
    ];
    
    foreach ($logos as $name => $file) {
        if (stripos($airline, $name) !== false || stripos($name, $airline) !== false) {
            return $file;
        }
    }
    return null;
}
?>

<div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-6">
        <a href="<?= APP_URL ?>/packages" class="text-blue-600 hover:underline">← Back to Packages</a>
    </div>

        <div class="rounded-2xl mb-8 text-white relative overflow-hidden h-72">
        <img src="<?= APP_URL ?>/images/packages/package<?= $package['id'] ?>.jpg" 
             alt="<?= htmlspecialchars($package['name']) ?>" 
             class="w-full h-full object-cover absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/50 to-transparent"></div>
        <div class="relative z-10 p-8 h-full flex flex-col justify-end">
            <span class="bg-white/20 backdrop-blur-sm px-4 py-1.5 rounded-full text-sm mb-4 inline-block w-fit">
                <?= $package['duration_days'] ?> Days / <?= $package['duration_days'] - 1 ?> Nights
            </span>
            <h1 class="text-4xl font-bold mb-2 drop-shadow-lg"><?= htmlspecialchars($package['name']) ?></h1>
            <p class="text-xl text-white/90 flex items-center gap-2 drop-shadow-md">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                <?= htmlspecialchars($package['destination']) ?>
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">
                        <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">About This Package</h2>
                <p class="text-gray-700"><?= nl2br(htmlspecialchars($package['description'])) ?></p>
            </div>

                        <?php if (!empty($package['hotels'])): ?>
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold mb-4 flex items-center gap-2"><?= icon('hotel', 'w-6 h-6') ?> Accommodation</h2>
                    <div class="space-y-4">
                        <?php foreach ($package['hotels'] as $hotel): ?>
                            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition">
                                <div class="w-16 h-16 rounded-xl overflow-hidden shadow-md flex-shrink-0">
                                    <img src="<?= APP_URL ?>/images/hotel<?= (($hotel['id'] - 1) % 10) + 1 ?>.jpg" alt="<?= htmlspecialchars($hotel['name']) ?>" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold"><?= htmlspecialchars($hotel['name']) ?></h3>
                                    <p class="text-gray-600 text-sm flex items-center gap-1"><?= icon('location', 'w-3 h-3') ?> <?= htmlspecialchars($hotel['location']) ?></p>
                                    <p class="text-gray-500 text-sm flex items-center gap-1">
                                        <?php for($i=0; $i<$hotel['stars']; $i++): ?><?= icon('star-full', 'w-3 h-3') ?><?php endfor; ?> • 
                                        <?= $package['duration_days'] ?> nights included
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-500">Value</p>
                                    <p class="font-semibold">€<?= number_format($hotel['price_per_night'] * $package['duration_days'], 0) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

                        <?php if (!empty($package['flights'])): ?>
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3l14 9-14 9V3z"/>
                        </svg>
                        Flights
                    </h2>
                    <div class="space-y-4">
                        <?php foreach ($package['flights'] as $flight): ?>
                            <?php $airlineLogo = getAirlineLogoPackage($flight['airline']); ?>
                            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition">
                                <?php if ($airlineLogo): ?>
                                    <div class="w-16 h-16 bg-white rounded-xl flex items-center justify-center shadow-md border border-gray-100 p-2 flex-shrink-0">
                                        <img src="<?= APP_URL ?>/images/airlines/<?= $airlineLogo ?>" alt="<?= htmlspecialchars($flight['airline']) ?>" class="max-w-full max-h-full object-contain">
                                    </div>
                                <?php else: ?>
                                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-700 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-md flex-shrink-0">
                                        <?= strtoupper(substr($flight['airline'], 0, 2)) ?>
                                    </div>
                                <?php endif; ?>
                                <div class="flex-1">
                                    <h3 class="font-semibold"><?= htmlspecialchars($flight['airline']) ?></h3>
                                    <p class="text-gray-600 text-sm">
                                        <?= htmlspecialchars($flight['origin']) ?> → <?= htmlspecialchars($flight['destination']) ?>
                                    </p>
                                    <p class="text-gray-500 text-sm">
                                        Flight <?= htmlspecialchars($flight['flight_number']) ?> • 
                                        <?= ucfirst($flight['class']) ?> class
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-500">Value</p>
                                    <p class="font-semibold">€<?= number_format($flight['price'], 0) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

                        <?php if (!empty($package['activities'])): ?>
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold mb-4 flex items-center gap-2"><?= icon('activity', 'w-6 h-6') ?> Experiences Included</h2>
                    <div class="space-y-4">
                        <?php foreach ($package['activities'] as $activity): ?>
                            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition">
                                <div class="w-16 h-16 rounded-xl overflow-hidden shadow-md flex-shrink-0">
                                    <img src="<?= APP_URL ?>/images/activities/activity<?= $activity['id'] ?>.jpg" alt="<?= htmlspecialchars($activity['name']) ?>" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold"><?= htmlspecialchars($activity['name']) ?></h3>
                                    <p class="text-gray-600 text-sm flex items-center gap-1"><?= icon('location', 'w-3 h-3') ?> <?= htmlspecialchars($activity['location']) ?></p>
                                    <p class="text-gray-500 text-sm">
                                        <?= ucfirst($activity['category']) ?> • 
                                        <?= $activity['duration_hours'] ?> hours
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-500">Value</p>
                                    <p class="font-semibold">€<?= number_format($activity['price'], 0) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

                        <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">What's Included</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="text-gray-700">Round-trip flights</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="text-gray-700"><?= $package['duration_days'] ?> nights accommodation</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="text-gray-700">Airport transfers</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="text-gray-700">Selected activities & tours</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="text-gray-700">Daily breakfast</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="text-gray-700">24/7 support</span>
                    </div>
                </div>
            </div>
        </div>

                <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                                <?php if ($package['savings'] > 0): ?>
                    <div class="bg-green-100 border border-green-300 rounded-lg p-4 mb-4 text-center">
                        <p class="text-green-800 font-semibold flex items-center justify-center gap-1"><?= icon('party', 'w-4 h-4') ?> Save <?= $package['savings_percent'] ?>%!</p>
                        <p class="text-green-600 text-sm">€<?= number_format($package['savings'], 0) ?> off vs. booking separately</p>
                    </div>
                <?php endif; ?>

                                <div class="text-center mb-4">
                    <?php if ($package['items_value'] > $package['base_price']): ?>
                        <p class="text-gray-400 line-through">€<?= number_format($package['items_value'], 0) ?></p>
                    <?php endif; ?>
                    <span class="text-4xl font-bold text-blue-600">€<?= number_format($package['base_price'], 0) ?></span>
                    <span class="text-gray-500">/person</span>
                </div>

                <?php if (Auth::check()): ?>
                    <?php 
                    $tier = $_SESSION['user_tier'] ?? 'bronze';
                    $discounts = ['bronze' => 0, 'silver' => 5, 'gold' => 10, 'platinum' => 15];
                    $discount = $discounts[$tier] ?? 0;
                    ?>
                    <?php if ($discount > 0): ?>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4 text-center">
                            <span class="text-yellow-800 text-sm flex items-center justify-center gap-1"><?= icon('party', 'w-4 h-4') ?> <?= ucfirst($tier) ?> member: extra <?= $discount ?>% off!</span>
                        </div>
                    <?php endif; ?>

                    <a href="<?= APP_URL ?>/packages/<?= $package['id'] ?>/book" 
                       class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Book This Package
                    </a>
                <?php else: ?>
                    <div class="text-center">
                        <p class="text-gray-600 mb-4">Login to book this package</p>
                        <a href="<?= APP_URL ?>/login" class="block bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700">
                            Login to Book
                        </a>
                    </div>
                <?php endif; ?>

                                <div class="mt-6 pt-6 border-t text-sm text-gray-600">
                    <p class="mb-2">✓ Free cancellation up to 14 days before</p>
                    <p class="mb-2">✓ Book now, pay later option</p>
                    <p class="mb-2">✓ Best price guarantee</p>
                    <p>✓ 2x loyalty points on packages!</p>
                </div>
            </div>
        </div>
    </div>
</div>