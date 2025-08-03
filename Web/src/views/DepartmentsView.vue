<template>
    <div>
        Departamentos
    </div>
    <DepartmentModal 
      :show-modal="showModal.show" 
      :type-modal="showModal.type" 
      @close="closeDepartment" 
      :id="showModal.id" 
      @edit="showModal.type = 'update'"/>
    <div class="flex gap-2">
        <button class="p-2 bg-zinc-200 rounded-lg" @click="openModalDepartment('create')">
            Novo Departamento
        </button>
        <button class="p-2 bg-zinc-200 rounded-lg" @click="openModalDepartment('update', 62)">
            Editar Departamento
        </button>
        <button class="p-2 bg-zinc-200 rounded-lg" @click="openModalDepartment('view', 62)">
            Departamento
        </button>
    </div>
</template>

<script setup>
import DepartmentModal from '@/components/modal/DepartmentModal.vue'
import { ref } from 'vue';

const showModal = ref({
    show: false,
    type: null,
    id: null
})

function openModalDepartment(type, id = null){
    showModal.value.show = true
    showModal.value.type = type
    showModal.value.id = id 
}

function closeDepartment(){
    showModal.value.show = false
    showModal.value.type = null
    showModal.value.id = null
}

</script>