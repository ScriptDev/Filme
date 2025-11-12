# 🌐 Configurar Sistema no 000webhost

## ✅ Status Atual:

- ✅ Conta criada no 000webhost
- ✅ Domínio: `filme.com.br`
- ⏳ Aguardando ativação (5 minutos)

---

## 🚀 Passo a Passo Completo:

### **Passo 1: Aguardar Ativação**

- Aguarde até 5 minutos
- Você receberá email quando estiver pronto
- Status mudará de "Awaiting activation" para "Active"

---

### **Passo 2: Acessar cPanel**

1. **Após ativação**, acesse: https://filme.com.br/cpanel
   - OU use o link que vem no email
2. **Faça login** com suas credenciais
3. Você verá o **cPanel** (painel de controle)

---

### **Passo 3: Criar Banco de Dados MySQL**

1. **No cPanel**, procure por **"MySQL Databases"** ou **"MySQL Database Wizard"**
2. **Crie um novo banco:**
   - Nome do banco: `avaliacao_filmes` (ou outro nome)
   - Clique em "Create Database"
3. **Crie um usuário:**
   - Username: `filme_user` (ou outro)
   - Senha: (crie uma senha forte)
   - Clique em "Create User"
4. **Conceda privilégios:**
   - Selecione o usuário e banco
   - Marque "ALL PRIVILEGES"
   - Clique em "Make Changes"
5. **Anote as credenciais:**
   - Host: `localhost` (geralmente)
   - Database: `seu_usuario_avaliacao_filmes`
   - Username: `seu_usuario_filme_user`
   - Password: `sua_senha`

---

### **Passo 4: Executar SQL**

1. **No cPanel**, procure por **"phpMyAdmin"**
2. **Clique em phpMyAdmin**
3. **Selecione seu banco** (à esquerda)
4. **Vá na aba "SQL"**
5. **Cole o conteúdo de `setup_mysql.sql`**
6. **Clique em "Go"** ou "Executar"
7. **Verifique** se as tabelas foram criadas:
   - `usuarios`
   - `filmes`

---

### **Passo 5: Fazer Upload dos Arquivos**

#### **Opção A: Via File Manager (Mais Fácil)**

1. **No cPanel**, procure por **"File Manager"**
2. **Navegue até:** `public_html` (pasta raiz do site)
3. **Delete** arquivos padrão se houver (index.html, etc.)
4. **Faça upload** de todos os arquivos do projeto:
   - Selecione todos os arquivos
   - Clique em "Upload"
   - Aguarde upload completo

#### **Opção B: Via FTP (Mais Rápido)**

1. **No cPanel**, procure por **"FTP Accounts"**
2. **Anote as credenciais FTP:**
   - Host: `files.000webhost.com`
   - Username: (seu usuário FTP)
   - Password: (sua senha FTP)
3. **Use um cliente FTP:**
   - FileZilla (grátis): https://filezilla-project.org/
   - WinSCP (Windows)
4. **Conecte** ao servidor
5. **Navegue até:** `/public_html`
6. **Faça upload** de todos os arquivos

---

### **Passo 6: Atualizar config.php**

1. **No File Manager**, abra `config.php`
2. **Edite** as configurações do MySQL:

```php
// MySQL Local (fallback)
define('MYSQL_HOST', 'localhost');
define('MYSQL_USER', 'seu_usuario_filme_user');  // ← Altere aqui
define('MYSQL_PASS', 'sua_senha');                // ← Altere aqui
define('MYSQL_DB', 'seu_usuario_avaliacao_filmes'); // ← Altere aqui
```

3. **Salve** o arquivo

---

### **Passo 7: Configurar Permissões**

1. **No File Manager**, selecione a pasta `api`
2. **Clique com botão direito** → "Change Permissions"
3. **Marque:** `755` (pastas) ou `644` (arquivos)
4. **Aplique** para todas as pastas

---

### **Passo 8: Testar o Sistema**

1. **Acesse:** https://filme.com.br
2. **Você deve ver** a tela de login
3. **Faça login:**
   - Usuário: `admin`
   - Senha: `admin123`

---

## 📋 Checklist Completo:

- [ ] Aguardar ativação do hosting
- [ ] Acessar cPanel
- [ ] Criar banco de dados MySQL
- [ ] Criar usuário do banco
- [ ] Executar `setup_mysql.sql` no phpMyAdmin
- [ ] Fazer upload de todos os arquivos
- [ ] Atualizar `config.php` com credenciais do banco
- [ ] Configurar permissões (se necessário)
- [ ] Testar sistema no navegador
- [ ] Fazer login e testar funcionalidades

---

## 🔧 Problemas Comuns:

### **Erro: "Database connection failed"**
- Verifique credenciais no `config.php`
- Confirme que o banco foi criado
- Verifique se o usuário tem permissões

### **Erro 404 ou página em branco**
- Verifique se arquivos estão em `public_html`
- Confirme que `index.php` existe
- Verifique permissões dos arquivos

### **Erro de permissão**
- Configure permissões: `755` para pastas, `644` para arquivos
- Use File Manager → Change Permissions

### **SSL não funciona**
- 000webhost oferece SSL grátis
- Pode levar algumas horas para ativar
- Acesse via `https://filme.com.br`

---

## 🎯 Estrutura de Pastas no Servidor:

```
public_html/
├── api/
├── assets/
├── includes/
├── views/
├── config.php
├── index.php
├── login.php
├── cadastro.php
└── estatisticas.php
```

**Todos os arquivos devem estar em `public_html`!**

---

## ✅ Após Configuração:

1. **Sistema funcionando:** https://filme.com.br
2. **Login:** admin / admin123
3. **Banco:** MySQL no 000webhost
4. **Supabase:** Fallback automático (se configurado)

---

## 💡 Dicas:

- ✅ Use File Manager para editar arquivos rapidamente
- ✅ phpMyAdmin para gerenciar banco de dados
- ✅ Mantenha backup regular (000webhost faz diariamente)
- ✅ SSL é ativado automaticamente

**Boa sorte com o deploy!** 🚀

