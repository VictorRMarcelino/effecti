import Swal from "sweetalert2"

const Message = {

    /**
     * Exibe uma mensagem de erro no sistema
     * @param texto 
     */
    erro: function(texto: string) {
        Swal.fire({
            title: 'Erro',
            text: texto,
            'icon': 'error'
        });
    },

    /**
     * Exibe uma mensagem de sucesso no sistema
     * @param texto 
     */
    sucesso: function(texto: string) {
        Swal.fire({
            title: 'Sucesso',
            text: texto,
            'icon': 'success'
        });
    }
}

export default Message;