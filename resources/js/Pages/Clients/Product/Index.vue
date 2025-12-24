<template>
    <aside class="w-1/4 bg-indigo-500 min-h-screen">
        <nav>

        </nav>
    </aside>
    <article class="w-3/4 bg-gray-50 p-4">
        <div class="grid grid-cols-3 gap-4">
            <ProductItem v-for="product in products" :product="product"></ProductItem>
        </div>
    </article>
</template>

<script>
import MainosLayout from "@/Layouts/MainosLayout.vue";
import ProductItem from "@/Components/Clients/Product/ProductItem.vue";
export default {
    name: "Index",
    layout: MainosLayout,

    components: {
        ProductItem
    },

    props: {
        products: Array
    }
}
</script>

<style scoped>

</style>
