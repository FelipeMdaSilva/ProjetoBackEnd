const painelHorarios = document.querySelector('.booking-availability');
const bancada = document.getElementById('bancada_id');
const inicio = document.getElementById('inicio');
const mensagemHorarios = document.getElementById('mensagem-horarios');
const listaHorarios = document.getElementById('lista-horarios');
const diaBancada = document.getElementById('dia-bancada');
const avisoConflito = document.getElementById('aviso-conflito');
let consultaHorarios;

function minutos(hora) {
    const [h, m] = hora.split(':').map(Number);
    return h * 60 + m;
}

function destacarConflitos() {
    avisoConflito.hidden = true;
    if (!inicio.value) return;

    const comeco = minutos(inicio.value.split('T')[1]);
    let duracao = 0;
    for (const item of document.querySelectorAll('#itens-agendamento input:checked')) {
        duracao += Number(item.dataset.duracao);
    }

    // Sem serviço selecionado, verifica apenas o minuto de início.
    const fim = comeco + Math.max(duracao, 1);
    for (const item of listaHorarios.children) {
        const conflito = comeco < Number(item.dataset.fim) && fim > Number(item.dataset.inicio);
        item.classList.toggle('conflict', conflito);
        if (conflito) {
            avisoConflito.textContent = 'O atendimento coincide com uma reserva. Escolha outro horário ou outra bancada.';
            avisoConflito.hidden = false;
        }
    }
}

async function atualizarHorarios() {
    consultaHorarios?.abort();
    mensagemHorarios.hidden = false;
    listaHorarios.replaceChildren();
    listaHorarios.hidden = true;
    avisoConflito.hidden = true;
    diaBancada.textContent = '';

    const data = inicio.value.split('T')[0];
    if (!bancada.value || !data) {
        mensagemHorarios.textContent = 'Escolha uma bancada e uma data para consultar.';
        return;
    }

    const [ano, mes, dia] = data.split('-');
    const diaMes = dia + '/' + mes;
    diaBancada.textContent = bancada.selectedOptions[0].text.trim() + ' · ' + diaMes + '/' + ano;
    const consulta = new AbortController();
    consultaHorarios = consulta;
    mensagemHorarios.textContent = 'Consultando horários…';
    const url = new URL(painelHorarios.dataset.url, window.location.href);
    url.searchParams.set('bancada_id', bancada.value);
    url.searchParams.set('data', data);

    try {
        const resposta = await fetch(url, {
            headers: { Accept: 'application/json' },
            signal: consulta.signal,
        });
        if (!resposta.ok) {
            throw new Error('Falha ao consultar horários');
        }

        const { horarios } = await resposta.json();
        if (consulta.signal.aborted) {
            return;
        }

        mensagemHorarios.hidden = horarios.length > 0;
        mensagemHorarios.textContent = horarios.length ? '' : 'Nenhum horário ocupado nessa data.';
        for (const horario of horarios) {
            const item = document.createElement('li');
            const [diaInicio, entrada] = horario.inicio.split(' ');
            const [diaFim, saida] = horario.fim.split(' ');

            // A data já aparece no cabeçalho. Indique apenas a virada de dia.
            const de = diaInicio === diaMes ? entrada : entrada + ' (dia anterior)';
            const ate = diaFim === diaMes ? saida : saida + ' (dia seguinte)';
            item.textContent = de + ' às ' + ate;
            item.dataset.inicio = diaInicio === diaMes ? minutos(entrada) : 0;
            item.dataset.fim = diaFim === diaMes ? minutos(saida) : 1440;
            listaHorarios.append(item);
        }
        listaHorarios.hidden = horarios.length === 0;
        destacarConflitos();
    } catch {
        if (!consulta.signal.aborted) {
            mensagemHorarios.textContent = 'Não foi possível consultar os horários. A agenda verifica conflitos ao salvar.';
        }
    }
}

document.getElementById('itens-agendamento').addEventListener('change', destacarConflitos);
bancada.addEventListener('change', atualizarHorarios);
inicio.addEventListener('change', atualizarHorarios);
atualizarHorarios();
