<?php

$categoryIconNames = [
    'sightseeing' => 'cultural',
    'adventure' => 'adventure',
    'cultural' => 'cultural',
    'food' => 'food',
    'relaxation' => 'relaxation',
    'sports' => 'activity'
];
?>

<div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-6">
        <a href="<?= APP_URL ?>/activities" class="text-blue-600 hover:underline">← Back to Activities</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2">
                        <div class="bg-gradient-to-r from-purple-400 to-pink-500 h-80 rounded-lg flex items-center justify-center mb-6 relative">
                <?= icon($categoryIconNames[$activity['category']] ?? 'activity', 'w-32 h-32') ?>
                <span class="absolute top-4 left-4 bg-white/90 text-gray-700 px-4 py-2 rounded-full">
                    <?= ucfirst($activity['category']) ?>
                </span>
            </div>

                        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h1 class="text-3xl font-bold"><?= htmlspecialchars($activity['name']) ?></h1>
                        <p class="text-gray-600 mt-1 flex items-center gap-1"><?= icon('location', 'w-4 h-4') ?> <?= htmlspecialchars($activity['location']) ?></p>
                    </div>
                    <div class="text-right">
                        <div class="flex items-center gap-2">
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded text-sm flex items-center gap-1">
                                <?= icon('star', 'w-4 h-4') ?> <?= $activity['avg_rating'] ?>
                            </span>
                            <span class="text-gray-500 text-sm">(<?= $activity['review_count'] ?> reviews)</span>
                        </div>
                    </div>
                </div>

                <p class="text-gray-700 mb-6"><?= nl2br(htmlspecialchars($activity['description'])) ?></p>

                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 border-t pt-6">
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <p class="text-gray-500 text-sm">Duration</p>
                        <p class="font-semibold"><?= $activity['duration_hours'] ?> hours</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <p class="text-gray-500 text-sm">Category</p>
                        <p class="font-semibold"><?= ucfirst($activity['category']) ?></p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <p class="text-gray-500 text-sm">Language</p>
                        <p class="font-semibold">English</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <p class="text-gray-500 text-sm">Group Size</p>
                        <p class="font-semibold">Up to 20</p>
                    </div>
                </div>

                                <div class="border-t mt-6 pt-6">
                    <h3 class="font-semibold mb-4">What's Included</h3>
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div class="flex items-center gap-2">
                            <span class="text-green-500">✓</span>
                            <span>Professional guide</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-green-500">✓</span>
                            <span>Hotel pickup/drop-off</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-green-500">✓</span>
                            <span>All entrance fees</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-green-500">✓</span>
                            <span>Photos included</span>
                        </div>
                    </div>
                </div>
            </div>

                        <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Reviews</h2>

                                <?php if (Auth::check() && !$hasReviewed): ?>
                    <form action="<?= APP_URL ?>/activities/<?= $activity['id'] ?>/review" method="POST" class="mb-6 border-b pb-6">
                        <?= Auth::csrfField() ?>
                        <h3 class="font-semibold mb-3">Share Your Experience</h3>
                        
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Rating</label>
                            <select name="rating" required class="px-3 py-2 border border-gray-300 rounded-lg">
                                <option value="">Select rating</option>
                                <option value="5">⭐⭐⭐⭐⭐ Amazing</option>
                                <option value="4">⭐⭐⭐⭐ Great</option>
                                <option value="3">⭐⭐⭐ Good</option>
                                <option value="2">⭐⭐ Fair</option>
                                <option value="1">⭐ Poor</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Your Review</label>
                            <textarea 
                                name="comment" 
                                rows="3" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                                placeholder="Tell others about your experience..."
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

                                <?php if (empty($activity['reviews'])): ?>
                    <p class="text-gray-500">No reviews yet. Be the first!</p>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($activity['reviews'] as $review): ?>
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
                    <span class="text-3xl font-bold text-blue-600">€<?= number_format($activity['price'], 0) ?></span>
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
                            <span class="text-yellow-800 text-sm flex items-center justify-center gap-1"><?= icon('party', 'w-4 h-4') ?> <?= ucfirst($tier) ?> member: <?= $discount ?>% off!</span>
                        </div>
                    <?php endif; ?>

                    <a href="<?= APP_URL ?>/activities/<?= $activity['id'] ?>/book" 
                       class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Book This Activity
                    </a>
                <?php else: ?>
                    <div class="text-center">
                        <p class="text-gray-600 mb-4">Login to book this activity</p>
                        <a href="<?= APP_URL ?>/login" class="block bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700">
                            Login to Book
                        </a>
                    </div>
                <?php endif; ?>

                                <div class="mt-6 pt-6 border-t text-sm text-gray-600">
                    <p class="mb-2">✓ Free cancellation 24h before</p>
                    <p class="mb-2">✓ Instant confirmation</p>
                    <p class="mb-2">✓ Mobile voucher accepted</p>
                    <p>✓ Earn loyalty points</p>
                </div>
            </div>

                        <?php if (!empty($similarActivities)): ?>
                <div class="bg-white rounded-lg shadow-md p-6 mt-6">
                    <h3 class="font-semibold mb-4">Similar Experiences</h3>
                    <div class="space-y-4">
                        <?php foreach (array_slice($similarActivities, 0, 3) as $similar): ?>
                            <a href="<?= APP_URL ?>/activities/<?= $similar['id'] ?>" class="block hover:bg-gray-50 rounded-lg p-2 -mx-2">
                                <p class="font-medium"><?= htmlspecialchars($similar['name']) ?></p>
                                <p class="text-sm text-gray-500">€<?= number_format($similar['price'], 0) ?>/person</p>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>