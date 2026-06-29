<template>
    Welcome to my vue app
    {{ $page.props }}
</template>

<script setup>

import { usePageTitle } from '@/composables/UsePageTitle.ts';

usePageTitle('Home page');
</script>
