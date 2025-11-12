/**
 * Script Principal do Sistema de Avaliação de Filmes
 * Gerencia todas as interações do frontend
 */

// ==================== FUNÇÕES DE UTILIDADE ====================

/**
 * Exibir mensagem na tela
 */
function exibirMensagem(elementoId, texto, tipo = 'sucesso') {
    const elemento = document.getElementById(elementoId);
    if (elemento) {
        elemento.textContent = texto;
        elemento.className = `mensagem ${tipo}`;
        elemento.style.display = 'block';
        
        // Auto-ocultar após 5 segundos
        if (tipo === 'sucesso') {
            setTimeout(() => {
                elemento.style.display = 'none';
            }, 5000);
        }
    }
}

/**
 * Limpar mensagens de erro
 */
function limparErros() {
    document.querySelectorAll('.erro').forEach(el => {
        el.textContent = '';
    });
}

/**
 * Formatar data para exibição
 */
function formatarData(dataString) {
    const data = new Date(dataString);
    return data.toLocaleDateString('pt-BR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

/**
 * Renderizar estrelas baseado na nota
 */
function renderizarEstrelas(nota) {
    let estrelas = '';
    for (let i = 1; i <= 5; i++) {
        if (i <= nota) {
            estrelas += '⭐';
        } else {
            estrelas += '☆';
        }
    }
    return estrelas;
}

// ==================== LOGIN ====================

/**
 * Gerenciar formulário de login
 */
function inicializarLogin() {
    const formLogin = document.getElementById('formLogin');
    if (formLogin) {
        formLogin.addEventListener('submit', async (e) => {
            e.preventDefault();
            limparErros();
            
            const usuario = document.getElementById('usuario').value.trim();
            const senha = document.getElementById('senha').value;
            
            // Validação client-side
            if (!usuario || !senha) {
                exibirMensagem('mensagem', 'Por favor, preencha todos os campos!', 'erro');
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('acao', 'login');
                formData.append('usuario', usuario);
                formData.append('senha', senha);
                
                const resposta = await fetch('api/auth.php', {
                    method: 'POST',
                    body: formData
                });
                
                const dados = await resposta.json();
                
                if (dados.sucesso) {
                    exibirMensagem('mensagem', dados.mensagem, 'sucesso');
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 1000);
                } else {
                    exibirMensagem('mensagem', dados.mensagem, 'erro');
                }
            } catch (erro) {
                exibirMensagem('mensagem', 'Erro ao conectar com o servidor!', 'erro');
                console.error('Erro:', erro);
            }
        });
    }
}

// ==================== LOGOUT ====================

/**
 * Gerenciar logout
 */
function inicializarLogout() {
    const btnLogout = document.getElementById('btnLogout');
    if (btnLogout) {
        btnLogout.addEventListener('click', async () => {
            try {
                const formData = new FormData();
                formData.append('acao', 'logout');
                
                await fetch('api/auth.php', {
                    method: 'POST',
                    body: formData
                });
                
                window.location.href = 'login.php';
            } catch (erro) {
                console.error('Erro ao fazer logout:', erro);
                window.location.href = 'login.php';
            }
        });
    }
}

// ==================== CADASTRO DE FILMES ====================

/**
 * Gerenciar avaliação por estrelas
 */
function inicializarAvaliacaoEstrelas() {
    const radios = document.querySelectorAll('input[name="nota"]');
    const textoNota = document.getElementById('textoNota');
    
    if (radios.length > 0 && textoNota) {
        radios.forEach(radio => {
            radio.addEventListener('change', () => {
                const nota = parseInt(radio.value);
                const textos = {
                    1: '1 estrela - Muito ruim',
                    2: '2 estrelas - Ruim',
                    3: '3 estrelas - Regular',
                    4: '4 estrelas - Bom',
                    5: '5 estrelas - Excelente'
                };
                textoNota.textContent = textos[nota] || 'Selecione uma nota';
            });
        });
    }
}

/**
 * Gerenciar formulário de cadastro
 */
function inicializarCadastro() {
    const formCadastro = document.getElementById('formCadastro');
    if (formCadastro) {
        formCadastro.addEventListener('submit', async (e) => {
            e.preventDefault();
            limparErros();
            
            const titulo = document.getElementById('titulo').value.trim();
            const genero = document.getElementById('genero').value;
            const nota = document.querySelector('input[name="nota"]:checked')?.value;
            
            // Validação client-side
            let temErro = false;
            
            if (!titulo) {
                document.getElementById('erroTitulo').textContent = 'Título é obrigatório!';
                temErro = true;
            }
            
            if (!genero) {
                document.getElementById('erroGenero').textContent = 'Gênero é obrigatório!';
                temErro = true;
            }
            
            if (!nota) {
                document.getElementById('erroNota').textContent = 'Avaliação é obrigatória!';
                temErro = true;
            }
            
            if (temErro) {
                exibirMensagem('mensagem', 'Por favor, corrija os erros no formulário!', 'erro');
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('acao', 'cadastrar');
                formData.append('titulo', titulo);
                formData.append('genero', genero);
                formData.append('nota', nota);
                
                const resposta = await fetch('api/filmes.php', {
                    method: 'POST',
                    body: formData
                });
                
                const dados = await resposta.json();
                
                if (dados.sucesso) {
                    exibirMensagem('mensagem', dados.mensagem, 'sucesso');
                    formCadastro.reset();
                    document.getElementById('textoNota').textContent = 'Selecione uma nota';
                    
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 1500);
                } else {
                    exibirMensagem('mensagem', dados.mensagem, 'erro');
                }
            } catch (erro) {
                exibirMensagem('mensagem', 'Erro ao conectar com o servidor!', 'erro');
                console.error('Erro:', erro);
            }
        });
    }
}

// ==================== LISTAGEM DE FILMES ====================

/**
 * Carregar e exibir filmes
 */
async function carregarFilmes() {
    const genero = document.getElementById('filtroGenero')?.value || 'todos';
    const ordenar = document.getElementById('ordenarPor')?.value || 'data_cadastro';
    const ordem = document.getElementById('ordem')?.value || 'desc';
    
    const listaFilmes = document.getElementById('listaFilmes');
    if (!listaFilmes) return;
    
    listaFilmes.innerHTML = '<p>Carregando filmes...</p>';
    
    try {
        const url = `api/filmes.php?acao=listar&genero=${genero}&ordenar=${ordenar}&ordem=${ordem}`;
        const resposta = await fetch(url);
        const dados = await resposta.json();
        
        if (dados.sucesso && dados.filmes && dados.filmes.length > 0) {
            renderizarFilmes(dados.filmes);
        } else {
            listaFilmes.innerHTML = '<p class="mensagem">Nenhum filme cadastrado ainda. <a href="cadastro.php">Cadastre o primeiro!</a></p>';
        }
    } catch (erro) {
        listaFilmes.innerHTML = '<p class="mensagem erro">Erro ao carregar filmes!</p>';
        console.error('Erro:', erro);
    }
}

/**
 * Renderizar lista de filmes
 */
function renderizarFilmes(filmes) {
    const listaFilmes = document.getElementById('listaFilmes');
    if (!listaFilmes) return;
    
    listaFilmes.innerHTML = '';
    
    filmes.forEach(filme => {
        const card = document.createElement('div');
        card.className = 'filme-card';
        
        card.innerHTML = `
            <div class="filme-titulo">${filme.titulo}</div>
            <div class="filme-genero">${filme.genero}</div>
            <div class="filme-nota">
                <div class="filme-nota-texto">Avaliação: ${filme.nota}/5</div>
                <div class="filme-estrelas">${renderizarEstrelas(filme.nota)}</div>
            </div>
            <div class="filme-data">Cadastrado em: ${formatarData(filme.data_cadastro)}</div>
            <div class="filme-actions">
                <button class="btn btn-danger btn-excluir" data-id="${filme.id}">Excluir</button>
            </div>
        `;
        
        listaFilmes.appendChild(card);
    });
    
    // Adicionar eventos de exclusão
    document.querySelectorAll('.btn-excluir').forEach(btn => {
        btn.addEventListener('click', async () => {
            if (confirm('Tem certeza que deseja excluir este filme?')) {
                const filmeId = btn.getAttribute('data-id');
                await excluirFilme(filmeId);
            }
        });
    });
}

/**
 * Excluir filme
 */
async function excluirFilme(filmeId) {
    try {
        const formData = new FormData();
        formData.append('acao', 'excluir');
        formData.append('id', filmeId);
        
        const resposta = await fetch('api/filmes.php', {
            method: 'POST',
            body: formData
        });
        
        const dados = await resposta.json();
        
        if (dados.sucesso) {
            exibirMensagem('mensagem', dados.mensagem, 'sucesso');
            carregarFilmes();
        } else {
            exibirMensagem('mensagem', dados.mensagem, 'erro');
        }
    } catch (erro) {
        exibirMensagem('mensagem', 'Erro ao excluir filme!', 'erro');
        console.error('Erro:', erro);
    }
}

/**
 * Inicializar filtros e ordenação
 */
function inicializarFiltros() {
    const filtroGenero = document.getElementById('filtroGenero');
    const ordenarPor = document.getElementById('ordenarPor');
    const ordem = document.getElementById('ordem');
    
    if (filtroGenero) {
        filtroGenero.addEventListener('change', carregarFilmes);
    }
    
    if (ordenarPor) {
        ordenarPor.addEventListener('change', carregarFilmes);
    }
    
    if (ordem) {
        ordem.addEventListener('change', carregarFilmes);
    }
}

// ==================== ESTATÍSTICAS ====================

/**
 * Carregar estatísticas
 */
async function carregarEstatisticas() {
    try {
        const resposta = await fetch('api/filmes.php?acao=estatisticas');
        const dados = await resposta.json();
        
        if (dados.sucesso) {
            // Total de filmes
            const totalFilmes = document.getElementById('totalFilmes');
            if (totalFilmes) {
                totalFilmes.textContent = dados.total_filmes;
            }
            
            // Média de notas
            const mediaNotas = document.getElementById('mediaNotas');
            const estrelasMedia = document.getElementById('estrelasMedia');
            if (mediaNotas) {
                mediaNotas.textContent = dados.media_notas.toFixed(2);
            }
            if (estrelasMedia) {
                const notaMediaInteira = Math.round(dados.media_notas);
                estrelasMedia.textContent = renderizarEstrelas(notaMediaInteira);
            }
            
            // Filmes por gênero
            const listaGeneros = document.getElementById('listaGeneros');
            if (listaGeneros) {
                if (Object.keys(dados.generos).length > 0) {
                    listaGeneros.innerHTML = '';
                    Object.entries(dados.generos).forEach(([genero, quantidade]) => {
                        const item = document.createElement('div');
                        item.className = 'genero-item';
                        item.innerHTML = `
                            <div class="genero-nome">${genero}</div>
                            <div class="genero-quantidade">${quantidade}</div>
                        `;
                        listaGeneros.appendChild(item);
                    });
                } else {
                    listaGeneros.innerHTML = '<p>Nenhum filme cadastrado ainda.</p>';
                }
            }
        }
    } catch (erro) {
        console.error('Erro ao carregar estatísticas:', erro);
        exibirMensagem('mensagem', 'Erro ao carregar estatísticas!', 'erro');
    }
}

// ==================== INICIALIZAÇÃO ====================

/**
 * Inicializar todas as funcionalidades baseado na página atual
 */
document.addEventListener('DOMContentLoaded', () => {
    const caminho = window.location.pathname;
    
    // Login
    inicializarLogin();
    
    // Logout (em todas as páginas autenticadas)
    inicializarLogout();
    
    // Cadastro de filmes
    if (caminho.includes('cadastro.php')) {
        inicializarAvaliacaoEstrelas();
        inicializarCadastro();
    }
    
    // Listagem de filmes
    if (caminho.includes('index.php')) {
        inicializarFiltros();
        carregarFilmes();
    }
    
    // Estatísticas
    if (caminho.includes('estatisticas.php')) {
        carregarEstatisticas();
    }
});

