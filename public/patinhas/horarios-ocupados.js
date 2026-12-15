const painelHorarios = document.querySelector('.booking-availability');
const bancada = document.getElementById('bancada_id');
const inicio = document.getElementById('inicio');
const mensagemHorarios = document.getElementById('mensagem-horarios');
const listaHorarios = document.getElementById('lista-horarios');
let consultaHorarios;

async function atualizarHorarios() {
    consultaHorarios?.abort();
    listaHorarios.replaceChildren();
    listaHorarios.hidden = true;

    const data = inicio.value.split('T')[0];
    if (!bancada.value || !data) {
        mensagemHorarios.textContent = 'Escolha uma bancada e uma data para consultar.';
        return;
    }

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

        mensagemHorarios.textContent = horarios.length
            ? 'Atendimentos já reservados nessa data:'
            : 'Nenhum horário ocupado nessa data.';
        for (const horario of horarios) {
            const item = document.createElement('li');
            item.textContent = horario.inicio + ' até ' + horario.fim;
            listaHorarios.append(item);
        }
        listaHorarios.hidden = horarios.length === 0;
    } catch {
        if (!consulta.signal.aborted) {
            mensagemHorarios.textContent = 'Não foi possível consultar os horários. A agenda verifica conflitos ao salvar.';
        }
    }
}

bancada.addEventListener('change', atualizarHorarios);
inicio.addEventListener('change', atualizarHorarios);
atualizarHorarios();
