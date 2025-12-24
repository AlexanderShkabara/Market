<template>
    <div>
        <div class="mb-4">
            <div v-if="success" class="p-4 border-b border-green-400 bg-green-200">
                The Param is Updated!
            </div>
        </div>
        <div class="mb-4">
            <Link :href="route('admins.params.index')"
                  class="rounded inline-block py-2 px-3 bg-sky-600 border border-sky-700 text-white"
            >Back
            </Link>
        </div>
        <div class="mb-4">
            <div class="mb-1">
                <label style="color: #07c78c" for="title">Title</label>
            </div>
            <input id="title" v-model="param.title" type="text" class="border border-gray-200 p-2 w-1/4" placeholder="Title">
            <div v-if="errors.title">
                <InputValidationError v-for="error in errors.title" :error="error"></InputValidationError>
            </div>
        </div>
        <div class="mb-4">
            <div class="mb-1">
                <label style="color: #07c78c" for="filter_type">Filter Type</label>
            </div>
            <select id="filter_type" v-model="param.filter_type" class="border border-gray-200 p-2 w-1/4">
                <option :value="null" disabled selected>Выберите тип фильтра</option>
                <option v-for="filterType in filterTypes" :value="filterType.value">{{ filterType.title }}</option>
            </select>
            <div v-if="errors.filter_type" class="text-red-600">
                <InputValidationError v-for="error in errors.filter_type" :error="error"></InputValidationError>
            </div>
        </div>
        <div class="mb-4">
            <div class="mb-1">
                <label  style="color: #07c78c" for="is_show_in_card">Is Shown In Card</label>
            </div>
            <input :value="param.is_show_in_card" style="height: 30px" id="is_show_in_card" v-model="param.is_show_in_card" type="checkbox" class="border border-gray-200 p-2 w-10">
        </div>
        <div class="mb-4">
            <a @click.prevent="updateParam" href="#"
               class="rounded inline-block py-2 px-3 bg-indigo-600 border border-indigo-700 text-white">Update</a>
        </div>
    </div>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import {Link} from "@inertiajs/vue3";
import InputValidationError from "@/Components/InputValidationError.vue";

export default {
    name: "Edit",

    layout: AdminLayout,

    components: {
        Link,InputValidationError
    },
    props: {
        param: Object,
        filterTypes: Array
    },
    data() {
        return {
            success: false,
            errors: {}
        }
    },

    methods: {
        updateParam() {
            axios.patch(route('admins.params.update', this.param), this.param)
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
        param: {
            handler(){
                this.success = false
            },
            deep: true
        }
    }




}
</script>

<style scoped>

</style>
