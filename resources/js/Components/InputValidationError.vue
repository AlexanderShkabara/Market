<template>
        <div class="text-red-600 text-sm">{{ error }}</div>
</template>

<script>
import {Link} from "@inertiajs/vue3";
export default {
    name: "InputValidationError",

    props: [
        'error'
    ],

    components: {
        Link,
    },
}
</script>

<style scoped>

</style>
