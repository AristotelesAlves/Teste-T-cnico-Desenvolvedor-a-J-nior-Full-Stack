<template>
    <section class="space-y-5">
        <h1 class="text-2xl font-semibold">
            Departamentos
        </h1>
        <DepartmentModal 
            :show-modal="showModal.show" :type-modal="showModal.type" @close="closeDepartment"
            :id="showModal.id" @edit="showModal.type = 'update'" />
        <div class="flex gap-10 w-full items-center justify-between">
            <div class="flex-1 max-w-[80%] flex gap-2">
                    <Input 
                    class="flex-1 max-w-[80%]" 
                    placeholder="Digite o nome do departamento" 
                    v-model="searchText"
                    @keyDown.enter="handleSearch"
                    />
                <button @click="handleSearch"
                    class="text-white border-1 border-black bg-black hover:bg-zinc-700 cursor-pointer hover:border-zinc-700 px-2 py-2 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-search-icon lucide-search">
                        <path d="m21 21-4.34-4.34" />
                        <circle cx="11" cy="11" r="8" />
                    </svg>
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
            <Select v-model="selectedStatus" :options="statusOptions" id="status" class="w-fit" />
        </div>
        <div class="overflow-x-auto border border-gray-400 rounded-xl shadow-sm">
            <table class="min-w-full bg-white text-sm text-left text-gray-700">
                <thead class="text-xs text-gray-800 uppercase bg-zinc-200">
                    <tr>
                        <th class="px-6 py-4">Nome</th>
                        <th class="px-6 py-4 text-center">QT.Itens</th>
                        <th class="px-6 py-4">DT.Criação</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-if="departmentStore.loading">
                        <td colspan="5" class="text-center py-6 text-gray-500 text-sm">
                            Carregando...
                        </td>
                    </tr>
                    <tr v-else-if="departments.length <= 0">
                        <td colspan="5" class="text-center py-6 text-gray-500 text-sm">
                            Nenhum departamento encontrado.
                        </td>
                    </tr>
                    <tr v-else v-for="department in departments" :key="department.id"
                        class="border-t border-gray-400 hover:bg-gray-50">
                        <td class="px-6 py-4">{{ department.name }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900 text-center">{{ department.items_count  ?? 0}}</td>
                        <td class="px-6 py-4 text-gray-600">{{ formatDate(department.created_at) }}</td>
                        <td class="px-6 py-4 text-center">
                            <span v-if="department.status === 'active'"
                                class="py-[2px] px-2 bg-green-100 text-green-800 rounded-lg">Ativado</span>
                            <span v-else class="py-[2px] px-2 bg-red-100 text-red-800 rounded-lg">Desativado</span>
                        </td>
                        <td class="px-6 py-4 text-center flex w-full gap-2 justify-center">
                            <DropdownActions :actions="[
                                { label: 'Visualizar', name: 'view', id: department.id },
                                { label: 'Editar', name: 'update', id: department.id },
                                { label: department.status == 'active' ? 'Desativar' : 'Ativar', name: 'updateStatus', id: department.id },
                                { label: 'Excluir', name: 'delete', id: department.id }
                            ]" @select="handleAction" />
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <Pagination
        :current-page="currentPage"
        :total-pages="totalPages"
        @change-page="changePage"
        />
    </section>

</template>

<script setup>
import Input from '@/components/Input.vue';
import DepartmentModal from '@/components/modal/DepartmentModal.vue'
import Select from '@/components/Select.vue';
import DropdownActions from '@/components/DropdownActions.vue';
import { useDepartmentStore } from '@/stores/departmentSotore';
import { computed,ref, watch, onMounted } from 'vue';
import Pagination from '@/components/Pagination.vue'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute();
const router = useRouter()
const departmentStore = useDepartmentStore()
const searchText = ref('')
const totalPages = computed(() => departmentStore.totalPages)

function handleSearch(event) {
  if (event && event.key && event.key !== 'Enter') {
    return;
  }
  
  const newQuery = { ...route.query };
  if (searchText.value.trim() !== '') {
    newQuery.search = searchText.value.trim();
  } else {
    delete newQuery.search;
  }
  newQuery.page = 1;
  router.push({
    path: route.path,
    query: newQuery
  });
}

function changePage(page) {
  const newQuery = { ...route.query };
  newQuery.page = page;
  router.push({
    path: route.path, 
    query: newQuery
  })
}

const showModal = ref({
    show: false,
    type: null,
    id: null
})

const currentPage = ref(1)
const selectedStatus = ref('Todos')
const statusOptions = [
    { value: 'Todos', label: 'Todos' },
    { value: 'Active', label: 'Ativo' },
    { value: 'Inactive', label: 'Inativo' }
]

const departments = computed(() => departmentStore.getCurrentDepartments)

watch(() => route.query, async (newQuery) => {
    const newFilters = {
        page: Number(newQuery.page ?? 1),
        ...(newQuery.search ? { name: newQuery.search } : {}),
        ...(newQuery.status ? { status: newQuery.status } : {})
    }
    await departmentStore.fetchDepartments(newFilters);
    currentPage.value = newFilters.page;
}, { immediate: true, deep: true });

// Carregar dados iniciais se não houver query
onMounted(() => {
    if (!route.query.search && !route.query.status && !route.query.page) {
        departmentStore.fetchDepartments({ page: 1 });
    }
});

// Sincronizar searchText com a URL
watch(() => route.query.search, (newSearch) => {
    searchText.value = newSearch || '';
}, { immediate: true });

// Sincronizar selectedStatus com a URL
watch(() => route.query.status, (newStatus) => {
    if (newStatus) {
        selectedStatus.value = newStatus === 'active' ? 'Active' : 'Inactive';
    } else {
        selectedStatus.value = 'Todos';
    }
}, { immediate: true });

// Watch para mudanças no selectedStatus
watch(selectedStatus, (newStatus) => {
    const newQuery = { ...route.query };
    if (newStatus === 'Todos') {
        delete newQuery.status;
    } else {
        newQuery.status = newStatus === 'Active' ? 'active' : 'inactive';
    }
    newQuery.page = 1;
    router.push({
        path: route.path,
        query: newQuery
    });
});

function formatDate(dateStr) {
    const date = new Date(dateStr)
    return date.toLocaleDateString('pt-BR')
}

function openModalDepartment(type, id = null) {
    showModal.value.show = true
    showModal.value.type = type
    showModal.value.id = id
}

function handleAction(action) {
    console.log('Action:', action)
    
    switch (action.name) {
        case 'view':
            openModalDepartment('view', action.id)
            break
        case 'update':
            openModalDepartment('update', action.id)
            break
        case 'updateStatus':
            handleUpdateStatus(action.id)
            break
        case 'delete':
            handleDelete(action.id)
            break
        default:
            console.log('Ação não implementada:', action.name)
    }
}

async function handleUpdateStatus(id) {
    try {
        // Encontrar o departamento
        const department = departmentStore.departments.get(id) || 
                         departmentStore.searchResults.find(d => d.id === id)
        
        if (!department) {
            console.error('Departamento não encontrado:', id)
            alert('Departamento não encontrado')
            return
        }
        
        // Determinar o novo status
        const newStatus = department.status === 'active' ? 'inactive' : 'active'
        const statusText = newStatus === 'active' ? 'ativado' : 'desativado'
        
        // Atualizar no store
        await departmentStore.updateDepartmentStatus(id, newStatus)
        
        // Atualizar na interface
        department.status = newStatus
        
        console.log(`Status do departamento ${id} atualizado para: ${newStatus}`)
        
        // Feedback visual (opcional)
        // Você pode adicionar um toast ou notificação aqui
        console.log(`Departamento ${department.name} foi ${statusText} com sucesso!`)
        
    } catch (error) {
        console.error('Erro ao atualizar status:', error)
        alert('Erro ao atualizar status do departamento')
    }
}

async function handleDelete(id) {
    if (confirm('Tem certeza que deseja excluir este departamento?')) {
        try {
            await departmentStore.deleteDepartment(id)
            console.log('Departamento excluído:', id)
            
            // Feedback visual (opcional)
            console.log('Departamento excluído com sucesso!')
            
        } catch (error) {
            console.error('Erro ao excluir departamento:', error)
            alert('Erro ao excluir departamento')
        }
    }
}

async function closeDepartment() {
    showModal.value.show = false
    showModal.value.type = null
    showModal.value.id = null

    const filters = {
    page: Number(route.query.page ?? 1),
    ...(route.query.search ? { name: route.query.search } : {}),
    ...(route.query.status ? { status: route.query.status } : {})
  }
  await departmentStore.fetchDepartments(filters)
}

</script>