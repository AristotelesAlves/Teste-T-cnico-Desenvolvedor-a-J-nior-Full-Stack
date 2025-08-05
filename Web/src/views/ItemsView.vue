<template>
    <section class="space-y-5">
        <h1 class="text-2xl font-semibold">
            Itens
        </h1>
        <ItemModal 
            :show-modal="showModal.show" :type-modal="showModal.type" @close="closeItem"
            :id="showModal.id" @edit="showModal.type = 'update'" />
        <div class="flex gap-10 w-full items-center justify-between">
            <div class="flex-1 max-w-[80%] flex gap-2">
                    <Input 
                    class="flex-1 max-w-[80%]" 
                    placeholder="Digite o nome do item" 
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
            <button @click="openModalItem('create')"
                class="text-white border-1 border-black bg-black hover:bg-zinc-700 cursor-pointer hover:border-zinc-700 px-2 py-2 rounded-lg hidden md:block">
                Novo Item
            </button>
            <button @click="openModalItem('create')"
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
                        <th class="px-6 py-4">Departamento</th>
                        <th class="px-6 py-4">Descrição</th>
                        <th class="px-6 py-4">Quantidade</th>
                        <th class="px-6 py-4">DT.Criação</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-if="itemStore.loading">
                        <td colspan="7" class="text-center py-6 text-gray-500 text-sm">
                            Carregando...
                        </td>
                    </tr>
                    <tr v-else-if="items.length <= 0">
                        <td colspan="7" class="text-center py-6 text-gray-500 text-sm">
                            Nenhum item encontrado.
                        </td>
                    </tr>
                    <tr v-else v-for="item in items" :key="item.id"
                        class="border-t border-gray-400 hover:bg-gray-50">
                        <td class="px-6 py-4">
                            {{ item.name }}
                    </td>
                        <td class="px-6 py-4">{{ item.department?.name || 'N/A' }}</td>
                        <td class="px-6 py-4">{{ item.description || '-' }}</td>
                        <td class="px-6 py-4">{{ item.quantity || 0 }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ formatDate(item.created_at) }}</td>
                        <td class="px-6 py-4 text-center">
                            <span v-if="item.status === 'active'"
                                class="py-[2px] px-2 bg-green-100 text-green-800 rounded-lg">Ativado</span>
                            <span v-else class="py-[2px] px-2 bg-red-100 text-red-800 rounded-lg">Desativado</span>
                        </td>
                        <td class="px-6 py-4 text-center flex w-full gap-2 justify-center">
                            <DropdownActions :actions="[
                                { label: 'Visualizar', name: 'view', id: item.id },
                                { label: 'Editar', name: 'update', id: item.id },
                                { label: item.status == 'active' ? 'Desativar' : 'Ativar', name: 'updateStatus', id: item.id },
                                { label: 'Excluir', name: 'delete', id: item.id }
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
import ItemModal from '@/components/modal/ItemModal.vue'
import Select from '@/components/Select.vue';
import DropdownActions from '@/components/DropdownActions.vue';
import { useItemStore } from '@/stores/itemSotore';
import { computed,ref, watch, onMounted } from 'vue';
import Pagination from '@/components/Pagination.vue'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute();
const router = useRouter()
const itemStore = useItemStore()
const searchText = ref('')
const totalPages = computed(() => itemStore.totalPages)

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
const selectedStatus = ref('todos')
const statusOptions = [
    { value: 'Todos', label: 'Todos' },
    { value: 'Active', label: 'Ativo' },
    { value: 'Inactive', label: 'Inativo' }
]

const items = computed(() => itemStore.getCurrentItems)

watch(() => route.query, async (newQuery) => {
    const newFilters = {
        page: Number(newQuery.page ?? 1),
        ...(newQuery.search ? { name: newQuery.search } : {}),
        ...(newQuery.status ? { status: newQuery.status } : {})
    }
    await itemStore.fetchItems(newFilters);
    currentPage.value = newFilters.page;
}, { immediate: true, deep: true });

onMounted(() => {
    if (!route.query.search && !route.query.status && !route.query.page) {
        itemStore.fetchItems({ page: 1 });
    }
});

watch(() => route.query.search, (newSearch) => {
    searchText.value = newSearch || '';
}, { immediate: true });

watch(() => route.query.status, (newStatus) => {
    if (newStatus) {
        selectedStatus.value = newStatus === 'active' ? 'Active' : 'Inactive';
    } else {
        selectedStatus.value = 'Todos';
    }
}, { immediate: true });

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

function openModalItem(type, id = null) {
    showModal.value.show = true
    showModal.value.type = type
    showModal.value.id = id
}

function handleAction(action) {
    console.log('Action:', action)
    
    switch (action.name) {
        case 'view':
            openModalItem('view', action.id)
            break
        case 'update':
            openModalItem('update', action.id)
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
        const item = itemStore.items.get(id) || 
                    itemStore.searchResults.find(i => i.id === id)
        
        if (!item) {
            console.error('Item não encontrado:', id)
            alert('Item não encontrado')
            return
        }
        
        const newStatus = item.status === 'active' ? 'inactive' : 'active'
        const statusText = newStatus === 'active' ? 'ativado' : 'desativado'
        
        await itemStore.updateItem(id, { status: newStatus })
        
        item.status = newStatus
        
        console.log(`Status do item ${id} atualizado para: ${newStatus}`)
        console.log(`Item ${item.name} foi ${statusText} com sucesso!`)
        
    } catch (error) {
        console.error('Erro ao atualizar status:', error)
        alert('Erro ao atualizar status do item')
    }
}

async function handleDelete(id) {
    if (confirm('Tem certeza que deseja excluir este item?')) {
        try {
            await itemStore.deleteItem(id)
            console.log('Item excluído:', id)
            console.log('Item excluído com sucesso!')
            
        } catch (error) {
            console.error('Erro ao excluir item:', error)
            alert('Erro ao excluir item')
        }
    }
}

async function closeItem() {
  showModal.value.show = false
  showModal.value.type = null
  showModal.value.id = null

  // Atualizar a lista com os filtros atuais do route.query para garantir que a tabela atualize
  const filters = {
    page: Number(route.query.page ?? 1),
    ...(route.query.search ? { name: route.query.search } : {}),
    ...(route.query.status ? { status: route.query.status } : {})
  }
  await itemStore.fetchItems(filters)
}

</script>