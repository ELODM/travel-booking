<?php
?>

<div class="min-h-screen bg-gray-100">
        <div class="bg-white shadow-sm">
        <div class="max-w-5xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-8">
                                        <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        </div>
                        <span class="font-medium text-green-600">Select dates</span>
                    </div>
                    <div class="w-12 h-0.5 bg-green-500"></div>
                                        <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        </div>
                        <span class="font-medium text-green-600">Traveler info</span>
                    </div>
                    <div class="w-12 h-0.5 bg-blue-600"></div>
                                        <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold text-sm">3</div>
                        <span class="font-medium text-blue-600">Payment</span>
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
                    <h3 class="text-lg font-bold mb-4">Booking Summary</h3>
                    <div class="flex gap-4">
                        <img src="<?= APP_URL ?>/images/hotel<?= $hotel['id'] ?>.jpg" 
                             alt="<?= htmlspecialchars($hotel['name']) ?>" 
                             class="w-24 h-20 object-cover rounded-lg"
                             onerror="this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?w=200'">
                        <div class="flex-1">
                            <h4 class="font-semibold"><?= htmlspecialchars($hotel['name']) ?></h4>
                            <p class="text-sm text-gray-600"><?= htmlspecialchars($hotel['location']) ?></p>
                            <div class="flex gap-4 mt-2 text-sm text-gray-600">
                                <span><?= date('M j', strtotime($booking_data['check_in'])) ?> - <?= date('M j, Y', strtotime($booking_data['check_out'])) ?></span>
                                <span>•</span>
                                <span><?= $booking_data['nights'] ?> night<?= $booking_data['nights'] > 1 ? 's' : '' ?></span>
                                <span>•</span>
                                <span><?= $booking_data['guests'] ?> guest<?= $booking_data['guests'] > 1 ? 's' : '' ?></span>
                            </div>
                        </div>
                    </div>

                                        <div class="mt-4 pt-4 border-t">
                        <h4 class="font-semibold mb-2">Primary Guest</h4>
                        <p class="text-gray-700"><?= htmlspecialchars($booking_data['first_name'] . ' ' . $booking_data['last_name']) ?></p>
                        <p class="text-sm text-gray-600"><?= htmlspecialchars($booking_data['email']) ?> • <?= htmlspecialchars($booking_data['phone']) ?></p>
                    </div>
                </div>

                                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        Payment Method
                    </h3>

                    <form action="<?= APP_URL ?>/hotels/<?= $hotel['id'] ?>/process-payment" method="POST" id="paymentForm">
                        <?= Auth::csrfField() ?>
                                                <input type="hidden" name="check_in" value="<?= $booking_data['check_in'] ?>">
                        <input type="hidden" name="check_out" value="<?= $booking_data['check_out'] ?>">
                        <input type="hidden" name="guests" value="<?= $booking_data['guests'] ?>">
                        <input type="hidden" name="nights" value="<?= $booking_data['nights'] ?>">
                        <input type="hidden" name="total_price" value="<?= $booking_data['total_price'] ?>">
                        <input type="hidden" name="first_name" value="<?= htmlspecialchars($booking_data['first_name']) ?>">
                        <input type="hidden" name="last_name" value="<?= htmlspecialchars($booking_data['last_name']) ?>">
                        <input type="hidden" name="email" value="<?= htmlspecialchars($booking_data['email']) ?>">
                        <input type="hidden" name="phone" value="<?= htmlspecialchars($booking_data['phone']) ?>">
                        <input type="hidden" name="special_requests" value="<?= htmlspecialchars($booking_data['special_requests'] ?? '') ?>">

                                                <div class="space-y-3 mb-6">
                            <label class="flex items-center gap-3 p-4 border-2 border-blue-500 rounded-lg cursor-pointer bg-blue-50">
                                <input type="radio" name="payment_method" value="card" checked class="w-5 h-5 text-blue-600">
                                <div class="flex-1">
                                    <span class="font-medium">Credit / Debit Card</span>
                                    <div class="flex gap-2 mt-1">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Visa_Inc._logo.svg/100px-Visa_Inc._logo.svg.png" alt="Visa" class="h-6">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2a/Mastercard-logo.svg/100px-Mastercard-logo.svg.png" alt="Mastercard" class="h-6">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fa/American_Express_logo_%282018%29.svg/100px-American_Express_logo_%282018%29.svg.png" alt="Amex" class="h-6">
                                    </div>
                                </div>
                            </label>
                            <label class="flex items-center gap-3 p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="payment_method" value="paypal" class="w-5 h-5 text-blue-600">
                                <div class="flex-1">
                                    <span class="font-medium">PayPal</span>
                                    <p class="text-sm text-gray-500">Pay securely with your PayPal account</p>
                                </div>
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b5/PayPal.svg/100px-PayPal.svg.png" alt="PayPal" class="h-6">
                            </label>
                            <label class="flex items-center gap-3 p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="payment_method" value="hotel" class="w-5 h-5 text-blue-600">
                                <div class="flex-1">
                                    <span class="font-medium">Pay at Hotel</span>
                                    <p class="text-sm text-gray-500">Pay when you arrive at the property</p>
                                </div>
                                <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M7 13c1.66 0 3-1.34 3-3S8.66 7 7 7s-3 1.34-3 3 1.34 3 3 3zm12-6h-8v7H3V5H1v15h2v-3h18v3h2v-9c0-2.21-1.79-4-4-4z"/></svg>
                            </label>
                        </div>

                                                <div id="cardDetails" class="space-y-4 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Card Number</label>
                                <div class="relative">
                                    <input type="text" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 pl-12">
                                    <svg class="w-6 h-6 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date</label>
                                    <input type="text" name="card_expiry" placeholder="MM/YY" maxlength="5"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">CVV</label>
                                    <div class="relative">
                                        <input type="text" name="card_cvv" placeholder="123" maxlength="4"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <svg class="w-5 h-5 absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 cursor-help" fill="none" stroke="currentColor" viewBox="0 0 24 24" title="3-digit code on back of card"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Cardholder Name</label>
                                <input type="text" name="card_name" placeholder="JOHN DOE"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 uppercase">
                            </div>
                        </div>

                                                <div class="mb-6">
                            <h4 class="font-semibold mb-4">Billing Address</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Street Address</label>
                                    <input type="text" name="billing_address" placeholder="123 Main Street"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">City</label>
                                    <input type="text" name="billing_city" placeholder="Paris"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Postal Code</label>
                                    <input type="text" name="billing_postal" placeholder="75001"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                                    <select name="billing_country" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="FR">France</option>
                                        <option value="US">United States</option>
                                        <option value="GB">United Kingdom</option>
                                        <option value="DE">Germany</option>
                                        <option value="ES">Spain</option>
                                        <option value="IT">Italy</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                                                <button type="submit" class="w-full bg-green-600 text-white py-4 rounded-lg font-semibold hover:bg-green-700 transition flex items-center justify-center gap-2 text-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Confirm & Pay €<?= number_format($booking_data['total_price'], 2) ?>
                        </button>

                        <p class="text-center text-sm text-gray-500 mt-4">
                            By clicking "Confirm & Pay", you agree to our terms and conditions.
                        </p>
                    </form>
                </div>
            </div>

                        <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                    <h3 class="font-bold text-lg mb-4">Final Price</h3>
                    
                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Room (<?= $booking_data['nights'] ?> night<?= $booking_data['nights'] > 1 ? 's' : '' ?>)</span>
                            <span>€<?= number_format($hotel['price_per_night'] * $booking_data['nights'], 2) ?></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Taxes & fees (10%)</span>
                            <span>€<?= number_format($hotel['price_per_night'] * $booking_data['nights'] * 0.1, 2) ?></span>
                        </div>
                        <?php 
                        $tier = $_SESSION['user_tier'] ?? 'bronze';
                        $discounts = ['bronze' => 0, 'silver' => 5, 'gold' => 10, 'platinum' => 15];
                        $discount = $discounts[$tier] ?? 0;
                        if ($discount > 0): 
                        ?>
                        <div class="flex justify-between text-sm text-green-600">
                            <span><?= ucfirst($tier) ?> discount</span>
                            <span>-<?= $discount ?>%</span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="border-t pt-4">
                        <div class="flex justify-between font-bold text-xl">
                            <span>Total</span>
                            <span class="text-blue-600">€<?= number_format($booking_data['total_price'], 2) ?></span>
                        </div>
                    </div>

                                        <div class="mt-4 p-3 bg-green-50 rounded-lg">
                        <div class="flex items-center gap-2 text-green-700 text-sm">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                            <span>You'll earn <strong><?= floor($booking_data['total_price'] * 10) ?></strong> points</span>
                        </div>
                    </div>

                                        <div class="mt-6 pt-6 border-t">
                        <h4 class="font-semibold mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Cancellation Policy
                        </h4>
                        <p class="text-sm text-gray-600">
                            Free cancellation up to <strong>24 hours</strong> before check-in. 
                            After that, the first night will be charged.
                        </p>
                    </div>

                                        <div class="mt-6 pt-6 border-t flex items-center gap-3">
                        <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <div>
                            <p class="font-semibold text-sm">Secure Payment</p>
                            <p class="text-xs text-gray-500">256-bit SSL encryption</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const cardDetails = document.getElementById('cardDetails');
        if (this.value === 'card') {
            cardDetails.style.display = 'block';
        } else {
            cardDetails.style.display = 'none';
        }
    });
});
document.querySelector('input[name="card_number"]')?.addEventListener('input', function(e) {
    let value = e.target.value.replace(/\s/g, '').replace(/\D/g, '');
    let formatted = value.match(/.{1,4}/g)?.join(' ') || value;
    e.target.value = formatted;
});
document.querySelector('input[name="card_expiry"]')?.addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 2) {
        value = value.substring(0,2) + '/' + value.substring(2);
    }
    e.target.value = value;
});
</script>
