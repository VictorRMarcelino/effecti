import type { ContratoItem } from "@/interfaces/ContratoItem";
import api from "./api";
import Message from "./Message";

const ContratoItemService = {

    /**
     * Realiza a requisição parabuscar todos os itens de contrato
     * @returns ContratoItemItem[]
     */
    index: async function(contrato_id: string): Promise<ContratoItem[]> {
        try {
            let response = await api.get('contrato_item/?contrato_id=' + contrato_id);
            let itensContrato: ContratoItem[] = response.data['retorno'];
            return itensContrato;
        } catch(err) {
            return [];
        }
    },

    /**
     * Realiza a requisição para adicionar um novo ContratoItemItem
     * @param ContratoItemItem
     * @return boolean 
     */
    store: async function(ContratoItemItem: ContratoItem): Promise<boolean> {
        try {
            await api.post('contrato_item/store', ContratoItemItem);
            Message.sucesso('Item do Contrato incluído com sucesso!');
            return true;
        } catch(err) {
            return false;
        }
    },

    /**
     * Realiza a requisição para adicionar um novo ContratoItemItem
     * @param ContratoItemItem
     * @return boolean 
     */
    update: async function(ContratoItem: ContratoItem): Promise<boolean> {
        try {
            await api.put('contrato_item/update', ContratoItem);
            Message.sucesso('Item do Contrato alterado com sucesso!');
            return true;
        } catch(err) {
            return false;
        }
    },

    /**
     * Realiza a requisição para remover um ContratoItemItem
     * @param id
     * @returns boolean
     */
    destroy: async function(id: number): Promise<boolean> {
        try {
            await api.delete('contrato_item/destroy', {data: {id: id}});
            Message.sucesso('Item do Contrato excluído com sucesso!');
            return true;
        } catch(err) {
            return false;
        }
    }
}

export default ContratoItemService;