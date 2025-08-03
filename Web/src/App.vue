<script setup>
  import { RouterLink, RouterView } from 'vue-router'
</script>

<template>
  <header class="w-full bg-red-400  ">
    <RouterLink>Items</RouterLink>
    <RouterLink>Departamentos</RouterLink>
  </header>
  <RouterView />
</template>