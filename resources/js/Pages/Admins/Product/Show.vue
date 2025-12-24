<template>
    <div>
        <div class="mb-4">
            <Link :href="route('admins.products.index')"
                  class="rounded inline-block py-2 px-3 bg-sky-600 border border-sky-700 text-white"
            >Back
            </Link>
        </div>
        <div class="flex justify-between">
            <div v-for="image in product.images">
                <img :src="image.url" :alt="image.title">
            </div>
        </div>
        <div class="mb-4 mt-4">
            <div class="p-4 border-b border-indigo-400 bg-indigo-300 rounded">
                Product Attributes
            </div>
        </div>
        <div class="mb-4 bg-white dark:bg-green-200 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <div class="overflow-auto">
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <tr  class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-green-400 dark:text-gray-100 border-b-2 border-gray-500">
                            <td class="px-3 py-3">ID</td>
                            <td class="px-3 py-3">{{ product.id }}</td>
                        </tr>
                        <tr class="bg-white border-b dark:bg-green-200
                  dark:border-green-700 text-gray-700">
                            <td class="px-3 py-3">Title</td>
                            <td class="px-3 py-3">{{ product.title }}</td>
                        </tr>
                        <tr class="bg-white border-b dark:bg-green-200
                  dark:border-green-700 text-gray-700">
                            <td class="px-3 py-3">Description</td>
                            <td class="px-3 py-3">{{ product.description }}</td>
                        </tr>
                        <tr class="bg-white border-b dark:bg-green-200
                  dark:border-green-700 text-gray-700">
                            <td class="px-3 py-3">Content</td>
                            <td class="px-3 py-3">{{ product.content }}</td>
                        </tr>
                        <tr class="bg-white border-b dark:bg-green-200
                  dark:border-green-700 text-gray-700">
                            <td class="px-3 py-3">Article</td>
                            <td class="px-3 py-3">{{ product.article }}</td>
                        </tr>
                        <tr class="bg-white border-b dark:bg-green-200
                  dark:border-green-700 text-gray-700">
                            <td class="px-3 py-3">Price</td>
                            <td class="px-3 py-3">{{ product.price }}</td>
                        </tr>
                        <tr class="bg-white border-b dark:bg-green-200
                  dark:border-green-700 text-gray-700">
                            <td class="px-3 py-3">Old price</td>
                            <td class="px-3 py-3">{{ product.old_price }}</td>
                        </tr>
                        <tr class="bg-white border-b dark:bg-green-200
                  dark:border-green-700 text-gray-700">
                            <td class="px-3 py-3">Qty</td>
                            <td class="px-3 py-3">{{ product.qty }}</td>
                        </tr>
                        <tr class="bg-white border-b dark:bg-green-200
                  dark:border-green-700 text-gray-700">
                            <td class="px-3 py-3">Category</td>
                            <td class="px-3 py-3">{{ product.category_title }}</td>
                        </tr>
                        <tr class="bg-white border-b dark:bg-green-200
                  dark:border-green-700 text-gray-700">
                            <td class="px-3 py-3">Product group</td>
                            <td class="px-3 py-3">{{ product.product_group_title }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div v-if="product.has_params" class="mb-4">
            <div class="p-4 border-b border-indigo-400 bg-indigo-300 rounded">
                Product Params
            </div>
        </div>
        <div v-if="product.has_params" class="mb-4 bg-white dark:bg-green-200 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <div class="overflow-auto">
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead
                            class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-green-400 dark:text-gray-100 border-b-2 border-gray-500">
                        <tr class="text-nowrap">
                            <th class="px-3 py-3">Param Title</th>
                            <th class="px-3 py-3">Param Value</th>
                        </tr>
                        </thead>
                        <tbody v-for="param in product.params">
                        <tr class="bg-white border-b dark:bg-green-200
                  dark:border-green-700 text-gray-700">
                            <td class="px-3 py-3">{{ param.title }}</td>
                            <td class="px-3 py-3">{{ param.value }}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div v-if="product.has_children" class="mb-4">
            <div class="p-4 border-b border-indigo-400 bg-indigo-300 rounded">
                Product Children
            </div>
        </div>
        <div v-if="product.has_children" class="mb-4 bg-white dark:bg-green-200 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <div class="overflow-auto">
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead
                            class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-green-400 dark:text-gray-100 border-b-2 border-gray-500">
                        <tr class="text-nowrap">
                            <th class="px-3 py-3">ID</th>
                            <th class="px-3 py-3">Title</th>
                            <th class="px-3 py-3">Article</th>
                            <th class="px-3 py-3">Price</th>
                            <th class="px-3 py-3">Qty</th>
                        </tr>
                        </thead>
                        <tbody v-for="child in product.children">
                        <tr class="bg-white border-b dark:bg-green-200
                  dark:border-green-700 text-gray-700">
                            <td class="px-3 py-3">{{ child.id }}</td>
                            <td class="px-3 py-3">
                                <Link :href="route('admins.products.show', child.id)"> {{ child.title }}
                                </Link>
                            </td>
                            <td class="px-3 py-3">{{ child.article }}</td>
                            <td class="px-3 py-3">{{ child.price }}</td>
                            <td class="px-3 py-3">{{ child.qty }}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import {Link} from "@inertiajs/vue3";
import ProductItem from "@/Components/Admins/Product/ProductItem.vue";

export default {
    name: "Show",

    layout: AdminLayout,

    components: {
        Link, ProductItem
    },

    props: {
        product: Object,
    },
}
</script>

<style scoped>

</style>
