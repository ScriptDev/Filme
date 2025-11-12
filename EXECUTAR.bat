@echo off
echo ========================================
echo Sistema de Avaliacao de Filmes
echo ========================================
echo.

REM Verificar se PHP esta instalado
where php >nul 2>&1
if %ERRORLEVEL% NEQ 0 (
    echo [ERRO] PHP nao encontrado!
    echo.
    echo Por favor, instale o PHP ou configure o PATH.
    echo.
    echo Opcoes:
    echo 1. Instalar XAMPP: https://www.apachefriends.org/
    echo 2. Instalar PHP standalone: https://windows.php.net/download/
    echo.
    echo Se ja tiver instalado, adicione ao PATH do Windows.
    echo.
    pause
    exit /b 1
)

echo [OK] PHP encontrado!
echo.
echo Iniciando servidor na porta 8000...
echo.
echo Acesse: http://localhost:8000
echo.
echo Pressione Ctrl+C para parar o servidor.
echo.

cd /d "%~dp0"
php -S localhost:8000

pause

