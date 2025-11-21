<template>
    <div class="min-h-screen bg-gray-100 text-gray-900">
        <div class="flex">
            <!-- Sidebar -->
            <aside class="w-64 bg-white border-r hidden md:block">
                <div class="p-6 border-b">
                    <h2 class="text-xl font-semibold">Admin</h2>
                </div>
                <nav class="p-4">
                    <ul class="space-y-2">
                        <li>
                            <button class="w-full text-left px-3 py-2 rounded bg-gray-100">Dashboard</button>
                        </li>
                        <li>
                            <button class="w-full text-left px-3 py-2 rounded hover:bg-gray-50">Users</button>
                        </li>
                        <li>
                            <button class="w-full text-left px-3 py-2 rounded hover:bg-gray-50">Settings</button>
                        </li>
                    </ul>
                </nav>
            </aside>

            <!-- Main -->
            <main class="flex-1 p-6">
                <!-- Header -->
                <header class="flex items-center justify-between mb-6">
                    <div>
                        <h1 class="text-3xl font-bold">Admin Panel</h1>
                        <p class="text-sm text-gray-600">Добре дошъл, администраторе!</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button @click="createUser" class="px-4 py-2 bg-indigo-600 text-white rounded">New User</button>
                        <button @click="logout" class="px-4 py-2 border rounded">Logout</button>
                    </div>
                </header>

                <!-- Stats -->
                <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <div class="p-4 bg-white rounded shadow">
                        <div class="text-sm text-gray-500">Total Users</div>
                        <div class="text-2xl font-bold">{{ totalUsers }}</div>
                    </div>
                    <div class="p-4 bg-white rounded shadow">
                        <div class="text-sm text-gray-500">Active Users</div>
                        <div class="text-2xl font-bold">{{ activeUsers }}</div>
                    </div>
                    <div class="p-4 bg-white rounded shadow">
                        <div class="text-sm text-gray-500">New This Week</div>
                        <div class="text-2xl font-bold">{{ newThisWeek }}</div>
                    </div>
                    <div class="p-4 bg-white rounded shadow">
                        <div class="text-sm text-gray-500">Admins</div>
                        <div class="text-2xl font-bold">{{ adminsCount }}</div>
                    </div>
                </section>

                <!-- Recent Users -->
                <section class="bg-white rounded shadow overflow-hidden">
                    <div class="p-4 border-b flex justify-between items-center">
                        <h3 class="font-medium">Recent Users</h3>
                        <div class="text-sm text-gray-500">{{ users.length }} users</div>
                    </div>

                    <table class="min-w-full text-left">
                        <thead class="bg-gray-50 text-sm text-gray-600">
                            <tr>
                                <th class="p-3">Name</th>
                                <th class="p-3">Email</th>
                                <th class="p-3">Role</th>
                                <th class="p-3">Joined</th>
                                <th class="p-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <tr v-for="user in users" :key="user.id" class="border-t">
                                <td class="p-3">{{ user.name }}</td>
                                <td class="p-3 text-gray-600">{{ user.email }}</td>
                                <td class="p-3">
                                    <span
                                        :class="user.role === 'admin' ? 'px-2 py-1 bg-green-100 text-green-800 rounded text-xs' : 'px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs'">
                                        {{ user.role }}
                                    </span>
                                </td>
                                <td class="p-3 text-gray-500">{{ formatDate(user.createdAt) }}</td>
                                <td class="p-3">
                                    <button @click="toggleRole(user)" class="mr-2 px-2 py-1 border rounded text-xs">
                                        {{ user.role === 'admin' ? 'Demote' : 'Promote' }}
                                    </button>
                                    <button @click="deleteUser(user.id)" class="px-2 py-1 border rounded text-xs text-red-600">Delete</button>
                                </td>
                            </tr>
                            <tr v-if="users.length === 0">
                                <td class="p-4 text-center text-gray-500" colspan="5">No users found.</td>
                            </tr>
                        </tbody>
                    </table>
                </section>
            </main>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const now = Date.now()

const users = ref([
    { id: 1, name: 'Ivan Petrov', email: 'ivan@example.com', role: 'admin', createdAt: now - 1000 * 60 * 60 * 24 * 30 },
    { id: 2, name: 'Maria Georgieva', email: 'maria@example.com', role: 'user', createdAt: now - 1000 * 60 * 60 * 24 * 2 },
    { id: 3, name: 'Petar Dimitrov', email: 'petar@example.com', role: 'user', createdAt: now - 1000 * 60 * 60 * 24 * 5 },
    { id: 4, name: 'Elena Ivanova', email: 'elena@example.com', role: 'user', createdAt: now - 1000 * 60 * 60 * 24 },
])

const totalUsers = computed(() => users.value.length)
const adminsCount = computed(() => users.value.filter(u => u.role === 'admin').length)
const activeUsers = computed(() => Math.max(0, totalUsers.value - 1)) // placeholder logic
const newThisWeek = computed(() => {
    const weekAgo = Date.now() - 1000 * 60 * 60 * 24 * 7
    return users.value.filter(u => u.createdAt >= weekAgo).length
})

function formatDate(ts) {
    const d = new Date(ts)
    return d.toLocaleDateString()
}

function toggleRole(user) {
    user.role = user.role === 'admin' ? 'user' : 'admin'
}

function deleteUser(id) {
    users.value = users.value.filter(u => u.id !== id)
}

let nextId = users.value.length + 1
function createUser() {
    users.value.unshift({
        id: nextId++,
        name: `New User ${nextId}`,
        email: `user${nextId}@example.com`,
        role: 'user',
        createdAt: Date.now(),
    })
}

function logout() {
    // placeholder - integrate with your auth
    alert('Logging out (placeholder)')
}
</script>

<style scoped>
/* small visual tweaks; remove if not using Tailwind */
</style>