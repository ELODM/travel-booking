<?php
$amenitiesList = $hotel ? implode(',', json_decode($hotel['amenities'] ?? '[]', true) ?: []) : '';
?>

<div class="mb-6">
    <a href="<?= APP_URL ?>/admin/hotels" class="text-blue-600 hover:underline">← Back to Hotels</a>
</div>

<h1 class="text-3xl font-bold mb-8"><?= $hotel ? 'Edit Hotel' : 'Add New Hotel' ?></h1>

<div class="bg-white rounded-lg shadow-md p-6 max-w-2xl">
    <form action="<?= APP_URL ?>/admin/hotels/<?= $hotel ? $hotel['id'] . '/edit' : 'new' ?>" method="POST">
        <?= Auth::csrfField() ?>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hotel Name</label>
                <input 
                    type="text" 
                    name="name" 
                    value="<?= htmlspecialchars($hotel['name'] ?? '') ?>"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                <input 
                    type="text" 
                    name="location" 
                    value="<?= htmlspecialchars($hotel['location'] ?? '') ?>"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                    placeholder="Paris, France"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea 
                    name="description" 
                    rows="4"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                ><?= htmlspecialchars($hotel['description'] ?? '') ?></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stars</label>
                    <select name="stars" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <option value="<?= $i ?>" <?= ($hotel['stars'] ?? 3) == $i ? 'selected' : '' ?>>
                                <?= $i ?> Star<?= $i > 1 ? 's' : '' ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price per Night (€)</label>
                    <input 
                        type="number" 
                        name="price_per_night" 
                        value="<?= $hotel['price_per_night'] ?? '' ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                        min="0"
                        step="0.01"
                        required
                    >
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Amenities (comma-separated)</label>
                <input 
                    type="text" 
                    name="amenities" 
                    value="<?= htmlspecialchars($amenitiesList) ?>"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                    placeholder="wifi,pool,spa,restaurant,gym"
                >
                <p class="text-gray-500 text-sm mt-1">Available: wifi, pool, spa, restaurant, bar, gym, parking, breakfast, ac</p>
            </div>
        </div>

        <div class="mt-6 flex gap-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                <?= $hotel ? 'Update Hotel' : 'Create Hotel' ?>
            </button>
            <a href="<?= APP_URL ?>/admin/hotels" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300">
                Cancel
            </a>
        </div>
    </form>
</div>