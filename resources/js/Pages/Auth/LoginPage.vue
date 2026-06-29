<template>
  <LoginForm :errors="$page.props.errors ?? {}" />
</template>

<script setup lang="ts">
import LoginForm from './components/LoginForm.vue';
</script>
