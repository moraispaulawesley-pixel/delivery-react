<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Barbearia Agendamento</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 16px; padding: 0; background: #f5f5f5; color: #222; }
        main { max-width: 960px; margin: auto; background: #fff; padding: 24px; border-radius: 12px; box-shadow: 0 10px 24px rgba(0,0,0,.08); }
        h1, h2 { margin: 0 0 16px; }
        label { display: block; margin: 12px 0 6px; font-weight: 600; }
        input, select, button, textarea { width: 100%; padding: 12px 14px; border: 1px solid #ccc; border-radius: 8px; font-size: 1rem; }
        button { background: #1f8efa; color: #fff; border: none; transition: background .2s ease; }
        button:hover { background: #166fbf; }
        button.secondary { background: #777; }
        .grid { display: grid; gap: 16px; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); }
        .box { padding: 18px; border: 1px solid #e0e0e0; border-radius: 12px; background: #fafafa; }
        .message { margin: 16px 0; padding: 14px 16px; border-radius: 10px; display: none; }
        .message.success { background: #e6ffed; border: 1px solid #4caf50; color: #214d26; }
        .message.error { background: #ffecec; border: 1px solid #e53935; color: #771d1d; }
    </style>
</head>
<body>
<main>
    <h1>Barbearia Agendamento</h1>

    <section class="box">
        <h2>Login do administrador</h2>
        <form id="loginForm">
            <label for="adminEmail">Email</label>
            <input id="adminEmail" type="email" placeholder="admin@barbearia.local" required />
            <label for="adminSenha">Senha</label>
            <input id="adminSenha" type="password" placeholder="admin123" required />
            <button type="submit">Entrar</button>
            <button type="button" id="logoutButton" class="secondary" style="display:none; margin-top:12px;">Sair</button>
        </form>
    </section>

    <section class="box">
        <h2>Agendar serviço</h2>
        <div class="grid">
            <div>
                <label for="dataAgendamento">Data</label>
                <input id="dataAgendamento" type="date" required />
            </div>
            <div>
                <label for="servicoSelect">Serviço</label>
                <select id="servicoSelect" required></select>
            </div>
        </div>
        <div class="grid">
            <div>
                <label for="horariosSelect">Horário</label>
                <select id="horariosSelect" required></select>
            </div>
            <div>
                <label for="clienteNome">Nome do cliente</label>
                <input id="clienteNome" type="text" placeholder="Seu nome" required />
            </div>
        </div>
        <label for="clienteEmail">Email</label>
        <input id="clienteEmail" type="email" placeholder="email@exemplo.com" />
        <label for="clienteTelefone">Telefone</label>
        <input id="clienteTelefone" type="tel" placeholder="(11) 99999-9999" />
        <label for="observacoes">Observações</label>
        <textarea id="observacoes" rows="3" placeholder="Anotações extras"></textarea>
        <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:16px;">
            <button id="agendarButton" type="button">Agendar</button>
            <button id="gerarHorariosButton" type="button" class="secondary">Gerar horários</button>
        </div>
    </section>

    <section id="adminSection" class="box" style="display:none;">
        <h2>Admin Dashboard</h2>
        <div class="grid">
            <div>
                <h3>Categorias de serviço</h3>
                <ul id="categoriaList"></ul>
            </div>
            <div>
                <h3>Funcionários</h3>
                <ul id="funcionarioList"></ul>
            </div>
        </div>
        <div class="grid">
            <div>
                <h3>Produtos</h3>
                <ul id="produtoList"></ul>
            </div>
            <div>
                <h3>Últimos pagamentos</h3>
                <ul id="pagamentoList"></ul>
            </div>
        </div>
    </section>

    <section id="message" class="message"></section>
</main>

<script type="module">
import {
    getServicos,
    getHorariosDisponiveis,
    gerarHorarios,
    criarAgendamento,
    loginAdmin,
    logoutAdmin,
    checkAuth,
    getCategorias,
    getFuncionarios,
    getProdutos,
    getPagamentos,
} from './firebase.js';

const dataAgendamento = document.getElementById('dataAgendamento');
const servicoSelect = document.getElementById('servicoSelect');
const horariosSelect = document.getElementById('horariosSelect');
const clienteNome = document.getElementById('clienteNome');
const clienteEmail = document.getElementById('clienteEmail');
const clienteTelefone = document.getElementById('clienteTelefone');
const observacoes = document.getElementById('observacoes');
const agendarButton = document.getElementById('agendarButton');
const gerarHorariosButton = document.getElementById('gerarHorariosButton');
const messageBox = document.getElementById('message');
const loginForm = document.getElementById('loginForm');
const adminEmail = document.getElementById('adminEmail');
const adminSenha = document.getElementById('adminSenha');
const logoutButton = document.getElementById('logoutButton');
const adminSection = document.getElementById('adminSection');
const categoriaList = document.getElementById('categoriaList');
const funcionarioList = document.getElementById('funcionarioList');
const produtoList = document.getElementById('produtoList');
const pagamentoList = document.getElementById('pagamentoList');

function showMessage(text, type = 'success') {
    messageBox.textContent = text;
    messageBox.className = `message ${type}`;
    messageBox.style.display = 'block';
}

function clearMessage() {
    messageBox.style.display = 'none';
}

async function loadServicos() {
    try {
        const servicos = await getServicos();
        servicoSelect.innerHTML = '<option value="">Selecione um serviço</option>';
        servicos.forEach((servico) => {
            const option = document.createElement('option');
            option.value = servico.id;
            option.textContent = `${servico.nome} (R$ ${Number(servico.preco).toFixed(2).replace('.', ',')})`;
            servicoSelect.append(option);
        });
    } catch (error) {
        showMessage(error.message, 'error');
    }
}

async function loadCategorias() {
    try {
        const categorias = await getCategorias();
        categoriaList.innerHTML = '';
        categorias.forEach((categoria) => {
            const item = document.createElement('li');
            item.textContent = `${categoria.nome} ${categoria.descricao ? '- ' + categoria.descricao : ''}`;
            categoriaList.append(item);
        });
    } catch (error) {
        showMessage(error.message, 'error');
    }
}

async function loadFuncionarios() {
    try {
        const funcionarios = await getFuncionarios();
        funcionarioList.innerHTML = '';
        funcionarios.forEach((funcionario) => {
            const item = document.createElement('li');
            item.textContent = `${funcionario.nome} (${funcionario.cargo})${funcionario.telefone ? ' - ' + funcionario.telefone : ''}`;
            funcionarioList.append(item);
        });
    } catch (error) {
        showMessage(error.message, 'error');
    }
}

async function loadProdutos() {
    try {
        const produtos = await getProdutos();
        produtoList.innerHTML = '';
        produtos.forEach((produto) => {
            const item = document.createElement('li');
            item.textContent = `${produto.nome} - R$ ${Number(produto.preco).toFixed(2).replace('.', ',')} (${produto.estoque} em estoque)`;
            produtoList.append(item);
        });
    } catch (error) {
        showMessage(error.message, 'error');
    }
}

async function loadPagamentos() {
    try {
        const pagamentos = await getPagamentos();
        pagamentoList.innerHTML = '';
        pagamentos.slice(0, 10).forEach((pagamento) => {
            const item = document.createElement('li');
            item.textContent = `${pagamento.cliente_nome} - R$ ${Number(pagamento.valor).toFixed(2).replace('.', ',')} - ${pagamento.status} - ${pagamento.data} ${pagamento.horario}`;
            pagamentoList.append(item);
        });
    } catch (error) {
        showMessage(error.message, 'error');
    }
}

async function loadAdminDashboard() {
    await Promise.all([loadCategorias(), loadFuncionarios(), loadProdutos(), loadPagamentos()]);
}

async function loadHorarios() {
    const data = dataAgendamento.value;
    if (!data) {
        horariosSelect.innerHTML = '<option value="">Escolha uma data primeiro</option>';
        return;
    }
    try {
        const horarios = await getHorariosDisponiveis(data);
        if (!horarios.length) {
            horariosSelect.innerHTML = '<option value="">Nenhum horário disponível</option>';
            return;
        }
        horariosSelect.innerHTML = '<option value="">Selecione um horário</option>';
        horarios.forEach((horario) => {
            const option = document.createElement('option');
            option.value = horario.id;
            option.textContent = horario.horario.slice(0, 5);
            horariosSelect.append(option);
        });
    } catch (error) {
        showMessage(error.message, 'error');
    }
}

async function createBooking() {
    clearMessage();
    const payload = {
        servicoId: servicoSelect.value || null,
        horarioId: horariosSelect.value,
        clienteNome: clienteNome.value.trim(),
        clienteEmail: clienteEmail.value.trim() || null,
        clienteTelefone: clienteTelefone.value.trim() || null,
        observacoes: observacoes.value.trim() || null,
    };
    if (!payload.horarioId || !payload.clienteNome) {
        showMessage('Preencha nome do cliente e escolha um horário.', 'error');
        return;
    }
    try {
        await criarAgendamento(payload);
        showMessage('Agendamento realizado com sucesso!');
        clienteNome.value = '';
        clienteEmail.value = '';
        clienteTelefone.value = '';
        observacoes.value = '';
        await loadHorarios();
    } catch (error) {
        showMessage(error.message, 'error');
    }
}

async function generateHorarios() {
    const data = dataAgendamento.value;
    if (!data) {
        showMessage('Escolha uma data antes de gerar horários.', 'error');
        return;
    }
    try {
        await gerarHorarios(data);
        showMessage('Horários gerados para a data selecionada.');
        await loadHorarios();
    } catch (error) {
        showMessage(error.message, 'error');
    }
}

async function handleLogin(event) {
    event.preventDefault();
    clearMessage();
    try {
        await loginAdmin(adminEmail.value.trim(), adminSenha.value);
        showMessage('Login efetuado com sucesso!');
        adminEmail.value = '';
        adminSenha.value = '';
        updateAuthState();
    } catch (error) {
        showMessage('Falha no login: ' + error.message, 'error');
    }
}

async function handleLogout() {
    try {
        await logoutAdmin();
        showMessage('Logout feito com sucesso.');
        updateAuthState();
    } catch (error) {
        showMessage('Erro ao sair: ' + error.message, 'error');
    }
}

async function updateAuthState() {
    try {
        const authState = await checkAuth();
        const isLogged = authState.authenticated;
        logoutButton.style.display = isLogged ? 'block' : 'none';
        loginForm.style.display = isLogged ? 'none' : 'block';
        adminSection.style.display = isLogged ? 'block' : 'none';
        if (isLogged) {
            await loadAdminDashboard();
        }
    } catch (error) {
        console.error(error);
    }
}

dataAgendamento.value = new Date().toISOString().slice(0, 10);

loginForm.addEventListener('submit', handleLogin);
logoutButton.addEventListener('click', handleLogout);
agendarButton.addEventListener('click', createBooking);
gerarHorariosButton.addEventListener('click', generateHorarios);
dataAgendamento.addEventListener('change', loadHorarios);

loadServicos();
loadHorarios();
updateAuthState();
</script>
</body>
</html>
