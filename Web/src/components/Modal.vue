<template>
  <div class="fixed inset-0 h-screen z-50 flex items-center justify-center p-2 bg-black/40">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
      <slot />
    </div>
  </div>
</template>

<script setup>
defineProps({
  title: String
})
defineEmits(['close'])
</script>
