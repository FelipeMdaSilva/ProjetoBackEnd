# 🐾 Patinhas Felizes Pet Care

O **Patinhas Felizes** é um sistema de gestão de banho e tosa desenvolvido como projeto integrador de Back-End do SENAI. A equipe do pet shop usa o painel para identificar o animal e seu responsável, consultar horários disponíveis e acompanhar cada atendimento até a conclusão ou o cancelamento.

[Como funciona](#como-funciona) · [Instalação](#instalação) · [Primeiro atendimento](#primeiro-atendimento) · [Postman](#postman) · [API](#api) · [Código](#código) · [Testes](#testes) · [Dúvidas frequentes](#dúvidas-frequentes) · [Render](#hospedar-a-demonstração-no-render)

## O problema do pet shop

No cenário proposto pelo SENAI, o pet shop cresceu e a equipe continuou anotando os horários em cadernos e conversas de WhatsApp. Para confirmar uma reserva, o atendente precisava procurar a ficha do animal, conferir os serviços combinados e descobrir quando a bancada ficaria livre. Com as informações espalhadas, era fácil confundir os dados de dois pets ou reservar a mesma bancada duas vezes.

O projeto reúne essas informações em uma agenda compartilhada. Ao abrir um atendimento, a equipe consegue conferir quem é o tutor, quais itens foram escolhidos, quanto cobrar e a que horas o serviço termina.

## Como funciona

| Área | Funcionalidades |
| --- | --- |
| Tutores | Cadastrar, buscar, editar e excluir responsáveis pelos pets. |
| Pets | Registrar nome, espécie, raça e porte. Cada pet tem um tutor, que pode ser responsável por vários animais. |
| Catálogo | Cadastrar produtos com estoque e serviços com duração. Filtrar por tipo, categoria e status ativo ou inativo, além de ordenar por preço. |
| Agenda | Buscar por pet, tutor ou data, consultar horários ocupados e acompanhar o status dos atendimentos. |

### Dois pets podem ser atendidos às 9h?

Sim. Cada **bancada** é um espaço de atendimento e o pet shop tem duas. Os [dados de demonstração](database/seeders/AgendamentoSeeder.php) incluem estas reservas para a manhã seguinte à primeira execução do seeder.

| Pet | Bancada | Serviços | Produto adicional | Horário | Total |
| --- | --- | --- | --- | --- | ---: |
| Luna | 1 | Banho e tosa higiênica | Shampoo neutro | 9h às 10h | R$ 100,00 |
| Toby | 2 | Banho e corte de unhas | — | 9h às 9h55 | R$ 65,00 |

Se outro tutor pedir um banho às 9h30, as duas bancadas ainda estarão ocupadas. Entre as duas bancadas, a primeira vaga começa às **9h55 na bancada 2**. A Luna, porém, só pode iniciar outro atendimento às 10h, quando termina a reserva dela. O sistema verifica tanto a disponibilidade da bancada quanto a do animal durante todo o intervalo.

### Painel e API

A equipe entra no painel com e-mail e senha. Uma aplicação externa pode consultar os pets e o catálogo ou criar uma reserva pela API usando um token do Laravel Sanctum. Para ver essa integração, crie um agendamento pelo [Postman](#postman) e procure a data retornada na agenda do painel.

Os dois caminhos usam o mesmo [serviço de agendamento](app/Services/CriarAgendamento.php). Ele calcula o preço e o horário final, verifica conflitos e salva a reserva junto com seus itens em uma única transação. Se a gravação de um item falhar, o banco desfaz a reserva inteira.

## Instalação

### 1. Confira os pré-requisitos

- Git e Composer 2.
- PHP 8.3 ou superior com a extensão `pdo_pgsql` para conectar ao PostgreSQL.
- PostgreSQL 16 ou superior em execução.
- Para os testes locais, habilite também `pdo_sqlite`. Para testar a API com a coleção pronta, instale o Postman.

O projeto usa Laravel 13, Eloquent, Blade e Sanctum. Os estilos e scripts do painel estão em [public/patinhas](public/patinhas). Para abrir o painel, basta o servidor do Artisan.

```sh
php -v
php -m
composer --version
```

### 2. Baixe o projeto

```sh
git clone https://github.com/FelipeMdaSilva/ProjetoBackEnd.git
cd ProjetoBackEnd
composer install
```

O Git baixa a versão da branch principal (`master`) por padrão. Se já baixou o projeto, execute `composer install` na pasta que contém o arquivo `artisan`.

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

Em uma instalação nova, execute os comandos abaixo na ordem indicada.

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

## Primeiro atendimento

1. Em **Tutores**, cadastre um responsável com telefone e DDD.
2. Em **Pets**, cadastre a Amora e selecione o tutor que acabou de criar.
3. No **Catálogo**, localize os três itens de exemplo abaixo e confira se estão ativos.
4. Na **Agenda**, escolha a Amora, uma bancada livre e uma data futura às 14h. Selecione os três itens e salve.
5. Abra o atendimento e confira o horário final, o total e o status inicial.

| Item de exemplo | Duração | Preço |
| --- | ---: | ---: |
| Banho | 40 min | R$ 45,00 |
| Tosa higiênica | 20 min | R$ 30,00 |
| Shampoo neutro | — | R$ 25,00 |
| **Total** | **60 min** | **R$ 100,00** |

A reserva vai **das 14h às 15h**. O produto entra no preço e apenas os serviços somam tempo. O atendimento guarda os preços da reserva mesmo que o catálogo mude depois.

### Como verificar as regras da agenda

- Tente reservar a mesma bancada às 14h30. O sistema bloqueia a sobreposição. O mesmo vale para a Amora em outra bancada.
- Às 15h, o intervalo anterior já terminou. Uma nova reserva pode começar se não houver outro conflito.
- Cada reserva exige pelo menos um serviço ativo. Produtos são opcionais. A duração máxima é de 24 horas.
- O fluxo é **Pendente → Confirmado → Concluído**. É possível cancelar enquanto estiver pendente ou confirmado. O cancelamento libera o horário e preserva o histórico.

## Postman

A [coleção do Postman](postman/Patinhas-Felizes.postman_collection.json) contém 14 requisições. Use um banco de demonstração com os exemplos carregados, pois a coleção cria um agendamento real nesse banco.

1. Com o servidor ligado, clique em **Import** no Postman e selecione o arquivo JSON da pasta `postman`.
2. Abra a coleção e, em **Variables**, configure os valores locais de `base_url` (`http://127.0.0.1:8000`), `email` e `senha`. Use a conta criada no Artisan. Evite compartilhar ou exportar credenciais.
3. Execute a coleção inteira na ordem original pelo **Runner**. O login salva o token, as consultas preenchem os IDs e o script de criação escolhe um horário futuro.
4. Confira os testes de cada requisição. A primeira espera `401` por falta de token. A tentativa de repetir o horário espera `422`. Esses resultados demonstram que as proteções funcionam.
5. A última requisição revoga o token. Para fazer novas consultas protegidas, execute o login novamente.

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

Na raiz do projeto, execute em um segundo terminal.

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

## Hospedar a demonstração no Render

O [Blueprint](render.yaml) cria um serviço web com PHP 8.4 e Apache e um PostgreSQL 17 separado. O painel e a API usam a mesma URL. A publicação começa com um banco novo, sem copiar o banco local nem o arquivo `.env`.

1. Entre em [Render](https://dashboard.render.com/), selecione **New → Blueprint** e conecte o repositório do GitHub. Selecione a branch `master` e o arquivo `render.yaml`.
2. Defina `ADMIN_EMAIL` e `ADMIN_PASSWORD` nos campos privados do Render. Use uma senha exclusiva de pelo menos 12 caracteres e no máximo 72 bytes. Não salve esses valores no Git.
3. Confira se o serviço e o banco aparecem como **Free** antes de confirmar. Se a conta não permitir os dois recursos gratuitos, confira os custos antes de prosseguir.
4. Aguarde o status **Live**. Abra a URL do serviço com `/login` e use a conta criada. No Postman, troque `base_url` pela URL HTTPS do serviço sem barra final e sem `/api`. Use os dados da conta online em `email` e `senha` e execute o login para obter um novo token.

O [script de início](render-start.sh) aplica migrations pendentes. O comando `app:criar-usuario --inicial` só cria o primeiro acesso se ainda não houver usuários. Alterar as variáveis depois não redefine a senha. Com `DEMO_DATA=true`, a primeira inicialização também carrega dados fictícios. Para começar sem exemplos, altere esse valor para `false` antes da primeira implantação.

O Render fornece a conexão interna em `DB_URL` e gera `APP_SECRET`, usado para derivar a chave do Laravel. Mantenha esse segredo estável entre implantações. O Apache serve apenas a pasta `public`. O endereço `/up` verifica a inicialização da aplicação.

Use dados fictícios na demonstração. O serviço gratuito pode adormecer por inatividade e o banco gratuito tem prazo de validade. Confira a data de expiração no painel e as [condições do plano gratuito](https://render.com/docs/free). Mantenha uma cópia local para a apresentação.
