<template>
    <div>
        <div class="mb-4">
            <div v-if="success" class="p-4 border-b border-green-400 bg-green-200">
                The User is Created!
            </div>
        </div>
        <div class="mb-4">
            <Link :href="route('admins.users.index')"
                  class="rounded inline-block py-2 px-3 bg-sky-600 border border-sky-700 text-white"
            >Back
            </Link>
        </div>
        <div class="mb-4">
            <div class="mb-1">
                <label style="color: #07c78c" for="name">Name</label>
            </div>
            <input id="name" v-model="user.name" type="text" class="border border-gray-200 p-2 w-1/4"
                   placeholder="Name">
            <div v-if="errors.name">
                <InputValidationError v-for="error in errors.name" :error="error"></InputValidationError>
            </div>
        </div>
        <div class="mb-4">
            <div class="mb-1">
                <label style="color: #07c78c" for="email">Email</label>
            </div>
            <input id="email" v-model="user.email" type="text" class="border border-gray-200 p-2 w-1/4"
                   placeholder="Email">
            <div v-if="errors.email">
                <InputValidationError v-for="error in errors.email" :error="error"></InputValidationError>
            </div>
        </div>
        <div class="mb-4">
            <div class="mb-1">
                <label style="color: #07c78c" for="password">Password</label>
            </div>
            <input id="password" v-model="user.password" type="password" class="border border-gray-200 p-2 w-1/4"
                   placeholder="Password">
            <div v-if="errors.password">
                <InputValidationError v-for="error in errors.password" :error="error"></InputValidationError>
            </div>
        </div>
        <div class="mb-4">
            <div class="mb-1">
                <label style="color: #07c78c" for="password_confirmation">Password Confirmation</label>
            </div>
            <input id="password_confirmation" v-model="user.password_confirmation" type="password"
                   class="border border-gray-200 p-2 w-1/4" placeholder="Password Confirmation">
            <div v-if="errors.password_confirmation">
                <InputValidationError v-for="error in errors.password_confirmation"
                                      :error="error"></InputValidationError>
            </div>
        </div>
        <div class="mb-4">
            <div class="mb-1">
                <label style="color: #07c78c" for="role_id">Role</label>
            </div>
            <select id="role_id" v-model="user.role_id" class="border border-gray-200 p-2 w-1/4">
                <option :value="null" disabled selected>Choose the Role</option>
                <option  v-for="role in rolesData" :value="role.id">{{ role.title }}</option>
            </select>
            <div v-if="errors['user.roles.id']" class="text-red-600">
                <InputValidationError v-for="error in errors['user.roles.id']" :error="error"></InputValidationError>
            </div>
        </div>
        <div class="mb-4">
            <a @click.prevent="storeUser" href="#"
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

    props: {
        roles: Array
    },


    computed: {
        canSubmit: function () {
            return this.user.name
        }
    },

    data() {
        return {
            user: {
                roles: {
                    id: null
                }
            },
            success: false,
            errors: {},
            rolesData: this.roles
        }
    },

    methods: {
        storeUser() {
            axios.post(route('admins.users.store'), this.user)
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
        user: {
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
}
</style>
