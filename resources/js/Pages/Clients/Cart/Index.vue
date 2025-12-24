<template>
    <article class="w-full bg-gray-50 p-4 min-h-screen">
        <div class="w-3/4 mx-auto">
            <template v-if="this.$page.props.auth.user.carts_total_sum > 0">
                <div class="mb-4">
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead
                            class="text-xs text-indigo-700 uppercase bg-gray-50 dark:bg-indigo-400 dark:text-gray-100 border-b-2 border-gray-500">
                        <tr class="text-nowrap">
                            <th class="px-3 py-3">ID</th>
                            <th class="px-3 py-3">Title</th>
                            <th class="px-3 py-3">Image</th>
                            <th class="px-3 py-3">Count</th>
                            <th class="px-3 py-3">Sum</th>
                            <th class="px-3 py-3">Price</th>
                            <th class="px-3 py-3">Actions</th>
                        </tr>
                        </thead>
                        <tbody v-for="cart in cartsData">
                        <tr class="bg-white border-b dark:bg-indigo-200
                  dark:border-indigo-700 text-gray-700">
                            <td class="px-3 py-3">{{ cart.id }}</td>
                            <td class="px-3 py-3">
                                <Link :href="route('clients.products.show', cart.product_id)">
                                    {{ cart.product_title }}
                                </Link>
                            </td>
                            <td class="px-3 py-3">
                                <img class="w-12" :src="cart.product_image_url" :alt="cart.product_title">

                            </td>
                            <td class="px-3 py-3 flex">
                                <a @click.prevent="cart.qty > 1 ? cart.qty-- : ''; updateCart(cart)" href="#"
                                   class="rounded mr-2 inline-block px-3 py-2 bg-indigo-800 border border-indigo-900 text-white border">-</a>
                                <div class="text-center mt-2">
                                    {{ cart.qty }}
                                </div>
                                <a @click.prevent="cart.qty++; updateCart(cart)" href="#"
                                   class="rounded ml-2  inline-block px-3 py-2 bg-indigo-800 border border-indigo-900 text-white border">+</a>
                            </td>
                            <td class="px-3 py-3">{{ cart.product_price }}</td>
                            <td class="px-3 py-3">{{ cart.total_sum }}</td>
                            <td class="px-3 py-3">
                                <svg @click="destroyCart(cart)" xmlns="http://www.w3.org/2000/svg" fill="none"
                                     viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                     class="size-4 text-red-600 cursor-pointer">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                </svg>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    <div class="mt-4">
                        <div class="text-right">
                            Total : {{ this.$page.props.auth.user.carts_total_sum }} $
                        </div>
                        <div class="text-right mt-4">
                            <Link :href="route('clients.orders.store')" method="post" class="rounded text-white inline-block py-2 px-3 bg-indigo-800 border border-indigo-900 text-center"
                              >Make Order</Link>
                        </div>
                    </div>
                </div>
            </template>
            <template v-else>
                <div class="mb-4 bg-white border-gray-200 border p-4">
                    Add products to the Cart. Welcome to <Link class="text-lg text-indigo-600" :href="route('clients.categories.index')">
                    Catalog
                </Link>.
                </div>
            </template>
        </div>
    </article>
</template>

<script>
import MainosLayout from "@/Layouts/MainosLayout.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: "Index",
    layout: MainosLayout,
    props: {
        carts: Array,
    },
    data() {
        return {
            cartsData: this.carts
        }
    },
    components: {
        Link
    },
    methods: {
        updateCart(cart) {
            axios.patch(route('clients.carts.update', cart.id), {qty: cart.qty})
                .then(res => {
                    cart.total_sum = res.data.total_sum
                    this.$page.props.auth.user.carts_total_sum = res.data.all_total_sum
                    console.log(res.data);
                })
        },
        destroyCart(cart) {
            axios.delete(route('clients.carts.destroy', cart.id))
                .then(res => {
                    this.cartsData = this.cartsData.filter(cartsData => cartsData.id !== cart.id)
                    this.$page.props.auth.user.carts_total_sum = this.$page.props.auth.user.carts_total_sum - cart.total_sum
                })
        },
    }
}
</script>

<style scoped>

</style>
