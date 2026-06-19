# Effecti

[![PHP Version](https://img.shields.io/badge/PHP-8.4.12%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-17%2B-4169E1?logo=postgresql&logoColor=white)](https://www.postgresql.org/)
[![NodeJS](https://img.shields.io/badge/Node.js-v18%2B-339933?logo=nodedotjs&logoColor=white)](https://nodejs.org/)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

## Descrição do Projeto
> Desafio técnico com um cenário simplificado de ERP, com foco em contratos e serviços.

---

## Pré-Requisitos:
### Backend/API
* **PHP** 8.4.12 ou superior.
* **PostgreSQL** 17+
* **Composer** 2.8.6 ou superior

### Frontend
* **NodeJS** v24.12.0 ou superior

## Como rodar o projeto:

* git clone https://github.com/VictorRMarcelino/effecti.git

> Antes de rodar o projeto, siga os passos abaixo:

* Na raiz do projeto, crie um arquivo .env e copie os dados do arquivo .env.example
* No seu postgres, crie uma database nova e adicione as informações da mesma no arquivo .env
* Acesse a pasta ```/api/database/migrations/ ``` e abra cada um dos arquivos *.sql* que estão presentes ali. Copie os comandos e execute no seu postgres.

> Para rodar o projeto, será necessário ter dois terminais abertos, sendo um para a aplicação da API e outro para o frontend.

### API
```bash
cd api
composer install
php -S localhost:8000 -t public
```

### Frontend
```bash
cd frontend
npm install
npm run dev
```

---

## Features Realizadas
### Projeto
* Adicionado licença do MIT ao projeto, garantindo que demais pessoas tenham o direito de acesso ao mesmo.

### API
* Criação do CRUD da entidade de clientes.
* Criação do CRUD da entidade de serviços.
* Criação do CRUD da entidade de contratos.
* Criação do CRUD da entidade de itens dos contratos.
* Adicionado criação de LOG´s em caso de erros durante a execução da requisição para a API, ficando salvo na tabela "logs".
* Adicionado sistema de rotas através da bibilioteca Bramus/Router, permitindo adicionar novos endpoints para a API.
    * Não é necessário dar require caso um novo arquivo de rotas seja criado. O sistema já realiza isso automaticamente através do arquivo ``` /config/routes.php ```.
* Adicionado a biblioteca vlucas/phpdotenv para carregamento da variável global $_ENV com os dados fornecidos no arquivo .env.

### Frontend
* Desenvolvido a tela para exibição, inclusão, alteração e remoção dos clientes, serviços, contratos e itens dos contratos.
* Adicionado sistema para exibição de mensagens ao usuário.

---

## 🚀 Roadmap / Próximos Passos

Devido a rotina de trabalho e estudo, o objetivo deste projeto passou a ser a entrega de um MVP (Produto Mínimo Viável), focando na funcionalidade do core da aplicação. Para futuras iterações e evolução da aplicação, caso houvesse tempo e demanda para tal, foram mapeadas as seguintes melhorias técnicas e novas funcionalidades:

* Implementação de testes unitários e de integração adicionais, cobrindo cenários complexos, fluxos alternativos e tratamento de exceções.
* Criação de imagens e arquivos de configuração (`Dockerfile` e `docker-compose.yml`) para facilitar o deploy e padronizar o ambiente de desenvolvimento.
* Implementação de um sistema de segurança para as requisições, como o JWT, por exemplo, garantindo que apenas requisições válidas sejam realizadas.
* Implementar sistema de retry para o caso de as requisições falharem, mas terem outras tentativas de serem realizadas.
* Histórico das alterações realizadas nos registros da tabela de contratos.
* Adicionar sistema de paginação e filtros nas consultas.
* Implementar a consulta de Log´s gerados.

---

## Nova funcionalidade para o sistema de valor do contrato

Conforme solicitado no teste técnico, foi adicionado uma nova funcionalidade para os itens do contrato, que passaram a ter duas novas propriedades, sendo elas:

* Quantidade de Itens para Obtenção de Desconto.
* Percentual de Desconto.

Caso a coluna *Quantidade* seja maior ou igual a coluna *Quantidade de Itens para Obtenção de Desconto*, ao calcular o valor final do item, será aplicado o percentual de desconto no valor final.

### Exemplo
Caso adicione o seguinte item

* *Valor Unitário*: R$100.00
* *Quantidade*: 2
* *Quantidade de Itens para Obtenção de Desconto*: 1.
* *Percentual de Desconto*: 10

O valor final do item será:

* *Subtotal*: 100 * 2 = R$200.00
* *Desconto*: 200 * 0.10 = R$20.00
* *Valor Final:* 200 - 20 = R$180.00

Se a coluna *Quantidade de Itens para Obtenção de Desconto* estivesse com o valor 3, por exemplo, o desconto não seria aplicado. 

---

## 📬 Testando com o Postman

Para facilitar a validação e o teste das rotas da API, foi disponibilizada uma **Collection do Postman** diretamente na raiz deste repositório.

### Como utilizar:
1. Faça o download do arquivo da collection (`.json`) presente no repositório.
2. Abra o Postman e clique em **Import**.
3. Selecione o arquivo baixado.
4. Certifique-se de que a aplicação está rodando localmente e sinta-se à vontade para executar as requisições prontas!

---

## 🚀 Rotas da API

### 👥 Clientes
| Método | Rota | Descrição |
| :--- | :--- | :--- |
| **GET** | `/cliente/` | Retorna a lista de todos os clientes cadastrados no sistema. |
| **POST** | `/cliente/store` | Realiza a criação de um novo cliente utilizando as informações enviadas no corpo da requisição. |
| **GET** | `/cliente/show?id={id}` | Retorna as informações de um cliente específico baseado no ID enviado por parâmetro. |
| **PUT/PATCH** | `/cliente/update` | Atualiza as informações de um cliente. Requer o envio do ID e dos campos a serem alterados. |
| **DELETE** | `/cliente/destroy` | Deleta um cliente do sistema. |

<details>
<summary>📂 Detalhes da Rota: <code>POST /cliente/store</code></summary>

**Payload esperado (JSON):**
```json
{
  "nome": "Victor",
  "email": "victorramosmarcelino@gmail.com",
  "cpf_cnpj": "00000000000"
}
```
</details>

<details>
<summary>📂 Detalhes da Rota: <code>PUT /cliente/update</code></summary>

**Payload esperado (JSON):**
```json
{
  "id": "01H72XED74T6J8W4K5J2M6H8P0",
  "nome": "Victor 2"
}
```
</details>

<details>
<summary>📂 Detalhes da Rota: <code>DELETE /cliente/destroy</code></summary>

**Payload esperado (JSON):**
```json
{
  "id": "01H72XED74T6J8W4K5J2M6H8P0"
}
```
</details>

---

### 🛠️ Serviços
| Método | Rota | Descrição |
| :--- | :--- | :--- |
| **GET** | `/servico/` | Retorna a lista de todos os serviços cadastrados no sistema. |
| **POST** | `/servico/store` | Realiza a criação de um novo serviço utilizando as informações enviadas no corpo da requisição. |
| **GET** | `/servico/show?id={id}` | Retorna as informações de um serviço específico baseado no ID enviado por parâmetro. |
| **PUT/PATCH** | `/servico/update` | Atualiza as informações de um serviço. Requer o envio do ID e dos campos a serem alterados. |
| **DELETE** | `/servico/destroy` | Deleta um serviço do sistema. |

<details>
<summary>📂 Detalhes da Rota: <code>POST /servico/store</code></summary>

**Payload esperado (JSON):**
```json
{
  "nome": "Serviço A",
  "valor_base_mensal": 100
}
```
</details>

<details>
<summary>📂 Detalhes da Rota: <code>PUT /servico/update</code></summary>

**Payload esperado (JSON):**
```json
{
  "id": 1,
  "nome": "Serviço B"
}
```
</details>

<details>
<summary>📂 Detalhes da Rota: <code>DELETE /servico/destroy</code></summary>

**Payload esperado (JSON):**
```json
{
  "id": 1
}
```
</details>

---

### 📜 Contratos
| Método | Rota | Descrição |
| :--- | :--- | :--- |
| **GET** | `/contrato/` | Retorna a lista de todos os contratos cadastrados no sistema. |
| **POST** | `/contrato/store` | Realiza a criação de um novo contrato utilizando as informações enviadas no corpo da requisição. |
| **GET** | `/contrato/show?id={id}` | Retorna as informações de um contrato específico baseado no ID enviado por parâmetro. |
| **PUT/PATCH** | `/contrato/update` | Atualiza as informações de um contrato. Requer o envio do ID e dos campos a serem alterados. |
| **DELETE** | `/contrato/destroy` | Deleta um contrato do sistema. |

<details>
<summary>📂 Detalhes da Rota: <code>POST /contrato/store</code></summary>

**Payload esperado (JSON):**
```json
{
  "cliente_id": "01H72XED74T6J8W4K5J2M6H8P0",
  "data_inicio": "18/06/2026"
}
```
</details>

<details>
<summary>📂 Detalhes da Rota: <code>PUT /contrato/update</code></summary>

**Payload esperado (JSON):**
```json
{
  "id": "01H72XED74T6J8W4K5J2M6H8P0",
  "data_termino": "19/06/2026"
}
```
</details>

<details>
<summary>📂 Detalhes da Rota: <code>DELETE /contrato/destroy</code></summary>

**Payload esperado (JSON):**
```json
{
  "id": "01H72XED74T6J8W4K5J2M6H8P0"
}
```
</details>

---

### 📦 Itens dos Contratos
| Método | Rota | Descrição |
| :--- | :--- | :--- |
| **GET** | `/contrato_item/` | Retorna a lista de todos os itens de contrato cadastrados no sistema. |
| **POST** | `/contrato_item/store` | Realiza a criação de um novo item de contrato utilizando as informações enviadas no corpo da requisição. |
| **GET** | `/contrato_item/show?id={id}` | Retorna as informações de um item de contrato específico baseado no ID enviado por parâmetro. |
| **PUT/PATCH** | `/contrato_item/update` | Atualiza as informações de um item de contrato. Requer o envio do ID e dos campos a serem alterados. |
| **DELETE** | `/contrato_item/destroy` | Deleta um item de contrato do sistema. |

<details>
<summary>📂 Detalhes da Rota: <code>POST /contrato_item/store</code></summary>

**Payload esperado (JSON):**
```json
{
  "contrato_id": "01H72XED74T6J8W4K5J2M6H8P0",
  "servico_id": 1,
  "quantidade": 2,
  "valor_unitario": 100,
  "percentual_desconto": 10
}
```
</details>

<details>
<summary>📂 Detalhes da Rota: <code>PUT /contrato_item/update</code></summary>

**Payload esperado (JSON):**
```json
{
  "id": 1,
  "percentual_desconto": 20
}
```
</details>

<details>
<summary>📂 Detalhes da Rota: <code>DELETE /contrato_item/destroy</code></summary>

**Payload esperado (JSON):**
```json
{
  "id": 1
}
```
</details>

---

## 💻 Rotas do Frontend

### 📜 Home
* **URL:** `/`
* **Descrição:** Carrega a tela de consulta de contratos.

### 👥 Clientes
* **URL:** `/clientes`
* **Descrição:** Carrega a tela de consulta de clientes. Nesta interface, é possível visualizar todos os clientes cadastrados, além de acessar as ações de criação, exclusão e edição.

### 🛠️ Serviços
* **URL:** `/servicos`
* **Descrição:** Carrega a tela de consulta de serviços. Nesta interface, é possível visualizar todos os serviços cadastrados, além de acessar as ações de criação, exclusão e edição.

### 📜 Contratos
* **URL:** `/contratos`
* **Descrição:** Carrega a tela de consulta de contratos. Nesta interface, é possível visualizar todos os clientes contratos, além de acessar as ações de criação, exclusão e edição.