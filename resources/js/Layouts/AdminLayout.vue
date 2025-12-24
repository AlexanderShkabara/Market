<template>
    <section class="w-full p-4 border-b border-gray-700 bg-purple-500">
        <header class="text-white flex items-center justify-between text-lg">
            <div>
                <Link :href="route('clients.categories.index')">
                <h1>Market Client</h1>
                </Link>
            </div>
            <div>
                <Link :href="route('dashboard')">
                    <h1>Market Admin</h1>
                </Link>
            </div>
            <div class="flex">
                <span class="p-1">{{ this.$page.props.auth.user.carts_total_sum }} $</span>
                <Link :href="route('clients.carts.index')" class="mt-2" >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg>
                </Link>
            </div>

            <div class="flex items-center px-5">
                <div class="shrink-0">
                    <Link :href="route('clients.profiles.show', this.$page.props.auth.user.id)" class="mt-2" >
                        <div class="flex items-center px-5">
                            <div class="shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-white size-8  cursor-pointer mr-2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <div class="text-base/5 font-medium text-white">{{ this.$page.props.auth.user.name }}</div>
                                <div class="text-sm font-medium text-white">{{ this.$page.props.auth.user.email }}</div>
                            </div>
                        </div>
                    </Link>
                </div>
            </div>
            <div>
                <Link :href="route('logout')" method="post">
                    <h1>Log Out</h1>
                </Link>
            </div>
        </header>
    </section>
    <section class="flex">
        <aside class="w-1/4 bg-indigo-500 min-h-screen">
            <nav>
                <Link :href="route('dashboard')" class="block p-4 text-gray-200 border-b border-gray-600">Dashboard
                </Link>
                <Link :href="route('admins.product-groups.index')"
                      class="block p-4 text-gray-200 border-b border-gray-600">Product Groups
                </Link>
                <Link :href="route('admins.products.index')" class="block p-4 text-gray-200 border-b border-gray-600">
                    Products
                </Link>
                <Link :href="route('admins.categories.index')" class="block p-4 text-gray-200 border-b border-gray-600">
                    Categories
                </Link>
                <Link :href="route('admins.params.index')" class="block p-4 text-gray-200 border-b border-gray-600">
                    Params
                </Link>
                <Link :href="route('admins.roles.index')" class="block p-4 text-gray-200 border-b border-gray-600">
                    Roles
                </Link>
                <Link :href="route('admins.orders.index')" class="block p-4 text-gray-200 border-b border-gray-600">
                    Orders
                </Link>
                <Link :href="route('admins.users.index')" class="block p-4 text-gray-200 border-b border-gray-600">
                    Users
                </Link>
            </nav>
        </aside>
        <article class="w-3/4 bg-gray-100 p-4">
            <slot/>
        </article>
    </section>
    <section>
        <footer>
        </footer>
    </section>
</template>
<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: "AdminLayout",

    components: {
        Link
    }
}
</script>

<style scoped>

</style>
