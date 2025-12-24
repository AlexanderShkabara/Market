<template>
    <div>
        <div v-if="product.cart.qty" class="flex">
            <a @click.prevent="cart.qty > 1 ? cart.qty-- : ''; updateCart()" href="#" class="rounded mr-2 inline-block px-3 py-2 bg-indigo-800 border border-indigo-900 text-white border">-</a>
            <div>
                <input v-model="cart.qty" min="1" class="w-20" type="number">
            </div>
            <a @click.prevent="cart.qty++; updateCart()" href="#" class="rounded ml-2  inline-block px-3 py-2 bg-indigo-800 border border-indigo-900 text-white border">+</a>
        </div>

        <div v-if="!product.cart.qty" class="mt-2">
            <a @click.prevent="storeCart" href="#"
               class="rounded inline-block px-3 py-2 bg-indigo-800 border border-indigo-900 text-white border">To Cart</a>
        </div>
    </div>
</template>

<script>

import axios from "axios";

export default {
    name: "StoreOrUpdateCart",

    props: {
      product: Object
    },

    data() {
        return {
            cart: {
                qty: this.product.cart.qty ?? 1,
                product_id: this.product.id
            },
            cartId: null
        }
    },


    methods: {
        storeCart() {
            axios.post(route('clients.carts.store'), this.cart)
                .then(res => {
                    this.product.cart = res.data
                    this.$page.props.auth.user.carts_total_sum = res.data.all_total_sum
                    console.log(res.data);
                })
        },

        updateCart() {
            axios.patch(route('clients.carts.update', this.product.cart.id), this.cart)
                .then(res => {
                    this.$page.props.auth.user.carts_total_sum = res.data.all_total_sum
                    console.log(res.data);

                })
        }
    }
}
</script>

<style scoped>

</style>
