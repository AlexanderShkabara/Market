<template>
    <div>
        <div class="mb-4">
            <div v-if="success" class="p-4 border-b border-green-400 bg-green-200">
                The Product is Updated!
            </div>
        </div>
        <div class="mb-4">
            <Link :href="route('admins.products.index')"
                  class="rounded inline-block py-2 px-3 bg-sky-600 border border-sky-700 text-white"
            >Back
            </Link>
        </div>
        <div class="mb-4">
            <div class="mb-1">
                <label style="color: #07c78c" for="title">Title</label>
            </div>
            <input id="title" v-model="entries.product.title" type="text" class="border border-gray-200 p-2 w-1/4" placeholder="Title">
            <div v-if="errors['product.title']" class="text-red-600">
                <InputValidationError v-for="error in errors['product.title']" :error="error"></InputValidationError>
            </div>
        </div>
        <div class="mb-4">
            <div class="mb-1">
                <label style="color: #07c78c" for="description">Description</label>
            </div>
            <textarea id="description" placeholder="Description" v-model="entries.product.description" type="text" class="border border-gray-200 p-2 w-1/4"></textarea>
            <div v-if="errors['product.description']">
                <InputValidationError v-for="error in errors['product.description']" :error="error"></InputValidationError>
            </div>
        </div>
        <div class="mb-4">
            <div class="mb-1">
                <label style="color: #07c78c" for="content">Content</label>
            </div>
            <textarea id="content" placeholder="Content" v-model="entries.product.content" type="text" class="border border-gray-200 p-2 w-1/4">
            </textarea>
            <div v-if="errors['product.content']">
                <InputValidationError v-for="error in errors['product.content']" :error="error"></InputValidationError>
            </div>
        </div>
        <div class="mb-4">
            <div class="mb-1">
                <label style="color: #07c78c" for="article">Article</label>
            </div>
            <input id="article" v-model="entries.product.article" type="text" class="border border-gray-200 p-2 w-1/4" placeholder="Article">
            <div v-if="errors['product.article']">
                <InputValidationError v-for="error in errors['product.article']" :error="error"></InputValidationError>
            </div>
        </div>
        <div class="mb-4">
            <div class="mb-1">
                <label style="color: #07c78c" for="price">Price</label>
            </div>
            <input id="price" v-model="entries.product.price" type="number" class="border border-gray-200 p-2 w-1/4" placeholder="Price">
            <div v-if="errors['product.price']">
                <InputValidationError v-for="error in errors['product.price']" :error="error"></InputValidationError>
            </div>
        </div>
        <div class="mb-4">
            <div class="mb-1">
                <label style="color: #07c78c" for="old_price">Old Price</label>
            </div>
            <input id="old_price" v-model="entries.product.old_price" type="number" class="border border-gray-200 p-2 w-1/4" placeholder="Old price">
            <div v-if="errors['product.old_price']">
                <InputValidationError v-for="error in errors['product.old_price']" :error="error"></InputValidationError>
            </div>
        </div>
        <div class="mb-4">
            <div class="mb-1">
                <label style="color: #07c78c" for="qty">Qty</label>
            </div>
            <input id="qty" v-model="entries.product.qty" type="number" class="border border-gray-200 p-2 w-1/4" placeholder="Qty">
            <div v-if="errors['product.qty']">
                <InputValidationError v-for="error in errors['product.qty']" :error="error"></InputValidationError>
            </div>
        </div>

        <div class="mb-4">
            <div class="mb-1">
                <label style="color: #07c78c" for="category_id">Category</label>
            </div>
            <select id="category_id" v-model="entries.product.category_id" class="border border-gray-200 p-2 w-1/4">
                <option :value="null"disabled selected>Choose the Category</option>
                <option v-for="category in categories" :value="category.id">{{category.title}}</option>
            </select>
            <div v-if="errors['product.category_id']" class="text-red-600">
                <InputValidationError v-for="error in errors['product.category_id']" :error="error"></InputValidationError>
            </div>
        </div>

        <div class="mb-4">
            <div class="mb-1">
                <label style="color: #07c78c" for="product_group_id">Product Group</label>
            </div>
            <select id="product_group_id" v-model="entries.product.product_group_id" class="border border-gray-200 p-2 w-1/4">
                <option :value="null"disabled selected>Choose the Product Group</option>
                <option v-for="productGroup in productGroups" :value="productGroup.id">{{productGroup.title}}</option>
            </select>
            <div v-if="errors['product.product_group_id']" class="text-red-600">
                <InputValidationError v-for="error in errors['product.product_group_id']" :error="error"></InputValidationError>
            </div>
        </div>
        <div class="mb-4">
            <input @change="setImages" type="file" multiple class="border border-gray-200 p-2 w-1/4">
        </div>
        <div class="mb-4">
            <div class="grid grid-cols-3">
                <div v-for="image in product.images">
                    <img :src="image.url" :alt="product.title" class="mb-2">
                    <div class="text-center">
                        <a @click.prevent="deleteImage(image)" href="#"
                           class="inline-block px-2 py-1 text-sm bg-red-800 text-gray-200 border border-red-900">Delete</a>
                    </div>
                </div>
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
        <div class="mb-4">
            <a @click.prevent="updateProduct" href="#"
               :class="[canSubmit ?  'rounded inline-block py-2 px-3 bg-indigo-600 border border-indigo-700 text-white' :'passive-btn inline-block px-3 py-2 rounded', ]"
            >Update</a>
        </div>
    </div>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import InputValidationError from "@/Components/InputValidationError.vue";
import {Link} from "@inertiajs/vue3";
import axios from "axios";

export default {
    name: "Edit",

    layout: AdminLayout,

    components: {
        Link, InputValidationError
    },


    props: {
        categories: Array,
        productGroups: Array,
        product: Object,
        params: Array,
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
            success: false,
            entries: {
                product: this.product,
                images: null,
                _method: 'patch',
                params: this.product.params,
            },
            errors: {}
        }
    },

    methods: {
        updateProduct() {
            axios.post(route('admins.products.update', this.product.id), this.entries, {
                headers: {
                    "Content-Type": "multipart/form-data"
                }
            })
                .then(res => {
                    this.product.images = res.data.images
                    this.$nextTick(() => {
                        this.success = true
                    })
                })
                .catch( e => {
                    this.errors = e.response.data.errors;
                })
        },
        setImages(e) {
            this.entries.images = e.target.files ;
        },
        deleteImage(image) {
            axios.delete(route('admins.images.destroy', image.id))
            .then(res => {
                this.product.images = this.product.images.filter(productImage => productImage.id !== image.id)
            })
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
            handler(){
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
}
</style>
