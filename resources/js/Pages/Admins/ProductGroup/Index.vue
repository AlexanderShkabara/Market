<template>
    <div>
        <div class="mb-4">
            <Link :href="route('admins.product-groups.create')"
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
                                   class="mr-20 border-gray-300 mt-1 p-2 border rounded-md w-20 text-gray-700"
                                   type="text"
                                   placeholder="Title">
                            <input v-model="filters.created_from"
                                   class="ml-20 border-gray-300 mt-1 p-2 border rounded-md w-40 text-gray-700"
                                   type="date"
                                   placeholder="Created From">
                            <input v-model="filters.created_to"
                                   class="border-gray-300 mt-1 p-2 border rounded-md w-40 text-gray-700"
                                   type="date"
                                   placeholder="Created To">
                        </div>
                        <div>
                        </div>
                        <div>
                            <a href="#" @click.prevent="indexProductGroups"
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
                            <th class="px-3 py-3">Created At</th>
                            <th class="px-3 py-3">Actions</th>
                            <th class="px-3 py-3">Products</th>
                        </tr>
                        </thead>
                        <tbody>
                        <template v-for="productGroup in productGroupsData">
                            <ProductGroupItem @productGroup_deleted="updateProductGroupsData"
                                              :productGroup="productGroup"></ProductGroupItem>
                            <div v-for="productChild in productGroup.products">
                                <ProductItem :product="productChild"></ProductItem>
                            </div>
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
import ProductGroupItem from "@/Components/Admins/ProductGroup/ProductGroupItem.vue";
import ProductItem from "@/Components/Admins/ProductGroup/ProductItem.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: "Index",

    layout: AdminLayout,

    components: {
        Link, ProductGroupItem, ProductItem
    },

    props: {
        productGroups: Array
    },

    data() {
        return {
            productGroupsData: this.productGroups,
            filters: {}
        }
    },
    methods: {
        updateProductGroupsData(productGroup) {
            this.productGroupsData = this.productGroupsData.filter(productGroupData => productGroupData.id !== productGroup.id)
        },
        indexProductGroups() {
            axios.get(route('admins.product-groups.index'), {
                params: this.filters
            })
                .then(
                    res => {
                        this.productGroupsData = res.data
                    }
                )
        },
        clearFilter() {
            axios.get(route('admins.product-groups.index'))
                .then(res => {
                    this.filters = {}
                    this.indexProductGroups()
                })
        }
    }


}
</script>

<style scoped>

</style>
