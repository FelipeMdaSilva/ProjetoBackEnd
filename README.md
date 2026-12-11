# Patinhas Felizes Pet Care

Sistema web e API do projeto integrador do SENAI. O pet shop cadastra tutores, pets, produtos e serviços e organiza os atendimentos de banho e tosa.

## O que o sistema faz

- Cadastra, lista, busca, edita e exclui tutores e pets. Cada pet pertence a um tutor.
- Mantém um catálogo de produtos e serviços, com estoque ou duração em minutos, conforme o tipo. A lista tem filtros por tipo e categoria e pode ser ordenada por preço.
- Agenda um pet em uma bancada com pelo menos um serviço e produtos opcionais. A duração é a soma dos serviços e o preço é a soma dos itens. O agendamento guarda os preços praticados na reserva.
- Impede horários passados e sobreposições para a mesma bancada ou o mesmo pet. A agenda usa o horário de São Paulo.
- Acompanha o atendimento com os status pendente, confirmado, concluído e cancelado. O cancelamento libera o horário e mantém o histórico.
- Protege o painel com login por sessão e a API com token Bearer do Laravel Sanctum.

## Instalação

Use PHP 8.3 ou superior com `pdo_pgsql`, Composer e PostgreSQL 16 ou superior. No Windows, `php --ini` mostra o arquivo `php.ini` ativo e `php -m` lista as extensões carregadas.

Crie um banco PostgreSQL vazio chamado `patinhas_felizes` e, na raiz do projeto, execute:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

No `.env`, ajuste `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD` para sua instalação. Mantenha a senha no seu `.env`.

Em um **banco vazio de demonstração**, execute:

```powershell
php artisan migrate:fresh --seed
php artisan app:criar-usuario
php artisan serve
```

O comando `migrate:fresh --seed` apaga as tabelas antes de recriá-las. Para atualizar um banco com dados existentes, use `php artisan migrate`. Para adicionar apenas os exemplos, execute `php artisan db:seed`.

O comando `app:criar-usuario` pede nome, e-mail e uma senha que você escolhe. Use essa conta no [painel](http://127.0.0.1:8000/login) e na API. Para o HTML básico em Blade, basta o servidor do Artisan.

## API REST

Use `Accept: application/json`. Envie `Content-Type: application/json` nas requisições com corpo. O login devolve um campo `token`, que deve ir no cabeçalho `Authorization: Bearer <token>` das demais chamadas. O token expira em oito horas e pode ser revogado em `POST /api/logout`.

| Método | Rota | Resultado |
| --- | --- | --- |
| POST | `/api/login` | Valida `email` e `password` e emite um token |
| POST | `/api/logout` | Revoga o token em uso |
| GET | `/api/pets` | Lista pets paginados |
| GET | `/api/pets/{id}` | Mostra os dados de um pet |
| GET | `/api/catalogo` | Lista itens ativos paginados |
| GET | `/api/catalogo/{id}` | Mostra um item ativo |
| GET | `/api/bancadas` | Lista as bancadas |
| GET | `/api/agendamentos` | Lista agendamentos paginados |
| GET | `/api/agendamentos/{id}` | Mostra um agendamento e seus itens |
| POST | `/api/agendamentos` | Cria um agendamento e devolve o registro em `data` |

Exemplo de corpo para criar um agendamento. Troque a data por um horário futuro e confirme os IDs nas consultas da API.

```json
{
  "pet_id": 1,
  "bancada_id": 1,
  "inicio": "2030-05-20T14:00",
  "itens": [2, 1]
}
```

O campo `inicio` usa `AAAA-MM-DDTHH:mm` no horário de São Paulo. A lista `itens` deve conter IDs distintos e pelo menos um serviço ativo. O servidor calcula o preço e o término. As respostas usam 200 para consultas e login, 201 para criação, 400 para JSON inválido, 401 para autenticação inválida ou ausente, 404 para registro inexistente e 422 para falhas de validação, incluindo conflito de horário.

## Teste com Postman

1. Importe [a coleção](postman/Patinhas-Felizes.postman_collection.json).
2. Preencha as variáveis `email` e `senha` localmente com a conta criada no Artisan. A coleção tem `base_url` igual a `http://127.0.0.1:8000`.
3. Execute na ordem da coleção. O login guarda o token. As listagens preenchem os IDs, e a criação escolhe um horário futuro de São Paulo e guarda o ID retornado. Use o banco com os exemplos do seeder para que haja pet, produto, serviço e bancada.
4. As requisições também verificam acesso sem token, consulta de registro inexistente, JSON inválido e tentativa de duplicar um horário. Use o banco de demonstração porque o teste cria um agendamento.

Para a suíte automatizada, execute `php artisan test` com `pdo_sqlite` habilitado. Para testar com PostgreSQL, configure as variáveis `DB_CONNECTION=pgsql` e `DB_DATABASE` com um **banco exclusivo de testes cujo nome termina em `_test`**. A suíte recria as tabelas desse banco.

## Roteiro de demonstração

1. Entre no painel e cadastre um tutor e um pet.
2. Mostre os filtros do catálogo e cadastre um serviço e um produto.
3. Agende o pet com os dois itens. Confira preço e duração e tente reservar a mesma bancada no mesmo intervalo.
4. Confirme ou cancele o atendimento e consulte o histórico.
5. Gere o token no Postman e mostre uma consulta autenticada e a criação pela API.
