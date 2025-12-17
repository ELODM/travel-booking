<?php
?>

<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold">Manage Hotels</h1>
    <a href="<?= APP_URL ?>/admin/hotels/new" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        + Add Hotel
    </a>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Hotel</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Location</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Stars</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Price/Night</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            <?php foreach ($hotels as $hotel): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="font-medium"><?= htmlspecialchars($hotel['name']) ?></div>
                    </td>
                    <td class="px-6 py-4 text-gray-500"><?= htmlspecialchars($hotel['location']) ?></td>
                    <td class="px-6 py-4"><?= str_repeat('⭐', $hotel['stars']) ?></td>
                    <td class="px-6 py-4 font-semibold">€<?= number_format($hotel['price_per_night'], 0) ?></td>
                    <td class="px-6 py-4">
                        <a href="<?= APP_URL ?>/admin/hotels/<?= $hotel['id'] ?>/edit" class="text-blue-600 hover:underline mr-3">Edit</a>
                        <form action="<?= APP_URL ?>/admin/hotels/<?= $hotel['id'] ?>/delete" method="POST" class="inline" onsubmit="return confirm('Delete this hotel?');">
                            <?= Auth::csrfField() ?>
                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>