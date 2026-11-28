<?php
session_start();
include 'classes/contatos.class.php';
include 'classes/usuarios.class.php';

if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

$contato = new Contatos();
$usuario = new Usuarios();
$usuario->setUsuario($_SESSION['logado']);
/*$aniversariantes = $contato->buscarAniversarianteDoDia();
$aniversariantesJson = json_encode($aniversariantes);*/
?>
<h1>Agenda Senac</h1>
<!--<script src="https://jsdelivr.net"></script>-->
<hr>
<?php if ($usuario->temPermissao("add")): ?>
    <button><a href="adicionarContato.php">ADICIONAR</a></button>
<?php endif; ?>
<?php if ($usuario->temPermissao("super")): ?>
    <button><a href="gestaoUsuarios.php">GESTÃO DE USUÁRIOS</a></button>
<?php endif; ?>
<button><a href="sair.php">SAIR</a></button>
<br><br>
<table border="1" width="100%">
    <tr>
        <th>ID</th>
        <th>NOME</th>
        <th>TELEFONE</th>
        <th>EMAIL</th>
        <th>ENDEREÇO</th>
        <th>INFORMAÇÕES</th>
        <th>GRUPO</th>
        <th>NASCIMENTO</th>
        <th>PROFISSÃO</th>
        <th>FOTO</th>
        <th>STATUS</th>
        <th>AÇÕES</th>
    </tr>
    <?php
    $lista = $contato->getFoto();
    foreach ($lista as $item):
    ?>
        <tbody>
            <tr>
                <td><?php echo $item['id'] ?></td>
                <td><?php echo $item['nome'] ?></td>
                <td><?php echo $item['telefone'] ?></td>
                <td><?php echo $item['email'] ?></td>
                <td><?php echo $item['endereco'] ?></td>
                <td><?php echo $item['informacoes'] ?></td>
                <td><?php echo $item['grupo'] ?></td>
                <td><?php echo $item['dt_nasc'] ?></td>
                <td><?php echo $item['profissao'] ?></td>
                <td>
                    <?php if (!empty($item['url'])): ?>
                        <img src="img/contatos/<?php echo $item['url']; ?>" height="50px" border="0">
                    <?php else: ?>
                        <img src="img/default.png" height="50px" border="0">
                    <?php endif; ?>
                </td>
                <td><?php echo $item['status'] ?></td>
                <td>
                    <?php if ($usuario->temPermissao("edit")): ?>
                        <a href="editarContato.php?id=<?php echo $item['id']; ?>">EDITAR</a>
                    <?php endif; ?>
                    <?php if ($usuario->temPermissao("del")): ?>
                        <a href="excluirContato.php?id=<?php echo $item['id'] ?>" onclick="return confirm('Você tem certeza que quer excluir este contato?')"> | EXCLUIR</a>
                    <?php endif; ?>
                </td>
            </tr>
        </tbody>

    <?php
    endforeach;
    ?>
</table>

<script>
    const aniversariantes = <?php echo $aniversariantesJson; ?>;
    console.log(aniversariantes);
    if (aniversariantes.length > 0) {
        const nomes = aniversariantes.map(contato => contato.nome).join('<br>, ');
        Swal.fire({
            title: 'Aniversariantes do dia!',
            html: nomes,
            icon: 'info',
            confirmButtonText: 'Oba, vou dar os parabéns!'
        });
    }
</script>