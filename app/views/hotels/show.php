<?php
?>

<div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-6">
        <a href="<?= APP_URL ?>/hotels" class="text-blue-600 hover:underline">← Back to Hotels</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2">
                        <div class="h-80 rounded-lg overflow-hidden mb-6 shadow-lg">
                <img src="<?= APP_URL ?>/images/hotel<?= $hotel['id'] ?>.jpg" 
                     alt="<?= htmlspecialchars($hotel['name']) ?>" 
                     class="w-full h-full object-cover"
                     onerror="this.parentElement.innerHTML='<div class=\'w-full h-full bg-gradient-to-r from-blue-400 to-blue-600 flex items-center justify-center\'><svg class=\'w-32 h-32 text-white/50\' fill=\'currentColor\' viewBox=\'0 0 24 24\'><path d=\'M19 7h-8v6h8V7zm2-4h-2V1h-2v2H7V1H5v2H3c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H3V9h18v10z\'/></svg></div>'">
            </div>

                        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h1 class="text-3xl font-bold"><?= htmlspecialchars($hotel['name']) ?></h1>
                        <p class="text-gray-600 mt-1 flex items-center gap-1">
                            <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                            <?= htmlspecialchars($hotel['location']) ?>
                        </p>
                    </div>
                    <div class="text-right">
                        <div class="flex gap-0.5">
                            <?php for($i=0; $i<$hotel['stars']; $i++): ?>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                            <?php endfor; ?>
                        </div>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm flex items-center gap-1 font-semibold">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                <?= $hotel['avg_rating'] ?>
                            </span>
                            <span class="text-gray-500 text-sm">(<?= $hotel['review_count'] ?> reviews)</span>
                        </div>
                    </div>
                </div>

                <p class="text-gray-700 mb-4"><?= nl2br(htmlspecialchars($hotel['description'])) ?></p>

                                <?php if (!empty($hotel['amenities_list'])): ?>
                    <div class="border-t pt-4">
                        <h3 class="font-semibold mb-3">Amenities</h3>
                        <div class="flex flex-wrap gap-2">
                            <?php 
                            $amenityIcons = [
                                'wifi' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M1 9l2 2c4.97-4.97 13.03-4.97 18 0l2-2C16.93 2.93 7.08 2.93 1 9zm8 8l3 3 3-3c-1.65-1.66-4.34-1.66-6 0zm-4-4l2 2c2.76-2.76 7.24-2.76 10 0l2-2C15.14 9.14 8.87 9.14 5 13z"/></svg> WiFi',
                                'pool' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 21c-1.11 0-1.73-.37-2.18-.64-.37-.22-.6-.36-1.15-.36-.56 0-.78.13-1.15.36-.46.27-1.07.64-2.18.64s-1.73-.37-2.18-.64c-.37-.22-.6-.36-1.15-.36-.56 0-.78.13-1.15.36-.46.27-1.08.64-2.19.64-1.11 0-1.73-.37-2.18-.64-.37-.23-.6-.36-1.15-.36s-.78.13-1.15.36c-.46.27-1.08.64-2.19.64v-2c.56 0 .78-.13 1.15-.36.46-.27 1.08-.64 2.19-.64s1.73.37 2.18.64c.37.23.59.36 1.15.36.56 0 .78-.13 1.15-.36.46-.27 1.08-.64 2.19-.64 1.11 0 1.73.37 2.18.64.37.22.6.36 1.15.36s.78-.13 1.15-.36c.45-.27 1.07-.64 2.18-.64s1.73.37 2.18.64c.37.22.6.36 1.15.36v2zM8.67 12c.56 0 .78-.13 1.15-.36.46-.27 1.08-.64 2.19-.64 1.11 0 1.73.37 2.18.64.37.22.6.36 1.15.36s.78-.13 1.15-.36c.45-.27 1.07-.64 2.18-.64s1.73.37 2.18.64c.37.22.6.36 1.15.36v-2c-1.11 0-1.73-.37-2.18-.64-.37-.22-.6-.36-1.15-.36-.56 0-.78.13-1.15.36-.45.27-1.07.64-2.18.64s-1.73-.37-2.18-.64c-.37-.22-.6-.36-1.15-.36-.56 0-.78.13-1.15.36-.45.27-1.07.64-2.18.64s-1.73-.37-2.18-.64c-.37-.22-.6-.36-1.15-.36-.56 0-.78.13-1.15.36-.45.27-1.07.64-2.18.64v2c.56 0 .78-.13 1.15-.36.45-.27 1.07-.64 2.18-.64 1.11 0 1.73.37 2.18.64.37.22.6.36 1.15.36zM8.67 17c.56 0 .78-.13 1.15-.36.46-.27 1.08-.64 2.19-.64 1.11 0 1.73.37 2.18.64.37.22.6.36 1.15.36s.78-.13 1.15-.36c.45-.27 1.07-.64 2.18-.64s1.73.37 2.18.64c.37.22.6.36 1.15.36v-2c-1.11 0-1.73-.37-2.18-.64-.37-.22-.6-.36-1.15-.36-.56 0-.78.13-1.15.36-.45.27-1.07.64-2.18.64s-1.73-.37-2.18-.64c-.37-.22-.6-.36-1.15-.36-.56 0-.78.13-1.15.36-.45.27-1.07.64-2.18.64s-1.73-.37-2.18-.64c-.37-.22-.6-.36-1.15-.36-.56 0-.78.13-1.15.36-.45.27-1.07.64-2.18.64v2c.56 0 .78-.13 1.15-.36.45-.27 1.07-.64 2.18-.64 1.11 0 1.73.37 2.18.64.37.22.6.36 1.15.36z"/></svg> Pool',
                                'parking' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M13 3H6v18h4v-6h3c3.31 0 6-2.69 6-6s-2.69-6-6-6zm.2 8H10V7h3.2c1.1 0 2 .9 2 2s-.9 2-2 2z"/></svg> Parking',
                                'gym' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.57 14.86L22 13.43 20.57 12 17 15.57 8.43 7 12 3.43 10.57 2 9.14 3.43 7.71 2 5.57 4.14 4.14 2.71 2.71 4.14l1.43 1.43L2 7.71l1.43 1.43L2 10.57 3.43 12 7 8.43 15.57 17 12 20.57 13.43 22l1.43-1.43L16.29 22l2.14-2.14 1.43 1.43 1.43-1.43-1.43-1.43L22 16.29z"/></svg> Gym',
                                'spa' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M15.49 9.63c-.18-2.79-1.31-5.51-3.43-7.63-2.14 2.14-3.32 4.86-3.55 7.63 1.28.68 2.46 1.56 3.49 2.63 1.03-1.06 2.21-1.94 3.49-2.63zm-6.5 2.65c-.14-.1-.3-.19-.45-.29.15.11.31.19.45.29zm6.42-.25c-.13.09-.27.16-.4.26.13-.1.27-.17.4-.26zM12 15.45C9.85 12.17 6.18 10 2 10c0 5.32 3.36 9.82 8.03 11.49.63.23 1.29.4 1.97.51.68-.12 1.34-.29 1.97-.51C18.64 19.82 22 15.32 22 10c-4.18 0-7.85 2.17-10 5.45z"/></svg> Spa',
                                'restaurant' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M11 9H9V2H7v7H5V2H3v7c0 2.12 1.66 3.84 3.75 3.97V22h2.5v-9.03C11.34 12.84 13 11.12 13 9V2h-2v7zm5-3v8h2.5v8H21V2c-2.76 0-5 2.24-5 4z"/></svg> Restaurant',
                                'bar' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M21 5V3H3v2l8 9v5H6v2h12v-2h-5v-5l8-9zM7.43 7L5.66 5h12.69l-1.78 2H7.43z"/></svg> Bar',
                                'ac' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 11h-4.17l3.24-3.24-1.41-1.42L15 11h-2V9l4.66-4.66-1.42-1.41L13 6.17V2h-2v4.17L7.76 2.93 6.34 4.34 11 9v2H9L4.34 6.34 2.93 7.76 6.17 11H2v2h4.17l-3.24 3.24 1.41 1.42L9 13h2v2l-4.66 4.66 1.42 1.41L11 17.83V22h2v-4.17l3.24 3.24 1.42-1.41L13 15v-2h2l4.66 4.66 1.41-1.42L17.83 13H22z"/></svg> AC',
                                'breakfast' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18 3H6C3.79 3 2 4.79 2 7c0 1.48.81 2.75 2 3.45V19c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2v-8.55c1.19-.69 2-1.97 2-3.45 0-2.21-1.79-4-4-4zm-2 9H8v-2h8v2z"/></svg> Breakfast'
                            ];
                            foreach ($hotel['amenities_list'] as $amenity): 
                                $label = $amenityIcons[$amenity] ?? ucfirst($amenity);
                            ?>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm flex items-center gap-1">
                                    <?= $label ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

                        <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Guest Reviews</h2>

                                <?php if (Auth::check() && !$hasReviewed): ?>
                    <form action="<?= APP_URL ?>/hotels/<?= $hotel['id'] ?>/review" method="POST" class="mb-6 border-b pb-6">
                        <?= Auth::csrfField() ?>
                        <h3 class="font-semibold mb-3">Write a Review</h3>
                        
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Rating</label>
                            <select name="rating" required class="px-3 py-2 border border-gray-300 rounded-lg">
                                <option value="">Select rating</option>
                                <option value="5">5 Stars - Excellent</option>
                                <option value="4">4 Stars - Very Good</option>
                                <option value="3">3 Stars - Good</option>
                                <option value="2">2 Stars - Fair</option>
                                <option value="1">1 Star - Poor</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Comment</label>
                            <textarea 
                                name="comment" 
                                rows="3" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                                placeholder="Share your experience..."
                            ></textarea>
                        </div>

                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            Submit Review
                        </button>
                    </form>
                <?php elseif (!Auth::check()): ?>
                    <p class="mb-6 text-gray-600 border-b pb-6">
                        <a href="<?= APP_URL ?>/login" class="text-blue-600 hover:underline">Login</a> to write a review
                    </p>
                <?php endif; ?>

                                <?php if (empty($hotel['reviews'])): ?>
                    <p class="text-gray-500">No reviews yet. Be the first to review!</p>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($hotel['reviews'] as $review): ?>
                            <div class="border-b pb-4 last:border-0">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <span class="font-semibold"><?= htmlspecialchars($review['user_name']) ?></span>
                                        <span class="text-yellow-500 ml-2">
                                            <?= str_repeat('⭐', $review['rating']) ?>
                                        </span>
                                    </div>
                                    <span class="text-gray-500 text-sm">
                                        <?= date('M j, Y', strtotime($review['created_at'])) ?>
                                    </span>
                                </div>
                                <?php if ($review['comment']): ?>
                                    <p class="text-gray-700"><?= nl2br(htmlspecialchars($review['comment'])) ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

                <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                <div class="text-center mb-4">
                    <span class="text-3xl font-bold text-blue-600">€<?= number_format($hotel['price_per_night'], 0) ?></span>
                    <span class="text-gray-500">/night</span>
                </div>

                <?php if (Auth::check()): ?>
                    <?php 
                    $tier = $_SESSION['user_tier'] ?? 'bronze';
                    $discounts = ['bronze' => 0, 'silver' => 5, 'gold' => 10, 'platinum' => 15];
                    $discount = $discounts[$tier] ?? 0;
                    ?>
                    <?php if ($discount > 0): ?>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4 text-center">
                            <span class="text-yellow-800 text-sm flex items-center justify-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                <?= ucfirst($tier) ?> member: <?= $discount ?>% off!
                            </span>
                        </div>
                    <?php endif; ?>

                                        <a href="<?= APP_URL ?>/hotels/<?= $hotel['id'] ?>/book" 
                       class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Book Now
                    </a>
                <?php else: ?>
                    <div class="text-center">
                        <p class="text-gray-600 mb-4">Login to book this hotel</p>
                        <a href="<?= APP_URL ?>/login" class="block bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                            Login to Book
                        </a>
                    </div>
                <?php endif; ?>

                                <div class="mt-6 pt-6 border-t text-sm text-gray-600">
                    <p class="mb-2 flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        Free cancellation
                    </p>
                    <p class="mb-2 flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        Pay at the hotel
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        Earn loyalty points
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>