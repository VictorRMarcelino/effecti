<script setup lang="ts">
import AppLayout from '@/components/AppLayout.vue';
import DangerButton from '@/components/DangerButton.vue';
import Header from '@/components/Header.vue';
import PrimaryButton from '@/components/PrimaryButton.vue';
import SecondaryButton from '@/components/SecondaryButton.vue';
import type { Contrato } from '@/interfaces/Contrato';
import ContratoService from '@/services/ContratoService';
import { computed, onMounted, reactive, ref } from 'vue';
import { useRouter } from 'vue-router'

const inicializarContrato = (): Contrato => ({
  id: '',
  cliente_id: '',
  data_inicio: '',
  data_inicio_formatada: '',
  data_termino: '',
  data_termino_formatada: '',
  situacao: 0,
  itens: [],
  valor_total: '',
});

/** Limpa a variável do Contrato */
function limpaContrato() {
    contrato.id = '';
    contrato.cliente_id = '';
    contrato.data_inicio = '';
    contrato.data_inicio_formatada = '';
    contrato.data_termino = '';
    contrato.data_termino_formatada = '';
    contrato.situacao = 0;
    contrato.itens = [];
    contrato.valor_total = '';
}

/** Chama o processamento para carregamento dos dados em tela */
async function indexContrato() {
    contratos.value = await ContratoService.index();
}

/** Chama o processamento para inclusão de um novo contrato */
async function storeContrato() {
    let sucesso = await ContratoService.store(contrato);

    if (sucesso) {
        limpaContrato();
        indexContrato();
    }
}

function visualizarItensContrato(id: string) {
    router.push({ 
      name: 'contrato_itens', 
      params: { contrato_id: id } 
    })
}

/** Carrega os dados para alterar o contrato */
function alterarContrato(contratoAlteracao: Contrato) {
    contrato.id = contratoAlteracao.id;
    contrato.cliente_id = contratoAlteracao.cliente_id;
    contrato.data_inicio = contratoAlteracao.data_inicio;
    contrato.data_termino = contratoAlteracao.data_termino;
    contrato.situacao = contratoAlteracao.situacao;
}

/** Chama o processamento para alteração de um contrato */
async function updateContrato() {
    let sucesso = await ContratoService.update(contrato);

    if (sucesso) {
        limpaContrato();
        indexContrato();
    }
}

/** Chama o processamento para remoção de um contrato */
async function destroyContrato(id: string) {
    let sucesso = await ContratoService.destroy(id);

    if (sucesso) {
        indexContrato();
    }
}

onMounted(async () => {
    indexContrato();
})

const update = computed(() => contrato.id !== '');
const router = useRouter()
const contratos = ref<Contrato[]>([]);
const contrato = reactive<Contrato>(inicializarContrato());
</script>

<template>
    <AppLayout>
        <Header></Header>
        <div class="w-full h-full flex flex-row justify-center items-center gap-12">
            <div class="border rounded border-default flex flex-col gap-12 p-4">
                <div class="flex justify-center items-center">
                    <h2 v-if="!update">Incluir Contrato</h2>
                    <h2 v-else>Alterar Contrato</h2>
                </div>
                <div class="flex gap-4">
                    <label for="data_inicio">Data de Início</label>
                    <input type="datetime-local" name="data_inicio" id="data_inicio" v-model="contrato.data_inicio">
                </div>
                <div class="flex gap-4">
                    <label for="data_termino">Data de Término</label>
                    <input type="datetime-local" name="data_termino" id="data_termino" v-model="contrato.data_termino">
                </div>
                <div class="flex gap-4">
                    <label for="situacao">Situação</label>
                    <select v-model="contrato.situacao" name="situacao" id="situacao" class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
                        <option value="1">Ativo</option>
                        <option value="2">Cancelado</option>
                    </select>
                </div>
                <div class="flex justify-center items-center">
                    <div v-if="!update">
                        <PrimaryButton @click="storeContrato">Incluir</PrimaryButton>
                    </div>
                    <div v-else class="flex flex-row gap-4">
                        <PrimaryButton @click="updateContrato">Alterar</PrimaryButton>
                        <SecondaryButton @click="limpaContrato">Cancelar</SecondaryButton>
                    </div>
                </div>
            </div>
            <div>
                <table class="w-full text-sm text-left rtl:text-right text-body">
                    <thead class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
                        <tr>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Data de Início</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Data de Término</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Situação</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Valor Total</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Itens</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Atualizar</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Excluir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="contrato in contratos" :key="contrato.id" class="bg-neutral-primary border-b border-default">
                            <td class="px-6 py-4 text-center">{{ contrato.data_inicio_formatada }}</td>
                            <td class="px-6 py-4 text-center">{{ contrato.data_termino_formatada }}</td>
                            <td class="px-6 py-4 text-center" v-if="contrato.situacao == 1">Ativo</td>
                            <td class="px-6 py-4 text-center" v-else>Cancelado</td>
                            <td class="px-6 py-4 text-center">{{ contrato.valor_total }}</td>
                            <td class="px-6 py-4 text-center"><SecondaryButton @click="visualizarItensContrato(contrato.id!)">Itens</SecondaryButton></td>
                            <td class="px-6 py-4 text-center"><SecondaryButton @click="alterarContrato(contrato)">Alterar</SecondaryButton></td>
                            <td class="px-6 py-4 text-center"><DangerButton @click="destroyContrato(contrato.id!)">Excluir</DangerButton></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>