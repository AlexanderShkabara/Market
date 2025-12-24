<template>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-3 gap-2">
            <div class="bg-white dark:bg-green-500 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-white-600 text-2xl font-semibold text-center">
                        <Link :href="route('admins.categories.index')">
                            Categories Count
                        </Link>
                    </h3>
                    <p class="text-xl mt-4 text-center">
                        <span class="ml-2">{{ categoriesCount }}</span>
                    </p>
                </div>
            </div>
            <div class="bg-white dark:bg-indigo-500 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-white-600 text-2xl font-semibold text-center">
                        <Link :href="route('admins.product-groups.index')">
                            ProductGroups Count
                        </Link>
                    </h3>
                    <p class="text-xl mt-4 text-center">
                        <span class="ml-2">{{ productGroupsCount }}</span>

                    </p>
                </div>
            </div>
            <div class="bg-white dark:bg-purple-500 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <Link :href="route('admins.products.index')">
                        <h3 class="text-white-600 text-2xl font-semibold text-center">
                            Products Count
                        </h3>
                    </Link>
                    <p class="text-xl mt-4 text-center">
                        <span class="ml-2">{{ productsCount }}</span>
                    </p>
                </div>
            </div>
            <div class="bg-white dark:bg-pink-500 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <Link :href="route('admins.params.index')">
                        <h3 class="text-white-600 text-2xl font-semibold text-center">
                            Params Count
                        </h3>
                    </Link>
                    <p class="text-xl mt-4 text-center">
                        <span class="ml-2">{{ paramsCount }}</span>
                    </p>
                </div>
            </div>
            <div class="bg-white dark:bg-orange-500 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <Link :href="route('admins.roles.index')">
                        <h3 class="text-white-600 text-2xl font-semibold text-center">
                            Roles Count
                        </h3>
                    </Link>
                    <p class="text-xl mt-4 text-center">
                        <span class="ml-2">{{ rolesCount }}</span>
                    </p>
                </div>
            </div>
            <div class="bg-white dark:bg-yellow-500 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <Link :href="route('admins.orders.index')">
                        <h3 class="text-white-600 text-2xl font-semibold text-center">
                            Orders Count
                        </h3>
                    </Link>
                    <p class="text-xl mt-4 text-center">
                        <span class="ml-2">{{ ordersCount }}</span>
                    </p>
                </div>
            </div>
            <div class="bg-white dark:bg-red-500 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <Link :href="route('admins.users.index')">
                        <h3 class="text-white-600 text-2xl font-semibold text-center">
                            Users Count
                        </h3>
                    </Link>
                    <p class="text-xl mt-4 text-center">
                        <span class="ml-2">{{ usersCount }}</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: "Index",

    props: [
        "productGroupsCount",
        "categoriesCount",
        "productsCount",
        "paramsCount",
        "rolesCount",
        "ordersCount",
        "usersCount",
    ],

    components: {
        Link
    },

    layout: AdminLayout
}
</script>

<style scoped>

</style>
