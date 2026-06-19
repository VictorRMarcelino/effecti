<script setup lang="ts">
import AppLayout from '@/components/AppLayout.vue';
import DangerButton from '@/components/DangerButton.vue';
import Header from '@/components/Header.vue';
import PrimaryButton from '@/components/PrimaryButton.vue';
import SecondaryButton from '@/components/SecondaryButton.vue';
import type { ContratoItem } from '@/interfaces/ContratoItem';
import type { Servico } from '@/interfaces/Servico';
import ContratoItemService from '@/services/ContratoItem';
import ServicoService from '@/services/ServicoService';
import { computed, onMounted, reactive, ref, watch } from 'vue';

const inicializarcontratoItemItem = (): ContratoItem => ({
  id: undefined,
  contrato_id: '',
  servico_id: 0,
  quantidade: 0,
  valor_unitario: '0.00',
  qtd_itens_desconto: 0,
  percentual_desconto: 0
});

/** Limpa a variável do contratoItem */
function limpacontratoItem() {
    contratoItem.id = undefined;
    contratoItem.contrato_id = '';
    contratoItem.servico_id = 0;
    contratoItem.quantidade = 0;
    contratoItem.valor_unitario = '0.00';
    contratoItem.qtd_itens_desconto = 0;
    contratoItem.percentual_desconto = 0;
}

/** Chama o processamento para carregamento dos dados em tela */
async function indexcontratoItem() {
    contratoItems.value = await ContratoItemService.index(props.contrato_id);
}

async function indexServico() {
    servicos.value = await ServicoService.index();
}

/** Chama o processamento para inclusão de um novo contratoItem */
async function storecontratoItem() {
    let sucesso = await ContratoItemService.store(contratoItem);

    if (sucesso) {
        limpacontratoItem();
        indexcontratoItem();
    }
}

/** Carrega os dados para alterar o contratoItem */
function alterarcontratoItem(contratoItemAlteracao: ContratoItem) {
    contratoItem.id = contratoItemAlteracao.id;
    contratoItem.contrato_id = contratoItemAlteracao.contrato_id;
    contratoItem.servico_id = contratoItemAlteracao.servico_id;
    contratoItem.quantidade = contratoItemAlteracao.quantidade;
    contratoItem.valor_unitario = contratoItemAlteracao.valor_unitario.replace('.', '').replace(',', '.');
    contratoItem.qtd_itens_desconto = contratoItemAlteracao.qtd_itens_desconto;
    contratoItem.percentual_desconto = contratoItemAlteracao.percentual_desconto;
}

/** Chama o processamento para alteração de um contratoItem */
async function updatecontratoItemItem() {
    let sucesso = await ContratoItemService.update(contratoItem);

    if (sucesso) {
        indexcontratoItem();
        indexcontratoItem();
    }
}

/** Chama o processamento para remoção de um contratoItem */
async function destroycontratoItem(id: number) {
    let sucesso = await ContratoItemService.destroy(id);

    if (sucesso) {
        indexcontratoItem();
    }
}

const props = defineProps<{
    contrato_id: string;
}>()

onMounted(async () => {
    contratoItem.contrato_id = props.contrato_id;
    indexcontratoItem();
    indexServico();
})

const update = computed(() => contratoItem.id !== undefined);
const contratoItems = ref<ContratoItem[]>([]);
const contratoItem = reactive<ContratoItem>(inicializarcontratoItemItem());
const servicos = ref<Servico[]>([]);

watch(() => contratoItem.servico_id, (novoServicoId) => {
    const servicoSelecionado = servicos.value.find(s => s.id === novoServicoId);
    
    if (servicoSelecionado) {
        contratoItem.valor_unitario = Number(servicoSelecionado.valor_base_mensal.replace('.', '').replace(',', '.')).toFixed(2);
    }
});

</script>

<template>
    <AppLayout>
        <Header></Header>
        <div class="w-full h-full flex flex-row justify-center items-center gap-12">
            <div class="border rounded border-default flex flex-col gap-12 p-4">
                <div class="flex justify-center items-center">
                    <h2 v-if="!update">Incluir Item de Contrato</h2>
                    <h2 v-else>Alterar Item de Contrato</h2>
                </div>
                <div class="flex gap-4">
                    <label for="servico_id">Serviço</label>
                    <select v-model="contratoItem.servico_id" name="servico_id" id="servico_id" class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
                        <option v-for="servico in servicos" :key="servico.id" :value="servico.id">{{ servico.nome }}</option>
                    </select>
                </div>
                <div class="flex gap-4">
                    <label for="quantidade">Quantidade</label>
                    <input type="numeric" name="quantidade" id="quantidade" v-model="contratoItem.quantidade">
                </div>
                <div class="flex gap-4">
                    <label for="valor_unitario">Valor Base Mensal</label>
                    <input type="number" name="valor_unitario" id="valor_unitario" v-model="contratoItem.valor_unitario" step="0.01">
                </div>
                <div class="flex gap-4">
                    <label for="qtd_itens_desconto">Quantidade de Itens Para Desconto</label>
                    <input type="numeric" name="qtd_itens_desconto" id="qtd_itens_desconto" v-model="contratoItem.qtd_itens_desconto">
                </div>
                <div class="flex gap-4">
                    <label for="percentual_desconto">Percentual de Desconto</label>
                    <input type="numeric" name="percentual_desconto" id="percentual_desconto" v-model="contratoItem.percentual_desconto">
                </div>
                <div class="flex justify-center items-center">
                    <div v-if="!update">
                        <PrimaryButton @click="storecontratoItem">Incluir</PrimaryButton>
                    </div>
                    <div v-else class="flex flex-row gap-4">
                        <PrimaryButton @click="updatecontratoItemItem">Alterar</PrimaryButton>
                        <SecondaryButton @click="limpacontratoItem">Cancelar</SecondaryButton>
                    </div>
                </div>
            </div>
            <div>
                <table class="w-full text-sm text-left rtl:text-right text-body">
                    <thead class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
                        <tr>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Quantidade</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Valor Unitário</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Quantidade de Itens Para Desconto</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Percentual de Desconto</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Atualizar</th>
                            <th scope="col" class="px-6 py-3 font-medium text-center">Excluir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="contratoItem in contratoItems" :key="contratoItem.id" class="bg-neutral-primary border-b border-default">
                            <td class="px-6 py-4 text-center">{{ contratoItem.quantidade }}</td>
                            <td class="px-6 py-4 text-center">{{ contratoItem.valor_unitario }}</td>
                            <td class="px-6 py-4 text-center">{{ contratoItem.qtd_itens_desconto }}</td>
                            <td class="px-6 py-4 text-center">{{ contratoItem.percentual_desconto }}</td>
                            <td class="px-6 py-4 text-center"><SecondaryButton @click="alterarcontratoItem(contratoItem)">Alterar</SecondaryButton></td>
                            <td class="px-6 py-4 text-center"><DangerButton @click="destroycontratoItem(contratoItem.id ?? 0)">Excluir</DangerButton></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>