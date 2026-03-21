<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width-device-width, initial-scale-1.0">
        <title>Listagem de usuários</title>
<link rel="stylesheet" href="dash1.css">
<link rel="stylesheet" href="dash.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">   
    </head>
<body>
    <div class="dashboard-container">
     <nav>
        <ul>
        <li><a href="dashboard.php">Início</a></li>
        <li><a href="usuarios.php">Usuários</a></li>    
        <li><a href="https://www.amazon.com.br/s?k=drone+na+amazon&adgrpid=1150089822158412&hvadid=71880780435441&hvbmt=be&hvdev=c&hvlocphy=147192&hvnetw=o&hvqmt=e&hvtargid=kwd-71881132395247%3Aloc-20&hydadcr=5625_13210264&mcid=b8063c5493cb356e8a28db3b5d792752&tag=msndesktopsta-20&ref=pd_sl_2r5xeargat_e">Produtos</a></li>
        </ul>
        <div class="perfil-usuario">
            <img src="https://ui-avatars.com/api/?name=Bruno+Dezan&background=008080&color=fff" alt="Avatar">
            <span>Bruno Dezan</span>
        </div>
        </nav>
    <main>
    <div class="header-content">
        <h2> Gestão de Usuários</h2>
        <p>Visualize e gerencie as permissões dos usuários do sistema.</p>
</div>
<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th> 
                <th>E-mail</th> 
                <th>Acesso</th> 
                <th>Status</th> 
                <th>Ações</th> 
            </tr>
</thead>
<tbody>
    <tr>
        <td>01</td>
        <td>Eric Freitas</td>
        <td>eric@unifev.edu.br</td>
        <td>Administador</td>
        <td><span class="badge ativo">Ativo</span></td>
        <td><buttom class="btn-icon"><i class="fa-solid fa-pen-to-square"></i></button></td>
</tr>
<tr>
    <td>02</td>
    <td>Ana Souza</td>
    <td>ana.souza@email.com</td>
    <td>Editor</td>
    <td><span class="badge ativo">Ativo</span></td>
    <td><buttom class="btn-icon"><i class="fa-solid fa-pen-to-square"></i></button></td>
</tr>
<tr>
    <td>03</td>
    <td>Carlos Lima</td>
    <td>carlos.lima@servidor.com</td>
    <td>Usuário</td>
    <td><span class="badge ativo">Inativo</span></td>
    <td><buttom class="btn-icon"><i class="fa-solid fa-pen-to-square"></i></button></td>
</tr>

</tbody>
</table>
</main>
</div>
<?php include 'rodape.php';?>
</body>
</html>



