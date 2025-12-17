<?php
function getActivityImageBook($name, $type = 'default') {
    $images = [
        'Eiffel Tower Tour' => 'https://images.unsplash.com/photo-1511739001486-6bfe10ce65f4?w=800',
        'Louvre Museum' => 'https://images.unsplash.com/photo-1499426600726-7f5d8b368b8b?w=800',
        'Diving' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800',
        'Snorkeling' => 'https://images.unsplash.com/photo-1544551763-77ef2d0cfc6c?w=800',
        'Safari' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=800',
        'Cooking Class' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=800',
        'Wine Tasting' => 'https://images.unsplash.com/photo-1510812431401-41d2bd2722f3?w=800',
        'City Tour' => 'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?w=800',
        'Hiking' => 'https://images.unsplash.com/photo-1551632811-561732d1e306?w=800',
        'Spa' => 'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?w=800'
    ];
    
    foreach ($images as $key => $url) {
        if (stripos($name, $key) !== false) {
            return $url;
        }
    }
    return 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=800';
}
?>

<div class="min-h-screen bg-gray-100">
        <div class="bg-white shadow-sm">
        <div class="max-w-5xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-8">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full <?= isset($step) && $step >= 1 ? 'bg-blue-600 text-white' : 'bg-gray-300' ?> flex items-center justify-center font-semibold text-sm">1</div>
                        <span class="font-medium <?= isset($step) && $step >= 1 ? 'text-blue-600' : 'text-gray-500' ?>">Select date</span>
                    </div>
                    <div class="w-12 h-0.5 <?= isset($step) && $step >= 2 ? 'bg-blue-600' : 'bg-gray-300' ?>"></div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full <?= isset($step) && $step >= 2 ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-600' ?> flex items-center justify-center font-semibold text-sm">2</div>
                        <span class="font-medium <?= isset($step) && $step >= 2 ? 'text-blue-600' : 'text-gray-500' ?>">Participant info</span>
                    </div>
                    <div class="w-12 h-0.5 <?= isset($step) && $step >= 3 ? 'bg-blue-600' : 'bg-gray-300' ?>"></div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full <?= isset($step) && $step >= 3 ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-600' ?> flex items-center justify-center font-semibold text-sm">3</div>
                        <span class="font-medium <?= isset($step) && $step >= 3 ? 'text-blue-600' : 'text-gray-500' ?>">Payment</span>
                    </div>
                </div>
                <a href="<?= APP_URL ?>/activities/<?= $activity['id'] ?>" class="text-gray-500 hover:text-gray-700">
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
                        <img src="<?= getActivityImageBook($activity['name']) ?>" alt="<?= htmlspecialchars($activity['name']) ?>" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <h2 class="text-2xl font-bold"><?= htmlspecialchars($activity['name']) ?></h2>
                            <p class="flex items-center gap-2 mt-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <?= htmlspecialchars($activity['location']) ?>
                            </p>
                        </div>
                        <?php if (isset($activity['duration'])): ?>
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full">
                            <span class="font-semibold text-blue-600"><?= $activity['duration'] ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="p-4">
                        <p class="text-gray-600"><?= htmlspecialchars($activity['description'] ?? 'Experience an unforgettable adventure!') ?></p>
                    </div>
                </div>

                                <?php if (!isset($availability_checked) || !$availability_checked): ?>
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Select Date & Participants
                    </h3>
                    <form action="<?= APP_URL ?>/activities/<?= $activity['id'] ?>/check-availability" method="POST">
                        <?= Auth::csrfField() ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Activity Date</label>
                                <input type="date" name="activity_date" required
                                       min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Number of Participants</label>
                                <select name="participants" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <?php for ($i = 1; $i <= 10; $i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?> Participant<?= $i > 1 ? 's' : '' ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <?php if (isset($activity['start_times']) && is_array($activity['start_times'])): ?>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Preferred Time</label>
                                <select name="start_time" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <?php foreach ($activity['start_times'] as $time): ?>
                                        <option value="<?= $time ?>"><?= $time ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php else: ?>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Preferred Time</label>
                                <select name="start_time" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="09:00">09:00 AM</option>
                                    <option value="10:00">10:00 AM</option>
                                    <option value="14:00">02:00 PM</option>
                                    <option value="16:00">04:00 PM</option>
                                </select>
                            </div>
                            <?php endif; ?>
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
                                    <p class="font-semibold text-green-800">Spots available!</p>
                                    <p class="text-sm text-green-700"><?= $participants ?> participant<?= $participants > 1 ? 's' : '' ?> • <?= date('D, M j, Y', strtotime($activity_date)) ?> at <?= $start_time ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                            <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Participant Information
                            </h3>

                            <form action="<?= APP_URL ?>/activities/<?= $activity['id'] ?>/confirm-booking" method="POST">
                                <?= Auth::csrfField() ?>
                                <input type="hidden" name="participants" value="<?= $participants ?>">
                                <input type="hidden" name="activity_date" value="<?= $activity_date ?>">
                                <input type="hidden" name="start_time" value="<?= $start_time ?>">
                                <input type="hidden" name="total_price" value="<?= $total_price ?>">

                                <?php for ($i = 1; $i <= $participants; $i++): ?>
                                <div class="<?= $i > 1 ? 'mt-6 pt-6 border-t' : '' ?>">
                                    <h4 class="font-semibold mb-4 flex items-center gap-2">
                                        <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-bold"><?= $i ?></span>
                                        Participant <?= $i ?> <?= $i === 1 ? '(Primary Contact)' : '' ?>
                                    </h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                                            <input type="text" name="participant_<?= $i ?>_name" required
                                                   <?= $i === 1 ? 'value="' . htmlspecialchars($user['name'] ?? '') . '"' : '' ?>
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Age *</label>
                                            <input type="number" name="participant_<?= $i ?>_age" required min="1" max="120"
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                                   placeholder="Age">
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
                                    </div>
                                </div>
                                <?php endfor; ?>

                                                                <div class="mt-6 pt-6 border-t">
                                    <h4 class="font-semibold mb-4">Health & Safety</h4>
                                    <div class="space-y-3">
                                        <label class="flex items-start gap-3 cursor-pointer">
                                            <input type="checkbox" name="health_confirm" required class="mt-1 w-5 h-5 text-blue-600 rounded">
                                            <span class="text-sm text-gray-700">
                                                All participants are in good health and physically able to participate in this activity.
                                            </span>
                                        </label>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Medical conditions or allergies (optional)</label>
                                            <textarea name="medical_info" rows="2"
                                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                                      placeholder="Any health conditions we should be aware of..."></textarea>
                                        </div>
                                    </div>
                                </div>

                                                                <div class="mt-6">
                                    <h4 class="font-semibold mb-3">Special Requests (Optional)</h4>
                                    <textarea name="special_requests" rows="2" 
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                              placeholder="Language preference, dietary needs, accessibility requirements..."></textarea>
                                </div>

                                                                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                                    <label class="flex items-start gap-3 cursor-pointer">
                                        <input type="checkbox" name="terms" required class="mt-1 w-5 h-5 text-blue-600 rounded">
                                        <span class="text-sm text-gray-700">
                                            I accept the <a href="#" class="text-blue-600 hover:underline">Terms & Conditions</a>, 
                                            <a href="#" class="text-blue-600 hover:underline">Cancellation Policy</a> and 
                                            <a href="#" class="text-blue-600 hover:underline">Waiver Agreement</a>.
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
                                    <p class="font-semibold text-red-800">No spots available</p>
                                    <p class="text-sm text-red-700">Please try a different date or time.</p>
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
                        <?php $pricePerPerson = $activity['price_per_person'] ?? $activity['price'] ?? 0; ?>
                        <div class="space-y-3 mb-4">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">€<?= number_format($pricePerPerson, 0) ?> × <?= $participants ?> participant<?= $participants > 1 ? 's' : '' ?></span>
                                <span>€<?= number_format($pricePerPerson * $participants, 2) ?></span>
                            </div>
                            <?php if ($discount > 0): ?>
                            <div class="flex justify-between text-sm text-green-600">
                                <span><?= ucfirst($tier) ?> discount (<?= $discount ?>%)</span>
                                <span>-€<?= number_format($pricePerPerson * $participants * $discount / 100, 2) ?></span>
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
                            <svg class="w-12 h-12 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <p>Select date to see price</p>
                        </div>
                    <?php endif; ?>

                                        <div class="mt-6 pt-6 border-t">
                        <h4 class="font-semibold mb-3">Activity Details</h4>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <?php if (isset($activity['duration'])): ?>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Duration: <?= $activity['duration'] ?>
                            </li>
                            <?php endif; ?>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <?= htmlspecialchars($activity['location']) ?>
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                Instant confirmation
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                Mobile tickets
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
