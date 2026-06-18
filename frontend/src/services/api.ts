import axios from "axios";
import Message from "./Message";

const api = axios.create({
    'baseURL': 'http://localhost:8000/',
    'timeout': 5000,
    'headers': {
        "Content-Type": 'application/json',
        'Accept': 'application/json'
    }
});


api.interceptors.response.use(
  (response) => {
    return response;
  },
  (error) => {
    if (error.response) {
      let erro = error.response.data['retorno']['message'];
      Message.erro(erro);
    } else if (error.request) {
      Message.erro('Nenhuma resposta recebida do servidor');
    } else {
      Message.erro(error.message);
    }

    return Promise.reject(error);
  }
);

export default api;