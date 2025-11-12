# 🚀 Guia de Deploy - Sistema PHP

## ❌ Por que não está executando?

**Problema:** PHP não está instalado no seu computador.

**Solução:**
1. Instale XAMPP: https://www.apachefriends.org/
2. Ou instale PHP standalone: https://windows.php.net/download/

---

## ⚠️ Vercel NÃO funciona com PHP!

### **Vercel suporta apenas:**
- ✅ Node.js / JavaScript
- ✅ React, Next.js, Vue
- ✅ Python (com limitações)
- ❌ **NÃO suporta PHP**

---

## ✅ Onde fazer deploy de PHP?

### **Opção 1: Railway (Recomendado - Grátis)**
```bash
1. Acesse: https://railway.app
2. Conecte seu GitHub
3. Crie novo projeto
4. Adicione: PHP + MySQL
5. Configure variáveis de ambiente
6. Deploy automático!
```

**Vantagens:**
- ✅ Grátis (com limites)
- ✅ Fácil de usar
- ✅ Suporta PHP nativo
- ✅ Banco de dados incluído

---

### **Opção 2: Render (Grátis)**
```bash
1. Acesse: https://render.com
2. Conecte GitHub
3. New → Web Service
4. Escolha: PHP
5. Configure e deploy!
```

**Vantagens:**
- ✅ Grátis (com limites)
- ✅ Suporta PHP
- ✅ Fácil configuração

---

### **Opção 3: Heroku (Pago agora)**
```bash
1. Acesse: https://heroku.com
2. Instale Heroku CLI
3. heroku create
4. git push heroku main
```

**Desvantagem:** Não é mais grátis

---

### **Opção 4: 000webhost (Grátis)**
```bash
1. Acesse: https://000webhost.com
2. Crie conta grátis
3. Faça upload via FTP
4. Configure banco de dados
```

**Vantagens:**
- ✅ Totalmente grátis
- ✅ Suporta PHP
- ✅ MySQL incluído

---

## 🎯 Recomendação para seu projeto:

### **Railway ou Render** (mais fácil)

**Passo a passo Railway:**

1. **Criar conta:**
   - Acesse: https://railway.app
   - Faça login com GitHub

2. **Criar projeto:**
   - Clique em "New Project"
   - Escolha "Deploy from GitHub repo"
   - Selecione seu repositório

3. **Configurar PHP:**
   - Railway detecta PHP automaticamente
   - Ou adicione `composer.json` (opcional)

4. **Configurar banco:**
   - Adicione serviço MySQL
   - Ou use Supabase (já configurado)

5. **Variáveis de ambiente:**
   ```
   SUPABASE_URL=seu_url
   SUPABASE_KEY=sua_chave
   ```

6. **Deploy:**
   - Railway faz deploy automático
   - URL será: `seu-projeto.railway.app`

---

## 📋 Arquivos necessários para deploy:

### **1. Criar `composer.json` (opcional):**
```json
{
    "name": "sistema-avaliacao-filmes",
    "require": {
        "php": ">=7.4"
    }
}
```

### **2. Criar `Procfile` (para Railway/Render):**
```
web: vendor/bin/heroku-php-apache2
```

Ou para PHP built-in:
```
web: php -S 0.0.0.0:$PORT
```

### **3. Criar `.gitignore`:**
```
vendor/
.env
*.log
```

---

## 🔧 Configuração para produção:

### **Atualizar `config.php`:**
```php
// Usar variáveis de ambiente
define('SUPABASE_URL', getenv('SUPABASE_URL') ?: 'https://...');
define('SUPABASE_KEY', getenv('SUPABASE_KEY') ?: '...');
```

---

## ✅ Resumo:

| Plataforma | PHP? | Grátis? | Fácil? |
|------------|------|---------|--------|
| **Vercel** | ❌ | ✅ | ✅ |
| **Railway** | ✅ | ✅ | ✅ |
| **Render** | ✅ | ✅ | ✅ |
| **Heroku** | ✅ | ❌ | ✅ |
| **000webhost** | ✅ | ✅ | ⚠️ |

**Para PHP: Use Railway ou Render!** 🚀

---

## 🎯 Próximos Passos:

1. ✅ Instalar PHP localmente (XAMPP) para testar
2. ✅ Criar conta no Railway ou Render
3. ✅ Fazer upload do código
4. ✅ Configurar banco de dados
5. ✅ Deploy!

