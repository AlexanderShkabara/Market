<template>
    <article class="w-full bg-gray-50 p-4 min-h-screen">
        <div class="w-3/4 mx-auto">
            <Breadcrumb :breadcrumbs="breadcrumbs" :current="product.title"/>
            <div class="flex items-start mb-4">
                <div class="flex p-4 bg-white border border-gray-200 mr-4 w-2/3 ">
                    <div style="width: 200px" class="mr-4">
                        <div v-for="image in product.images" class="mb-4 cursor-pointer">
                            <img @click="selectedImage = image" :src="image.url" :alt="product.title">
                        </div>
                    </div>
                    <div v-if="selectedImage" class="mr-4">
                        <img :src="selectedImage.url" :alt="product.title">
                    </div>
                </div>
                <div class="w-1/3">
                    <div class="p-4 mb-4 bg-white border border-gray-200">
                        <div class="mb-4">
                            <h3 class="text-lg">Title: {{ product.title }}</h3>
                        </div>
                        <div class="mb-4">
                            Price:
                            <span class="mr-4" :class="product.old_price ? 'text-red-600' : '' ">
                            {{ product.price }} $
                        </span>
                            Old Price:
                            <span class="line-through">{{ product.old_price }} $</span>
                        </div>
                        <div class="mb-4">
                            <p>Description: {{ product.description }}</p>
                        </div>
                        <div v-if="product.qty > 6" class="mb-4">
                            <p>Rest: {{ product.qty }}</p>
                        </div>
                        <div v-if="product.qty < 7" class="mb-4">
                            <p class="text-red-600">Rest Just: {{ product.qty }}!</p>
                        </div>
                        <div v-if="paramProducts.length > 0" class="mb-4">
                            <div v-for="paramProduct in paramProducts" class="mb-4 pb-4 border-b border-gray-200">
                                <div class="mb-4">
                                    <h3 class="text-lg">{{ paramProduct.title }}</h3>
                                </div>
                                <div class="grid grid-cols-6 gap-4">
                                    <div v-for="paramItem in paramProduct.data">
                                        <div>
                                            <Link v-if="paramItem.param.label === 'color'"
                                                  :style="`background: ${paramItem.value}; width: 32px; height: 16px`"
                                                  :href="route('clients.products.show', paramItem.product_id)"
                                                  :class="[paramItem.product_id === product.id ? 'border-purple-600' : 'text-purple-600', 'inline-block mr-2 mb-2 p-2 border  border-gray-600 border-rounded']"
                                            >
                                            </Link>
                                            <Link v-if="paramItem.param.label !== 'color'"
                                                  :href="route('clients.products.show', paramItem.product_id)"
                                                  :class="[paramItem.product_id === product.id ? 'text-white bg-purple-600' : 'text-purple-600', 'inline-block mr-2 mb-2 p-2 border  border-purple-600 border-rounded']"
                                            >
                                                {{ paramItem.value }}
                                            </Link>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-if="this.$page.props.auth.user !== null" class="flex justify items-center mt-2">
                            <StoreOrUpdateCart :product="product"></StoreOrUpdateCart>
                            <svg @click.prevent="toggleLike(product)" xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24"
                                 stroke-width="1.5"
                                 stroke="currentColor"
                                 :class="['mr-2 stroke-purple-500 cursor-pointer hover:fill-purple-500 w-6 h-6 ml-20', product.is_liked ? 'fill-purple-500' : 'fill-white']">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                            </svg>
                            <p>{{ product.likes_count }}</p>
                        </div>

                    </div>
                    <div v-if="product.group_products.length > 0" class="p-4 bg-white border border-gray-200">
                        <div class="mb-4">
                            <h3 class="text-lg">Other Product Group Variants</h3>
                        </div>
                        <div class="grid grid-cols-4 gap-4">
                            <Link :href="route('clients.products.show', groupProduct.id)"
                                  v-for="groupProduct in product.group_products">
                                <img :src="groupProduct.preview_image_url" :alt="groupProduct.title">
                                <div class="text-sm text-center flex justify-between">
                                    <div :class="groupProduct.old_price ?  'text-red-600' : ''">{{
                                            groupProduct.price
                                        }} $
                                    </div>
                                    <div v-if="groupProduct.old_price" class="line-through">{{
                                            groupProduct.old_price
                                        }} $
                                    </div>
                                </div>
                            </Link>
                        </div>
                    </div>
                    <div v-if="product.category_products.length > 0" class="p-4 bg-white border border-gray-200">
                        <div class="mb-4">
                            <h3 class="text-lg">Other Category Variants</h3>
                        </div>
                        <div class="grid grid-cols-4 gap-4">
                            <Link :href="route('clients.products.show', categoryProduct.id)"
                                  v-for="categoryProduct in product.category_products">
                                <img :src="categoryProduct.preview_image_url" :alt="categoryProduct.title">
                                <div class="text-sm text-center flex justify-between">
                                    <div :class="categoryProduct.old_price ?  'text-red-600' : ''">{{
                                            categoryProduct.price
                                        }} $
                                    </div>
                                    <div v-if="categoryProduct.old_price" class="line-through">{{
                                            categoryProduct.old_price
                                        }} $
                                    </div>
                                </div>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-4 bg-white border border-gray-200">
                <div class="mb-4 pb-4 bg-white border-b border-gray-200">
                    <h3 class="text-lg mb-2">Description</h3>
                    <p>{{ product.content }}</p>
                </div>
                <div>
                    <h3 class="text-lg mb-2">Params</h3>
                    <div v-for="param in product.grouped_params" class="flex items-center">
                        <div class="mr-2">
                            {{ param.title }} :
                        </div>
                        <span v-if="param.label === 'color'" v-for="value in param.values"
                              :style="`background: ${value}; width: 32px; height: 16px`"
                              class="block mr-2 border border-gray-400"></span>
                        <span v-if="param.label !== 'color'" v-for="value in param.values"
                              class="mr-2"> {{ value }} </span>
                    </div>
                </div>
            </div>

            <div v-if="this.$page.props.auth.user !== null">
                <div v-if="product.comments_count > 0" class="mt-4">
                    <p v-if="!isShowed" @click.prevent="getComments(product)" class="cursor-pointer">Show
                        {{ product.comments_count }} comments</p>
                    <p v-if="isShowed" @click.prevent="isShowed = false" class="cursor-pointer">Close</p>
                    <div v-if="comments && isShowed">
                        <div v-for="comment in comments" class="mt-4 pt-4 border-t border-gray-300">
                            <div class="flex mb-2">
                                <p class="text-sm mr-2">{{ comment.user.name }}</p>
                                <p @click="setParentId(comment)" class="text-sm text-sky-500 cursor-pointer">Answer</p>
                            </div>
                            <p><span v-if="comment.answered_for_user"
                                     class="text-sky-400">{{ comment.answered_for_user }},</span> {{ comment.body }}</p>
                            <p class="mt-2 text-right text-sm">{{ comment.date }}</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <div class=" mb-3">
                        <div class="flex items-center">
                            <p v-if="comment" class="mr-2">Answered for {{ comment.user.name }}</p>
                            <p v-if="comment" @click="comment = null" class="cursor-pointer text-sky-400 text-sm">
                                Cancel</p>
                        </div>
                        <input v-model="body" class="w-96 rounded-3xl border p-2 border-slate-300" type="text"
                               placeholder="title">
                    </div>
                    <div v-if="errors.body">
                        <div v-for="error in errors.body" class="text-sm mt-2 text-red-500">{{ error }}</div>
                    </div>
                    <div>
                        <a @click.prevent="storeComment(product)" href="#" class="block text-center w-32 p-2 bg-green-500 rounded-3xl text-white
            hover:bg-white border hover:border-green-600 hover:text-green-600 box-border ml-auto">Comment</a>
                    </div>
                </div>
            </div>
        </div>
    </article>
</template>

<script>
import MainosLayout from "@/Layouts/MainosLayout.vue";
import {Link} from "@inertiajs/vue3";
import Breadcrumb from "@/Components/Clients/Category/Breadcrumb.vue";
import StoreOrUpdateCart from "@/Components/Clients/Cart/StoreOrUpdateCart.vue";

export default {
    name: "Show",
    layout: MainosLayout,

    props: {
        product: Object,
        breadcrumbs: Array,
        paramProducts: Array,
    },

    data() {
        return {
            selectedImage: {
                url: this.product.preview_image_url
            },
            body: '',
            errors: [],
            comments: [],
            isShowed: false,
            comment: null
        }
    },

    methods: {
        toggleLike(product) {
            axios.post(route('clients.products.toggleLike', product.id))
                .then(res => {
                    product.is_liked = res.data.is_liked;
                    product.likes_count = res.data.likes_count;
                })
                .catch(error => {
                    console.error("Ошибка при обновлении лайка:", error);
                });
        },

        setParentId(comment) {
            this.comment = comment
        },

        storeComment(product) {
            const commentId = this.comment ? this.comment.id : null
            axios.post(route('clients.products.comment', product.id), {body: this.body, parent_id: commentId})
                .then(res => {
                    this.body = ''
                    this.comments.unshift(res.data.data)
                    this.comment = null
                    product.comments_count++
                    this.isShowed = true
                })
                .catch(e => {
                    this.errors = e.response.data.errors
                })
        },
        getComments(product) {
            axios.get(route('clients.products.commentList', product.id))
                .then(res => {
                    this.comments = res.data.data
                    this.isShowed = true
                })
        },
    },

    components: {
        Link, Breadcrumb, StoreOrUpdateCart
    },


}
</script>

<style scoped>

</style>
