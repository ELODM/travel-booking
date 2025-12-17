<?php
?>

<div class="min-h-screen bg-gray-100">
        <div class="bg-white shadow-sm">
        <div class="max-w-5xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-8">
                                        <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold text-sm">1</div>
                        <span class="font-medium text-blue-600">Select dates</span>
                    </div>
                    <div class="w-12 h-0.5 bg-blue-600"></div>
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
                <a href="<?= APP_URL ?>/hotels/<?= $hotel['id'] ?>" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <div class="lg:col-span-2">
                                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <div class="flex gap-4">
                        <img src="<?= APP_URL ?>/images/hotel<?= $hotel['id'] ?>.jpg" 
                             alt="<?= htmlspecialchars($hotel['name']) ?>" 
                             class="w-32 h-24 object-cover rounded-lg"
                             onerror="this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?w=200'">
                        <div class="flex-1">
                            <h2 class="text-xl font-bold"><?= htmlspecialchars($hotel['name']) ?></h2>
                            <p class="text-gray-600 flex items-center gap-1 text-sm">
                                <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                                <?= htmlspecialchars($hotel['location']) ?>
                            </p>
                            <div class="flex items-center gap-1 mt-1">
                                <?php for($i=0; $i<$hotel['stars']; $i++): ?>
                                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                <?php endfor; ?>
                                <span class="text-sm text-gray-500 ml-2">(<?= $hotel['review_count'] ?? 0 ?> reviews)</span>
                            </div>
                        </div>
                    </div>
                </div>

                                <?php if (!isset($availability_checked) || !$availability_checked): ?>
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Check Availability
                    </h3>
                    <form action="<?= APP_URL ?>/hotels/<?= $hotel['id'] ?>/check-availability" method="POST" id="availabilityForm">
                        <?= Auth::csrfField() ?>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Check-in</label>
                                <input type="date" name="check_in" required min="<?= date('Y-m-d') ?>"
                                       value="<?= $check_in ?? '' ?>"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Check-out</label>
                                <input type="date" name="check_out" required min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                                       value="<?= $check_out ?? '' ?>"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Guests</label>
                                <select name="guests" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <?php for ($i = 1; $i <= 6; $i++): ?>
                                        <option value="<?= $i ?>" <?= ($guests ?? 1) == $i ? 'selected' : '' ?>><?= $i ?> Guest<?= $i > 1 ? 's' : '' ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="mt-4 bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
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
                                    <p class="font-semibold text-green-800">Room available!</p>
                                    <p class="text-sm text-green-700"><?= date('D, M j', strtotime($check_in)) ?> - <?= date('D, M j, Y', strtotime($check_out)) ?> • <?= $nights ?> night<?= $nights > 1 ? 's' : '' ?> • <?= $guests ?> guest<?= $guests > 1 ? 's' : '' ?></p>
                                </div>
                            </div>
                        </div>

                                                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                            <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Traveler Information
                            </h3>
                            <p class="text-gray-600 text-sm mb-6">Please enter the details of the primary guest. This information will be used for your reservation.</p>

                            <form action="<?= APP_URL ?>/hotels/<?= $hotel['id'] ?>/confirm-booking" method="POST" id="bookingForm">
                                <?= Auth::csrfField() ?>
                                <input type="hidden" name="check_in" value="<?= $check_in ?>">
                                <input type="hidden" name="check_out" value="<?= $check_out ?>">
                                <input type="hidden" name="guests" value="<?= $guests ?>">
                                <input type="hidden" name="nights" value="<?= $nights ?>">
                                <input type="hidden" name="total_price" value="<?= $total_price ?>">

                                                                <div class="border-b pb-6 mb-6">
                                    <h4 class="font-semibold mb-4 flex items-center gap-2">
                                        <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-bold">1</span>
                                        Primary Guest (You)
                                    </h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">First Name *</label>
                                            <input type="text" name="first_name" required
                                                   value="<?= htmlspecialchars($user['name'] ?? '') ?>"
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                   placeholder="John">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Last Name *</label>
                                            <input type="text" name="last_name" required
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                   placeholder="Doe">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                                            <input type="email" name="email" required
                                                   value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                   placeholder="john.doe@email.com">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number *</label>
                                            <input type="tel" name="phone" required
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                   placeholder="+33 6 12 34 56 78">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
                                            <input type="date" name="dob"
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Nationality</label>
                                            <select name="nationality" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                                <option value="">Select nationality</option>
                                                <option value="FR">France</option>
                                                <option value="US">United States</option>
                                                <option value="GB">United Kingdom</option>
                                                <option value="DE">Germany</option>
                                                <option value="ES">Spain</option>
                                                <option value="IT">Italy</option>
                                                <option value="JP">Japan</option>
                                                <option value="CN">China</option>
                                                <option value="other">Other</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                                                <?php if ($guests > 1): ?>
                                <div class="border-b pb-6 mb-6">
                                    <h4 class="font-semibold mb-4">Additional Guests</h4>
                                    <?php for ($i = 2; $i <= $guests; $i++): ?>
                                    <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                                        <h5 class="font-medium mb-3 flex items-center gap-2">
                                            <span class="w-6 h-6 bg-gray-200 text-gray-600 rounded-full flex items-center justify-center text-sm font-bold"><?= $i ?></span>
                                            Guest <?= $i ?>
                                        </h5>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                                                <input type="text" name="guest_<?= $i ?>_first_name"
                                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                       placeholder="First name">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                                                <input type="text" name="guest_<?= $i ?>_last_name"
                                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                       placeholder="Last name">
                                            </div>
                                        </div>
                                    </div>
                                    <?php endfor; ?>
                                </div>
                                <?php endif; ?>

                                                                <div class="mb-6">
                                    <h4 class="font-semibold mb-4 flex items-center gap-2">
                                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                                        Special Requests
                                    </h4>
                                    <textarea name="special_requests" rows="3"
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                              placeholder="Any special requests? (e.g., late check-in, high floor, quiet room...)"></textarea>
                                    <p class="text-sm text-gray-500 mt-1">Special requests are not guaranteed but the hotel will do its best to accommodate them.</p>
                                </div>

                                                                <div class="mb-6">
                                    <h4 class="font-semibold mb-4">Estimated Arrival Time</h4>
                                    <select name="arrival_time" class="w-full md:w-1/2 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">Select arrival time</option>
                                        <option value="14:00-15:00">14:00 - 15:00</option>
                                        <option value="15:00-16:00">15:00 - 16:00</option>
                                        <option value="16:00-17:00">16:00 - 17:00</option>
                                        <option value="17:00-18:00">17:00 - 18:00</option>
                                        <option value="18:00-19:00">18:00 - 19:00</option>
                                        <option value="19:00-20:00">19:00 - 20:00</option>
                                        <option value="20:00-21:00">20:00 - 21:00</option>
                                        <option value="21:00-22:00">21:00 - 22:00</option>
                                        <option value="22:00-23:00">22:00 - 23:00</option>
                                        <option value="23:00-00:00">23:00 - 00:00</option>
                                        <option value="late">After midnight</option>
                                    </select>
                                </div>

                                                                <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                                    <label class="flex items-start gap-3 cursor-pointer">
                                        <input type="checkbox" name="terms" required class="mt-1 w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                        <span class="text-sm text-gray-700">
                                            I agree to the <a href="#" class="text-blue-600 hover:underline">Terms & Conditions</a> and 
                                            <a href="#" class="text-blue-600 hover:underline">Privacy Policy</a>. 
                                            I understand that my booking is subject to the hotel's cancellation policy.
                                        </span>
                                    </label>
                                </div>

                                <button type="submit" class="w-full bg-blue-600 text-white py-4 rounded-lg font-semibold hover:bg-blue-700 transition flex items-center justify-center gap-2 text-lg">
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
                                    <p class="font-semibold text-red-800">Not available for selected dates</p>
                                    <p class="text-sm text-red-700">Please try different dates or check other hotels.</p>
                                </div>
                            </div>
                        </div>
                        <a href="<?= APP_URL ?>/hotels/<?= $hotel['id'] ?>/book" class="inline-flex items-center gap-2 text-blue-600 hover:underline">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            Try different dates
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

                        <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                    <h3 class="font-bold text-lg mb-4">Price Summary</h3>
                    
                    <?php if (isset($availability_checked) && $availability_checked && $is_available): ?>
                        <div class="space-y-3 mb-4">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">€<?= number_format($hotel['price_per_night'], 0) ?> × <?= $nights ?> night<?= $nights > 1 ? 's' : '' ?></span>
                                <span>€<?= number_format($hotel['price_per_night'] * $nights, 2) ?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Taxes & fees</span>
                                <span>€<?= number_format($hotel['price_per_night'] * $nights * 0.1, 2) ?></span>
                            </div>
                            <?php if ($discount > 0): ?>
                            <div class="flex justify-between text-sm text-green-600">
                                <span><?= ucfirst($tier) ?> discount (<?= $discount ?>%)</span>
                                <span>-€<?= number_format($hotel['price_per_night'] * $nights * $discount / 100, 2) ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="border-t pt-4">
                            <div class="flex justify-between font-bold text-lg">
                                <span>Total</span>
                                <span class="text-blue-600">€<?= number_format($total_price, 2) ?></span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Includes taxes and fees</p>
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
                            <p>Select dates to see price</p>
                        </div>
                    <?php endif; ?>

                                        <div class="mt-6 pt-6 border-t">
                        <h4 class="font-semibold mb-3">What's included</h4>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                Free cancellation up to 24h before
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                Pay at the property
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                Instant confirmation
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                24/7 customer support
                            </li>
                        </ul>
                    </div>

                                        <div class="mt-6 pt-6 border-t flex items-center gap-3 text-sm text-gray-600">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <div>
                            <p class="font-semibold text-gray-700">Secure Booking</p>
                            <p class="text-xs">Your data is protected with SSL encryption</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
