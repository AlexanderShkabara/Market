<template>
    <div>
        <div class="mb-4">
            <Link :href="route('admins.categories.index')"
                  class="rounded inline-block py-2 px-3 bg-sky-600 border border-sky-700 text-white"
            >Back
            </Link>
        </div>
        <div class="mb-4 mt-4">
            <div class="p-4 border-b border-indigo-400 bg-indigo-300 rounded">
                Category Attributes
            </div>
        </div>
        <div class="bg-white dark:bg-green-200 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <div class="overflow-auto">
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <tr  class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-green-400 dark:text-gray-100 border-b-2 border-gray-500">
                            <td class="px-3 py-3">ID</td>
                            <td class="px-3 py-3">{{ category.id }}</td>
                        </tr>
                        <tr class="bg-white border-b dark:bg-green-200
                  dark:border-green-700 text-gray-700">
                            <td class="px-3 py-3">Title</td>
                            <td class="px-3 py-3">{{ category.title }}</td>
                        </tr>
                        <tr class="bg-white border-b dark:bg-green-200
                  dark:border-green-700 text-gray-700">
                            <td class="px-3 py-3">Parent</td>
                            <td class="px-3 py-3">{{ category.parent_title }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: "Show",

    layout: AdminLayout,

    components: {
        Link
    },

    props: {
        category: Object
    }


}
</script>

<style scoped>

</style>
