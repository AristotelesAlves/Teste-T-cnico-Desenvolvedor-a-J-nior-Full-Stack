<script setup>
  import { RouterLink, RouterView } from 'vue-router'
</script>

<template>
  <header>
    <RouterLink>Items</RouterLink>
    <RouterLink>Departamentos</RouterLink>
  </header>
  <RouterView />
</template>