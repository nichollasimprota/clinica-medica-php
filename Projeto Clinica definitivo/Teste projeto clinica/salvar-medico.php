<?php
switch ($_REQUEST['acao']) {
    case 'cadastrar':
        $nome = $_POST['nome_medico'];
        $email = $_POST['email_medico'];
        $espe = $_POST['espe_medico'];
        $telefone = $_POST['telefone_medico'];

        $sql = "INSERT INTO medicos (nome_medico, email_medico, espe_medico, telefone_medico)
            VALUES('{$nome}','{$email}','{$espe}','{$telefone}')";
        $res = $conn->query($sql);
        if ($res == true) {
            print "<script>alert('Cadastrou com sucesso!');</script>";
            print "<script>location.href='?page=listar-medico';</script>";
        } else {
            print "<script>alert('Não cadastrou');</script>";
            print "<script>location.href='?page=listar-medico';</script>";
        }
        break;

    case 'editar':
        $nome = $_POST['nome_medico'];
        $email = $_POST['email_medico'];
        $espe = $_POST['espe_medico'];
        $telefone = $_POST['telefone_medico'];

        $sql = "UPDATE medicos SET nome_medico ='{$nome}', 
        email_medico = '{$email}', espe_medico = '{$espe}', telefone_medico = '{$telefone}'
        WHERE id_medico = " . $_REQUEST['id_medico'];

        $res = $conn->query($sql);

        if ($res == true) {
            print "<script>alert('Editado com sucesso!'); </script>";
            print "<script>
            location.href= '?page=listar-medico'; </script>";
        } else {
            print "<script>alert('Não foi Editado'); </script>";
            print "<script>
            location.heref= '?page=listar-medico'; </script>";
        }
        break;

    case 'excluir':

        $sql = "DELETE FROM medicos WHERE id_medico=" . $_REQUEST['id_medico'];

        $res = $conn->query($sql);

        if ($res == true) {
            print "<script>alert('Excluido com sucesso!'); </script>";
            print "<script>
            location.href= '?page=listar-medico'; </script>";
        } else {
            print "<script>alert('Não foi Excluido'); </script>";
            print "<script>
            location.heref= '?page=listar-medico'; </script>";
        }
        break;
}
