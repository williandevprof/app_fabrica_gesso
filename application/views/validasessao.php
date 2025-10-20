<?php

session_start();

// valida para o usuário não conseguir acessar o sistema sem passar pelo login
// verifica se existe uma sessão usuário, se não existir é porque não fez login 
// no sistema, dessa forma o php redireciona para a tela de login novamente
if (!$_SESSION['usuario']) {
    redirect('login');
    exit();
}
?>