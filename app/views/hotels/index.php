<?php
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Find Your Perfect Hotel</h1>

        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form action="<?= APP_URL ?>/hotels" method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-4">
                        <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                <select name="location" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">All Locations</option>
                    <?php foreach ($locations as $loc): ?>
                        <option value="<?= htmlspecialchars($loc) ?>" <?= $filters['location'] === $loc ? 'selected' : '' ?>>
                            <?= htmlspecialchars($loc) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

                        <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Min Price</label>
                <input 
                    type="number" 
                    name="min_price" 
                    value="<?= htmlspecialchars($filters['min_price']) ?>"
                    placeholder="€0"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                >
            </div>

                        <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Max Price</label>
                <input 
                    type="number" 
                    name="max_price" 
                    value="<?= htmlspecialchars($filters['max_price']) ?>"
                    placeholder="€500"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                >
            </div>

                        <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Stars</label>
                <select name="stars" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Any</option>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <option value="<?= $i ?>" <?= $filters['stars'] == $i ? 'selected' : '' ?>>
                            <?= $i ?> Star<?= $i > 1 ? 's' : '' ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

                        <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sort By</label>
                <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="rating" <?= $filters['sort'] === 'rating' ? 'selected' : '' ?>>Best Rating</option>
                    <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                    <option value="stars" <?= $filters['sort'] === 'stars' ? 'selected' : '' ?>>Stars</option>
                </select>
            </div>

                        <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    🔍 Search
                </button>
            </div>
        </form>
    </div>

        <?php if (empty($hotels)): ?>
        <div class="text-center py-12">
            <div class="mb-4"><?= icon('hotel', 'w-16 h-16 mx-auto') ?></div>
            <h2 class="text-xl font-semibold text-gray-600">No hotels found</h2>
            <p class="text-gray-500">Try adjusting your filters</p>
        </div>
    <?php else: ?>
        <p class="text-gray-600 mb-4"><?= count($hotels) ?> hotel(s) found</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php 
            $hotelImages = [
                '<?= APP_URL ?>/images/hotel1.jpg',
                '<?= APP_URL ?>/images/hotel2.jpg',
                '<?= APP_URL ?>/images/hotel3.jpg',
                '<?= APP_URL ?>/images/hotel4.jpg',
                '<?= APP_URL ?>/images/hotel5.jpg',
                '<?= APP_URL ?>/images/hotel6.jpg',
                '<?= APP_URL ?>/images/hotel7.jpg',
                '<?= APP_URL ?>/images/hotel8.jpg',
                '<?= APP_URL ?>/images/hotel9.jpg',
                '<?= APP_URL ?>/images/hotel10.jpg',
            ];
            $imageIndex = 0;
            foreach ($hotels as $hotel): 
                $currentImage = $hotelImages[$imageIndex % count($hotelImages)];
                $imageIndex++;
            ?>
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 group">
                                        <div class="h-52 overflow-hidden relative">
                        <img src="<?= APP_URL ?>/images/hotel<?= (($hotel['id'] - 1) % 10) + 1 ?>.jpg" 
                             alt="<?= htmlspecialchars($hotel['name']) ?>" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-lg flex items-center gap-1">
                            <?php for($i=0; $i<$hotel['stars']; $i++): ?>
                                <span class="text-yellow-500">★</span>
                            <?php endfor; ?>
                        </div>
                    </div>

                                        <div class="p-4">
                        <div class="mb-2">
                            <h3 class="font-bold text-lg text-gray-800"><?= htmlspecialchars($hotel['name']) ?></h3>
                        </div>

                        <p class="text-gray-600 text-sm mb-3 flex items-center gap-1">
                            <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                            <?= htmlspecialchars($hotel['location']) ?>
                        </p>

                        <div class="flex items-center gap-2 mb-4">
                            <span class="bg-green-100 text-green-800 text-sm px-3 py-1 rounded-full font-medium">
                                ★ <?= number_format($hotel['avg_rating'], 1) ?>
                            </span>
                            <span class="text-gray-500 text-sm">
                                (<?= $hotel['review_count'] ?> reviews)
                            </span>
                        </div>

                        <div class="flex justify-between items-center pt-3 border-t">
                            <div>
                                <span class="text-2xl font-bold text-blue-600">€<?= number_format($hotel['price_per_night'], 0) ?></span>
                                <span class="text-gray-500 text-sm">/night</span>
                            </div>
                            <a href="<?= APP_URL ?>/hotels/<?= $hotel['id'] ?>" 
                               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>