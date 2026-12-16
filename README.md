# Patinhas Felizes Pet Care

[![Acessar o site](https://img.shields.io/badge/Acessar%20o%20site-81502E?style=for-the-badge&logo=render&logoColor=white)](https://patinhas-felizes.onrender.com/login)

O Patinhas Felizes é um sistema de agendamento de banho e tosa desenvolvido como projeto integrador de Back-End do SENAI. A equipe do pet shop usa o painel para cadastrar animais e seus responsáveis, consultar a disponibilidade das bancadas e registrar os produtos e serviços de cada atendimento.

[Como funciona](#como-funciona) · [Instalação](#instalação) · [Primeira reserva](#primeira-reserva) · [Postman](#postman) · [API](#api) · [Código](#código) · [Testes](#testes) · [Dúvidas frequentes](#dúvidas-frequentes)

## Como funciona

No cenário do projeto, a equipe anotava os pedidos em cadernos e conversas de WhatsApp. Para confirmar um horário, precisava reunir a ficha do animal, os serviços pedidos e a agenda do dia. Esse processo favorecia reservas duplicadas.

O painel reúne essas informações em quatro áreas.

| Área | Para que serve |
| --- | --- |
| Tutores | Consultar o nome, o telefone e os animais de cada responsável. |
| Pets | Registrar espécie, raça e porte. Cada pet tem um tutor, e um tutor pode ter vários pets. |
| Catálogo | Definir preços, informar o estoque dos produtos e a duração dos serviços. Itens inativos ficam fora de novas reservas. |
| Agenda | Ver horários ocupados, buscar por pet, tutor ou data e acompanhar o andamento das reservas. |

### Como a agenda evita conflitos

Uma **bancada** é o espaço onde a equipe atende um animal. O pet shop tem duas bancadas, então dois pets podem começar o atendimento no mesmo horário. Veja um exemplo dos [dados que acompanham o projeto](database/seeders/AgendamentoSeeder.php).

| Pet | Bancada | Atendimento | Horário | Total |
| --- | --- | --- | --- | ---: |
| Luna | 1 | Banho, tosa higiênica e shampoo neutro | 9h às 10h | R$ 100,00 |
| Toby | 2 | Banho e corte de unhas | 9h às 9h55 | R$ 65,00 |

Às 9h30, as duas bancadas estão ocupadas. Às 9h55, a bancada 2 fica livre para outro pet. A Luna ainda está na bancada 1 e só pode começar outro atendimento às 10h.

O sistema verifica se **o pet e a bancada estão livres durante todo o intervalo**. A reserva deve começar no futuro, incluir ao menos um serviço ativo e durar no máximo 24 horas. A agenda usa o horário de São Paulo.

A reserva começa como **pendente**. A equipe pode confirmá-la e, depois do atendimento, marcá-la como **concluída**. Cancelar uma reserva pendente ou confirmada libera o horário e mantém o histórico.

## Instalação

### 1. Prepare o ambiente

Instale Git, Composer 2, PHP 8.3 ou superior e PostgreSQL 16 ou superior. Habilite a extensão PHP `pdo_pgsql`. Para executar os testes automatizados com a configuração padrão, habilite também `pdo_sqlite`.

O projeto usa Laravel 13. O servidor do Laravel já entrega os [estilos e scripts do painel](public/patinhas), sem etapa de compilação do front-end.

### 2. Baixe o projeto e instale as dependências

```sh
git clone https://github.com/FelipeMdaSilva/ProjetoBackEnd.git
cd ProjetoBackEnd
composer install
```

Execute os próximos comandos de terminal nessa pasta, onde está o arquivo `artisan`.

### 3. Configure o banco e o ambiente

No pgAdmin, conecte-se ao servidor e abra a ferramenta de consulta em um banco existente, como `postgres`. Execute o comando abaixo uma única vez.

```sql
CREATE DATABASE patinhas_felizes;
```

Na pasta do projeto, crie o arquivo `.env` **somente se ele ainda não existir**. Escolha o comando do seu terminal.

| Terminal | Comando |
| --- | --- |
| PowerShell | `Copy-Item .env.example .env` |
| Prompt de Comando do Windows | `copy .env.example .env` |
| Linux, macOS ou Git Bash | `cp .env.example .env` |

Abra o `.env` e ajuste os dados de conexão. Preencha `DB_PASSWORD` com a senha do seu usuário do PostgreSQL.

```dotenv
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=patinhas_felizes
DB_USERNAME=postgres
DB_PASSWORD=
```

Mantenha as credenciais no `.env` local. O arquivo compartilhado no Git é o [.env.example](.env.example).

### 4. Prepare o primeiro acesso

Em uma instalação nova, execute os comandos abaixo na ordem indicada. O Artisan é a ferramenta de linha de comando do Laravel.

```sh
php artisan key:generate
php artisan migrate --seed
php artisan app:criar-usuario
php artisan serve
```

| Comando do Artisan | O que acontece |
| --- | --- |
| `key:generate` | Gera a chave da aplicação no novo `.env`. |
| `migrate --seed` | Cria as tabelas e carrega dados de exemplo, incluindo 12 produtos, 6 serviços, 6 tutores, 6 pets e 6 reservas para o dia seguinte. |
| `app:criar-usuario` | Pede nome, e-mail e confirmação de uma senha de pelo menos 8 caracteres. A mesma conta dá acesso ao painel e à API. |
| `serve` | Inicia o servidor local. Deixe o terminal aberto enquanto usa o sistema. |

Abra **[o painel de login](http://127.0.0.1:8000/login)** e entre com a conta criada. Se o terminal indicar outra porta, use a mesma porta no navegador e no Postman.

Se já criou as tabelas e quer preencher o painel de demonstração, execute `php artisan db:seed`. O comando mantém as contas e os cadastros existentes. Ele pula reservas com horários ocupados e pets de exemplo que já têm histórico.

**Nas próximas vezes**, inicie o PostgreSQL e execute `php artisan serve`. Após atualizar o projeto, rode `composer install` e `php artisan migrate` para aplicar dependências e migrations pendentes.

> [!WARNING]
> `php artisan migrate:fresh --seed` apaga todas as tabelas da conexão configurada e recria os exemplos. Use apenas em um banco descartável. Depois, crie novamente o usuário de acesso.

## Primeira reserva

Depois da instalação, abra a **Agenda** e filtre pela data de amanhã para ver os seis atendimentos de exemplo. Para experimentar o sistema, use o cadastro da Luna e escolha outra data futura.

1. Em **Pets**, pesquise por Luna e confira o nome da tutora, Mariana Alves.
2. Em **Agenda**, clique em **Novo agendamento**. Selecione a Luna, uma bancada livre e um dia com disponibilidade das 14h às 15h.
3. Marque os itens abaixo, confira o resumo e clique em **Agendar**.

| Item de exemplo | Duração | Preço |
| --- | ---: | ---: |
| Banho | 40 min | R$ 45,00 |
| Tosa higiênica | 20 min | R$ 30,00 |
| Shampoo neutro | — | R$ 25,00 |
| **Total** | **60 min** | **R$ 100,00** |

A reserva vai **das 14h às 15h**. O produto entra no preço e apenas os serviços somam tempo. O atendimento guarda os preços da reserva mesmo que o catálogo mude depois.

Para testar a regra de conflito, tente reservar a mesma bancada às 14h30 para outro pet. O sistema deve recusar a reserva. Repita com a Luna na outra bancada e observe que a restrição também vale para o animal.

## Postman

A API permite que outros sistemas consultem os cadastros e criem reservas. O Postman é uma ferramenta para testar essas operações. O painel e a API compartilham o banco e as regras de agendamento.

A [coleção do Postman](postman/Patinhas-Felizes.postman_collection.json) contém 14 requisições. Use um banco de demonstração com os exemplos carregados, pois a coleção cria um agendamento real nesse banco.

1. Com o servidor ligado, clique em **Import** no Postman e selecione o arquivo JSON da pasta `postman`.
2. Abra a coleção e, em **Variables**, configure os valores locais de `base_url` (`http://127.0.0.1:8000`), `email` e `senha`. Use a conta criada no Artisan. Evite compartilhar ou exportar credenciais.
3. Execute a coleção inteira na ordem original pelo **Runner**. O login salva o token, as consultas preenchem os IDs e o script de criação escolhe um horário futuro.
4. Confira os testes de cada requisição. A primeira espera `401` por falta de token. A tentativa de repetir o horário espera `422`. Esses resultados demonstram que as proteções funcionam.
5. A última requisição revoga o token. Para fazer novas consultas protegidas, execute o login novamente.

Depois de executar a coleção, abra a resposta de **Criar agendamento** e procure o campo `data.inicio`. Filtre a agenda do painel por essa data para encontrar a reserva criada pela API.

## API

A URL base local é `http://127.0.0.1:8000`. Envie `Accept: application/json` e, quando houver corpo JSON, `Content-Type: application/json`.

### Autenticação

Envie `POST /api/login` com os dados da sua conta. No Postman, o corpo pode usar as variáveis da coleção.

```json
{
  "email": "{{email}}",
  "password": "{{senha}}"
}
```

A resposta contém `token_type`, `token` e `expira_em`. O token vale por oito horas. Em todas as demais rotas, envie `Authorization: Bearer <token>`, substituindo `<token>` pelo valor recebido.

### Rotas disponíveis

| Método | Rota | Resultado |
| --- | --- | --- |
| POST | `/api/login` | Gera um token de acesso |
| GET | `/api/pets` | Lista pets e seus tutores |
| GET | `/api/pets/{id}` | Consulta um pet |
| GET | `/api/catalogo` | Lista produtos e serviços ativos |
| GET | `/api/catalogo/{id}` | Consulta um item ativo |
| GET | `/api/bancadas` | Lista as bancadas |
| GET | `/api/agendamentos` | Lista os atendimentos |
| GET | `/api/agendamentos/{id}` | Consulta uma reserva e seus itens |
| POST | `/api/agendamentos` | Cria uma reserva |
| POST | `/api/logout` | Revoga o token em uso |

Substitua `{id}` pelo número do registro. As listagens de pets, catálogo e agendamentos aceitam paginação, por exemplo `GET /api/pets?page=2`.

### Criar uma reserva manualmente

Consulte pets, bancadas e catálogo para obter os IDs. No catálogo, escolha ao menos um item com `tipo` igual a `servico`. Envie o corpo abaixo para `POST /api/agendamentos`, ajustando os números e o horário para a sua base.

```json
{
  "pet_id": 1,
  "bancada_id": 1,
  "inicio": "2030-05-20T14:00",
  "itens": [13, 14, 2]
}
```

Use o formato `AAAA-MM-DDTHH:mm` no horário de São Paulo. O campo `itens` aceita de 1 a 30 IDs distintos de itens ativos. A resposta de sucesso traz `201` e o objeto `data`. Confira `data.id`, `data.fim`, `data.valor_total` e `data.status`.

| HTTP | Significado no projeto |
| --- | --- |
| `200` | Consulta, login ou logout concluído |
| `201` | Agendamento criado |
| `400` | JSON malformado |
| `401` | Credenciais incorretas ou token ausente, expirado ou revogado |
| `404` | Registro inexistente ou item do catálogo inativo na consulta por ID |
| `422` | Dados inválidos, ausência de serviço ou conflito de horário |

## Código

Para entender como uma reserva é salva, acompanhe o caminho de uma requisição.

1. As [rotas web](routes/web.php) e [rotas da API](routes/api.php) encaminham a chamada ao controlador. O painel usa sessão e a API usa `auth:sanctum` nas rotas protegidas.
2. O [AgendamentoRequest](app/Http/Requests/AgendamentoRequest.php) valida os campos e define mensagens de erro em português.
3. O [CriarAgendamento](app/Services/CriarAgendamento.php) verifica disponibilidade, calcula o total e salva a reserva e seus itens na mesma transação. O painel e a API usam esse serviço.
4. O [modelo Agendamento](app/Models/Agendamento.php) relaciona o atendimento ao pet, à bancada e aos itens. As [migrations](database/migrations) definem as tabelas e as chaves estrangeiras.
5. No painel, as [páginas Blade](resources/views) preenchem o [layout mestre](resources/views/layouts/app.blade.php). Na API, o [AgendamentoResource](app/Http/Resources/AgendamentoResource.php) organiza a resposta JSON.

Os [seeders](database/seeders) e as [factories](database/factories) geram os dados usados na demonstração. Para conferir os endereços da API pelo terminal, execute `php artisan route:list --path=api`.

## Testes

Abra outro terminal na pasta do projeto e execute o comando abaixo.

```sh
php artisan test
```

Por padrão, o [PHPUnit](phpunit.xml) usa SQLite em memória. Os [testes dos fluxos principais](tests/Feature/FluxosDoProjetoTest.php) cobrem login, validação de telefone, tokens, filtros, mudanças de status e conflitos na agenda.

Para testar com PostgreSQL, use um banco exclusivo com nome terminado em `_test`. Defina `DB_CONNECTION=pgsql` e `DB_DATABASE=patinhas_felizes_test` no ambiente do terminal de testes antes da execução. **A suíte recria as tabelas desse banco.**

## Dúvidas frequentes

| Sintoma | O que conferir |
| --- | --- |
| `could not find driver` | Rode `php --ini` para localizar o `php.ini` ativo e `php -m` para conferir `pdo_pgsql` ou `pdo_sqlite`. Reinicie o servidor após habilitar a extensão. |
| Falha ao conectar ao PostgreSQL | Confira se o serviço está ligado, se o banco existe e se a porta, o usuário e a senha estão corretos. Após editar o `.env`, rode `php artisan config:clear`. |
| O painel pede login após carregar os exemplos | Execute `php artisan app:criar-usuario`. Os dados de demonstração não incluem uma senha padrão. |
| A API retorna `422` | Leia o campo `errors` da resposta. Confira os IDs, o serviço ativo, o formato da data e a disponibilidade da bancada e do pet. |
