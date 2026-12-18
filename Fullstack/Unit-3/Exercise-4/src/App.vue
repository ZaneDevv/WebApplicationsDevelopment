<script setup>
    import Component from './Component.vue';
</script>

<template>
    <Component
        @on-input-changed="console.log('Changed')"
        @on-click="console.log('Clicked')"
        button-text="Click me!"
    />
</template>

<style scoped></style>