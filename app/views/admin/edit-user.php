<?php
?>

<div class="mb-6">
    <a href="<?= APP_URL ?>/admin/users" class="text-blue-600 hover:underline">← Back to Users</a>
</div>

<h1 class="text-3xl font-bold mb-8">Edit User</h1>

<div class="bg-white rounded-lg shadow-md p-6 max-w-2xl">
    <form action="<?= APP_URL ?>/admin/users/<?= $user['id'] ?>" method="POST">
        <?= Auth::csrfField() ?>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input 
                    type="text" 
                    name="name" 
                    value="<?= htmlspecialchars($user['name']) ?>"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input 
                    type="email" 
                    value="<?= htmlspecialchars($user['email']) ?>"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100"
                    disabled
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <select name="role" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User</option>
                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tier</label>
                <select name="tier" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    <option value="bronze" <?= $user['tier'] === 'bronze' ? 'selected' : '' ?>>Bronze</option>
                    <option value="silver" <?= $user['tier'] === 'silver' ? 'selected' : '' ?>>Silver</option>
                    <option value="gold" <?= $user['tier'] === 'gold' ? 'selected' : '' ?>>Gold</option>
                    <option value="platinum" <?= $user['tier'] === 'platinum' ? 'selected' : '' ?>>Platinum</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Points</label>
                <input 
                    type="number" 
                    name="points" 
                    value="<?= $user['points'] ?>"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                    min="0"
                >
            </div>

            <div class="flex items-center">
                <label class="flex items-center">
                    <input 
                        type="checkbox" 
                        name="is_verified" 
                        <?= $user['is_verified'] ? 'checked' : '' ?>
                        class="mr-2"
                    >
                    <span>Email Verified</span>
                </label>
            </div>
        </div>

        <div class="mt-6 flex gap-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Save Changes
            </button>
            <a href="<?= APP_URL ?>/admin/users" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300">
                Cancel
            </a>
        </div>
    </form>
</div>