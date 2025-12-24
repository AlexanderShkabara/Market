<template>
    <div>
        <div class="mb-4">
            <div v-if="success" class="p-4 border-b border-green-400 bg-green-200">
                The ProductGroup is Created!
            </div>
        </div>
        <div class="mb-4">
            <Link :href="route('admins.product-groups.index')"
                  class="rounded inline-block py-2 px-3 bg-sky-600 border border-sky-700 text-white"
            >Back
            </Link>
        </div>
        <div class="mb-4">
            <div class="mb-1">
                <label style="color: #07c78c" for="title">Title</label>
            </div>
            <input id="title" v-model="productGroup.title" type="text" class="border border-gray-200 p-2 w-1/4" placeholder="Title">
            <div v-if="errors.title">
                <InputValidationError v-for="error in errors.title" :error="error"></InputValidationError>
            </div>
        </div>
        <div class="mb-4">
            <a @click.prevent="storeProductGroup" href="#"
               :class="[canSubmit ?  'rounded inline-block py-2 px-3 bg-indigo-600 border border-indigo-700 text-white' :'passive-btn inline-block px-3 py-2 rounded', ]"
            >Store</a>
        </div>
    </div>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import {Link} from "@inertiajs/vue3";
import axios from "axios";
import InputValidationError from "@/Components/InputValidationError.vue";

export default {
    name: "Create",

    layout: AdminLayout,

    components: {
        InputValidationError,
        Link
    },

    computed: {
        canSubmit: function () {
            return this.productGroup.title
        }
    },

    data() {
        return {
            productGroup: {},
            success: false,
            errors: {}
        }
    },

    methods: {
        storeProductGroup() {
            axios.post(route('admins.product-groups.store'), this.productGroup)
                .then(res => {
                    this.success = true
                    this.errors = {}
                })
                .catch(res => {
                    this.success = false
                    this.errors = res.response.data.errors
                })
        }
    },



    watch: {
        productGroup: {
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
