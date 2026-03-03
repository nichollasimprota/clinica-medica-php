<h1>Editar-Consultas</h1>
<?php

$sql = "SELECT * FROM reservas WHERE id_reservas=".$_REQUEST['id_reservas'];

$res= $conn -> query($sql);

$row = $res->fetch_object();
?>
<form action="?page=salvar-reservas" method="POST">
    <input type="hidden" name="acao" value="editar">
    <input type="hidden" name="id_reservas" value="<?php print $row->id_reservas?>">
    <div class="mb-3">

        <label>Nome do paciente
         <input type="text" name="nome_reservas" class="form-control"
        value="<?php print $row->nome_reservas; ?>">
        </label>
        <div>
            <div class="mb-3">
        
        <label>Desejo consultar com
         <input type="text" name="nome_doutor" class="form-control"
        value="<?php print $row->nome_doutor; ?>">
        </label>
        <div class="mb-3">

        <label>Data da consulta
         <input type="date" name="dt_consulta" class="form-control"
        value="<?php print $row->dt_consulta; ?>">
        </label>
        <div class="mb-3">

        <label>Horário
         <input type="time" name="hr_consulta" class="form-control"
        value="<?php print substr($row->hr_consulta, 0, 5); ?>">
        </label>
        <div>
        <button type="submit" class="btn btn-primary">Enviar</button>
    </div>
    </div>
</form>