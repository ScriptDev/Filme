# 👁️ Exemplo Visual: HTML em PHP

## 📄 O que você vê no código:

### **Arquivo: `views/login.php`**
```php
<?php 
$titulo = 'Login';
include 'componentes/header.php';
?>

<div class="login-box">
    <h1>🎬 Sistema de Avaliação de Filmes</h1>
    <form id="formLogin">
        <input type="text" id="usuario" required>
        <button type="submit">Entrar</button>
    </form>
</div>

<?php include 'componentes/footer.php'; ?>
```

---

## 🌐 O que o navegador recebe (HTML puro):

```html
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="login-box">
            <h1>🎬 Sistema de Avaliação de Filmes</h1>
            <form id="formLogin">
                <input type="text" id="usuario" required>
                <button type="submit">Entrar</button>
            </form>
        </div>
    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>
```

---

## 🔄 Processo Completo:

```
1. Usuário acessa: login.php
   ↓
2. PHP processa o controlador
   ↓
3. PHP inclui views/login.php
   ↓
4. PHP processa variáveis e includes
   ↓
5. PHP gera HTML puro
   ↓
6. Navegador recebe HTML puro
   ↓
7. Navegador renderiza a página
```

---

## 💡 Analogia Simples:

**É como uma receita de bolo:**

- **Arquivo `.php`** = Receita com ingredientes variáveis
- **PHP processa** = Mistura os ingredientes
- **HTML final** = Bolo pronto (só HTML puro)
- **Navegador** = Come o bolo (renderiza)

---

## ✅ Conclusão:

- **HTML está lá** ✅
- **Extensão `.php`** = Permite variáveis dinâmicas
- **Navegador recebe HTML puro** ✅
- **Sistema funciona normalmente** ✅

**Não é "HTML em PHP", é "HTML com PHP para dinamismo"!** 🎯

