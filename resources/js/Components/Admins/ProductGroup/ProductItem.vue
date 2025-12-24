<template>
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400 mb-4 mt-4">
        <thead
            class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-indigo-400 dark:text-gray-100 border-b-2 border-gray-500">
        <tr class="text-nowrap">
            <th class="px-3 py-3">ID</th>
            <th class="px-3 py-3">Title</th>
            <th class="px-3 py-3">Article</th>
            <th class="px-3 py-3">Price</th>
            <th class="px-3 py-3">Qty</th>
        </tr>
        </thead>
        <tbody>
        <tr class="bg-white border-b dark:bg-indigo-200
                  dark:border-green-700 text-gray-700">
            <td class="px-3 py-3">{{ product.id }}</td>
            <td class="px-3 py-3">
                <Link :href="route('admins.products.show', product.id)"> {{ product.title }}
                </Link>
            </td>
            <td class="px-3 py-3">{{ product.article }}</td>
            <td class="px-3 py-3">{{ product.price }}</td>
            <td class="px-3 py-3">{{ product.qty }}</td>
        </tr>
        </tbody>
    </table>
</template>

<script>
import axios from "axios";
import {Link} from "@inertiajs/vue3";

export default {
    name: "ProductItem",

    props: {
        product: Object,
    },

    data() {
        return {
            is_closed: true
        }
    },

    components: {
        Link,
    },

    methods: {
        deleteProduct(product) {
            axios.delete(route('admins.products.destroy', product.id))
                .then(res => {
                    this.$emit('product_deleted', product)
                })
        },
        getProductChildren() {
            axios.get(route('productGroups.products.index', this.product.id))
                .then(res => {
                    this.is_closed = false
                    this.product.children = res.data
                });
        },
        closeProductChildren() {
            this.is_closed = true
            this.product.children = null
        }
    },

}
</script>

<style scoped>

</style>
