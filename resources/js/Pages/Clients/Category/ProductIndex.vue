<template>
    <aside class="w-1/4 bg-indigo-500 min-h-screen">
        <nav class="p-4">
            <div>

                <div class="mb-4 text-white">
                    <div>
                        <h3 >Categories</h3>
                    </div>
                    <div v-if="breadcrumbs.length > 0">
                        <Link class="text-gray-200 block p-4 border-b border-gray-300 text-sm"  v-for="breadcrumb in breadcrumbs"
                               :href="route('clients.categories.products.index', breadcrumb.id)">
                            < {{ breadcrumb.title }}</Link>
                    </div>
                    <div v-if="categoryChildren.length > 0">
                        <Link class="text-gray-200 block p-4 border-b border-gray-300"  v-for="categoryChild in categoryChildren"
                              :href="route('clients.categories.products.index', categoryChild.id)">
                            < {{ categoryChild.title }}</Link>
                    </div>
                </div>
                <template v-for="param in params">
                    <div v-if="param.filter_type === 3" class="mb-4 border-b border-gray-300 text-sm">
                        <div>
                            <h3 class="text-white mb-2">{{ param.title }}</h3>
                        </div>
                        <div class="text-white mb-2">
                            {{ this.filters.checkbox[param.id] }}
                        </div>
                        <div>
                            <div v-for="value in param.param_values" class="mb-2 flex items-center">
                                <input class="mr-2" @change="setFilter(param, value)" type="checkbox" :value="value">
                                <label v-if="param.label === 'color'"
                                       :style="`background: ${value}; width: 32px; height: 16px;`"
                                       class="block text-sm text-gray-300" :for="value"></label>
                                <label v-if="param.label !== 'color'" class="block text-sm text-gray-300" :for="value">{{
                                        value
                                    }}</label>
                            </div>
                        </div>
                    </div>
                    <div v-if="param.filter_type === 1" class="mb-4 border-b border-gray-300">
                        <div>
                            <h3 class="text-white mb-2">{{ param.title }}</h3>
                        </div>
                        <div>
                            <div class="mb-2 flex items-center">
                                <input v-model="filters.integer.from[param.id]" type="text" placeholder="From"
                                       class="w-1/2 border border-gray-200 p-2">
                                <input v-model="filters.integer.to[param.id]" type="text" placeholder="To"
                                       class="border border-gray-200 p-2 ml-2 w-1/2">
                            </div>
                        </div>
                    </div>
                </template>
                <div>
                    <a
                        @click.prevent="getPosts"
                        href="#"
                        class="text-center block px-2 py-3 text-white bg-green-500 border border-green-800 rounded">Filter</a>
                </div>
            </div>
        </nav>
    </aside>
    <article class="w-3/4 bg-gray-50 p-4">
        <Breadcrumb :breadcrumbs="breadcrumbs" :current="category.title"/>
        <div class="grid grid-cols-3 gap-4">
            <ProductItem v-for="product in productsData" :product="product"></ProductItem>
        </div>
    </article>
</template>

<script>
import {Link} from "@inertiajs/vue3";
import MainosLayout from "@/Layouts/MainosLayout.vue";
import ProductItem from "@/Components/Clients/Product/ProductItem.vue";
import Breadcrumb from "@/Components/Clients/Category/Breadcrumb.vue";

export default {
    name: "ProductIndex",
    layout: MainosLayout,

    components: {
        ProductItem, Link, Breadcrumb
    },

    props: {
        products: Array,
        params: Array,
        breadcrumbs: Array,
        categoryChildren: Array,
        category: Object
    },

    data() {
        return {
            filters: {
                integer: {
                    from: {},
                    to: {}
                },
                select: {},
                checkbox: {}
            },
            productsData: this.products
        }
    },

    methods: {
        setFilter(param, value) {
            if (this.filters.checkbox[param.id]) {
                this.toggleItem(this.filters.checkbox[param.id], value)
                return;
            }
            this.filters.checkbox[param.id] = []
            this.filters.checkbox[param.id].push(value)
        },
        toggleItem(arr, value) {
            let index = arr.indexOf(value)
            index === -1 ? arr.push(value) : arr.splice(index, 1)
        },
        getPosts() {
            this.clean(this.filters.integer.from)
            this.clean(this.filters.integer.to)
            axios.get(route('clients.categories.products.index', this.category.id), {
                params: this.filters
            })
                .then(res => {
                    this.productsData = res.data
                })
        },
        clean(obj) {
            Object.keys(obj).forEach(key => {
                if (!obj[key]) {
                    delete (obj[key])
                }
            })
        }
    }
}
</script>

<style scoped>

</style>
