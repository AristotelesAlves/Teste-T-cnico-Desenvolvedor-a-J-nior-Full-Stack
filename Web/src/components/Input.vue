<template>
    <div>
        <label v-if="label" class="block text-sm font-medium text-gray-700 mb-1">
            {{ label }}
        </label>
        <input 
          :type="type" :placeholder="placeholder"
          :class="inputClass"
          :value="modelValue"
          @input="$emit('update:modelValue', $event.target.value)"
          @keydown="$emit('keyDown', $event)"
          class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
    </div>
</template>

<script setup>
defineProps({
    modelValue: String,
    label: String,
    placeholder: String,
    type: { type: String, default: 'text' },
    inputClass: { type: String, default: '' }
})
defineEmits(['update:modelValue', 'keyDown'])
</script>
