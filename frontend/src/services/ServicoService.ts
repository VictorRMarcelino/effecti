import type { Servico } from "@/interfaces/Servico";
import api from "./api";
import Message from "./Message";

const ServicoService = {

    /**
     * Realiza a requisição parabuscar todos os servicos
     * @returns Servico[]
     */
    index: async function(): Promise<Servico[]> {
        try {
            let response = await api.get('servico/');
            let watchList: Servico[] = response.data['retorno'];
            return watchList;
        } catch(err) {
            return [];
        }
    },

    /**
     * Realiza a requisição para adicionar um novo servico
     * @param servico
     * @return boolean 
     */
    store: async function(servico: Servico): Promise<boolean> {
        try {
            await api.post('servico/store', servico);
            Message.sucesso('Serviço incluído com sucesso!');
            return true;
        } catch(err) {
            return false;
        }
    },

    /**
     * Realiza a requisição para adicionar um novo servico
     * @param servico
     * @return boolean 
     */
    update: async function(servico: Servico): Promise<boolean> {
        try {
            await api.put('servico/update', servico);
            Message.sucesso('Serviço alterado com sucesso!');
            return true;
        } catch(err) {
            return false;
        }
    },

    /**
     * Realiza a requisição para remover um servico
     * @param id
     * @returns boolean
     */
    destroy: async function(id: number): Promise<boolean> {
        try {
            await api.delete('servico/destroy', {data: {id: id}});
            Message.sucesso('Serviço excluído com sucesso!');
            return true;
        } catch(err) {
            return false;
        }
    }
}

export default ServicoService;