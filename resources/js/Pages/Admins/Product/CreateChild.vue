<template>
    <div>
        <div class="mb-4">
            <div v-if="success" class="p-4 border-b border-green-400 bg-green-200">
                The Product is Created!
            </div>
        </div>
        <div class="mb-4">
            <Link :href="route('admins.products.index')"
                  class="rounded inline-block py-2 px-3 bg-sky-600 border border-sky-700 text-white"
            >Back
            </Link>
        </div>
        <div class="mb-4">
            <input v-model="entries.product.title" type="text" class="border border-gray-200 p-2 w-1/4"
                   placeholder="Title">
            <div v-if="errors['product.title']" class="text-red-600">
                <p v-for="error in errors['product.title']">
                    {{ error }}
                </p>
            </div>
        </div>
        <div class="mb-4">
            <textarea placeholder="Description" v-model="entries.product.description" type="text"
                      class="border border-gray-200 p-2 w-1/4"></textarea>
            <div v-if="errors['product.description']">
                <div v-for="error in errors['product.description']" class="text-red-600 text-sm">{{ error }}</div>
            </div>
        </div>
        <div class="mb-4">
            <textarea placeholder="Content" v-model="entries.product.content" type="text"
                      class="border border-gray-200 p-2 w-1/4">
            </textarea>
            <div v-if="errors['product.content']">
                <div v-for="error in errors['product.content']" class="text-red-600 text-sm">{{ error }}</div>
            </div>
        </div>
        <div class="mb-4">
            <input v-model="entries.product.article" type="text" class="border border-gray-200 p-2 w-1/4"
                   placeholder="Article">
            <div v-if="errors['product.article']">
                <div v-for="error in errors['product.article']" class="text-red-600 text-sm">{{ error }}</div>
            </div>
        </div>
        <div class="mb-4">
            <input v-model="entries.product.price" type="number" class="border border-gray-200 p-2 w-1/4"
                   placeholder="Price">
            <div v-if="errors['product.price']">
                <div v-for="error in errors['product.price']" class="text-red-600 text-sm">{{ error }}</div>
            </div>
        </div>
        <div class="mb-4">
            <input v-model="entries.product.old_price" type="number" class="border border-gray-200 p-2 w-1/4"
                   placeholder="Old price">
            <div v-if="errors['product.old_price']">
                <div v-for="error in errors['product.old_price']" class="text-red-600 text-sm">{{ error }}</div>
            </div>
        </div>
        <div class="mb-4">
            <input v-model="entries.product.qty" type="number" class="border border-gray-200 p-2 w-1/4"
                   placeholder="Qty">
            <div v-if="errors['product.qty']">
                <div v-for="error in errors['product.qty']" class="text-red-600 text-sm">{{ error }}</div>
            </div>
        </div>

        <div class="mb-4">
            <select v-model="entries.product.category_id" class="border border-gray-200 p-2 w-1/4">
                <option :value="null" disabled selected>Choose the Category</option>
                <option v-for="category in categoriesData" :value="category.id">{{ category.title }}</option>
            </select>
            <div v-if="errors['product.category_id']" class="text-red-600">
                <p v-for="error in errors['product.category_id']">
                    {{ error }}
                </p>
            </div>
        </div>

        <div class="mb-4">
            <select v-model="entries.product.product_group_id" class="border border-gray-200 p-2 w-1/4">
                <option :value="null" disabled selected>Choose the Category</option>
                <option v-for="productGroup in productGroupsData" :value="productGroup.id">{{ productGroup.title }}
                </option>
            </select>
            <div v-if="errors['product.product_group_id']" class="text-red-600">
                <p v-for="error in errors['product.product_group_id']">
                    {{ error }}
                </p>
            </div>
        </div>
        <div>
            <input @change="setImages" type="file" multiple class="border border-gray-200 p-2 w-1/4">
            <div v-if="errors['images']" class="text-red-600">
                <p v-for="error in errors['images']">
                    {{ error }}
                </p>
            </div>
        </div>
        <div class="mb-4 flex">
            <div class="mr-4">
                <select v-model="paramOption.paramObj" class="border border-gray-200 p-2 pr-8">
                    <option :value="{}" disabled selected>Choose the Param</option>
                    <option v-for="param in params" :value="param">
                        {{ param.title }}
                    </option>
                </select>
            </div>
                <div class="mr-4">
                    <input v-model="paramOption.value" type="text" class="border border-gray-200 p-2"
                           placeholder="Value">
                </div>
            <div>
                <a @click.prevent="setParam" href="#" class="inline-block bg-white border-gray-200 border px-3 py-2">+</a>
            </div>
        </div>
        <div class="mb-4">
            <div v-for="paramEntries in entries.params" class="flex items-center mb-2">
                <div class="mr-2">
                    {{ paramEntries.title }} - {{ paramEntries.value }}
                </div>
                <div>
                    <svg @click="removeParam(paramEntries)" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="cursor-pointer size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
            </div>
        </div>


        <div class="mt-4">
            <a @click.prevent="storeProduct" href="#"
               :class="[canSubmit ?  'rounded inline-block py-2 px-3 bg-indigo-600 border border-indigo-700 text-white' :'passive-btn inline-block px-3 py-2 rounded', ]"
            >Store</a>
        </div>
    </div>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import {Link} from "@inertiajs/vue3";
import axios from "axios";

export default {
    name: "CreateChild",

    layout: AdminLayout,

    components: {
        Link
    },

    props: {
        categories: Array,
        productGroups: Array,
        params: Array,
        product: Object
    },

    computed: {
        canSubmit: function () {
            return this.entries.product.title
        }
    },

    data() {
        return {
            paramOption: {
                paramObj: {}
            },
            entries: {
                product: this.product,
                images: null,
                params: this.product.params,
            },
            success: false,
            categoriesData: this.categories,
            productGroupsData: this.productGroups,
            errors: {}
        }
    },

    methods: {
        storeProduct() {
            this.entries.product.parent_id = this.product.id
            axios.post(route('admins.products.store'), this.entries, {
                headers: {
                    "Content-Type": "multipart/form-data"
                }
            })
                .then(res => {
                    // this.entries = {
                    //     product: {
                    //         category_id: null,
                    //         product_group_id: null,
                    //     },
                    //     images: [],
                    //     // params: [],
                    // }
                    this.$nextTick(() => {
                        this.success = true
                    })
                    // this.$refs.image_input.value = null
                })
                .catch(e => {
                    this.errors = e.response.data.errors;
                })
        },
        setImages(e) {
            this.entries.images = e.target.files;
        },
        setParam() {
            this.entries.params.push({
                id: this.paramOption.paramObj.id,
                title: this.paramOption.paramObj.title,
                value: this.paramOption.value,
            })
        },
        removeParam(paramEntries) {
            this.entries.params = this.entries.params.filter(param => param !== paramEntries)
        }

    },


    watch: {
        product: {
            handler() {
                this.success = false
            },
            deep: true
        }
    }


}
</script>

<style scoped>
.passive-btn {
    opacity: 0.5;
    color: blue;
    border: 1px solid #0f6674;
    /*background: #07c78c;*/
}
</style>
