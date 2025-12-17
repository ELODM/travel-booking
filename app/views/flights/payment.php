<?php

function getAirlineLogoPayment($airline) {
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
                        <div class="w-8 h-8 rounded-full bg-green-600 text-white flex items-center justify-center">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        </div>
                        <span class="font-medium text-green-600">Select flight</span>
                    </div>
                    <div class="w-12 h-0.5 bg-green-600"></div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-green-600 text-white flex items-center justify-center">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        </div>
                        <span class="font-medium text-green-600">Passenger info</span>
                    </div>
                    <div class="w-12 h-0.5 bg-blue-600"></div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold text-sm">3</div>
                        <span class="font-medium text-blue-600">Payment</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <div class="lg:col-span-2">
                <form action="<?= APP_URL ?>/flights/<?= $flight['id'] ?>/process-payment" method="POST">
                    <?= Auth::csrfField() ?>
                    <input type="hidden" name="passengers" value="<?= $passengers ?>">
                    <input type="hidden" name="total_price" value="<?= $total_price ?>">

                                        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                        <h3 class="text-lg font-bold mb-6 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            Payment Method
                        </h3>

                                                <div class="flex gap-2 mb-6">
                            <button type="button" onclick="selectPaymentMethod('card')" id="tab-card"
                                    class="flex-1 py-3 px-4 border-2 border-blue-600 bg-blue-50 text-blue-600 rounded-lg font-semibold flex items-center justify-center gap-2 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                Credit/Debit Card
                            </button>
                            <button type="button" onclick="selectPaymentMethod('paypal')" id="tab-paypal"
                                    class="flex-1 py-3 px-4 border-2 border-gray-200 text-gray-600 rounded-lg font-semibold flex items-center justify-center gap-2 transition hover:border-gray-400">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M20.067 8.478c.492.88.556 2.014.3 3.327-.74 3.806-3.276 5.12-6.514 5.12h-.5a.805.805 0 00-.794.68l-.04.22-.63 3.993-.032.17a.804.804 0 01-.794.679H7.72a.483.483 0 01-.477-.558L7.418 21h1.518l.95-6.02h1.606c4.068 0 7.026-1.646 7.926-6.413.132-.696.2-1.328.2-1.893 0-.544-.067-1.033-.2-1.473a4.35 4.35 0 00-.351-.723z"/><path d="M17.867 4.612c.91 1.06 1.166 2.518.736 4.343-.901 3.826-3.702 5.6-7.9 5.6h-1.37c-.487 0-.9.354-.978.832l-.932 5.9H4.12a.48.48 0 01-.474-.56l2.51-15.87a.97.97 0 01.961-.832h5.886c1.894 0 3.384.462 4.364 1.387.19.18.36.376.5.6.06.095.116.193.167.294.028.056.054.113.078.171l-.245-.865z"/></svg>
                                PayPal
                            </button>
                        </div>

                        <input type="hidden" name="payment_method" id="payment_method" value="card">

                                                <div id="card-form">
                            <div class="flex items-center gap-2 mb-4">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg" alt="Visa" class="h-6">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" alt="Mastercard" class="h-6">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/f/fa/American_Express_logo_%282018%29.svg" alt="Amex" class="h-6">
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Cardholder Name *</label>
                                    <input type="text" name="card_holder" id="card_holder" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                           placeholder="Name as it appears on card">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Card Number *</label>
                                    <div class="relative">
                                        <input type="text" name="card_number" id="card_number" required
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 pr-12"
                                               placeholder="1234 5678 9012 3456" maxlength="19">
                                        <svg class="w-6 h-6 absolute right-4 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date *</label>
                                        <input type="text" name="expiry" id="expiry" required
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                               placeholder="MM/YY" maxlength="5">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">CVV *</label>
                                        <div class="relative">
                                            <input type="password" name="cvv" id="cvv" required
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                                   placeholder="123" maxlength="4">
                                            <svg class="w-5 h-5 absolute right-4 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                                                <div id="paypal-form" class="hidden">
                            <div class="text-center py-8">
                                <svg class="w-16 h-16 mx-auto text-blue-500 mb-4" viewBox="0 0 24 24" fill="currentColor"><path d="M20.067 8.478c.492.88.556 2.014.3 3.327-.74 3.806-3.276 5.12-6.514 5.12h-.5a.805.805 0 00-.794.68l-.04.22-.63 3.993-.032.17a.804.804 0 01-.794.679H7.72a.483.483 0 01-.477-.558L7.418 21h1.518l.95-6.02h1.606c4.068 0 7.026-1.646 7.926-6.413.132-.696.2-1.328.2-1.893 0-.544-.067-1.033-.2-1.473a4.35 4.35 0 00-.351-.723z"/><path d="M17.867 4.612c.91 1.06 1.166 2.518.736 4.343-.901 3.826-3.702 5.6-7.9 5.6h-1.37c-.487 0-.9.354-.978.832l-.932 5.9H4.12a.48.48 0 01-.474-.56l2.51-15.87a.97.97 0 01.961-.832h5.886c1.894 0 3.384.462 4.364 1.387.19.18.36.376.5.6.06.095.116.193.167.294.028.056.054.113.078.171l-.245-.865z"/></svg>
                                <p class="text-gray-600 mb-4">You will be redirected to PayPal to complete your payment securely.</p>
                                <p class="text-sm text-gray-500">PayPal email will be used: <?= htmlspecialchars($user['email'] ?? 'your email') ?></p>
                            </div>
                        </div>
                    </div>

                                        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                        <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Billing Address
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Address *</label>
                                <input type="text" name="address" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                       placeholder="123 Main Street">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">City *</label>
                                <input type="text" name="city" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                       placeholder="Paris">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Postal Code *</label>
                                <input type="text" name="postal_code" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                       placeholder="75001">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Country *</label>
                                <select name="country" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="FR">France</option>
                                    <option value="US">United States</option>
                                    <option value="GB">United Kingdom</option>
                                    <option value="DE">Germany</option>
                                    <option value="IT">Italy</option>
                                    <option value="ES">Spain</option>
                                </select>
                            </div>
                        </div>
                    </div>

                                        <button type="submit" class="w-full bg-green-600 text-white py-4 rounded-lg font-bold text-lg hover:bg-green-700 transition flex items-center justify-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Pay €<?= number_format($total_price, 2) ?>
                    </button>

                    <p class="text-center text-sm text-gray-500 mt-4 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Secure payment protected by SSL encryption
                    </p>
                </form>
            </div>

                        <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                    <h3 class="font-bold text-lg mb-4">Flight Summary</h3>

                                        <?php $airlineLogo = getAirlineLogoPayment($flight['airline']); ?>
                    <div class="flex items-center gap-3 mb-4">
                        <?php if ($airlineLogo): ?>
                            <div class="w-10 h-10 bg-gray-100 rounded-lg p-1.5 flex items-center justify-center">
                                <img src="<?= APP_URL ?>/images/airlines/<?= $airlineLogo ?>" alt="<?= htmlspecialchars($flight['airline']) ?>" class="max-w-full max-h-full object-contain">
                            </div>
                        <?php else: ?>
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                            </div>
                        <?php endif; ?>
                        <div>
                            <p class="font-semibold"><?= htmlspecialchars($flight['airline']) ?></p>
                            <p class="text-sm text-gray-600"><?= htmlspecialchars($flight['flight_number']) ?></p>
                        </div>
                    </div>

                                        <div class="bg-gray-50 rounded-lg p-4 mb-4">
                        <div class="flex items-center justify-between text-sm">
                            <div class="text-center">
                                <p class="font-bold"><?= date('H:i', strtotime($flight['departure_time'])) ?></p>
                                <p class="text-gray-600"><?= htmlspecialchars($flight['origin']) ?></p>
                            </div>
                            <div class="flex-1 px-3">
                                <div class="h-0.5 bg-gray-300 relative">
                                    <svg class="w-4 h-4 absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-blue-600 bg-gray-50" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                                </div>
                            </div>
                            <div class="text-center">
                                <p class="font-bold"><?= date('H:i', strtotime($flight['arrival_time'])) ?></p>
                                <p class="text-gray-600"><?= htmlspecialchars($flight['destination']) ?></p>
                            </div>
                        </div>
                        <p class="text-center text-xs text-gray-500 mt-2"><?= date('D, M j, Y', strtotime($flight['departure_time'])) ?></p>
                    </div>

                                        <div class="space-y-2 text-sm mb-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Passengers</span>
                            <span class="font-medium"><?= $passengers ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Class</span>
                            <span class="font-medium"><?= ucfirst($flight['class']) ?></span>
                        </div>
                    </div>

                                        <div class="border-t pt-4">
                        <h4 class="font-semibold mb-3">Price Details</h4>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600"><?= $passengers ?> × €<?= number_format($flight['price'], 0) ?></span>
                                <span>€<?= number_format($flight['price'] * $passengers, 2) ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Taxes & fees</span>
                                <span>€<?= number_format($flight['price'] * $passengers * 0.1, 2) ?></span>
                            </div>
                            <?php if ($discount > 0): ?>
                            <div class="flex justify-between text-green-600">
                                <span><?= ucfirst($tier) ?> discount</span>
                                <span>-<?= $discount ?>%</span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="border-t mt-3 pt-3">
                            <div class="flex justify-between font-bold text-lg">
                                <span>Total</span>
                                <span class="text-blue-600">€<?= number_format($total_price, 2) ?></span>
                            </div>
                        </div>
                    </div>

                                        <div class="mt-4 p-3 bg-green-50 rounded-lg">
                        <div class="flex items-center gap-2 text-green-700 text-sm">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                            <span>You'll earn <strong><?= floor($total_price * 10) ?></strong> points</span>
                        </div>
                    </div>

                                        <div class="mt-4 p-3 bg-blue-50 rounded-lg text-sm">
                        <p class="font-semibold text-blue-800 mb-1">Free cancellation</p>
                        <p class="text-blue-700">Cancel within 24 hours for a full refund</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function selectPaymentMethod(method) {
    document.getElementById('payment_method').value = method;
    document.getElementById('card-form').classList.toggle('hidden', method !== 'card');
    document.getElementById('paypal-form').classList.toggle('hidden', method !== 'paypal');
    const cardInputs = document.querySelectorAll('#card-form input');
    cardInputs.forEach(input => {
        if (method === 'card') {
            input.setAttribute('required', 'required');
        } else {
            input.removeAttribute('required');
        }
    });
    document.getElementById('tab-card').className = method === 'card'
        ? 'flex-1 py-3 px-4 border-2 border-blue-600 bg-blue-50 text-blue-600 rounded-lg font-semibold flex items-center justify-center gap-2 transition'
        : 'flex-1 py-3 px-4 border-2 border-gray-200 text-gray-600 rounded-lg font-semibold flex items-center justify-center gap-2 transition hover:border-gray-400';
    
    document.getElementById('tab-paypal').className = method === 'paypal'
        ? 'flex-1 py-3 px-4 border-2 border-blue-600 bg-blue-50 text-blue-600 rounded-lg font-semibold flex items-center justify-center gap-2 transition'
        : 'flex-1 py-3 px-4 border-2 border-gray-200 text-gray-600 rounded-lg font-semibold flex items-center justify-center gap-2 transition hover:border-gray-400';
}
document.getElementById('card_number')?.addEventListener('input', function(e) {
    let value = e.target.value.replace(/\s/g, '').replace(/\D/g, '');
    let formatted = value.replace(/(\d{4})/g, '$1 ').trim();
    e.target.value = formatted;
});
document.getElementById('expiry')?.addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2, 4);
    }
    e.target.value = value;
});
</script>
