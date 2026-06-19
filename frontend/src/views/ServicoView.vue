<script setup lang="ts">
import AppLayout from '@/components/AppLayout.vue';
import DangerButton from '@/components/DangerButton.vue';
import Header from '@/components/Header.vue';
import PrimaryButton from '@/components/PrimaryButton.vue';
import SecondaryButton from '@/components/SecondaryButton.vue';
import type { Servico } from '@/interfaces/Servico';
import ServicoService from '@/services/ServicoService';
import { computed, onMounted, reactive, ref } from 'vue';

const inicializarServico = (): Servico => ({
  id: undefined,
  nome: '',
  valor_base_mensal: '0.00'
});

/** Limpa a variável do Servico */
function limpaServico() {
    servico.id = undefined;
    servico.nome = '';
    servico.valor_base_mensal = '0.00';
}

/** Chama o processamento para carregamento dos dados em tela */
async function indexServico() {
    servicos.value = await ServicoService.index();
}

/** Chama o processamento para inclusão de um novo servico */
async function storeServico() {
    let sucesso = await ServicoService.store(servico);

    if (sucesso) {
        limpaServico();
        indexServico();
    }
}

/** Carrega os dados para alterar o servico */
function alterarServico(servicoAlteracao: Servico) {
    servico.id = servicoAlteracao.id;
    servico.nome = servicoAlteracao.nome;
    servico.valor_base_mensal = servicoAlteracao.valor_base_mensal.replace('.', '').replace(',', '.');
}

/** Chama o processamento para alteração de um servico */
async function updateServico() {
    let sucesso = await ServicoService.update(servico);

    if (sucesso) {
        limpaServico();
        indexServico();
    }
}

/** Chama o processamento para remoção de um servico */
async function destroyServico(id: number) {
    let sucesso = await ServicoService.destroy(id);

    if (sucesso) {
        indexServico();
    }
}

onMounted(async () => {
    indexServico();
})

const update = computed(() => servico.id !== undefined);
const servicos = ref<Servico[]>([]);
const servico = reactive<Servico>(inicializarServico());
</script>

<template>
    <AppLayout>
        <Header></Header>
        <div class="w-full h-full flex flex-row justify-center items-center gap-12">
            <div class="border rounded border-default flex flex-col gap-12 p-4">
                <div class="flex justify-center items-center">
                    <h2 v-if="!update">Incluir Serviço</h2>
                    <h2 v-else>Alterar Serviço</h2>
                </div>
                <div class="flex gap-4">
                    <label for="nome">Nome</label>
                    <input type="text" name="nome" id="nome" v-model="servico.nome">
                </div>
                <div class="flex gap-4">
                    <label for="valor_base_mensal">Valor Base Mensal</label>
                    <input type="number" name="valor_base_mensal" id="valor_base_mensal" v-model="servico.valor_base_mensal" step="0.01">
                </div>
                <div class="flex justify-center items-center">
                    <div v-if="!update">
                        <PrimaryButton @click="storeServico">Incluir</PrimaryButton>
                    </div>
                    <div v-else class="flex flex-row gap-4">
                        <PrimaryButton @click="updateServico">Alterar</PrimaryButton>
                        <SecondaryButton @click="limpaServico">Cancelar</SecondaryButton>
                    </div>
                </div>
            </div>
            <div>
                <table class="w-full text-sm text-left rtl:text-right text-body">
                    <thead class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
                        <tr>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Nome</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Valor Base Mensal</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Atualizar</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Excluir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="servico in servicos" :key="servico.id" class="bg-neutral-primary border-b border-default">
                            <td class="px-6 py-4 text-center">{{ servico.nome }}</td>
                            <td class="px-6 py-4 text-center">{{ servico.valor_base_mensal }}</td>
                            <td class="px-6 py-4 text-center"><SecondaryButton @click="alterarServico(servico)">Alterar</SecondaryButton></td>
                            <td class="px-6 py-4 text-center"><DangerButton @click="destroyServico(servico.id ?? 0)">Excluir</DangerButton></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>