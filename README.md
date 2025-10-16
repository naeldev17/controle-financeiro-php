# API REST em PHP Puro - Um Estudo de Arquitetura de Software

## 🎯 Objetivo do Projeto

Este projeto é um exercício prático de arquitetura de software, desenvolvido para entender e implementar do zero os padrões de design e os componentes fundamentais que formam a base de frameworks PHP modernos como o Laravel.

O objetivo não era criar uma aplicação completa em PHP puro, mas sim construir um "esqueleto" funcional para solidificar o conhecimento sobre como as diferentes camadas de uma aplicação web se comunicam, desde a requisição HTTP inicial até a interação com o banco de dados.

---

## 🛠️ Conceitos e Padrões Implementados

A arquitetura desta API foi construída seguindo princípios de código limpo e separação de responsabilidades. Os principais conceitos aplicados foram:

* **Front Controller Pattern:** Todas as requisições são direcionadas para um único ponto de entrada (`public/index.php`), centralizando o fluxo da aplicação.

* **Roteamento (Routing & Dispatching):** Foi criado um sistema de roteamento simples, mas eficaz, com:
    * Um arquivo de mapa de rotas (`routes/api.php`) para definir os endpoints.
    * Uma classe `Router` (`src/Http/Router.php`) responsável por "despachar" a requisição para o Controller e método corretos.

* **Autoloading PSR-4:** Utilização do Composer para gerenciar dependências e configurar o autoloading de classes, eliminando a necessidade de `require_once` manuais.

* **Repository Pattern:** A lógica de acesso ao banco de dados foi abstraída em `Repositories` (ex: `TransacaoRepository`), que se tornam a única fonte de verdade para a busca e persistência de dados, desacoplando a lógica de negócio do ORM.

* **Model (com Active Record via Eloquent):** Uso do Eloquent ORM em modo standalone para mapear as tabelas do banco de dados para objetos PHP (`Transacao.php`), simplificando a interação com os dados.

* **Gerenciamento de Configuração:** As credenciais do banco de dados foram isoladas em um arquivo de configuração dedicado, separando a configuração do código da aplicação.

---

## 🚀 Tecnologias Utilizadas

* **PHP 8.x**
* **PostgreSQL**
* **Composer** para gerenciamento de dependências.
* **Eloquent ORM (Standalone)** para a camada de acesso a dados.
* **Postman** para testes dos endpoints.

---

## ✅ Funcionalidades Atuais

Atualmente, a API suporta as seguintes operações para o recurso de transações (`/transacoes`):

* **`GET /transacoes`**: Lista todas as transações cadastradas.
* **`POST /transacoes`**: Cria uma nova transação.

---

## ⚙️ Como Executar o Projeto Localmente

1.  **Clone o repositório:**
    ```bash
    git clone [https://github.com/naeldev17/naeldev17.git]
    cd controle-financeiro-php
    ```

2.  **Instale as dependências:**
    ```bash
    composer install
    ```

3.  **Configure o Banco de Dados:**
    * Crie um banco de dados no PostgreSQL chamado `financeiro_api`.
    * Execute o script SQL abaixo para criar a tabela `transacoes`:
        ```sql
        CREATE TABLE transacoes (
            id SERIAL PRIMARY KEY,
            tipo VARCHAR(50) NOT NULL,
            valor NUMERIC(10, 2) NOT NULL,
            descricao VARCHAR(255) NOT NULL,
            data DATE NOT NULL,
            usuario_id INTEGER,
            categoria_id INTEGER
        );
        ```
    * Renomeie o arquivo `src/Config/Database.example.php` para `src/Config/Database.php` (se você criar um exemplo) ou edite-o diretamente, inserindo suas credenciais do PostgreSQL.

4.  **Inicie o servidor local:**
    ```bash
    php -S localhost:8000 server.php
    ```

5.  **Teste os endpoints** utilizando o Postman nos endereços `http://localhost:8000/transacoes`.

---

## 🏁 Próximos Passos

Este projeto serviu como um alicerce de conhecimento. O próximo passo é aplicar e expandir esses conceitos em um projeto de portfólio completo utilizando o **framework Laravel**, focando em produtividade, segurança e nas melhores práticas do mercado.