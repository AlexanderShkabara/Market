<template>
    <tr class="bg-white border-b dark:bg-green-200
                  dark:border-green-700 text-gray-700">
        <td class="px-3 py-3">{{ productGroup.id }}</td>
        <td class="px-3 py-3">
            <Link :href="route('admins.product-groups.show', productGroup.id)"> {{ productGroup.title }}
            </Link>
        </td>
      <td class="px-3 py-3">{{ productGroup.created_at }}</td>
        <td class="px-3 py-3 text-nowrap flex">
            <Link :href="route('admins.product-groups.edit', productGroup.id)"
                  class="font-medium text-blue-600 dark:text-blue-500
                      hover:underline mx-1">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-purple-700 size-4  cursor-pointer mr-2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                </svg>
            </Link>
            <svg @click.prevent="deleteProductGroup(productGroup)" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="text-red-600 size-4 cursor-pointer">
                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
            </svg>
        </td>
      <td>
        <svg v-if="productGroup.has_products && is_closed" @click="getProductGroupChildren" xmlns="http://www.w3.org/2000/svg"
             fill="none"
             viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 cursor-pointer mx-auto">
          <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
        </svg>
        <svg v-if="productGroup.has_products && !is_closed" @click="closeProductGroupChildren"
             xmlns="http://www.w3.org/2000/svg" fill="none"
             viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 cursor-pointer mx-auto">
          <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5"/>
        </svg>
      </td>
    </tr>
</template>

<script>
import axios from "axios";
import {Link} from "@inertiajs/vue3";

export default {
    name: "ProductGroupGroupItem",

    props: {
        productGroup: Object,
    },

    data() {
        return {
            is_closed: true
        }
    },

    components: {
        Link,
    },

    methods: {
        deleteProductGroup(productGroup) {
            axios.delete(route('admins.product-groups.destroy', productGroup.id))
                .then(res => {
                    this.$emit('productGroup_deleted', productGroup)
                })
        },
        getProductGroupChildren() {
            axios.get(route('admins.productGroups.products.index', this.productGroup.id))
                .then(res => {
                    this.is_closed = false
                    this.productGroup.products = res.data
                });
        },
        closeProductGroupChildren() {
            this.is_closed = true
            this.productGroup.products = null
        }
    },

}
</script>

<style scoped>

</style>
