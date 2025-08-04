<template>
  <div class="flex justify-center items-center gap-2 mt-4">
    <button
      :disabled="currentPage === 1"
      @click="goToPage(currentPage - 1)"
      class="px-3 py-1 rounded disabled:opacity-50"
    >
      «
    </button>

    <button
      v-for="page in totalPages"
      :key="page"
      @click="goToPage(page)"
      class="px-3 py-1 rounded-full"
      :class="{
        'bg-zinc-200': page === currentPage,
        'hover:bg-gray-100': page !== currentPage
      }"
    >
      {{ page }} 
    </button>

    <button
      :disabled="currentPage === totalPages"
      @click="goToPage(currentPage + 1)"
      class="px-3 py-1 rounded disabled:opacity-50"
    >
      »
    </button>
  </div>
</template>


<script setup>
import { useRoute, useRouter } from 'vue-router';

const props = defineProps({
  currentPage: Number,
  totalPages: Number
});

const emit = defineEmits(['changePage']);
const route = useRoute();
const router = useRouter();

function goToPage(page) {

  const newQuery = { ...route.query, page };

  router.push({ query: newQuery }); 
  emit('changePage', page); 
}
</script>
