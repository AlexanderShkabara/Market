<template>
    <div>
        <div class="mb-4">
            <Link :href="route('admins.products.create')"
                  class="rounded inline-block py-2 px-3 bg-sky-600 border border-sky-700 text-white"
            >Add
            </Link>
        </div>
        <div class="bg-white dark:bg-green-200 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <div class="overflow-auto">
                    <div class="flex justify-between align-items-center w-100 py-2">
                        <div>
                            <input v-model="filters.id"
                                   class="mr-5 border-gray-300 mt-1 p-2 border rounded-md w-20 text-gray-700"
                                   type="number"
                                   placeholder="ID">
                            <input v-model="filters.title"
                                   class="mr-2 border-gray-300 mt-1 p-2 border rounded-md w-20 text-gray-700"
                                   type="text"
                                   placeholder="Title">
                            <input v-model="filters.article"
                                   class=" ml-10 border-gray-300 mt-1 p-2 border rounded-md w-20 text-gray-700"
                                   type="text"
                                   placeholder="Article">
                            <input v-model="filters.price_from"
                                   class="ml-10 border-gray-300 mt-1 p-2 border rounded-md w-20 text-gray-700"
                                   type="number"
                                   placeholder="Price From">
                            <input v-model="filters.price_to"
                                   class="ml-2 border-gray-300 mt-1 p-2 border rounded-md w-20 text-gray-700"
                                   type="number"
                                   placeholder="Price To">
                            <input v-model="filters.qty_from"
                                   class="ml-10 border-gray-300 mt-1 p-2 border rounded-md w-20 text-gray-700"
                                   type="number"
                                   placeholder="QTY From">
                            <input v-model="filters.qty_to"
                                   class="ml-2 border-gray-300 mt-1 p-2 border rounded-md w-20 text-gray-700"
                                   type="number"
                                   placeholder="QTY To">
                        </div>
                        <div>
                        </div>
                        <div>
                            <a href="#" @click.prevent="indexProducts"
                               class="mr-4 rounded inline-block py-2 px-3 bg-purple-600 border border-purple-700 text-white">Filter</a>
                            <a href="#" @click.prevent="clearFilter"
                               class="rounded inline-block py-2 px-3 bg-red-500 border border-red-600 text-white">X</a>
                        </div>
                    </div>
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead
                            class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-green-400 dark:text-gray-100 border-b-2 border-gray-500">
                        <tr class="text-nowrap">
                            <th class="px-3 py-3">ID</th>
                            <th class="px-3 py-3">Title</th>
                            <th class="px-3 py-3">Article</th>
                            <th class="px-3 py-3">Price</th>
                            <th class="px-3 py-3">Qty</th>
                            <th class="px-3 py-3">Actions</th>
                            <th class="px-3 py-3">Products</th>
                        </tr>
                        </thead>
                        <tbody>
                        <template v-for="product in productsData">
                            <ProductItem @product_deleted="updateProductsData" :product="product"></ProductItem>
                            <template v-if="product.children" v-for="productChild in product.children">
                                <ProductItem @product_deleted="updateProductsData" :product="productChild"></ProductItem>
                            </template>
                        </template>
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
    name: "Index",

    layout: AdminLayout,

    components: {
        Link, ProductItem
    },

    props: {
        products: Array
    },

    data() {
        return {
            productsData: this.products,
            filters: {}
        }
    },

    methods: {

        updateProductsData(product) {
            if(product.parent_id) {
                this.productsData.forEach(productData => {
                    if(productData.id === product.parent_id) {
                        productData.children = productData.children.filter(child => child.id !== product.id)
                    }
                })
            }

            this.productsData = this.productsData.filter(productData => productData.id !== product.id)
        },
        updateProductChildrenData(data) {
            data.product = data.res.data
        },
        indexProducts() {
            axios.get(route('admins.products.index'), {
                params: this.filters
            }).then(res => {
                this.productsData = res.data
            })
        },
        clearFilter() {
            axios.get(route('admins.products.index'))
            .then(res => {
                this.filters = {}
                this.indexProducts()
            })
        }



    }
}
</script>

<style scoped>

</style>
