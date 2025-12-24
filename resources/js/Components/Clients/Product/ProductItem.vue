<template>
    <div class="p-4 border border-gray-200 bg-white">
        <Link :href="route('clients.products.show', product.id)">
        <h3>{{ product.title }}</h3>
        </Link>
        <img :src="product.preview_image_url" :alt="product.title">
        <div class="flex items-center justify-between">
            <div class="mb-4">
                Price:
                        <span class="mr-4" :class="product.old_price ? 'text-red-600' : '' ">
                                 {{ product.price }} $
                        </span>
                Old Price:<span class="line-through">{{ product.old_price }} $</span>
            </div>
        </div>
        <div v-if="product.qty > 6" class="mb-4">
            <p>Rest: {{ product.qty }}</p>
        </div>
        <div v-if="product.qty < 7  && product.qty > 0" class="mb-4">
            <p class="text-red-600">Rest Just: {{ product.qty }}!</p>
        </div>
        <div v-if="product.qty < 1" class="mb-4">
            <p class="text-red-600">The product is off!!!</p>
        </div>
      <div v-if="product.qty > 0"  class="text-center">

        <div class="flex justify items-center mt-2">
          <StoreOrUpdateCart :product="product"></StoreOrUpdateCart>
            <div v-if="this.$page.props.auth.user !== null" class="flex justify items-center mt-2">
          <svg @click.prevent="toggleLike(product)" xmlns="http://www.w3.org/2000/svg"
               viewBox="0 0 24 24"
               stroke-width="1.5"
               stroke="currentColor"
               :class="['mr-2 stroke-purple-500 cursor-pointer hover:fill-purple-500 w-6 h-6 ml-20', product.is_liked ? 'fill-purple-500' : 'fill-white']">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
          </svg>
                <p>{{ product.likes_count }}</p>
            </div>
        </div>
      </div>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";
import StoreOrUpdateCart from "@/Components/Clients/Cart/StoreOrUpdateCart.vue";
export default {
    name: "ProductItem",

    props: {
        product: Object
    },

  methods: {
    toggleLike(product) {
      axios.post(route('clients.products.toggleLike', product.id))
          .then(res => {
            product.is_liked = res.data.is_liked;
            product.likes_count = res.data.likes_count;
          })
          .catch(error => {
            console.error("Ошибка при обновлении лайка:", error);
          });
    }
  },

    components: {
        Link, StoreOrUpdateCart
    }
}
</script>

<style scoped>

</style>
