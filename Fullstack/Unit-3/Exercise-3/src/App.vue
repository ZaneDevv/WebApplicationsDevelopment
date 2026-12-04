<!----------------------------------------------------------------
    JAVASCRIPT
---------------------------------------------------------------->

<script>
    import { ref } from 'vue';

    export default
    {
        setup()
        {
            let currentExercise = ref(1);

            // ---------------------------------------------------------------------------
            // EXERCISE 4
            // ---------------------------------------------------------------------------

            let clickedAmount = ref(0);

            // ---------------------------------------------------------------------------
            // EXERCISE 5
            // ---------------------------------------------------------------------------

            const animals = ["dog", "cat", "chicken", "cow", "sheep", "horse"];

            // ---------------------------------------------------------------------------
            // EXERCISE 6
            // ---------------------------------------------------------------------------

            let inputFirstName = ref("");
            let inputLastName = ref("");

            // ---------------------------------------------------------------------------
            // EXERCISE 7
            // ---------------------------------------------------------------------------

            const json = [
                {
                    id: 1,
                    setup: "What's the best thing about a Boolean?",
                    punchline: "Even if you're wrong, you're only off by a bit"
                },
                {
                    id: 2,
                    setup: "Why do programmers wear glasses?",
                    punchline: "Because they need to C#"
                }
            ];

            // ---------------------------------------------------------------------------
            // RETURN
            // ---------------------------------------------------------------------------

            return {
                currentExercise,
                clickedAmount,
                animals,
                inputFirstName, inputLastName,
                json
            };
        }
    }
</script>

<!----------------------------------------------------------------
    HTML
---------------------------------------------------------------->

<template>
    <header>
        <h1>VUE EXERCISES</h1>

        <ul id="exercises-list-container">
            <li v-for="i in 7">
                <button :title="`Show exercise ${i}`" @click="currentExercise = i">Exercise {{ i }}</button>
            </li>
        </ul>
    </header>

    <main>
        <article id="exercise-1-container" class="exercise-container" v-if="currentExercise === 1">
            <p id="e1-text">Hello, World!</p>
        </article>

        <article id="exercise-2-container" class="exercise-container" v-else-if="currentExercise === 2">
            <button id="e2-button" @click="() => console.log('Clicked!')">Click Me</button>
        </article>

        <article id="exercise-3-container" class="exercise-container" v-else-if="currentExercise === 3">
            <button v-for="i in 3" @click="console.log(`You've clicked on button ${i}`)">Click {{ i }}</button>
        </article>

        <article id="exercise-4-container" class="exercise-container" v-else-if="currentExercise === 4">
            <p>Button has been clicked for {{ clickedAmount }} times</p>
            <button @click="clickedAmount++">Click Me</button>
        </article>

        <article id="exercise-5-container" class="exercise-container" v-else-if="currentExercise === 5">
            <ul>
                <li v-for="animal of animals">{{ animal }}</li>
            </ul>
        </article>

        <article id="exercise-6-container" class="exercise-container" v-else-if="currentExercise === 6">
            <input v-model="inputFirstName" type="text" placeholder="First name">
            <input v-model="inputLastName" type="text" placeholder="Last name">
            <button @click="console.log(`Hello ${inputFirstName} ${inputLastName}`)">GREET ME</button>
        </article>

        <article id="exercise-7-container" class="exercise-container" v-else-if="currentExercise === 7">
            <section v-for="data in json">
                <h3>{{ data.setup }}</h3>
                <p>{{ data.punchline }}</p>
            </section>
        </article>

        <article class="exercise-container" v-else>
            <p>This number does not have an exercise</p>
        </article>
    </main>
</template>

<!----------------------------------------------------------------
    CSS
---------------------------------------------------------------->

<style scoped>
    /* --------------------------------------------------------------
        GENERAL
    -------------------------------------------------------------- */
    * {
        margin: 0;
        padding: 0;

        font-family: sans-serif;
    }

    h1 {
        text-align: center;
    }

    header {
        border-bottom: 2px solid black;
    }

    button {
        cursor: pointer
    }

    .exercise-container {
        padding: 1rem;
    }

    #exercises-list-container {
        display: flex;

        flex-direction: row;
        flex-wrap: wrap;
        justify-content: space-evenly;
        
        list-style: none;

        button {
            border: 0;
            background-color: transparent;
        }
    }

    /* --------------------------------------------------------------
        EXERCISE 1
    -------------------------------------------------------------- */

    #e1-text {
        text-align: center;
        align-content: center;

        width: 500px;
        height: 500px;

        margin-left: auto;
        margin-right: auto;

        background-color: yellow;
    }

    /* --------------------------------------------------------------
        EXERCISE 2/3
    -------------------------------------------------------------- */

    #exercise-2-container,
    #exercise-3-container {
        display: flex;
        flex-direction: row;
        justify-content: center;
        gap: 1rem;
    }

    /* --------------------------------------------------------------
        EXERCISE 4
    -------------------------------------------------------------- */

    #exercise-4-container {
        text-align: center;

        p {
            margin-bottom: 1rem;
        }
    }

    /* --------------------------------------------------------------
        EXERCISE 5
    -------------------------------------------------------------- */

    #exercise-5-container ul {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        justify-content: center;
        align-items: center;

        li {
            width: 100px;
        }
    }

    /* --------------------------------------------------------------
        EXERCISE 6
    -------------------------------------------------------------- */

    #exercise-6-container {
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 1rem;

        * {
            padding: 0.5rem;
        }

        button {
            font-size: 1.5rem;
            font-weight: bolder;
        }
    }

    /* --------------------------------------------------------------
        EXERCISE 7
    -------------------------------------------------------------- */

    #exercise-7-container {
        display: flex;
        flex-direction: row;
        justify-content: center;
        gap: 1rem;

        background-color: #EEE;

        > section {
            border-radius: 15px;
            background-color: white;

            padding: 1rem;

            max-width: 300px;

            box-shadow: 1px 1px 0 3px black;
        }
    }
</style>
