<?php

namespace Tests\Feature;

use App\Models\Agendamento;
use App\Models\Bancada;
use App\Models\ItemCatalogo;
use App\Models\Pet;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

class FluxosDoProjetoTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $conexao = $this->app['db']->connection();
        $banco = $conexao->getDatabaseName();

        if ($conexao->getDriverName() === 'sqlite' && $banco === ':memory:') {
            return;
        }

        if ($conexao->getDriverName() !== 'pgsql' || ! str_ends_with($banco, '_test')) {
            throw new RuntimeException('Use SQLite em memória ou um banco PostgreSQL exclusivo terminado em _test.');
        }
    }

    public function test_exemplos_podem_ser_carregados_duas_vezes_sem_duplicar_registros(): void
    {
        $this->seed();
        $luna = Pet::where('nome', 'Luna')->firstOrFail();
        $reserva = $luna->agendamentos()->firstOrFail();
        $this->assertSame('100.00', $reserva->valor_total);
        $this->assertTrue($reserva->inicio->isTomorrow());
        $reserva->update(['status' => 'cancelado']);

        $this->seed();

        $this->assertSame(12, ItemCatalogo::where('tipo', 'produto')->count());
        $this->assertSame(6, ItemCatalogo::where('tipo', 'servico')->count());
        $this->assertSame(6, Tutor::count());
        $this->assertSame(6, Pet::count());
        $this->assertSame(6, Agendamento::count());
        $this->assertSame('cancelado', $reserva->fresh()->status);
    }

    public function test_painel_exige_login_e_logout_encerra_a_sessao(): void
    {
        $senha = Str::password(24);
        $usuario = User::factory()->create(['password' => $senha]);
        $this->get('/pets')->assertRedirect(route('login'));
        $this->get('/login')->assertOk()->assertSee('Entrar');
        $this->post('/login', ['email' => $usuario->email, 'password' => Str::random(24)])
            ->assertSessionHasErrors('email');
        $this->post('/login', ['email' => $usuario->email, 'password' => $senha])
            ->assertRedirect(route('pets.index'));
        $this->assertAuthenticatedAs($usuario);
        $this->get('/pets')->assertOk();
        $this->getJson('/api/pets')->assertUnauthorized();
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_telefone_do_tutor_exige_ddd_e_numero_no_cadastro_e_na_edicao(): void
    {
        $this->actingAs(User::factory()->create());
        $dados = ['nome' => 'Tutor de teste'];

        foreach (['abc', '98765-4321', '(11) 123-4567', '(11 98765-4321'] as $telefone) {
            $this->post(route('tutores.store'), $dados + ['telefone' => $telefone])
                ->assertSessionHasErrors('telefone');
        }

        $this->assertDatabaseMissing('tutores', $dados);

        foreach (['11987654321', '(11) 98765-4321', '+55 (11) 3456-7890'] as $telefone) {
            $this->post(route('tutores.store'), $dados + ['telefone' => $telefone])
                ->assertRedirect(route('tutores.index'));
            $this->assertDatabaseHas('tutores', $dados + ['telefone' => $telefone]);
        }

        $tutor = Tutor::where('telefone', '11987654321')->firstOrFail();
        $this->put(route('tutores.update', $tutor), $dados + ['telefone' => 'abc'])
            ->assertSessionHasErrors('telefone');
        $this->assertSame('11987654321', $tutor->refresh()->telefone);
    }

    public function test_comando_cria_usuario_com_senha_hasheada(): void
    {
        $senha = Str::password(24);
        $email = 'equipe@example.test';

        $this->artisan('app:criar-usuario')
            ->expectsQuestion('Nome', 'Equipe Teste')
            ->expectsQuestion('E-mail', $email)
            ->expectsQuestion('Senha (pelo menos 8 caracteres)', $senha)
            ->expectsQuestion('Confirme a senha', $senha)
            ->assertSuccessful();

        $usuario = User::where('email', $email)->firstOrFail();
        $this->assertNotSame($senha, $usuario->password);
        $this->assertTrue(Hash::check($senha, $usuario->password));
    }

    public function test_token_bearer_permite_consultar_e_pode_ser_revogado(): void
    {
        $senha = Str::password(24);
        $usuario = User::factory()->create(['password' => $senha]);
        $pet = Pet::factory()->create();
        $item = ItemCatalogo::factory()->create();
        $inativo = ItemCatalogo::factory()->create(['status' => 'inativo']);

        $this->getJson('/api/pets')->assertUnauthorized();
        $this->postJson('/api/login', ['email' => $usuario->email, 'password' => Str::random(24)])
            ->assertUnauthorized();

        $token = $this->postJson('/api/login', ['email' => $usuario->email, 'password' => $senha])
            ->assertOk()->assertJsonPath('token_type', 'Bearer')->json('token');

        $this->withToken($token);
        $this->getJson('/api/pets')->assertOk()->assertJsonPath('data.0.id', $pet->id);
        $this->getJson('/api/pets/'.$pet->id)->assertOk()->assertJsonPath('data.tutor.nome', $pet->tutor->nome);
        $this->getJson('/api/pets/0')->assertNotFound()
            ->assertExactJson(['message' => 'Recurso não encontrado.']);
        $this->getJson('/api/catalogo')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/catalogo/'.$item->id)->assertOk()->assertJsonPath('data.id', $item->id);
        $this->getJson('/api/catalogo/'.$inativo->id)->assertNotFound();
        $this->getJson('/api/bancadas')->assertOk()->assertJsonCount(2, 'data');
        $this->postJson('/api/logout')->assertOk();
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/pets')->assertUnauthorized();
    }

    public function test_acoes_da_agenda_respeitam_as_transicoes_de_status(): void
    {
        $this->actingAs(User::factory()->create());
        $agendamento = Agendamento::factory()->create(['status' => 'pendente']);
        $agenda = route('agendamentos.index', ['status' => 'pendente']);
        $atualizar = route('agendamentos.update', ['agendamento' => $agendamento->id, 'status' => 'pendente']);

        $this->get($agenda)->assertSee('Confirmar');
        $this->patch($atualizar, ['status' => 'concluido', 'voltar_agenda' => '1'])->assertSessionHasErrors('status');
        $this->assertSame('pendente', $agendamento->refresh()->status);

        $this->patch($atualizar, ['status' => 'confirmado', 'voltar_agenda' => '1'])->assertRedirect($agenda);
        $this->assertSame('confirmado', $agendamento->refresh()->status);
        $this->get(route('agendamentos.index', ['status' => 'confirmado']))->assertSee('Concluir');
        $this->patch($atualizar, ['status' => 'concluido', 'voltar_agenda' => '1'])->assertRedirect($agenda);
        $this->assertSame('concluido', $agendamento->refresh()->status);
    }

    public function test_agenda_filtra_por_nome_do_pet_ou_tutor_e_por_data(): void
    {
        $this->actingAs(User::factory()->create());
        $tutor = Tutor::factory()->create(['nome' => 'Marina Teste']);
        $pet = Pet::factory()->for($tutor)->create(['nome' => 'Bolinha']);
        $dia = today()->addDay();
        Agendamento::factory()->for($pet)->create(['inicio' => $dia->copy()->setHour(10)]);
        Agendamento::factory()->for($pet)->create(['inicio' => $dia->copy()->addDay()->setHour(10)]);
        $outro = Pet::factory()->create(['nome' => 'Outro pet']);
        Agendamento::factory()->for($outro)->create(['inicio' => $dia->copy()->setHour(10)]);

        foreach (['marina', 'bolinha'] as $busca) {
            $this->get(route('agendamentos.index', ['busca' => $busca, 'data' => $dia->toDateString()]))
                ->assertOk()->assertSee('1 atendimento encontrado')->assertSee('Bolinha')->assertSee('Marina Teste')
                ->assertDontSee('Outro pet');
        }
    }

    public function test_excluir_reserva_cancelada_remove_apenas_ela_e_seus_itens(): void
    {
        $this->seed();
        $reserva = Agendamento::firstOrFail();
        $outra = Agendamento::whereKeyNot($reserva->id)->firstOrFail();
        $item = $reserva->itens()->firstOrFail();
        $url = route('agendamentos.destroy', $reserva);

        $this->delete($url)->assertRedirect(route('login'));
        $this->assertModelExists($reserva);

        $this->actingAs(User::factory()->create());
        $this->patch($url, ['status' => 'cancelado'])->assertRedirect();
        $this->assertModelExists($item);
        $this->get($url)->assertOk()->assertSee('Excluir agendamento');

        $this->delete($url)->assertRedirect(route('agendamentos.index'))->assertSessionHas('sucesso');
        $this->assertModelMissing($reserva);
        $this->assertModelMissing($item);
        $this->assertModelExists($outra);
        $this->assertDatabaseHas('pets', ['id' => $reserva->pet_id]);
        $this->assertDatabaseHas('item_catalogos', ['id' => $item->item_catalogo_id]);
        $this->delete($url)->assertNotFound();
    }

    public function test_horarios_ocupados_consideram_bancada_e_sobreposicao_com_o_dia(): void
    {
        $bancada = Bancada::firstOrFail();
        $dia = today()->addDays(5);
        $url = route('agendamentos.horarios-ocupados', ['bancada_id' => $bancada->id, 'data' => $dia->toDateString()]);
        $this->getJson($url)->assertUnauthorized();

        Agendamento::factory()->for($bancada)->create([
            'inicio' => $dia->copy()->subMinutes(30),
            'fim' => $dia->copy()->addMinutes(30),
        ]);
        Agendamento::factory()->for($bancada)->create([
            'inicio' => $dia->copy()->setHour(10), 'fim' => $dia->copy()->setHour(11), 'status' => 'cancelado',
        ]);
        Agendamento::factory()->for(Bancada::factory())->create([
            'inicio' => $dia->copy()->setHour(10), 'fim' => $dia->copy()->setHour(11),
        ]);

        $this->actingAs(User::factory()->create())->getJson($url)->assertOk()
            ->assertExactJson(['horarios' => [[
                'inicio' => $dia->copy()->subMinutes(30)->format('d/m H:i'),
                'fim' => $dia->copy()->addMinutes(30)->format('d/m H:i'),
            ]]]);
    }

    public function test_catalogo_filtra_produtos_ativos_e_inativos(): void
    {
        $this->actingAs(User::factory()->create());
        ItemCatalogo::factory()->create(['nome' => 'Bola verde', 'status' => 'ativo']);
        ItemCatalogo::factory()->create(['nome' => 'Coleira azul', 'status' => 'inativo']);
        ItemCatalogo::factory()->servico()->create(['nome' => 'Banho simples', 'status' => 'ativo']);

        $this->get(route('catalogo.index', ['tipo' => 'produto', 'status' => 'ativo']))
            ->assertOk()->assertSee('Bola verde')->assertDontSee('Coleira azul')->assertDontSee('Banho simples');
        $this->get(route('catalogo.index', ['tipo' => 'produto', 'status' => 'inativo']))
            ->assertOk()->assertSee('Coleira azul')->assertDontSee('Bola verde');
    }

    public function test_agenda_compartilha_regras_entre_painel_e_api(): void
    {
        $usuario = User::factory()->create();
        $pet = Pet::factory()->create();
        $bancada = Bancada::firstOrFail();
        $servico = ItemCatalogo::factory()->servico()->create(['preco' => '45.00', 'duracao_minutos' => 40]);
        $produto = ItemCatalogo::factory()->create(['preco' => '59.90']);
        $inicio = now()->addDay()->setTime(14, 0);
        $dados = [
            'pet_id' => $pet->id,
            'bancada_id' => $bancada->id,
            'inicio' => $inicio->format('Y-m-d\TH:i'),
            'itens' => [$servico->id, $produto->id],
        ];

        $token = $usuario->createToken('teste')->plainTextToken;
        $this->withToken($token);
        $this->call('POST', '/api/agendamentos', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_AUTHORIZATION' => 'Bearer '.$token,
        ], '{"pet_id":')
            ->assertBadRequest();
        $this->postJson('/api/agendamentos', array_replace($dados, ['inicio' => now()->subDay()->format('Y-m-d\TH:i')]))
            ->assertUnprocessable()->assertJsonValidationErrors('inicio');

        $id = $this->postJson('/api/agendamentos', $dados)
            ->assertCreated()->assertJsonPath('data.valor_total', '104.90')->assertJsonCount(2, 'data.itens')->json('data.id');
        $this->getJson('/api/agendamentos')->assertOk()->assertJsonPath('data.0.id', $id);
        $this->getJson('/api/agendamentos/'.$id)->assertOk()->assertJsonPath('data.fim', $inicio->copy()->addMinutes(40)->toIso8601String());

        $outroPet = Pet::factory()->create();
        $dadosSobrepostos = array_replace($dados, [
            'pet_id' => $outroPet->id,
            'inicio' => $inicio->copy()->addMinutes(10)->format('Y-m-d\TH:i'),
        ]);

        $this->postJson('/api/agendamentos', $dadosSobrepostos)
            ->assertUnprocessable()->assertJsonValidationErrors('inicio');

        $this->actingAs($usuario, 'web');
        $this->post('/agendamentos', $dadosSobrepostos)->assertSessionHasErrors('inicio');
        $this->get('/agendamentos/'.$id)->assertOk()->assertSee('104,90');
        $this->patch('/agendamentos/'.$id, ['status' => 'cancelado'])->assertRedirect();
        $this->assertSame('cancelado', Agendamento::findOrFail($id)->status);
        $this->postJson('/api/agendamentos', $dadosSobrepostos)->assertCreated();
    }
}
