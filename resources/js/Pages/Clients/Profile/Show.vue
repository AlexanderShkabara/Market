<template>
    <article class="w-full bg-gray-50 p-4 min-h-screen">
        <div class="w-3/4 mx-auto">
            <div class="flex items-start mb-4">
                <div class="w-1/2">
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <tr class="bg-white border-b dark:bg-purple-200
                  dark:border-purple-700 text-gray-700">
                            <td class="px-3 py-3">Name</td>
                            <td class="px-3 py-3">{{ profile.user.name }}</td>
                        </tr>
                        <tr class="bg-white border-b dark:bg-purple-200
                  dark:border-purple-700 text-gray-700">
                            <td class="px-3 py-3">Email</td>
                            <td class="px-3 py-3">{{ profile.user.email }}</td>
                        </tr>
                        <tr class="bg-white border-b dark:bg-purple-200
                  dark:border-purple-700 text-gray-700">
                            <td class="px-3 py-3">Surname</td>
                            <td class="px-3 py-3">{{ profile.surname }}</td>
                        </tr>
                        <tr class="bg-white border-b dark:bg-purple-200
                  dark:border-purple-700 text-gray-700">
                            <td class="px-3 py-3">Gender</td>
                            <td class="px-3 py-3">{{ profile.gender_title }}</td>
                        </tr>
                        <tr class="bg-white border-b dark:bg-purple-200
                  dark:border-purple-700 text-gray-700">
                            <td class="px-3 py-3">Birthday</td>
                            <td class="px-3 py-3">{{ profile.birthday_at }}</td>
                        </tr>
                        <tr class="bg-white border-b dark:bg-purple-200
                  dark:border-purple-700 text-gray-700">
                            <td class="px-3 py-3">Address</td>
                            <td class="px-3 py-3">{{ profile.address }}</td>
                        </tr>
                        <tr class="bg-white border-b dark:bg-purple-200
                  dark:border-purple-700 text-gray-700">
                            <td class="px-3 py-3">Phone</td>
                            <td class="px-3 py-3">{{ profile.phone }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="mb-4">
                <Link :href="route('clients.profiles.edit', profile.id)"
                      class="rounded inline-block py-2 px-3 bg-green-600 border border-green-700 text-white"
                >Edit
                </Link>
            </div>
            <div class="mb-4">
                <div class="mb-4 bg-purple-500 border-indigo-400 border p-4">
                    Your Liked Products
                </div>
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                    <thead
                        class="text-xs text-indigo-700 uppercase bg-gray-50 dark:bg-indigo-400 dark:text-gray-100 border-b-2 border-gray-500">
                    <tr class="text-nowrap">
                        <th class="px-3 py-3">ID</th>
                        <th class="px-3 py-3">Title</th>
                        <th class="px-3 py-3">Image</th>
                        <th class="px-3 py-3">Qty</th>
                        <th class="px-3 py-3">Old Price</th>
                        <th class="px-3 py-3">Price</th>
                    </tr>
                    </thead>
                    <tbody v-for="product in products">
                    <tr class="bg-white border-b dark:bg-indigo-200
                  dark:border-indigo-700 text-gray-700">
                        <td class="px-3 py-3">{{ product.id }}</td>
                        <td class="px-3 py-3">
                            <Link :href="route('clients.products.show', product.id)">
                                {{ product.title }}
                            </Link>
                        </td>
                        <td class="px-3 py-3">
                            <img class="w-12" :src="product.preview_image_url" :alt="product.title">
                        </td>
                        <td class="px-3 py-3">
                                {{ product.qty }}
                        </td>
                        <td class="px-3 py-3">
                                {{ product.old_price }}
                        </td>
                        <td class="px-3 py-3">
                                {{ product.price }}
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="mb-4">
                <div class="mb-4 bg-green-500 border-indigo-400 border p-4">
                    Your Comments
                </div>
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                    <thead
                        class="text-xs text-indigo-700 uppercase bg-gray-50 dark:bg-purple-400 dark:text-gray-100 border-b-2 border-gray-500">
                    <tr class="text-nowrap">
                        <th class="px-3 py-3">ID</th>
                        <th class="px-3 py-3">Body</th>
                        <th class="px-3 py-3">Product</th>
                        <th class="px-3 py-3">Created At</th>
                    </tr>
                    </thead>
                    <tbody v-for="comment in comments">
                    <tr class="bg-white border-b dark:bg-green-200
                  dark:border-indigo-700 text-gray-700">
                        <td class="px-3 py-3">{{ comment.id }}</td>
                        <td class="px-3 py-3">{{ comment.body }}</td>
                        <td class="px-3 py-3">
                            <Link :href="route('clients.products.show', comment.product.data.id)">
                                {{ comment.product.data.title }}
                            </Link>
                        </td>
                        <td class="px-3 py-3">{{ comment.date }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </article>
</template>

<script>
import {Link} from "@inertiajs/vue3";
import MainosLayout from "@/Layouts/MainosLayout.vue";


export default {
    name: "Show",
    layout: MainosLayout,

    components: {
        Link
    },
    props: {
        profile: Object,
        products: Array,
        comments: Array,
    },

}
</script>

<style scoped>

</style>
