<script>
    import { ref } from 'vue';

    export default
    {
        setup()
        {
            let currentExercise = ref(1);

            return {};
        }
    }
</script>

<template>
    <header>
        <h1>VUE EXERCISES</h1>

        <ul id="exercises-list-container">
            <li v-for="i in 8">
                <button @click="currentExercise = i">Exercise {{ i }}</button>
            </li>
        </ul>
    </header>
</template>

<style scoped>
    body {
        font-family: sans-serif;
    }

    #exercises-list-container {
        display: flex;
        flex-direction: row;
        list-style: none;

        button {
            border: 0;
            background-color: transparent;
        }

        button::before {
            content: '\2022'
        }
    }
</style>
