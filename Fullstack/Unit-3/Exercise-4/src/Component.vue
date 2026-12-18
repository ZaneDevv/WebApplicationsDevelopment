<script>
    export default
    {
        emits: ['on-click', 'on-input-changed'],
        props: ['buttonText']
    } 
</script>

<template>
    <input type="text" @input="$emit('on-input-changed')">
    <button @click="$emit('on-click')">{{ buttonText }}</button>
</template>