<?php
function getAirlineLogoBook($airline) {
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
?>

<div class="min-h-screen bg-gray-100">
        <div class="bg-white shadow-sm">
        <div class="max-w-5xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-8">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full <?= isset($step) && $step >= 1 ? 'bg-blue-600 text-white' : 'bg-gray-300' ?> flex items-center justify-center font-semibold text-sm">1</div>
                        <span class="font-medium <?= isset($step) && $step >= 1 ? 'text-blue-600' : 'text-gray-500' ?>">Select flight</span>
                    </div>
                    <div class="w-12 h-0.5 <?= isset($step) && $step >= 2 ? 'bg-blue-600' : 'bg-gray-300' ?>"></div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full <?= isset($step) && $step >= 2 ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-600' ?> flex items-center justify-center font-semibold text-sm">2</div>
                        <span class="font-medium <?= isset($step) && $step >= 2 ? 'text-blue-600' : 'text-gray-500' ?>">Passenger info</span>
                    </div>
                    <div class="w-12 h-0.5 <?= isset($step) && $step >= 3 ? 'bg-blue-600' : 'bg-gray-300' ?>"></div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full <?= isset($step) && $step >= 3 ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-600' ?> flex items-center justify-center font-semibold text-sm">3</div>
                        <span class="font-medium <?= isset($step) && $step >= 3 ? 'text-blue-600' : 'text-gray-500' ?>">Payment</span>
                    </div>
                </div>
                <a href="<?= APP_URL ?>/flights/<?= $flight['id'] ?>" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <div class="lg:col-span-2">
                                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <?php $airlineLogo = getAirlineLogoBook($flight['airline']); ?>
                    <div class="flex items-center gap-4 mb-4">
                        <?php if ($airlineLogo): ?>
                            <div class="w-14 h-14 bg-gray-100 rounded-lg p-2 flex items-center justify-center">
                                <img src="<?= APP_URL ?>/images/airlines/<?= $airlineLogo ?>" alt="<?= htmlspecialchars($flight['airline']) ?>" class="max-w-full max-h-full object-contain">
                            </div>
                        <?php else: ?>
                            <div class="w-14 h-14 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                            </div>
                        <?php endif; ?>
                        <div>
                            <h2 class="text-xl font-bold"><?= htmlspecialchars($flight['airline']) ?></h2>
                            <p class="text-gray-600">Flight <?= htmlspecialchars($flight['flight_number']) ?> • <?= ucfirst($flight['class']) ?></p>
                        </div>
                    </div>
                    
                                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="text-center">
                            <p class="text-2xl font-bold"><?= date('H:i', strtotime($flight['departure_time'])) ?></p>
                            <p class="font-semibold text-gray-700"><?= htmlspecialchars($flight['origin']) ?></p>
                            <p class="text-sm text-gray-500"><?= date('D, M j', strtotime($flight['departure_time'])) ?></p>
                        </div>
                        <div class="flex-1 px-6">
                            <div class="relative">
                                <div class="h-0.5 bg-gray-300"></div>
                                <div class="absolute top-1/2 left-0 w-2 h-2 bg-blue-600 rounded-full -translate-y-1/2"></div>
                                <div class="absolute top-1/2 right-0 w-2 h-2 bg-blue-600 rounded-full -translate-y-1/2"></div>
                                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white px-2">
                                    <svg class="w-5 h-5 text-blue-600 transform rotate-90" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                                </div>
                            </div>
                            <p class="text-center text-sm text-gray-500 mt-1"><?= $flight['duration_formatted'] ?? 'Direct' ?></p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold"><?= date('H:i', strtotime($flight['arrival_time'])) ?></p>
                            <p class="font-semibold text-gray-700"><?= htmlspecialchars($flight['destination']) ?></p>
                            <p class="text-sm text-gray-500"><?= date('D, M j', strtotime($flight['arrival_time'])) ?></p>
                        </div>
                    </div>
                </div>

                                <?php if (!isset($availability_checked) || !$availability_checked): ?>
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Select Passengers
                    </h3>
                    <form action="<?= APP_URL ?>/flights/<?= $flight['id'] ?>/check-availability" method="POST">
                        <?= Auth::csrfField() ?>
                        <?php $seatsAvailable = $flight['available_seats'] ?? $flight['seats_available'] ?? 10; ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Number of Passengers</label>
                                <select name="passengers" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <?php for ($i = 1; $i <= min(6, $seatsAvailable); $i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?> Passenger<?= $i > 1 ? 's' : '' ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Available Seats</label>
                                <div class="px-4 py-3 bg-gray-100 rounded-lg">
                                    <span class="font-semibold text-green-600"><?= $seatsAvailable ?> seats left</span>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="mt-4 bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Check Availability
                        </button>
                    </form>
                </div>
                <?php endif; ?>

                                <?php if (isset($availability_checked) && $availability_checked): ?>
                    <?php if ($is_available): ?>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                            <div class="flex items-center gap-3">
                                <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                <div>
                                    <p class="font-semibold text-green-800">Seats available!</p>
                                    <p class="text-sm text-green-700"><?= $passengers ?> passenger<?= $passengers > 1 ? 's' : '' ?> • €<?= number_format($flight['price'], 0) ?> per person</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                            <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Passenger Information
                            </h3>
                            <p class="text-gray-600 text-sm mb-6">Enter details exactly as shown on passport/ID</p>

                            <form action="<?= APP_URL ?>/flights/<?= $flight['id'] ?>/confirm-booking" method="POST">
                                <?= Auth::csrfField() ?>
                                <input type="hidden" name="passengers" value="<?= $passengers ?>">
                                <input type="hidden" name="total_price" value="<?= $total_price ?>">

                                <?php for ($i = 1; $i <= $passengers; $i++): ?>
                                <div class="<?= $i > 1 ? 'mt-6 pt-6 border-t' : '' ?>">
                                    <h4 class="font-semibold mb-4 flex items-center gap-2">
                                        <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-bold"><?= $i ?></span>
                                        Passenger <?= $i ?> <?= $i === 1 ? '(Primary Contact)' : '' ?>
                                    </h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">First Name *</label>
                                            <input type="text" name="passenger_<?= $i ?>_first_name" required
                                                   <?= $i === 1 ? 'value="' . htmlspecialchars($user['name'] ?? '') . '"' : '' ?>
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Last Name *</label>
                                            <input type="text" name="passenger_<?= $i ?>_last_name" required
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        </div>
                                        <?php if ($i === 1): ?>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                                            <input type="email" name="email" required
                                                   value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone *</label>
                                            <input type="tel" name="phone" required
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                                   placeholder="+33 6 12 34 56 78">
                                        </div>
                                        <?php endif; ?>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth *</label>
                                            <input type="date" name="passenger_<?= $i ?>_dob" required
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Passport Number *</label>
                                            <input type="text" name="passenger_<?= $i ?>_passport" required
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 uppercase"
                                                   placeholder="AB1234567">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Nationality</label>
                                            <select name="passenger_<?= $i ?>_nationality" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                <option value="FR">France</option>
                                                <option value="US">United States</option>
                                                <option value="GB">United Kingdom</option>
                                                <option value="DE">Germany</option>
                                                <option value="JP">Japan</option>
                                                <option value="other">Other</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <?php endfor; ?>

                                                                <div class="mt-6 pt-6 border-t">
                                    <h4 class="font-semibold mb-4">Seat Preference</h4>
                                    <div class="grid grid-cols-3 gap-3">
                                        <label class="flex items-center gap-2 p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                            <input type="radio" name="seat_preference" value="window" class="text-blue-600">
                                            <span>Window</span>
                                        </label>
                                        <label class="flex items-center gap-2 p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                            <input type="radio" name="seat_preference" value="middle" class="text-blue-600">
                                            <span>Middle</span>
                                        </label>
                                        <label class="flex items-center gap-2 p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                            <input type="radio" name="seat_preference" value="aisle" class="text-blue-600">
                                            <span>Aisle</span>
                                        </label>
                                    </div>
                                </div>

                                                                <div class="mt-6">
                                    <h4 class="font-semibold mb-4">Special Requests</h4>
                                    <div class="space-y-2">
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="special_meal" value="1" class="text-blue-600 rounded">
                                            <span>Special meal (vegetarian, halal, etc.)</span>
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="wheelchair" value="1" class="text-blue-600 rounded">
                                            <span>Wheelchair assistance</span>
                                        </label>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="extra_legroom" value="1" class="text-blue-600 rounded">
                                            <span>Extra legroom (+ €50)</span>
                                        </label>
                                    </div>
                                </div>

                                                                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                                    <label class="flex items-start gap-3 cursor-pointer">
                                        <input type="checkbox" name="terms" required class="mt-1 w-5 h-5 text-blue-600 rounded">
                                        <span class="text-sm text-gray-700">
                                            I confirm that all passenger details are correct and match the travel documents.
                                            I agree to the <a href="#" class="text-blue-600 hover:underline">Terms & Conditions</a>.
                                        </span>
                                    </label>
                                </div>

                                <button type="submit" class="mt-6 w-full bg-blue-600 text-white py-4 rounded-lg font-semibold hover:bg-blue-700 transition flex items-center justify-center gap-2 text-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    Continue to Payment
                                </button>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                            <div class="flex items-center gap-3">
                                <svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                                <div>
                                    <p class="font-semibold text-red-800">Not enough seats available</p>
                                    <p class="text-sm text-red-700">Please try fewer passengers or search for another flight.</p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

                        <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                    <h3 class="font-bold text-lg mb-4">Price Summary</h3>
                    
                    <?php if (isset($availability_checked) && $availability_checked && $is_available): ?>
                        <div class="space-y-3 mb-4">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">€<?= number_format($flight['price'], 0) ?> × <?= $passengers ?> passenger<?= $passengers > 1 ? 's' : '' ?></span>
                                <span>€<?= number_format($flight['price'] * $passengers, 2) ?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Taxes & fees</span>
                                <span>€<?= number_format($flight['price'] * $passengers * 0.1, 2) ?></span>
                            </div>
                            <?php if ($discount > 0): ?>
                            <div class="flex justify-between text-sm text-green-600">
                                <span><?= ucfirst($tier) ?> discount (<?= $discount ?>%)</span>
                                <span>-€<?= number_format($flight['price'] * $passengers * 1.1 * $discount / 100, 2) ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="border-t pt-4">
                            <div class="flex justify-between font-bold text-lg">
                                <span>Total</span>
                                <span class="text-blue-600">€<?= number_format($total_price, 2) ?></span>
                            </div>
                        </div>
                        <div class="mt-4 p-3 bg-green-50 rounded-lg">
                            <div class="flex items-center gap-2 text-green-700 text-sm">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                <span>Earn <strong><?= floor($total_price * 10) ?></strong> loyalty points</span>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-6 text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-2 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                            <p>Select passengers to see price</p>
                        </div>
                    <?php endif; ?>

                                        <div class="mt-6 pt-6 border-t">
                        <h4 class="font-semibold mb-3">What's included</h4>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                1 carry-on bag (8kg)
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                1 personal item
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                Free cancellation 24h
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
