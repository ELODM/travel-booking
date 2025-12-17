<?php
?>

<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold">User Management</h1>
    <span class="text-gray-500"><?= count($users) ?> users total</span>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">User</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Role</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Tier</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Points</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Verified</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Joined</th>
                <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            <?php foreach ($users as $user): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="font-medium"><?= htmlspecialchars($user['name']) ?></div>
                        <div class="text-sm text-gray-500"><?= htmlspecialchars($user['email']) ?></div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded text-sm <?= $user['role'] === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800' ?>">
                            <?= ucfirst($user['role']) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <?php
                        $tierColors = [
                            'bronze' => 'bg-orange-100 text-orange-800',
                            'silver' => 'bg-gray-200 text-gray-800',
                            'gold' => 'bg-yellow-100 text-yellow-800',
                            'platinum' => 'bg-purple-100 text-purple-800'
                        ];
                        ?>
                        <span class="px-2 py-1 rounded text-sm <?= $tierColors[$user['tier']] ?>">
                            <?= ucfirst($user['tier']) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 font-semibold"><?= number_format($user['points']) ?></td>
                    <td class="px-6 py-4">
                        <?php if ($user['is_verified']): ?>
                            <span class="text-green-600">✓ Yes</span>
                        <?php else: ?>
                            <span class="text-red-600">✗ No</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-gray-500 text-sm">
                        <?= date('M j, Y', strtotime($user['created_at'])) ?>
                    </td>
                    <td class="px-6 py-4">
                        <a href="<?= APP_URL ?>/admin/users/<?= $user['id'] ?>" class="text-blue-600 hover:underline mr-3">Edit</a>
                        <?php if ($user['id'] != Auth::id()): ?>
                            <form action="<?= APP_URL ?>/admin/users/<?= $user['id'] ?>/delete" method="POST" class="inline" onsubmit="return confirm('Delete this user?');">
                                <?= Auth::csrfField() ?>
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>