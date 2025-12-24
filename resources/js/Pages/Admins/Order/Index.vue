<template>
    <div>
        <div class="bg-white dark:bg-green-200 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <div class="overflow-auto">
                    <div class="flex justify-between align-items-center w-100 py-2">
                        <div>
                            <input v-model="filters.id" class="mr-5 border-gray-300 mt-1 p-2 border rounded-md w-20 text-gray-700"
                                   type="number"
                                   placeholder="ID">
                            <input v-model="filters.user_name" class="mr-20 border-gray-300 mt-1 p-2 border rounded-md w-20 text-gray-700"
                                   type="text"
                                   placeholder="User">
<!--                            <input v-model="filters.status" class="mr-5 border-gray-300 mt-1 p-2 border rounded-md w-20 text-gray-700"-->
<!--                                   type="number"-->
<!--                                   placeholder="Status">-->
                            <select id="status" v-model="filters.status" class="border border-gray-200 p-2 w-25 text-gray-700">
                                <label for="status">Status</label>
                                <option :value="null" disabled selected>Status</option>
                                <option v-for="order in ordersData" :value="order.status">{{ order.status_title }}</option>
                            </select>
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
                            <a href="#" @click.prevent="indexRoles" class="mr-4 rounded inline-block py-2 px-3 bg-purple-600 border border-purple-700 text-white">Filter</a>
                            <a href="#" @click.prevent="clearFilter" class="rounded inline-block py-2 px-3 bg-red-500 border border-red-600 text-white">X</a>
                        </div>
                    </div>
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead
                            class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-green-400 dark:text-gray-100 border-b-2 border-gray-500">
                        <tr class="text-nowrap">
                            <th class="px-3 py-3">ID</th>
                            <th class="px-3 py-3">User</th>
                            <th class="px-3 py-3">Status</th>
                            <th class="px-3 py-3">Created At</th>
                        </tr>
                        </thead>
                        <tbody v-for="order in ordersData">
                        <tr class="bg-white border-b dark:bg-green-200
                  dark:border-green-700 text-gray-700">
                            <td class="px-3 py-3">
                                <Link :href="route('admins.orders.show', order.id)"> {{ order.id }}
                                </Link>
                            </td>
                            <td class="px-3 py-3">{{ order.user.name }}</td>
                            <td class="px-3 py-3">{{ order.status_title }}</td>

                            <td class="px-3 py-3">{{ order.created_at }}</td>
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

export default {
    name: "Index",

    layout: AdminLayout,

    components: {
        Link
    },

    props: {
        orders: Array
    },

    data() {
        return {
            ordersData: this.orders,
            filters: {
                status: null
            },
        }
    },

    methods: {
        indexRoles() {
            axios.get(route('admins.orders.index'), {
                params: this.filters
            })
                .then(
                    res => {
                        this.ordersData = res.data
                    }
                )
        },
        clearFilter() {
            axios.get(route('admins.orders.index'))
                .then(res => {
                    this.filters = {}
                    this.indexRoles()
                })
        },
    }
}
</script>

<style scoped>

</style>
