# Pedidu - Teste Técnico Laravel

## Descrição do Projeto

Este projeto consiste em um CRUD de usuários desenvolvido em Laravel como parte do teste técnico da Pedidu.

A aplicação permite:

Cadastro de usuários

Edição de usuários

Listagem de usuários ativos

Desativação lógica (soft delete utilizando o campo active)

Consulta automática de endereço a partir do CEP

Integração com APIs externas (ViaCEP e BrasilAPI) com fallback automático

Validação de dados no backend utilizando FormRequest

## Arquitetura Utilizada

O projeto foi estruturado seguindo boas práticas do Laravel:

Controllers responsáveis pelo fluxo HTTP

Models responsáveis pela camada de dados

Form Requests para validação backend

Service Layer (CepService) para integração com API externa

Separação clara de responsabilidades

## Requisitos para Rodar o Projeto

PHP 8.1 ou superior

Composer

MySQL ou MariaDB

Extensão cURL habilitada

Laravel 10+

##  Passo a Passo para Rodar Localmente
## Clonar o repositório

git clone URL_DO_REPOSITORIO
cd pedidu-teste

## Instalar dependências

composer install

## Criar arquivo de ambiente

Copiar o arquivo .env.example:

cp .env.example .env

## Gerar chave da aplicação

php artisan key:generate

## Configurar banco de dados

No arquivo .env, configure:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nome_do_banco
DB_USERNAME=usuario
DB_PASSWORD=senha

## Rodar as migrations

php artisan migrate

## Iniciar servidor local

php artisan serve

## URL de Acesso Local

Após iniciar o servidor, acesse:

http://127.0.0.1:8000/customers

## Observações Técnicas

A consulta de CEP utiliza inicialmente a API ViaCEP.

Em caso de falha ou timeout, o sistema utiliza BrasilAPI como fallback.

Timeout e retry foram configurados para maior resiliência.

A exclusão de usuários é feita de forma lógica utilizando o campo active.

# Projeto desenvolvido para fins de avaliação técnica.