<template>
    <article class="w-full bg-gray-50 p-4 min-h-screen">
        <div class="w-3/4 mx-auto">
            <div class="flex items-start mb-4">
                <div class="w-1/2">
                    <div class="mb-4">
                        <div class="mb-1">
                            <div class="mb-4">
                                <div v-if="success" class="p-4 border-b border-green-400 bg-green-200">
                                    The Profile is Updated!
                                </div>
                            </div>
                            <div class="mb-4">
                                <Link :href="route('clients.profiles.show', profile.id)"
                                      class="rounded inline-block py-2 px-3 bg-sky-600 border border-sky-700 text-white"
                                >Back
                                </Link>
                            </div>
                            <label style="color: #07c78c" for="name">Name</label>
                        </div>
                        <input id="name" v-model="profile.user.name" type="text" class="border border-gray-200 p-2 w-1/4" placeholder="Name">
                        <div v-if="errors.name">
                            <InputValidationError v-for="error in errors.name" :error="error"></InputValidationError>
                        </div>
                    </div>
                    <div class="mb-2">
                        <div class="mb-1">
                            <label style="color: #07c78c" for="email">Email</label>
                        </div>
                        <input id="email" v-model="profile.user.email" type="text" class="border border-gray-200 p-2 w-1/4" placeholder="Email">
                        <div v-if="errors.email">
                            <InputValidationError v-for="error in errors.email" :error="error"></InputValidationError>
                        </div>
                    </div>
                    <div class="mb-2">
                        <div class="mb-1">
                            <label style="color: #07c78c" for="surname">Surname</label>
                        </div>
                        <input id="surname" v-model="profile.surname" type="text" class="border border-gray-200 p-2 w-1/4" placeholder="Surname">
                        <div v-if="errors.surname">
                            <InputValidationError v-for="error in errors.surname" :error="error"></InputValidationError>
                        </div>
                    </div>
                    <div class="mb-2">
                        <div class="mb-1">
                            <label style="color: #07c78c" for="gender">Gender</label>
                        </div>
                        <select id="gender" v-model="profile.gender" class="border border-gray-200 p-2 w-1/4">
                            <option :value="null" disabled selected>Gender</option>
                            <option v-for="gender in genders" :value="gender.value">{{ gender.title }}</option>
                        </select>
                        <div v-if="errors.gender" class="text-red-600">
                            <InputValidationError v-for="error in errors.gender" :error="error"></InputValidationError>
                        </div>
                    </div>
                    <div class="mb-2">
                        <div class="mb-1">
                            <label style="color: #07c78c" for="birthday_at">Birthday At</label>
                        </div>
                        <input id="birthday_at" v-model="profile.birthday_at" type="date" class="border border-gray-200 p-2 w-1/4" placeholder="Birthday At">
                        <div v-if="errors.birthday_at">
                            <InputValidationError v-for="error in errors.birthday_at" :error="error"></InputValidationError>
                        </div>
                    </div>
                    <div class="mb-2">
                        <div class="mb-1">
                            <label style="color: #07c78c" for="address">Address</label>
                        </div>
                        <input id="address" v-model="profile.address" type="text" class="border border-gray-200 p-2 w-1/4" placeholder="Address">
                        <div v-if="errors.address">
                            <InputValidationError v-for="error in errors.address" :error="error"></InputValidationError>
                        </div>
                    </div>
                    <div class="mb-2">
                        <div class="mb-1">
                            <label style="color: #07c78c" for="phone">phone</label>
                        </div>
                        <input id="phone" v-model="profile.phone" type="text" class="border border-gray-200 p-2 w-1/4" placeholder="Address">
                        <div v-if="errors.phone">
                            <InputValidationError v-for="error in errors.phone" :error="error"></InputValidationError>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <a @click.prevent="updateProfile" href="#"
                   class="rounded inline-block py-2 px-3 bg-indigo-600 border border-indigo-700 text-white">Update</a>
            </div>
        </div>
    </article>
</template>

<script>
import {Link} from "@inertiajs/vue3";
import MainosLayout from "@/Layouts/MainosLayout.vue";
import InputValidationError from "@/Components/InputValidationError.vue";


export default {
    name: "Edit",
    layout: MainosLayout,

    components: {
        InputValidationError,
        Link
    },
    props: {
        profile: Object,
        genders: Array,
    },
    data() {
        return {
            success: false,
            errors: {}
        }
    },

    methods: {
        updateProfile() {
            axios.patch(route('clients.profiles.update', this.profile), this.profile)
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
        profile: {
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
