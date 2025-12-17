<?php
function getAirlineLogo($airline) {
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
        'Ryanair' => 'ryanair.png',
        'EasyJet' => 'easyjet.png',
        'Iberia' => 'iberia.png',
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
    <h1 class="text-3xl font-bold mb-8">Search Flights</h1>

        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form action="<?= APP_URL ?>/flights" method="GET">
                        <div class="flex gap-4 mb-6">
                <label class="flex items-center">
                    <input type="radio" name="trip_type" value="one_way" 
                           <?= $tripType === 'one_way' ? 'checked' : '' ?>
                           class="mr-2" onchange="toggleReturnDate(this)">
                    <span>One Way</span>
                </label>
                <label class="flex items-center">
                    <input type="radio" name="trip_type" value="round" 
                           <?= $tripType === 'round' ? 'checked' : '' ?>
                           class="mr-2" onchange="toggleReturnDate(this)">
                    <span>Round Trip</span>
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
                                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">From</label>
                    <select name="origin" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Any Origin</option>
                        <?php foreach ($origins as $origin): ?>
                            <option value="<?= htmlspecialchars($origin) ?>" <?= $filters['origin'] === $origin ? 'selected' : '' ?>>
                                <?= htmlspecialchars($origin) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">To</label>
                    <select name="destination" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Any Destination</option>
                        <?php foreach ($destinations as $dest): ?>
                            <option value="<?= htmlspecialchars($dest) ?>" <?= $filters['destination'] === $dest ? 'selected' : '' ?>>
                                <?= htmlspecialchars($dest) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Departure</label>
                    <input 
                        type="date" 
                        name="date" 
                        value="<?= htmlspecialchars($filters['date']) ?>"
                        min="<?= date('Y-m-d') ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                                <div id="returnDateField" class="<?= $tripType === 'round' ? '' : 'hidden' ?>">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Return</label>
                    <input 
                        type="date" 
                        name="return_date" 
                        value="<?= htmlspecialchars($returnDate) ?>"
                        min="<?= date('Y-m-d') ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Passengers</label>
                    <select name="passengers" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <?php for ($i = 1; $i <= 9; $i++): ?>
                            <option value="<?= $i ?>" <?= $filters['passengers'] == $i ? 'selected' : '' ?>>
                                <?= $i ?> Passenger<?= $i > 1 ? 's' : '' ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Class</label>
                    <select name="class" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Any Class</option>
                        <option value="economy" <?= $filters['class'] === 'economy' ? 'selected' : '' ?>>Economy</option>
                        <option value="business" <?= $filters['class'] === 'business' ? 'selected' : '' ?>>Business</option>
                        <option value="first" <?= $filters['class'] === 'first' ? 'selected' : '' ?>>First Class</option>
                    </select>
                </div>
            </div>

                        <div class="flex justify-between items-end mt-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sort By</label>
                    <select name="sort" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="departure" <?= $filters['sort'] === 'departure' ? 'selected' : '' ?>>Departure Time</option>
                        <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                        <option value="duration" <?= $filters['sort'] === 'duration' ? 'selected' : '' ?>>Duration</option>
                    </select>
                </div>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    🔍 Search Flights
                </button>
            </div>
        </form>
    </div>

        <div class="mb-8">
        <h2 class="text-xl font-semibold mb-4">
            <?= $tripType === 'round' ? 'Outbound Flights' : 'Available Flights' ?>
            <span class="text-gray-500 text-base font-normal">(<?= count($flights) ?> found)</span>
        </h2>

        <?php if (empty($flights)): ?>
            <div class="bg-white rounded-lg shadow-md p-8 text-center">
                <div class="mb-4"><?= icon('plane', 'w-16 h-16 mx-auto') ?></div>
                <h3 class="text-xl font-semibold text-gray-600">No flights found</h3>
                <p class="text-gray-500">Try adjusting your search criteria</p>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($flights as $flight): ?>
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 group">
                        <div class="flex flex-col md:flex-row">
                            <div class="flex-1 p-6">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                                                        <div class="flex items-center gap-4">
                                        <?php $logo = getAirlineLogo($flight['airline']); ?>
                                        <?php if ($logo): ?>
                                            <div class="w-20 h-14 bg-white rounded-xl flex items-center justify-center shadow-md border border-gray-100 p-2">
                                                <img src="<?= APP_URL ?>/images/airlines/<?= $logo ?>" 
                                                     alt="<?= htmlspecialchars($flight['airline']) ?>" 
                                                     class="max-w-full max-h-full object-contain">
                                            </div>
                                        <?php else: ?>
                                            <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-md">
                                                <?= strtoupper(substr($flight['airline'], 0, 2)) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <p class="font-bold text-lg"><?= htmlspecialchars($flight['airline']) ?></p>
                                            <p class="text-gray-500 text-sm"><?= htmlspecialchars($flight['flight_number']) ?></p>
                                        </div>
                                    </div>

                                                                        <div class="flex items-center gap-6">
                                                                                <div class="text-center">
                                            <p class="text-2xl font-bold text-gray-800"><?= date('H:i', strtotime($flight['departure_time'])) ?></p>
                                            <p class="text-gray-600 text-sm font-medium"><?= htmlspecialchars($flight['origin']) ?></p>
                                            <p class="text-gray-400 text-xs"><?= date('M j', strtotime($flight['departure_time'])) ?></p>
                                        </div>

                                                                                <div class="text-center px-4">
                                            <p class="text-gray-500 text-sm font-medium"><?= $flight['duration_formatted'] ?></p>
                                            <div class="w-28 h-px bg-gradient-to-r from-blue-300 via-blue-500 to-blue-300 my-2 relative">
                                                <svg class="absolute -right-3 -top-2 w-5 h-5 text-blue-500 transform rotate-90" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
                                                </svg>
                                            </div>
                                            <p class="text-green-600 text-xs font-medium">Direct</p>
                                        </div>

                                                                                <div class="text-center">
                                            <p class="text-2xl font-bold text-gray-800"><?= date('H:i', strtotime($flight['arrival_time'])) ?></p>
                                            <p class="text-gray-600 text-sm font-medium"><?= htmlspecialchars($flight['destination']) ?></p>
                                            <p class="text-gray-400 text-xs"><?= date('M j', strtotime($flight['arrival_time'])) ?></p>
                                        </div>
                                    </div>

                                                                        <div class="text-center">
                                        <span class="inline-block px-4 py-2 rounded-full text-sm font-medium
                                            <?php
                                            switch ($flight['class']) {
                                                case 'first': echo 'bg-purple-100 text-purple-800'; break;
                                                case 'business': echo 'bg-blue-100 text-blue-800'; break;
                                                default: echo 'bg-gray-100 text-gray-800';
                                            }
                                            ?>
                                        ">
                                            <?= ucfirst($flight['class']) ?> Class
                                        </span>
                                        <p class="text-orange-600 text-sm mt-1 font-medium"><?= $flight['seats_available'] ?> seats left</p>
                                    </div>

                                                                        <div class="text-right">
                                        <p class="text-3xl font-bold text-blue-600">€<?= number_format($flight['price'], 0) ?></p>
                                        <p class="text-gray-500 text-sm">per person</p>
                                        <a href="<?= APP_URL ?>/flights/<?= $flight['id'] ?>" 
                                           class="inline-block mt-2 bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                                            Select Flight
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

        <?php if ($tripType === 'round' && !empty($returnFlights)): ?>
        <div>
            <h2 class="text-xl font-semibold mb-4">
                Return Flights
                <span class="text-gray-500 text-base font-normal">(<?= count($returnFlights) ?> found)</span>
            </h2>

            <div class="space-y-4">
                <?php foreach ($returnFlights as $flight): ?>
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 group border-l-4 border-green-500">
                        <div class="flex flex-col md:flex-row">
                            <div class="flex-1 p-6">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                                                        <div class="flex items-center gap-4">
                                        <?php $logoReturn = getAirlineLogo($flight['airline']); ?>
                                        <?php if ($logoReturn): ?>
                                            <div class="w-20 h-14 bg-white rounded-xl flex items-center justify-center shadow-md border border-green-200 p-2">
                                                <img src="<?= APP_URL ?>/images/airlines/<?= $logoReturn ?>" 
                                                     alt="<?= htmlspecialchars($flight['airline']) ?>" 
                                                     class="max-w-full max-h-full object-contain">
                                            </div>
                                        <?php else: ?>
                                            <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-700 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-md">
                                                <?= strtoupper(substr($flight['airline'], 0, 2)) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <p class="font-bold text-lg"><?= htmlspecialchars($flight['airline']) ?></p>
                                            <p class="text-gray-500 text-sm"><?= htmlspecialchars($flight['flight_number']) ?></p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-6">
                                        <div class="text-center">
                                            <p class="text-2xl font-bold text-gray-800"><?= date('H:i', strtotime($flight['departure_time'])) ?></p>
                                            <p class="text-gray-600 text-sm font-medium"><?= htmlspecialchars($flight['origin']) ?></p>
                                        </div>
                                        <div class="text-center px-4">
                                            <p class="text-gray-500 text-sm font-medium"><?= $flight['duration_formatted'] ?></p>
                                            <div class="w-28 h-px bg-gradient-to-r from-green-300 via-green-500 to-green-300 my-2 relative">
                                                <svg class="absolute -right-3 -top-2 w-5 h-5 text-green-500 transform rotate-90" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
                                                </svg>
                                            </div>
                                            <p class="text-green-600 text-xs font-medium">Direct</p>
                                        </div>
                                        <div class="text-center">
                                            <p class="text-2xl font-bold text-gray-800"><?= date('H:i', strtotime($flight['arrival_time'])) ?></p>
                                            <p class="text-gray-600 text-sm font-medium"><?= htmlspecialchars($flight['destination']) ?></p>
                                        </div>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-3xl font-bold text-green-600">€<?= number_format($flight['price'], 0) ?></p>
                                        <p class="text-gray-500 text-sm">per person</p>
                                        <a href="<?= APP_URL ?>/flights/<?= $flight['id'] ?>" 
                                           class="inline-block mt-2 bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition font-medium">
                                            Select Return
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
function toggleReturnDate(radio) {
    const returnField = document.getElementById('returnDateField');
    if (radio.value === 'round') {
        returnField.classList.remove('hidden');
    } else {
        returnField.classList.add('hidden');
    }
}
</script>