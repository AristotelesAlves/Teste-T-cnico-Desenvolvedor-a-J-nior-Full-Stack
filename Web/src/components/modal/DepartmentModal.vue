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
                            {{ dataResponse.status == 'active' ? 'Desativar Departamento' : 'Reativar Departamento' }}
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
              placeholder="Digite o nome do departamento" 
              v-model="form.name"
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
import { computed, reactive, ref, watch } from 'vue'
import Toastify from 'toastify-js'
import "toastify-js/src/toastify.css" 
import { useDepartmentStore } from '@/stores/departmentSotore'

const departmentStore = useDepartmentStore()

const emitClose = defineEmits(['close', 'edit'])

const props = defineProps({
    typeModal: {
        type: String,
        validator: (value) => ['update', 'create', 'view'].includes(value),
        default: 'view'
    },
    showModal: Boolean,
    id: {
        type: Number,
        required: false
    }
})

const title = computed(() => {
    switch (props.typeModal) {
        case 'update':
            return 'Editar Departamento'
        case 'create':
            return 'Novo Departamento'
        case 'view':
            return 'Departamento'
        default:
            return ''
    }
})

const dataResponse = ref({
    created_at: '',
    id: '',
    name: '',
    status: '',
    updated_at: '',
})

const form = reactive({
    name: ''
})

const loading = ref(false)

// Watch para carregar dados quando o modal abrir
watch(() => props.showModal, async (isOpen) => {
    if (isOpen && props.id && (props.typeModal === 'view' || props.typeModal === 'update')) {
        await loadDepartmentData()
    }
})

async function loadDepartmentData() {
    if (!props.id) return
    
    loading.value = true
    try {
        await departmentStore.fetchDepartmentById(props.id)
        const department = departmentStore.currentDepartment
        
        if (department) {
            dataResponse.value = { ...department }
            form.name = department.name
        }
    } catch (error) {
        console.error('Erro ao carregar dados do departamento:', error)
        Toastify({
            text: 'Erro ao carregar dados do departamento',
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "red", 
        }).showToast()
    } finally {
        loading.value = false
    }
}

function handleCancel() {
    form.name = ''
    dataResponse.value = {
        created_at: '',
        id: '',
        name: '',
        status: '',
        updated_at: '',
    }
    loading.value = false
    emitClose('close')
    console.log('Finalizado')
}

function handleSalve() {
    switch (props.typeModal) {
        case 'update':
            return update()
        case 'create':
            return create()
        default:
            return
    }
}

async function update() {
    loading.value = true
    try {
        await departmentStore.updateDepartment(props.id, { name: form.name })
        Toastify({
            text: 'Departamento atualizado com sucesso!',
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "green", 
        }).showToast()
        handleCancel()
    } catch (error) {
        let messagem = ''
        switch (error.response?.data?.message) {
            case 'The name has already been taken.':
                messagem = 'já existe um departamento com esse nome!'
                break
            case 'The name field must be at least 2 characters.':
                messagem = 'Tem que ter pelo menos 2 caracteres!'
                break
            default:
                messagem = error.response?.data?.message || 'Erro ao atualizar departamento'
        }
        Toastify({
            text: messagem,
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "red", 
        }).showToast()
    } finally {
        loading.value = false
    }
}

async function create() {
    loading.value = true
    try {
        await departmentStore.createDepartment({ name: form.name })
        Toastify({
            text: 'Departamento criado com sucesso!',
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "green", 
        }).showToast()
        handleCancel()
    } catch (error) {
        console.error(error)
        let message = ''
        switch (error.response?.data?.message) {
            case 'The name has already been taken.':
                message = 'Já existe um departamento com esse nome!'
                break
            case 'The name field must be at least 2 characters.':
                message = 'Tem que ter pelo menos 2 caracteres!'
                break
            case 'The name field is required.':
                message = 'Por favor, digite o nome do departamento!'
                break
            default:
                console.log(error.response?.data?.message)
                message = 'Erro desconhecido'
        }

        Toastify({
            text: message,
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "red", 
        }).showToast()
    } finally {
        loading.value = false
    }
}

async function handleToggleStatus() {
    if (!props.id) {
        console.error('ID do departamento não fornecido')
        return
    }
    
    loading.value = true
    try {
        const newStatus = dataResponse.value.status === 'active' ? 'inactive' : 'active'
        const statusText = newStatus === 'active' ? 'ativado' : 'desativado'
        
        console.log('Alterando status do departamento:', {
            id: props.id,
            currentStatus: dataResponse.value.status,
            newStatus: newStatus
        })
        
        await departmentStore.toggleDepartmentStatus(props.id, newStatus)
        
        // Atualizar estado local
        dataResponse.value.status = newStatus
        
        console.log('Status alterado com sucesso para:', newStatus)
        
        Toastify({
            text: `Departamento ${statusText} com sucesso!`,
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "green", 
        }).showToast()
        
    } catch (error) {
        console.error('Erro ao alternar status do departamento:', error)
        
        let errorMessage = 'Erro ao alternar status do departamento'
        if (error.response?.data?.message) {
            errorMessage = error.response.data.message
        }
        
        Toastify({
            text: errorMessage,
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "red", 
        }).showToast()
    } finally {
        loading.value = false
    }
}

</script>