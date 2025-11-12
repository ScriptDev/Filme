# 🚂 Deploy no Railway - Passo a Passo

## ✅ Código já está no GitHub!

Repositório: `git@github.com:ScriptDev/Filme.git`

---

## 🚀 Deploy no Railway (5 minutos)

### **Passo 1: Criar Conta**
1. Acesse: https://railway.app
2. Clique em "Start a New Project"
3. Faça login com **GitHub**

### **Passo 2: Conectar Repositório**
1. Clique em "Deploy from GitHub repo"
2. Selecione o repositório: **ScriptDev/Filme**
3. Railway vai detectar automaticamente que é PHP

### **Passo 3: Configurar Variáveis de Ambiente**
1. Vá em **Variables**
2. Adicione as variáveis (opcional, se quiser usar env vars):
   ```
   SUPABASE_URL=https://tmaanyawmmmyziqtnwdz.supabase.co
   SUPABASE_KEY=sua_chave_aqui
   ```

**OU** deixe como está no `config.php` (já configurado)

### **Passo 4: Configurar Banco de Dados**

**Opção A: Usar Supabase (Recomendado)**
- Já está configurado no código!
- Execute `setup.sql` no Supabase
- Pronto!

**Opção B: MySQL no Railway**
1. Clique em "New" → "Database" → "MySQL"
2. Railway cria automaticamente
3. Atualize `config.php` com as credenciais do Railway

### **Passo 5: Deploy Automático**
- Railway faz deploy automaticamente!
- Aguarde alguns minutos
- Você receberá uma URL: `seu-projeto.railway.app`

---

## 📋 Arquivos Importantes

✅ `Procfile` - Configurado para PHP  
✅ `composer.json` - Configurado  
✅ `.gitignore` - Configurado  
✅ `config.php` - Já tem Supabase configurado  

---

## 🔧 Se der Problema:

### **Erro: "No buildpack detected"**
- Railway detecta PHP automaticamente
- Se não detectar, adicione no Settings → Build Command:
  ```
  echo "PHP detected"
  ```

### **Erro: "Port not found"**
- O `Procfile` já está configurado
- Railway usa variável `$PORT` automaticamente

### **Erro de banco de dados**
- Verifique se executou `setup.sql` no Supabase
- Ou configure MySQL no Railway

---

## ✅ Checklist Final:

- [x] Código no GitHub
- [ ] Conta criada no Railway
- [ ] Repositório conectado
- [ ] Banco configurado (Supabase)
- [ ] Deploy feito
- [ ] Sistema funcionando online!

---

## 🎯 URL Final:

Após deploy, você terá:
```
https://seu-projeto.railway.app
```

**Pronto para usar!** 🚀

---

## 💡 Dica:

Railway oferece **$5 grátis** por mês, suficiente para projetos pequenos!

