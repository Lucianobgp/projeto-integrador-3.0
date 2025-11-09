<?php
// CRÍTICO: Iniciar sessão para manipular (embora index.php já o faça, é mais seguro)
session_start();

// matar as variáveis de sessao
unset($_SESSION['email']);
unset($_SESSION['logado']); 
unset($_SESSION['id_cad_usuario']);

// destruir a sessão
session_destroy();

// redirecionar para o login usando o Front Controller (index.php)
header("location: index.php?pagina=login");

// CRÍTICO: Interromper o script
exit;