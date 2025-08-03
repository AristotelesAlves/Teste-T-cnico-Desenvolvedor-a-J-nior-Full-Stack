<template>
    <section class="space-y-5">
        <h1 class="text-2xl font-semibold">
            Departamentos
        </h1>
        <DepartmentModal :show-modal="showModal.show" :type-modal="showModal.type" @close="closeDepartment"
            :id="showModal.id" @edit="showModal.type = 'update'" />
        <div class="flex gap-10 w-full items-center justify-between">
            <div class="flex-1 max-w-[80%] flex gap-2">
                <Input class="flex-1 max-w-[80%]" placeholder="Digite o nome do departamento" />
                <button class="text-white border-1 border-black bg-black hover:bg-zinc-700 cursor-pointer hover:border-zinc-700 px-2 py-2 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search-icon lucide-search"><path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/></svg>
                </button>
            </div>
            <button @click="openModalDepartment('create')"
                class="text-white border-1 border-black bg-black hover:bg-zinc-700 cursor-pointer hover:border-zinc-700 px-2 py-2 rounded-lg hidden md:block">
                Novo Departamento
            </button>
            <button @click="openModalDepartment('create')"
                class="text-white border-1 border-black bg-black hover:bg-zinc-700 cursor-pointer hover:border-zinc-700 px-2 py-2 rounded-lg md:hidden">
                Novo
            </button>
        </div>
        <div>
            <Select
                v-model="selectedStatus"
                :options="statusOptions"
                id="status"
                class="w-fit"
            />
        </div>
            <div class="overflow-x-auto border border-gray-400 rounded-xl shadow-sm">
                <table class="min-w-full bg-white text-sm text-left text-gray-700">
                <thead class="text-xs text-gray-800 uppercase bg-zinc-200">
                    <tr>
                        <th class="px-6 py-4">Nome</th>
                        <th class="px-6 py-4">QT.Itens</th>
                        <th class="px-6 py-4">DT.Criação</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="department in departments" :key="department.id" class="border-t border-gray-400 hover:bg-gray-50">
                    <td class="px-6 py-4">{{ department.name }}</td>
                    <td class="px-6 py-4 font-medium text-gray-900">{{ department.items_count }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ department.created_at }}</td>
                    <td class="px-6 py-4 text-center">
                        <span  v-if="department.status === 'Active'" class="py-[2px] px-2 bg-green-100 text-green-800 rounded-lg">Ativado</span>
                        <span v-else class="py-[2px] px-2 bg-red-100 text-red-800 rounded-lg">Desativado</span>
                    </td>
                    <td class="px-6 py-4 text-center flex w-full gap-2 justify-center">
                        <button @click="openModalDepartment('view', department.id)" class="text-blue-600 hover:bg-zinc-200 rounded-lg p-1 cursor-pointer text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye-icon lucide-eye"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                        <button @click="openModalDepartment('update', department.id)" class="text-amber-900 hover:bg-zinc-200 rounded-lg p-1 cursor-pointer text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-square-pen-icon lucide-square-pen"><path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"/></svg>
                        </button>
                        <button class="text-red-600 hover:bg-zinc-200 rounded-lg p-1 cursor-pointer text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trash-icon lucide-trash"><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                        </button>
                    </td>
                    </tr>
                </tbody>
                </table>
            </div>
    </section>

</template>

<script setup>
import Input from '@/components/Input.vue';
import DepartmentModal from '@/components/modal/DepartmentModal.vue'
import Select from '@/components/Select.vue';
import { ref } from 'vue';

const showModal = ref({
    show: false,
    type: null,
    id: null
})
const selectedStatus = ref('Todos') 
const statusOptions = [
  { value: 'Todos', label: 'Todos' },
  { value: 'Active', label: 'Ativo' },
  { value: 'Inactive', label: 'Inativo' }
]

const departments = ref([
    {
        id: 1,
        name: 'Tecnologia',
        status: 'Active',
        created_at: '2024-12-01',
        items_count: 12
    },
    {
        id: 2,
        name: 'RH',
        status: 'Inactive',
        created_at: '2023-10-05',
        items_count: 4
    },
    {
        id: 3,
        name: 'Financeiro',
        status: 'Active',
        created_at: '2025-01-15',
        items_count: 9
    }
])

function formatDate(dateStr) {
    const date = new Date(dateStr)
    return date.toLocaleDateString('pt-BR')
}

function openModalDepartment(type, id = null) {
    showModal.value.show = true
    showModal.value.type = type
    showModal.value.id = id
}

function closeDepartment() {
    showModal.value.show = false
    showModal.value.type = null
    showModal.value.id = null
}

</script>