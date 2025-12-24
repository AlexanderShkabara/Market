<template>
    <article class="w-full bg-gray-50 p-4 min-h-screen">
        <div class="w-3/4 mx-auto">
            <div class="mb-4">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                    <thead
                        class="text-xs text-indigo-700 uppercase bg-gray-50 dark:bg-indigo-400 dark:text-gray-100 border-b-2 border-gray-500">
                    <tr class="text-nowrap">
                        <th class="px-3 py-3">Order ID</th>
                        <th class="px-3 py-3">Title</th>
                        <th class="px-3 py-3">Image</th>
                        <th class="px-3 py-3">Count</th>
                        <th class="px-3 py-3">Sum</th>
                        <th class="px-3 py-3">Price</th>
                    </tr>
                    </thead>
                    <tbody v-for="cart in order.carts">
                    <tr class="bg-white border-b dark:bg-indigo-200
                  dark:border-indigo-700 text-gray-700">
                        <td class="px-3 py-3">{{ order.id }}</td>
                        <td class="px-3 py-3">
                            <Link :href="route('clients.products.show', cart.product_id)">
                                {{ cart.product_title }}
                            </Link>
                        </td>
                        <td class="px-3 py-3">
                            <img class="w-12" :src="cart.product_image_url" :alt="cart.product_title">

                        </td>
                        <td class="px-3 py-3">
                            {{ cart.qty }}
                        </td>
                        <td class="px-3 py-3">{{ cart.product_price }}</td>
                        <td class="px-3 py-3">{{ cart.total_sum }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                <div class="text-right">
                    Total : {{ order.total_sum }} $
                </div>
                <div class="text-right mt-4">
                    <Link method="post"
                        :href="route('clients.orders.transactions.store', order.id)"
                        class="rounded text-white inline-block py-2 px-3 bg-indigo-800 border border-indigo-900 text-center"
                    >Make Payment</Link>
                </div>
            </div>
            <!--  :href="route('clients.orders.transactions.store', order.id)"-->
        </div>
    </article>
</template>

<script>
import MainosLayout from "@/Layouts/MainosLayout.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: "CreateTransaction",
    layout: MainosLayout,
    props: {
        order: Object,
    },
    data() {
        return {
            cartsData: this.carts
        }
    },
    components: {
        Link
    },
}
</script>

<style scoped>

</style>
