<?php
switch ($_REQUEST['acao']) {
    case 'cadastrar':
        $nome = $_POST['nome_reservas'];
        $doutor = $_POST['nome_doutor'];
        $dt_consulta = $_POST['dt_consulta'];
        $hr_consulta = $_POST['hr_consulta'];
      
        $sql = "INSERT INTO reservas (nome_reservas, nome_doutor, dt_consulta, hr_consulta)
            VALUES('{$nome}', '{$doutor}', '{$dt_consulta}', '{$hr_consulta}')";
        $res = $conn->query($sql);
        if ($res == true) {
            print "<script>alert('Consulta reservada com sucesso; Entraremos em contato!!');</script>";
            print "<script>location.href='?page=listar-reservas';</script>";
        } else {
            print "<script>alert('Não reservou!');</script>";
            print "<script>location.href='?page=listar-reservas';</script>";
        }
        break;

    case 'editar':
        $nome = $_POST['nome_reservas'];
        $doutor = $_POST['nome_doutor'];
        $dt_consulta = $_POST['dt_consulta'];
        $hr_consulta = $_POST['hr_consulta'];
    
        $sql = "UPDATE reservas SET nome_reservas ='{$nome}', nome_doutor = '{$doutor}', dt_consulta = '{$dt_consulta}', hr_consulta = '{$hr_consulta}'
        WHERE id_reservas = " . $_REQUEST['id_reservas'];

        $res = $conn->query($sql);

        if ($res == true) {
            print "<script>alert('Editado com sucesso!'); </script>";
            print "<script>
            location.href= '?page=listar-reservas'; </script>";
        } else {
            print "<script>alert('Não foi Editado'); </script>";
            print "<script>
            location.href= '?page=listar-reservas'; </script>";
        }
        break;

    case 'excluir':

        $sql = "DELETE FROM reservas WHERE id_reservas=" . $_REQUEST['id_reservas'];

        $res = $conn->query($sql);

        if ($res == true) {
            print "<script>alert('Consulta cancelada com sucesso!!'); </script>";
            print "<script>
            location.href= '?page=listar-reservas'; </script>";
        } else {
            print "<script>alert('Não foi Cancelada!'); </script>";
            print "<script>
            location.href= '?page=listar-reservas'; </script>";
        }
        break;
}
