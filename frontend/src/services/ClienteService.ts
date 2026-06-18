import type { Cliente } from "@/interfaces/Cliente";
import api from "./api";
import Message from "./Message";

const ClienteService = {

    /**
     * Realiza a requisição parabuscar todos os clientes
     * @returns Cliente[]
     */
    index: async function(): Promise<Cliente[]> {
        try {
            let response = await api.get('cliente/');
            let watchList: Cliente[] = response.data['retorno'];
            return watchList;
        } catch(err) {
            return [];
        }
    },

    /**
     * Realiza a requisição para adicionar um novo cliente
     * @param cliente
     * @return boolean 
     */
    store: async function(cliente: Cliente): Promise<boolean> {
        try {
            await api.post('cliente/store', cliente);
            Message.sucesso('Cliente incluído com sucesso!');
            return true;
        } catch(err) {
            return false;
        }
    },

    /**
     * Realiza a requisição para adicionar um novo cliente
     * @param cliente
     * @return boolean 
     */
    update: async function(cliente: Cliente): Promise<boolean> {
        try {
            await api.put('cliente/update', cliente);
            Message.sucesso('Cliente alterado com sucesso!');
            return true;
        } catch(err) {
            return false;
        }
    },

    /**
     * Realiza a requisição para remover um cliente
     * @param id
     * @returns boolean
     */
    destroy: async function(id: string): Promise<boolean> {
        try {
            await api.delete('cliente/destroy', {data: {id: id}});
            Message.sucesso('Cliente excluído com sucesso!');
            return true;
        } catch(err) {
            return false;
        }
    }
}

export default ClienteService;