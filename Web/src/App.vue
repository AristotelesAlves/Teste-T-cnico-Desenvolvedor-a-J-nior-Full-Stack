<script setup>
import { onMounted } from 'vue';
import { RouterLink, RouterView, useRouter } from 'vue-router'

  const router = useRouter();

  onMounted(() => {
    router.push('/departments')
  });
</script>

<template>
  <header class="flex items-center justify-between px-5 py-2 border-b-2 border-zinc-300">
    <div class="flex gap-2 items-center">
      <figure>
        <img class="md:w-12 md:h-12 w-10 h-10 rounded-full" src="./assets/logo.png" alt="Logo not found">
      </figure>
      <h1 class="md:text-xl text-lg font-semibold">
        Inventário
      </h1>
    </div>
    <nav class="md:px-2 px-1 flex md:gap-4 gap-2">
      <RouterLink to="items" class="md:text-lg font-semibold rounded-lg hover:bg-zinc-200/40 p-2 ">Items</RouterLink>
      <RouterLink to="departments" class="md:text-lg font-semibold rounded-lg hover:bg-zinc-200/40 p-2">Departamentos</RouterLink>
    </nav>
  </header>
  <main class="min-h-[89vh] md:py-6 md:px-10 px-4 py-4">
    <RouterView />
  </main>
  <footer class="flex items-center justify-center px-5 py-2 border-t-2 border-zinc-300">
    <p>&copy; Desenvolvido por Aristóteles Alves.</p>
  </footer>
</template>

