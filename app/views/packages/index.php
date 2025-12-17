<?php
?>

<div class="max-w-7xl mx-auto px-4 py-8">
        <div class="relative rounded-2xl overflow-hidden mb-8">
        <img src="<?= APP_URL ?>/images/packages-hero.jpg" alt="Travel Packages" class="w-full h-64 object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/80 via-purple-900/70 to-transparent"></div>
        <div class="absolute inset-0 p-8 flex flex-col justify-center">
            <h1 class="text-4xl font-bold mb-2 text-white drop-shadow-lg">Travel Packages</h1>
            <p class="text-xl text-white/90 mb-4 drop-shadow-md">Complete vacation packages with flights, hotels, and activities</p>
            <div class="flex items-center gap-6 text-white/90">
                <span class="flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full">
                    <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Best value deals
                </span>
                <span class="flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full">
                    <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Everything included
                </span>
                <span class="flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full">
                    <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Save up to 30%
                </span>
            </div>
        </div>
    </div>

        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form action="<?= APP_URL ?>/packages" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Destination</label>
                <select name="destination" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">All Destinations</option>
                    <?php foreach ($destinations as $dest): ?>
                        <option value="<?= htmlspecialchars($dest) ?>" <?= $filters['destination'] === $dest ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dest) ?>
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
                    placeholder="€5000"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                >
            </div>

                        <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Duration</label>
                <select name="duration" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    <option value="">Any Duration</option>
                    <option value="3" <?= $filters['duration'] == '3' ? 'selected' : '' ?>>3 Days</option>
                    <option value="5" <?= $filters['duration'] == '5' ? 'selected' : '' ?>>5 Days</option>
                    <option value="7" <?= $filters['duration'] == '7' ? 'selected' : '' ?>>7 Days</option>
                    <option value="10" <?= $filters['duration'] == '10' ? 'selected' : '' ?>>10 Days</option>
                    <option value="14" <?= $filters['duration'] == '14' ? 'selected' : '' ?>>14 Days</option>
                </select>
            </div>

                        <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    Search
                </button>
            </div>
        </form>
    </div>

        <?php if (empty($packages)): ?>
        <div class="text-center py-12">
            <div class="mb-4"><?= icon('package', 'w-16 h-16 mx-auto') ?></div>
            <h2 class="text-xl font-semibold text-gray-600">No packages found</h2>
            <p class="text-gray-500">Try adjusting your filters</p>
        </div>
    <?php else: ?>
        <p class="text-gray-600 mb-4"><?= count($packages) ?> package(s) available</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($packages as $package): ?>
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 group">
                                        <div class="h-56 relative overflow-hidden">
                        <img src="<?= APP_URL ?>/images/packages/package<?= $package['id'] ?>.jpg" 
                             alt="<?= htmlspecialchars($package['name']) ?>"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                                                <span class="absolute top-4 right-4 bg-white text-gray-800 px-4 py-1.5 rounded-full text-sm font-bold shadow-lg">
                            <?= $package['duration_days'] ?> Days
                        </span>
                                                <?php if ($package === reset($packages)): ?>
                            <span class="absolute top-4 left-4 bg-green-500 text-white px-4 py-1.5 rounded-full text-sm font-bold flex items-center gap-1 shadow-lg">
                                ⭐ Best Value
                            </span>
                        <?php endif; ?>
                                                <div class="absolute bottom-4 left-4">
                            <p class="text-white/80 text-sm">Destination</p>
                            <p class="text-white text-xl font-bold drop-shadow-lg flex items-center gap-2">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                </svg>
                                <?= htmlspecialchars($package['destination']) ?>
                            </p>
                        </div>
                    </div>

                                        <div class="p-5">
                        <h3 class="font-bold text-xl mb-3 group-hover:text-blue-600 transition">
                            <?= htmlspecialchars($package['name']) ?>
                        </h3>

                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">
                            <?= htmlspecialchars(substr($package['description'], 0, 100)) ?>...
                        </p>

                                                <div class="flex items-center gap-3 mb-4">
                            <span class="flex items-center gap-2 bg-blue-50 px-3 py-1.5 rounded-full text-sm text-blue-700" title="Hotel included">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                Hotel
                            </span>
                            <span class="flex items-center gap-2 bg-green-50 px-3 py-1.5 rounded-full text-sm text-green-700" title="Flights included">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                                Flight
                            </span>
                            <span class="flex items-center gap-2 bg-purple-50 px-3 py-1.5 rounded-full text-sm text-purple-700" title="Activities included">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                </svg>
                                Activities
                            </span>
                        </div>

                                                <div class="flex justify-between items-end pt-4 border-t">
                            <div>
                                <p class="text-sm text-gray-500">From</p>
                                <span class="text-3xl font-bold text-blue-600">€<?= number_format($package['base_price'], 0) ?></span>
                                <span class="text-gray-500">/person</span>
                            </div>
                            <a href="<?= APP_URL ?>/packages/<?= $package['id'] ?>" 
                               class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-2.5 rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all shadow-md hover:shadow-lg font-medium">
                                View Deal
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

        <div class="mt-12 bg-gradient-to-br from-blue-50 to-indigo-100 rounded-2xl p-10">
        <h2 class="text-3xl font-bold text-center mb-10 text-gray-800">Why Book a Package?</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="text-center group">
                <div class="w-16 h-16 mx-auto mb-4 bg-green-500 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-lg mb-2 text-gray-800">Save Money</h3>
                <p class="text-gray-600 text-sm">Up to 30% cheaper than booking separately</p>
            </div>
            <div class="text-center group">
                <div class="w-16 h-16 mx-auto mb-4 bg-blue-500 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-lg mb-2 text-gray-800">Save Time</h3>
                <p class="text-gray-600 text-sm">Everything planned and booked for you</p>
            </div>
            <div class="text-center group">
                <div class="w-16 h-16 mx-auto mb-4 bg-purple-500 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-lg mb-2 text-gray-800">Protected</h3>
                <p class="text-gray-600 text-sm">Full coverage if plans change</p>
            </div>
            <div class="text-center group">
                <div class="w-16 h-16 mx-auto mb-4 bg-yellow-500 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-lg mb-2 text-gray-800">Earn More Points</h3>
                <p class="text-gray-600 text-sm">Double loyalty points on packages</p>
            </div>
        </div>
    </div>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>