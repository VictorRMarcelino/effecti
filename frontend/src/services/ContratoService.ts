import type { Contrato } from "@/interfaces/Contrato";
import api from "./api";
import Message from "./Message";

const ContratoService = {

    /**
     * Realiza a requisição parabuscar todos os contratos
     * @returns Contrato[]
     */
    index: async function(): Promise<Contrato[]> {
        try {
            let response = await api.get('contrato/');
            let contratos: Contrato[] = response.data['retorno'];
            return contratos;
        } catch(err) {
            return [];
        }
    },

    /**
     * Realiza a requisição para adicionar um novo contrato
     * @param contrato
     * @return boolean 
     */
    store: async function(contrato: Contrato): Promise<boolean> {
        try {
            await api.post('contrato/store', contrato);
            Message.sucesso('Contrato incluído com sucesso!');
            return true;
        } catch(err) {
            return false;
        }
    },

    /**
     * Realiza a requisição para adicionar um novo contrato
     * @param contrato
     * @return boolean 
     */
    update: async function(contrato: Contrato): Promise<boolean> {
        try {
            await api.put('contrato/update', contrato);
            Message.sucesso('Contrato alterado com sucesso!');
            return true;
        } catch(err) {
            return false;
        }
    },

    /**
     * Realiza a requisição para remover um contrato
     * @param id
     * @returns boolean
     */
    destroy: async function(id: string): Promise<boolean> {
        try {
            await api.delete('contrato/destroy', {data: {id: id}});
            Message.sucesso('Contrato excluído com sucesso!');
            return true;
        } catch(err) {
            return false;
        }
    }
}

export default ContratoService;