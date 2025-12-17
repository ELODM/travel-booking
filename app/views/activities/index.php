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
    <h1 class="text-3xl font-bold mb-4">Activities & Experiences</h1>
    <p class="text-gray-600 mb-8">Discover unique local tours, adventures, and cultural experiences</p>

        <div class="flex flex-wrap gap-3 mb-8">
        <a href="<?= APP_URL ?>/activities" 
           class="px-4 py-2 rounded-full <?= empty($filters['category']) ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' ?>">
            All
        </a>
        <?php foreach ($categories as $cat): ?>
            <a href="<?= APP_URL ?>/activities?category=<?= $cat ?>" 
               class="px-4 py-2 rounded-full flex items-center gap-1 <?= $filters['category'] === $cat ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' ?>">
                <?= icon($categoryIconNames[$cat] ?? 'activity', 'w-5 h-5') ?> <?= ucfirst($cat) ?>
            </a>
        <?php endforeach; ?>
    </div>

        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form action="<?= APP_URL ?>/activities" method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-4">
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
                <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <select name="category" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat ?>" <?= $filters['category'] === $cat ? 'selected' : '' ?>>
                            <?= ucfirst($cat) ?>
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
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                >
            </div>

                        <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Max Price</label>
                <input 
                    type="number" 
                    name="max_price" 
                    value="<?= htmlspecialchars($filters['max_price']) ?>"
                    placeholder="€500"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                >
            </div>

                        <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sort By</label>
                <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    <option value="rating" <?= $filters['sort'] === 'rating' ? 'selected' : '' ?>>Best Rating</option>
                    <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                    <option value="duration" <?= $filters['sort'] === 'duration' ? 'selected' : '' ?>>Duration</option>
                    <option value="popular" <?= $filters['sort'] === 'popular' ? 'selected' : '' ?>>Most Popular</option>
                </select>
            </div>

                        <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    🔍 Search
                </button>
            </div>
        </form>
    </div>

        <?php if (empty($activities)): ?>
        <div class="text-center py-16 bg-white rounded-2xl shadow-lg">
            <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">No activities found</h2>
            <p class="text-gray-500">Try adjusting your filters to discover amazing experiences</p>
        </div>
    <?php else: ?>
        <p class="text-gray-600 mb-6 text-lg"><?= count($activities) ?> experience(s) found</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($activities as $activity): ?>
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 group">
                                        <div class="h-56 relative overflow-hidden">
                        <img src="<?= APP_URL ?>/images/activities/activity<?= $activity['id'] ?>.jpg" 
                             alt="<?= htmlspecialchars($activity['name']) ?>"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                                                <span class="absolute top-4 left-4 bg-white/95 text-gray-700 px-4 py-1.5 rounded-full text-sm font-medium shadow-md flex items-center gap-2">
                            <?= icon($categoryIconNames[$activity['category']] ?? 'activity', 'w-4 h-4') ?>
                            <?= ucfirst($activity['category']) ?>
                        </span>
                                                <div class="absolute bottom-4 left-4 flex items-center gap-2">
                            <span class="bg-yellow-400 text-yellow-900 px-3 py-1 rounded-full text-sm font-bold flex items-center gap-1 shadow-lg">
                                ⭐ <?= number_format($activity['avg_rating'], 1) ?>
                            </span>
                            <span class="bg-black/50 text-white px-3 py-1 rounded-full text-sm">
                                <?= $activity['review_count'] ?> reviews
                            </span>
                        </div>
                    </div>

                                        <div class="p-5">
                        <h3 class="font-bold text-xl mb-2 group-hover:text-blue-600 transition">
                            <?= htmlspecialchars($activity['name']) ?>
                        </h3>

                        <p class="text-gray-600 text-sm mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                            </svg>
                            <?= htmlspecialchars($activity['location']) ?>
                        </p>

                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">
                            <?= htmlspecialchars(substr($activity['description'], 0, 100)) ?>...
                        </p>

                                                <div class="flex items-center gap-3 mb-4">
                            <span class="bg-blue-50 text-blue-700 text-sm px-3 py-1.5 rounded-full flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <?= $activity['duration_hours'] ?> hours
                            </span>
                        </div>

                                                <div class="flex justify-between items-center pt-4 border-t">
                            <div>
                                <span class="text-3xl font-bold text-blue-600">€<?= number_format($activity['price'], 0) ?></span>
                                <span class="text-gray-500 text-sm">/person</span>
                            </div>
                            <a href="<?= APP_URL ?>/activities/<?= $activity['id'] ?>" 
                               class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-5 py-2.5 rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all shadow-md hover:shadow-lg font-medium">
                                Book Now
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>