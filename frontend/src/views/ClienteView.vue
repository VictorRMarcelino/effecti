<script setup lang="ts">
import AppLayout from '@/components/AppLayout.vue';
import DangerButton from '@/components/DangerButton.vue';
import Header from '@/components/Header.vue';
import PrimaryButton from '@/components/PrimaryButton.vue';
import SecondaryButton from '@/components/SecondaryButton.vue';
import type { Cliente } from '@/interfaces/Cliente';
import ClienteService from '@/services/ClienteService';
import { computed, onMounted, reactive, ref } from 'vue';

const inicializarCliente = (): Cliente => ({
  id: '',
  nome: '',
  email: '',
  cpf_cnpj: '',
  situacao: 0,
});

/** Limpa a variável do Cliente */
function limpaCliente() {
    cliente.id = '';
    cliente.nome = '';
    cliente.email = '';
    cliente.cpf_cnpj = '';
}

/** Chama o processamento para carregamento dos dados em tela */
async function indexCliente() {
    clientes.value = await ClienteService.index();
}

/** Chama o processamento para inclusão de um novo cliente */
async function storeCliente() {
    let sucesso = await ClienteService.store(cliente);

    if (sucesso) {
        limpaCliente();
        indexCliente();
    }
}

/** Carrega os dados para alterar o cliente */
function alterarCliente(clienteAlteracao: Cliente) {
    cliente.id = clienteAlteracao.id;
    cliente.nome = clienteAlteracao.nome;
    cliente.email = clienteAlteracao.email;
    cliente.cpf_cnpj = clienteAlteracao.cpf_cnpj;
    cliente.situacao = clienteAlteracao.situacao;
}

/** Chama o processamento para alteração de um cliente */
async function updateCliente() {
    let sucesso = await ClienteService.update(cliente);

    if (sucesso) {
        limpaCliente();
        indexCliente();
    }
}

/** Chama o processamento para remoção de um cliente */
async function destroyCliente(id: string) {
    let sucesso = await ClienteService.destroy(id);

    if (sucesso) {
        indexCliente();
    }
}

onMounted(async () => {
    indexCliente();
})

const update = computed(() => cliente.id !== '');
const clientes = ref<Cliente[]>([]);
const cliente = reactive<Cliente>(inicializarCliente());
</script>

<template>
    <AppLayout>
        <Header></Header>
        <div class="w-full h-full flex flex-row justify-center items-center gap-12">
            <div class="border rounded border-default flex flex-col gap-12 p-4">
                <div class="flex justify-center items-center">
                    <h2 v-if="!update">Incluir Cliente</h2>
                    <h2 v-else>Alterar Cliente</h2>
                </div>
                <div class="flex gap-4">
                    <label for="nome">Nome</label>
                    <input type="text" name="nome" id="nome" v-model="cliente.nome">
                </div>
                <div class="flex gap-4">
                    <label for="email">E-Mail</label>
                    <input type="email" name="email" id="email" v-model="cliente.email">
                </div>
                <div class="flex gap-4">
                    <label for="cpf_cnpj">CPF/CNPJ</label>
                    <input type="text" name="cpf_cnpj" id="cpf_cnpj" v-model="cliente.cpf_cnpj">
                </div>
                <div class="flex gap-4">
                    <label for="">Situação</label>
                    <select v-model="cliente.situacao" class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
                        <option value="0">Inativo</option>
                        <option value="1">Ativo</option>
                    </select>
                </div>
                <div class="flex justify-center items-center">
                    <div v-if="!update">
                        <PrimaryButton @click="storeCliente">Incluir</PrimaryButton>
                    </div>
                    <div v-else class="flex flex-row gap-4">
                        <PrimaryButton @click="updateCliente">Alterar</PrimaryButton>
                        <SecondaryButton @click="limpaCliente">Cancelar</SecondaryButton>
                    </div>
                </div>
            </div>
            <div>
                <table class="w-full text-sm text-left rtl:text-right text-body">
                    <thead class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
                        <tr>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Nome</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">E-Mail</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">CPF/CNPJ</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Situação</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Atualizar</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Excluir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="cliente in clientes" :key="cliente.id" class="bg-neutral-primary border-b border-default">
                            <td class="px-6 py-4 text-center">{{ cliente.nome }}</td>
                            <td class="px-6 py-4 text-center">{{ cliente.email }}</td>
                            <td class="px-6 py-4 text-center">{{ cliente.cpf_cnpj }}</td>
                            <td class="px-6 py-4 text-center" v-if="cliente.situacao == 1">Ativo</td>
                            <td class="px-6 py-4 text-center" v-else>Inativo</td>
                            <td class="px-6 py-4 text-center"><SecondaryButton @click="alterarCliente(cliente)">Alterar</SecondaryButton></td>
                            <td class="px-6 py-4 text-center"><DangerButton @click="destroyCliente(cliente.id ?? '')">Excluir</DangerButton></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>