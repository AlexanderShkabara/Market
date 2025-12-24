<template>
    <article class="w-full bg-gray-50 p-4 min-h-screen">
        <div class="w-3/4 mx-auto">
                <div class="mb-4 bg-white border-gray-200 border p-4">
                    Unfortunately too few count of products at the store. Please choose less count in the <Link class="text-lg text-indigo-600" :href="route('clients.carts.index')">
                    Cart
                </Link>.
                </div>
        </div>
    </article>
</template>

<script>
import MainosLayout from "@/Layouts/MainosLayout.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: "Few",
    layout: MainosLayout,
    props: {
        order: Object
    },
    components: {
        Link
    },
}
</script>

<style scoped>

</style>
