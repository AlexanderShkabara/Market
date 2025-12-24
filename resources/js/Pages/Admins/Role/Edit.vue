<template>
    <div>
        <div class="mb-4">
            <div v-if="success" class="p-4 border-b border-green-400 bg-green-200">
                The Role is Updated!
            </div>
        </div>
        <div class="mb-4">
            <Link :href="route('admins.roles.index')"
                  class="rounded inline-block py-2 px-3 bg-sky-600 border border-sky-700 text-white"
            >Back
            </Link>
        </div>
        <div class="mb-4">
            <div class="mb-1">
                <label style="color: #07c78c" for="title">Title</label>
            </div>
            <input id="title" v-model="role.title" type="text" class="border border-gray-200 p-2 w-1/4" placeholder="Title">
            <div v-if="errors.title">
                <InputValidationError v-for="error in errors.title" :error="error"></InputValidationError>
            </div>
        </div>
        <div class="mb-4">
            <a @click.prevent="updateRole" href="#"
               class="rounded inline-block py-2 px-3 bg-indigo-600 border border-indigo-700 text-white">Update</a>
        </div>
    </div>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import InputValidationError from "@/Components/InputValidationError.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: "Edit",

    layout: AdminLayout,

    components: {
        InputValidationError,
        Link
    },
    props: {
        role: Object,
    },
    data() {
        return {
            success: false,
            errors: {}
        }
    },

    methods: {
        updateRole() {
            axios.patch(route('admins.roles.update', this.role), this.role)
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
        role: {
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
