# 📖 Explicação: HTML em Arquivos PHP

## 🤔 Por que HTML está em arquivos `.php`?

Os arquivos em `views/` têm extensão `.php` mas contêm **HTML puro**. Isso permite usar **variáveis dinâmicas** do PHP dentro do HTML.

---

## 🔄 Como Funciona o Fluxo:

### **1. Usuário acessa:** `http://localhost:8000/login.php`

### **2. Controlador (`login.php`):**
```php
<?php
require_once 'config.php';
require_once 'includes/funcoes.php';

if (verificarLogin()) {
    header('Location: index.php');
    exit;
}

include 'views/login.php';  // ← Inclui o template HTML
```

### **3. Template (`views/login.php`):**
```php
<?php 
// Configura variáveis para o template
$titulo = 'Login - Sistema de Avaliação de Filmes';
$mostrarHeader = false;
include __DIR__ . '/componentes/header.php';
?>

<!-- AQUI ESTÁ O HTML PURO! -->
<div class="login-box">
    <h1>🎬 Sistema de Avaliação de Filmes</h1>
    <h2>Login</h2>
    
    <form id="formLogin">
        <div class="form-group">
            <label for="usuario">Usuário:</label>
            <input type="text" id="usuario" name="usuario" required>
        </div>
        <!-- Mais HTML... -->
    </form>
</div>

<?php include __DIR__ . '/componentes/footer.php'; ?>
```

### **4. Componente (`views/componentes/header.php`):**
```php
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title><?php echo escapar($titulo); ?></title>  <!-- ← Variável PHP no HTML -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- HTML puro -->
</body>
</html>
```

### **5. Navegador recebe:**
```html
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Avaliação de Filmes</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-box">
        <h1>🎬 Sistema de Avaliação de Filmes</h1>
        <!-- HTML puro processado -->
    </div>
</body>
</html>
```

---

## ✅ Por que usar `.php` em vez de `.html`?

### **Vantagens:**

1. **Variáveis Dinâmicas:**
   ```php
   <title><?php echo $titulo; ?></title>
   <span>Olá, <?php echo obterUsuarioNome(); ?>!</span>
   ```

2. **Condicionais:**
   ```php
   <?php if ($mostrarHeader): ?>
       <header>...</header>
   <?php endif; ?>
   ```

3. **Loops:**
   ```php
   <?php foreach ($filmes as $filme): ?>
       <div><?php echo $filme['titulo']; ?></div>
   <?php endforeach; ?>
   ```

4. **Componentes Reutilizáveis:**
   ```php
   <?php include 'componentes/header.php'; ?>
   ```

---

## 📁 Estrutura Real:

```
views/
├── login.php          ← HTML + PHP (variáveis)
├── index.php          ← HTML + PHP (variáveis)
├── cadastro.php       ← HTML + PHP (variáveis)
└── componentes/
    ├── header.php     ← HTML puro (DOCTYPE, head, body)
    ├── menu.php       ← HTML puro (nav)
    └── footer.php     ← HTML puro (scripts, fechamento)
```

---

## 🎯 Resumo:

- ✅ **HTML está lá** - Todo o HTML está nos arquivos
- ✅ **Extensão `.php`** - Para poder usar variáveis PHP
- ✅ **Navegador recebe HTML puro** - PHP processa e envia HTML
- ✅ **Modular** - Componentes reutilizáveis

**É HTML normal, só que com "superpoderes" do PHP!** 🚀

