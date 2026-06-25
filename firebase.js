const apiBase = './api.php';

function buildQuery(params = {}) {
  return new URLSearchParams(params).toString();
}

async function request(action, data = null, method = 'POST') {
  const options = { method, headers: { Accept: 'application/json' } };
  let url = `${apiBase}?action=${encodeURIComponent(action)}`;

  if (method === 'GET') {
    if (data) {
      url += `&${buildQuery(data)}`;
    }
  } else {
    options.headers['Content-Type'] = 'application/json';
    options.body = JSON.stringify(data ?? {});
  }

  const response = await fetch(url, options);
  const json = await response.json();
  if (!response.ok) {
    throw new Error(json.message || json.error || response.statusText || 'API request failed');
  }
  return json;
}

export async function getServicos() {
  return request('getServicos', null, 'GET');
}

export async function getHorariosDisponiveis(data) {
  return request('getHorariosDisponiveis', { data }, 'GET');
}

export async function gerarHorarios(data) {
  return request('gerarHorarios', { data });
}

export async function bloquearHorario(horarioId) {
  return request('bloquearHorario', { horarioId });
}

export async function liberarHorario(horarioId) {
  return request('liberarHorario', { horarioId });
}

export async function criarAgendamento(dados) {
  return request('criarAgendamento', dados);
}

export async function getAgendamentos(data = null) {
  return request('getAgendamentos', data ? { data } : null, 'GET');
}

export async function getCategorias() {
  return request('getCategorias', null, 'GET');
}

export async function getFuncionarios() {
  return request('getFuncionarios', null, 'GET');
}

export async function getProdutos() {
  return request('getProdutos', null, 'GET');
}

export async function getPagamentos() {
  return request('getPagamentos', null, 'GET');
}

export async function concluirAgendamento(agendamentoId, horarioId) {
  return request('concluirAgendamento', { agendamentoId, horarioId });
}

export async function cancelarAgendamento(agendamentoId, horarioId) {
  return request('cancelarAgendamento', { agendamentoId, horarioId });
}

export async function loginAdmin(email, senha) {
  return request('loginAdmin', { email, senha });
}

export async function logoutAdmin() {
  return request('logoutAdmin');
}

export async function checkAuth() {
  return request('checkAuth', null, 'GET');
}
