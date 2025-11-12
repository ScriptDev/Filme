# 🎬 Sistema de Avaliação de Filmes

Sistema web desenvolvido em PHP, HTML, CSS e JavaScript para cadastrar e avaliar filmes.

## 🚀 Como Executar Localmente

**⚠️ IMPORTANTE:** Você precisa ter PHP instalado!

### Opção 1: XAMPP (Recomendado)
1. Baixe e instale: https://www.apachefriends.org/
2. Copie a pasta para `C:\xampp\htdocs\`
3. Inicie Apache no XAMPP Control Panel
4. Acesse: `http://localhost/trabalho front/`

### Opção 2: EXECUTAR.bat
Duplo clique em `EXECUTAR.bat` (requer PHP instalado)

### Opção 3: Linha de Comando
```bash
php -S localhost:8000
```

## 🌐 Deploy (Colocar Online)

**⚠️ Vercel NÃO funciona com PHP!** Use:

- ✅ **000webhost** (Grátis, fácil): https://000webhost.com
- ✅ **Railway**: https://railway.app
- ✅ **Render**: https://render.com

**Para 000webhost:** Veja `000WEBHOST_SETUP.md` para guia completo!

## 🗄️ Configurar Banco de Dados

### Supabase (Recomendado)
1. Acesse https://supabase.com
2. Vá em SQL Editor
3. Execute o conteúdo de `setup.sql`

### MySQL Local (Fallback)
1. Instale XAMPP/WAMP
2. Execute `setup_mysql.sql` no phpMyAdmin

**O sistema usa Supabase primeiro, depois MySQL automaticamente!**

## 🔑 Login Padrão
- **Usuário:** admin
- **Senha:** admin123

## 📁 Estrutura do Projeto

```
trabalho front/
├── api/              # APIs (backend)
│   ├── auth.php
│   └── filmes.php
├── assets/          # CSS e JavaScript
│   ├── css/
│   └── js/
├── includes/         # Funções auxiliares
│   └── funcoes.php
├── views/           # Templates HTML
│   ├── componentes/ # Header, Menu, Footer
│   ├── login.php
│   ├── index.php
│   ├── cadastro.php
│   └── estatisticas.php
├── config.php       # Configurações
├── login.php        # Controlador
├── index.php        # Controlador
├── cadastro.php     # Controlador
└── estatisticas.php # Controlador
```

## ✨ Funcionalidades

- ✅ Login/Logout
- ✅ Cadastro de filmes
- ✅ Avaliação por estrelas (1-5)
- ✅ Listagem com filtros e ordenação
- ✅ Estatísticas (média, total, por gênero)
- ✅ Design responsivo
- ✅ Validações client-side e server-side

## 👥 Equipe
Thiago Nobre, Leônidas, Marcelo, Douglas, Luan, Juan, Samuel

## 📅 Data de Entrega
18/11/2025
