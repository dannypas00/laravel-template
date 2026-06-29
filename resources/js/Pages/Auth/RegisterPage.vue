<template>
  <RegisterForm :errors="$page.props.errors ?? {}" />
</template>

<script setup lang="ts">
import RegisterForm from './components/RegisterForm.vue';
</script>
