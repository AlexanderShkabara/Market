<template>
    <div>
        <div class="mb-4">
            <Link :href="route('admins.users.create')"
                  class="rounded inline-block py-2 px-3 bg-sky-600 border border-sky-700 text-white"
            >Add
            </Link>
        </div>
        <div class="bg-white dark:bg-green-200 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <div class="overflow-auto">
                    <div class="flex justify-between align-items-center w-100 py-2">
                        <div>
                            <input v-model="filters.id" class="mr-5 border-gray-300 mt-1 p-2 border rounded-md w-20 text-gray-700"
                                   type="number"
                                   placeholder="ID">
                            <input v-model="filters.name" class="mr-20 border-gray-300 mt-1 p-2 border rounded-md w-20 text-gray-700"
                                   type="text"
                                   placeholder="Name">
                            <select id="role_id" v-model="filters.role_id" class="border border-gray-200 p-2 w-25 text-gray-700">
                                <label for="role_id">Role</label>
                                <option :value="null" disabled selected>Role</option>
                                <option v-for="user in usersData" :value="user.roles.id">{{ user.roles.title }}</option>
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
                            <th class="px-3 py-3">Name</th>
                            <th class="px-3 py-3">Role</th>
                            <th class="px-3 py-3">Created At</th>
                            <th class="px-3 py-3">Actions</th>
                        </tr>
                        </thead>
                        <tbody v-for="user in usersData">
                        <tr class="bg-white border-b dark:bg-green-200
                  dark:border-green-700 text-gray-700">
                            <td class="px-3 py-3">{{ user.id }}</td>
                            <td class="px-3 py-3">
                                <Link :href="route('admins.users.show', user.id)"> {{ user.name }}
                                </Link>
                            </td>
                            <td class="px-3 py-3">{{ user.roles.title }}</td>
                            <td class="px-3 py-3">{{ user.created_at }}</td>
                            <td class="px-3 py-3 text-nowrap flex">
                                <Link :href="route('admins.users.edit', user.id)"
                                      class="font-medium text-blue-600 dark:text-blue-500
                      hover:underline mx-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor"
                                         class="text-purple-700 size-4  cursor-pointer mr-2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125"/>
                                    </svg>
                                </Link>
                                <svg @click.prevent="deleteUser(user)" xmlns="http://www.w3.org/2000/svg"
                                     fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                     class="text-red-600 size-4 cursor-pointer">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                </svg>
                            </td>

                        </tr>
<!--                        <div>-->
<!--                            <div v-if="usersData.meta.links.length > 0">-->
<!--                                <div class="flex justify-content-between">-->
<!--                                    <a href="#" class="inline-block p-1 border border-gray-200 bg-white text-gray-600"-->
<!--                                       v-for="link in usersData.meta.links" @click.prevent="paginatePage(link)">-->
<!--                                        {{ link.label }}-->
<!--                                    </a>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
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
        users: Array
    },

    data() {
        return {
            usersData: this.users,
            filters: {},
        }
    },

    methods: {
        deleteUser(user) {
            axios.delete(route('admins.users.destroy', user.id))
                .then(res => {
                    this.usersData = this.usersData.filter(userData => userData.id !== user.id)
                })
        },
        indexRoles() {
            axios.get(route('admins.users.index'), {
                params: this.filters
            })
                .then(
                    res => {
                        this.usersData = res.data
                    }
                )
        },
        clearFilter() {
            axios.get(route('admins.users.index'))
                .then(res => {
                    this.filters = {}
                    this.indexRoles()
                })
        },
        // paginatePage(link) {
        //     this.filters.page = link.url.split('=')[1]
        //     this.indexRoles()
        // },
    }
}
</script>

<style scoped>

</style>
