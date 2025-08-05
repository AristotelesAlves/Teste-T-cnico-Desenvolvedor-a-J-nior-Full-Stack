<template>
    <Modal v-if="props.showModal">
        <div class="flex flex-col gap-4 relative">
            <div class="w-full flex items-center justify-between">
                <h1 class="text-xl font-semibold">
                    {{ title }}
                </h1>
                <button class="px-2 text-xl hover:bg-zinc-100 rounded-lg cursor-pointer" 
                    @click="handleCancel()"
                    :disabled="loading">
                    X
                </button>
            </div>

            <div v-if="props.typeModal == 'view'" class="flex flex-col gap-1">
                <div v-if="loading" class="flex items-center justify-center py-8">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-black"></div>
                    <span class="ml-2">Carregando...</span>
                </div>
                
                <div v-else class="flex flex-col gap-1">
                    <div class="flex items-center justify-between">
                        <span>
                            Nome: <strong>{{ dataResponse.name }}</strong>
                        </span>
                        
                        <div>
                            <span  v-if="dataResponse.status === 'active'" class="py-[2px] px-2 bg-green-100 text-green-800 rounded-lg">Ativado</span>
                            <span v-else class="py-[2px] px-2 bg-red-100 text-red-800 rounded-lg">Desativado</span>
                        </div>
                    </div>
                    <span>
                        Departamento: <strong>{{ dataResponse.department?.name || 'N/A' }}</strong>
                    </span>
                    <span v-if="dataResponse.description">
                        Descrição: <strong>{{ dataResponse.description }}</strong>
                    </span>
                    <span>
                        Quantidade: <strong>{{ dataResponse.quantity || 0 }}</strong>
                    </span>
                    <span>
                        Data de Criação:
                        {{
                            new Date(dataResponse.created_at).toLocaleString('pt-BR', {
                            dateStyle: 'short',
                            })
                        }}
                        </span>

                        <span>
                        Última Atualização:
                        {{
                            new Date(dataResponse.updated_at).toLocaleString('pt-BR', {
                            dateStyle: 'short',
                            })
                        }}
                        </span>
                    <div class="flex gap-2 items-center justify-end mt-3">
                        <button
                        class="border-black border-1 hover:bg-zinc-100 hover:border-zinc-700 cursor-pointer px-2 py-1 rounded-lg"
                        @click="handleToggleStatus"
                        :disabled="loading">
                            {{ dataResponse.status == 'active' ? 'Desativar Item' : 'Reativar Item' }}
                        </button>
                        <button
                        class="text-white border-1 border-black bg-black hover:bg-zinc-700 cursor-pointer hover:border-zinc-700 px-2 py-1 rounded-lg"
                        @click="$emit('edit')"
                        :disabled="loading">
                        Editar
                        </button>
                    </div>
                </div>
            </div>

            <Input 
              v-if="props.typeModal == 'update' || props.typeModal == 'create'" 
              label="Nome"
              placeholder="Digite o nome do item" 
              v-model="form.name"
              :disabled="loading"
              />

            <Select
              v-if="props.typeModal == 'update' || props.typeModal == 'create'"
              label="Departamento"
              v-model="form.department_id"
              :options="departmentOptions"
              :disabled="loading"
            />

            <Input 
              v-if="props.typeModal == 'update' || props.typeModal == 'create'" 
              label="Descrição"
              placeholder="Digite a descrição do item" 
              v-model="form.description"
              :disabled="loading"
              />

            <Input 
              v-if="props.typeModal == 'update' || props.typeModal == 'create'" 
              label="Quantidade"
              placeholder="Digite a quantidade" 
              v-model="form.quantity"
              type="number"
              :disabled="loading"
              />

            <div v-if="props.typeModal == 'update' || props.typeModal == 'create'"
                class="w-full flex gap-4 items-center justify-end">
                <button @click="handleCancel()"
                    class="border-black border-2 hover:bg-zinc-100 hover:border-zinc-700 cursor-pointer px-4 py-2 rounded-lg"
                    :disabled="loading">
                    Cancelar
                </button>
                <button @click="handleSalve()"
                    class="text-white border-2 border-black bg-black hover:bg-zinc-700 cursor-pointer hover:border-zinc-700  px-4 py-2 rounded-lg"
                    :disabled="loading">
                    {{ loading ? 'Salvando...' : 'Salvar' }}
                </button>
            </div>
        </div>
    </Modal>
</template>

<script setup>
import Modal from '@/components/Modal.vue'
import Input from '@/components/Input.vue'
import Select from '@/components/Select.vue'
import { computed, reactive, ref, watch } from 'vue'
import Toastify from 'toastify-js'
import "toastify-js/src/toastify.css" 
import { useItemStore } from '@/stores/itemSotore'
import { useDepartmentStore } from '@/stores/departmentSotore'

const itemStore = useItemStore()
const departmentStore = useDepartmentStore()

const props = defineProps({
    showModal: {
        type: Boolean,
        required: true
    },
    typeModal: {
        type: String,
        required: true
    },
    id: {
        type: Number,
        default: null
    }
})

const emit = defineEmits(['close', 'edit'])

const loading = ref(false)
const dataResponse = ref({})

const form = reactive({
    name: '',
    department_id: '',
    description: '',
    quantity: ''
})

const title = computed(() => {
    switch (props.typeModal) {
        case 'create':
            return 'Novo Item'
        case 'update':
            return 'Editar Item'
        case 'view':
            return 'Visualizar Item'
        default:
            return 'Item'
    }
})

const departmentOptions = computed(() => {
    return departmentStore.allDepartments.map(dept => ({
        value: dept.id,
        label: dept.name
    }))
})

watch(() => props.showModal, async (newValue) => {
    if (newValue) {
        await fetchDepartments()
        if (props.id && props.typeModal === 'view') {
            await fetchItem()
        }
    }
})

watch(() => props.typeModal, (newValue) => {
    if (newValue === 'create') {
        form.name = ''
        form.department_id = ''
        form.description = ''
        form.quantity = ''
    } else if (newValue === 'update' && props.id) {
        fetchItem()
    }
})

async function fetchDepartments() {
    try {
        await departmentStore.fetchDepartments({ page: 1 })
    } catch (error) {
        console.error('Erro ao buscar departamentos:', error)
        Toastify({
            text: "Erro ao buscar departamentos",
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: "#ef4444",
        }).showToast()
    }
}

async function fetchItem() {
    loading.value = true
    try {
        await itemStore.fetchItemById(props.id)
        dataResponse.value = itemStore.currentItem
        if (props.typeModal === 'update') {
            form.name = dataResponse.value.name
            form.department_id = dataResponse.value.department_id
            form.description = dataResponse.value.description || ''
            form.quantity = dataResponse.value.quantity || ''
        }
    } catch (error) {
        console.error('Erro ao buscar item:', error)
        Toastify({
            text: "Erro ao buscar item",
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: "#ef4444",
        }).showToast()
    } finally {
        loading.value = false
    }
}

async function handleSalve() {
    if (!form.name.trim()) {
        Toastify({
            text: "Nome é obrigatório",
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: "#ef4444",
        }).showToast()
        return
    }

    if (!form.department_id) {
        Toastify({
            text: "Departamento é obrigatório",
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: "#ef4444",
        }).showToast()
        return
    }

    if (form.quantity === '' || parseInt(form.quantity) < 0) {
        Toastify({
            text: "Quantidade deve ser maior ou igual a zero",
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: "#ef4444",
        }).showToast()
        return
    }

    loading.value = true
    try {
        if (props.typeModal === 'create') {
            await itemStore.createItem(form)
            Toastify({
                text: "Item criado com sucesso!",
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: "#22c55e",
            }).showToast()
        } else if (props.typeModal === 'update') {
            await itemStore.updateItem(props.id, form)
            Toastify({
                text: "Item atualizado com sucesso!",
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: "#22c55e",
            }).showToast()
        }
        handleCancel()
    } catch (error) {
        console.error('Erro ao salvar item:', error)
        let message = 'Erro ao salvar item'
        switch (error.response.data.message){
            case 'The name has already been taken.':
                message = 'Já existe um item com esse nome!'
                break
            default:
                break
        }
        console.log(error.response.data.message)
        Toastify({
            text: message,
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: "#ef4444",
        }).showToast()
    } finally {
        loading.value = false
    }
}

async function handleToggleStatus() {
    loading.value = true
    try {
        const newStatus = dataResponse.value.status === 'active' ? 'inactive' : 'active'
        await itemStore.updateItem(props.id, { status: newStatus })
        dataResponse.value.status = newStatus
        Toastify({
            text: `Item ${newStatus === 'active' ? 'ativado' : 'desativado'} com sucesso!`,
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: "#22c55e",
        }).showToast()
    } catch (error) {
        console.error('Erro ao alterar status:', error)
        Toastify({
            text: "Erro ao alterar status do item",
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: "#ef4444",
        }).showToast()
    } finally {
        loading.value = false
    }
}

function handleCancel() {
    emit('close')
    form.name = ''
    form.department_id = ''
    form.description = ''
    form.quantity = ''
    dataResponse.value = {}
}
</script> 