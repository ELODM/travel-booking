<?php
function getPackageImageBook($destination) {
    $images = [
        'Paris' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=800',
        'Tokyo' => 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=800',
        'Bali' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=800',
        'Santorini' => 'https://images.unsplash.com/photo-1613395877344-13d4a8e0d49e?w=800',
        'Maldives' => 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=800',
        'New York' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?w=800',
        'Dubai' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=800',
        'Rome' => 'https://images.unsplash.com/photo-1552832230-c0197dd311b5?w=800',
        'Sydney' => 'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?w=800'
    ];
    return $images[$destination] ?? 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=800';
}
?>

<div class="min-h-screen bg-gray-100">
        <div class="bg-white shadow-sm">
        <div class="max-w-5xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-8">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full <?= isset($step) && $step >= 1 ? 'bg-blue-600 text-white' : 'bg-gray-300' ?> flex items-center justify-center font-semibold text-sm">1</div>
                        <span class="font-medium <?= isset($step) && $step >= 1 ? 'text-blue-600' : 'text-gray-500' ?>">Select dates</span>
                    </div>
                    <div class="w-12 h-0.5 <?= isset($step) && $step >= 2 ? 'bg-blue-600' : 'bg-gray-300' ?>"></div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full <?= isset($step) && $step >= 2 ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-600' ?> flex items-center justify-center font-semibold text-sm">2</div>
                        <span class="font-medium <?= isset($step) && $step >= 2 ? 'text-blue-600' : 'text-gray-500' ?>">Traveler info</span>
                    </div>
                    <div class="w-12 h-0.5 <?= isset($step) && $step >= 3 ? 'bg-blue-600' : 'bg-gray-300' ?>"></div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full <?= isset($step) && $step >= 3 ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-600' ?> flex items-center justify-center font-semibold text-sm">3</div>
                        <span class="font-medium <?= isset($step) && $step >= 3 ? 'text-blue-600' : 'text-gray-500' ?>">Payment</span>
                    </div>
                </div>
                <a href="<?= APP_URL ?>/packages/<?= $package['id'] ?>" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <div class="lg:col-span-2">
                                <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
                    <div class="h-48 relative">
                        <img src="<?= getPackageImageBook($package['destination']) ?>" alt="<?= htmlspecialchars($package['name']) ?>" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <h2 class="text-2xl font-bold"><?= htmlspecialchars($package['name']) ?></h2>
                            <p class="flex items-center gap-2 mt-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <?= htmlspecialchars($package['destination']) ?>
                            </p>
                        </div>
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full">
                            <span class="font-semibold text-blue-600"><?= $package['duration'] ?> days</span>
                        </div>
                    </div>
                    <div class="p-4">
                        <p class="text-gray-600"><?= htmlspecialchars($package['description'] ?? 'An amazing travel experience awaits you!') ?></p>
                    </div>
                </div>

                                <?php if (!isset($availability_checked) || !$availability_checked): ?>
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Select Travel Date & Travelers
                    </h3>
                    <form action="<?= APP_URL ?>/packages/<?= $package['id'] ?>/check-availability" method="POST">
                        <?= Auth::csrfField() ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Departure Date</label>
                                <input type="date" name="travel_date" required
                                       min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Number of Travelers</label>
                                <select name="travelers" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <?php for ($i = 1; $i <= 8; $i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?> Traveler<?= $i > 1 ? 's' : '' ?></option>
                                    <?php endfor; ?>
                                </select>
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
                                    <p class="font-semibold text-green-800">Package available!</p>
                                    <p class="text-sm text-green-700"><?= $travelers ?> traveler<?= $travelers > 1 ? 's' : '' ?> • Starting <?= date('D, M j, Y', strtotime($travel_date)) ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                            <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Traveler Information
                            </h3>
                            <p class="text-gray-600 text-sm mb-6">Please provide details for all travelers</p>

                            <form action="<?= APP_URL ?>/packages/<?= $package['id'] ?>/confirm-booking" method="POST">
                                <?= Auth::csrfField() ?>
                                <input type="hidden" name="travelers" value="<?= $travelers ?>">
                                <input type="hidden" name="travel_date" value="<?= $travel_date ?>">
                                <input type="hidden" name="total_price" value="<?= $total_price ?>">

                                <?php for ($i = 1; $i <= $travelers; $i++): ?>
                                <div class="<?= $i > 1 ? 'mt-6 pt-6 border-t' : '' ?>">
                                    <h4 class="font-semibold mb-4 flex items-center gap-2">
                                        <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-bold"><?= $i ?></span>
                                        Traveler <?= $i ?> <?= $i === 1 ? '(Primary Contact)' : '' ?>
                                    </h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">First Name *</label>
                                            <input type="text" name="traveler_<?= $i ?>_first_name" required
                                                   <?= $i === 1 ? 'value="' . htmlspecialchars($user['name'] ?? '') . '"' : '' ?>
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Last Name *</label>
                                            <input type="text" name="traveler_<?= $i ?>_last_name" required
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
                                            <input type="date" name="traveler_<?= $i ?>_dob" required
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Nationality</label>
                                            <select name="traveler_<?= $i ?>_nationality" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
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
                                    <h4 class="font-semibold mb-4">Room Preference</h4>
                                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                        <label class="flex items-center gap-2 p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                            <input type="radio" name="room_type" value="standard" checked class="text-blue-600">
                                            <span>Standard</span>
                                        </label>
                                        <label class="flex items-center gap-2 p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                            <input type="radio" name="room_type" value="deluxe" class="text-blue-600">
                                            <span>Deluxe (+€50/night)</span>
                                        </label>
                                        <label class="flex items-center gap-2 p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                            <input type="radio" name="room_type" value="suite" class="text-blue-600">
                                            <span>Suite (+€150/night)</span>
                                        </label>
                                    </div>
                                </div>

                                                                <div class="mt-6">
                                    <h4 class="font-semibold mb-3">Special Requests (Optional)</h4>
                                    <textarea name="special_requests" rows="3" 
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                              placeholder="Dietary requirements, accessibility needs, special occasions..."></textarea>
                                </div>

                                                                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                                    <label class="flex items-start gap-3 cursor-pointer">
                                        <input type="checkbox" name="terms" required class="mt-1 w-5 h-5 text-blue-600 rounded">
                                        <span class="text-sm text-gray-700">
                                            I confirm that all traveler details are correct. I agree to the 
                                            <a href="#" class="text-blue-600 hover:underline">Terms & Conditions</a> and 
                                            <a href="#" class="text-blue-600 hover:underline">Cancellation Policy</a>.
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
                                    <p class="font-semibold text-red-800">Package not available</p>
                                    <p class="text-sm text-red-700">Please try different dates or check other packages.</p>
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
                                <span class="text-gray-600">€<?= number_format($package['base_price'], 0) ?> × <?= $travelers ?> traveler<?= $travelers > 1 ? 's' : '' ?></span>
                                <span>€<?= number_format($package['base_price'] * $travelers, 2) ?></span>
                            </div>
                            <?php if ($discount > 0): ?>
                            <div class="flex justify-between text-sm text-green-600">
                                <span><?= ucfirst($tier) ?> discount (<?= $discount ?>%)</span>
                                <span>-€<?= number_format($package['base_price'] * $travelers * $discount / 100, 2) ?></span>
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
                            <svg class="w-12 h-12 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <p>Select dates to see price</p>
                        </div>
                    <?php endif; ?>

                                        <div class="mt-6 pt-6 border-t">
                        <h4 class="font-semibold mb-3">Package Includes</h4>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                <?= $package['duration'] ?> nights accommodation
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                Daily breakfast
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                Airport transfers
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                Guided tours
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                24/7 support
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
