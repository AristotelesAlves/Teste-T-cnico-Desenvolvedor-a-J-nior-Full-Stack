<script setup>
  import { RouterLink, RouterView } from 'vue-router'
</script>

<template>
  <header class="flex items-center justify-between px-5 py-2 border-b-2 border-zinc-300">
    <div class="flex gap-2 items-center">
      <figure>
        <img class="w-12 h-12 rounded-full" src="./assets/logo.png" alt="Logo not found">
      </figure>
      <h1 class="text-xl font-semibold">
        Inventário
      </h1>
    </div>
    <nav class="px-2 flex gap-4">
      <RouterLink to="items" class="text-lg font-semibold rounded-lg hover:bg-zinc-200/40 p-2">Items</RouterLink>
      <RouterLink to="departments" class="text-lg font-semibold rounded-lg hover:bg-zinc-200/40 p-2">Departamentos</RouterLink>
    </nav>
  </header>
  <main class="min-h-[89vh] p-6">
    <RouterView />
  </main>
  <footer class="flex items-center justify-center px-5 py-2 border-t-2 border-zinc-300">
    <p>&copy; Desenvolvido por Aristóteles Alves.</p>
  </footer>
</template>