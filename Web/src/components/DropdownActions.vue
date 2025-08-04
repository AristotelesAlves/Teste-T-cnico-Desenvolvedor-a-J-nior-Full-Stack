<template>
  <div class="relative inline-block text-left">
    <button
      @click="toggle"
      class="inline-flex justify-center rounded-md  hover:bg-zinc-200 px-2 py-1 font-semibold text-gray-700 focus:outline-none "
    >
      ⋮
    </button>

    <div
      v-if="isOpen"
      class="absolute right-0 z-10 mt-2 w-40 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5"
    >
      <div class="py-1">
        <button
          v-for="(action, index) in actions"
          :key="index"
          @click="select(action)"
          class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
        >
          {{ action.label }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

defineProps({
  actions: {
    type: Array,
    required: true,
  },
})

const emit = defineEmits(['select'])
const isOpen = ref(false)

function toggle() {
  isOpen.value = !isOpen.value
}

function select(action) {
  emit('select', action)
  isOpen.value = false
}
</script>
