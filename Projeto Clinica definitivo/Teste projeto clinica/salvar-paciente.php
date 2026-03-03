<?php
switch ($_REQUEST['acao']) {
    case 'cadastrar':
        $nome = $_POST['nome_paciente'];
        $email = $_POST['email_paciente'];
        $cpf = $_POST['cpf_paciente'];
        $endereco = $_POST['endereco_paciente'];
        $dt_nasce = $_POST['dt_nasc_paciente'];
        $telefone = $_POST['telefone_paciente'];

        $sql = "INSERT INTO paciente (nome_paciente, email_paciente, cpf_paciente, endereco_paciente,
        dt_nasc_paciente, telefone_paciente)
            VALUES('{$nome}','{$email}','{$cpf}',
            '{$endereco}','{$dt_nasce}','{$telefone}')";

        $res = $conn->query($sql);
        if ($res == true) {
            print "<script>alert('Cadastrou com sucesso!');</script>";
            print "<script>location.href='?page=listar-paciente';</script>";
        } else {
            print "<script>alert('Não cadastrou');</script>";
            print "<script>location.href='?page=listar-paciente';</script>";
        }
        break;

    case 'editar':
        $nome = $_POST['nome_paciente'];
        $email = $_POST['email_paciente'];
        $cpf = $_POST['cpf_paciente'];
        $endereco = $_POST['endereco_paciente'];
        $dt_nasce = $_POST['dt_nasc_paciente'];
        $telefone = $_POST['telefone_paciente'];

        $sql = "UPDATE paciente SET nome_paciente ='{$nome}', 
        email_paciente = '{$email}', cpf_paciente = '{$cpf}',
        endereco_paciente = '{$endereco}', dt_nasc_paciente = '{$dt_nasce}',
        telefone_paciente = '{$telefone}'
        WHERE id_paciente = " . $_REQUEST['id_paciente'];

        $res = $conn->query($sql);

        if ($res == true) {
            print "<script>alert('Editado com sucesso!'); </script>";
            print "<script>
            location.href= '?page=listar-paciente'; </script>";
        } else {
            print "<script>alert('Não foi Editado'); </script>";
            print "<script>
            location.href= '?page=listar-paciente'; </script>";
        }
        break;

    case 'excluir':

        $sql = "DELETE FROM paciente WHERE id_paciente=" . $_REQUEST['id_paciente'];

        $res = $conn->query($sql);

        if ($res == true) {
            print "<script>alert('Excluido com sucesso!'); </script>";
            print "<script>
            location.href= '?page=listar-paciente'; </script>";
        } else {
            print "<script>alert('Não foi Excluido'); </script>";
            print "<script>
            location.href= '?page=listar-paciente'; </script>";
        }
        break;
}
