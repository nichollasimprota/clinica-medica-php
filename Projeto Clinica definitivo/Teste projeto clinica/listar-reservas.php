<h1>Listar-Consultas</h1>
<?php
$sql = "SELECT * FROM reservas";

$res = $conn->query($sql);

$qtd = $res->num_rows;

if ($qtd > 0) {

  print "<p>Encontrou <b>$qtd</b> resultado(s)</p>";
  print "<table class='table table-bordered table-striped table-hover'>";
  print "<tr>";
  print "<th>#</th>";
  print "<th>Nome do paciente</th>";
  print "<th>Desejo Consultar com</th>";
  print "<th>Data da consulta</th>";
  print "<th>Horário</th>";
  print "<th>Ações</th>";
  print "</tr>";


  while ($row =  $res->fetch_object()) {
    print "<tr>";
    print "<td>" . $row->id_reservas . "</td>";
    print "<td>" . $row->nome_reservas . "</td>";
    print "<td>" . $row->nome_doutor . "</td>";
    print "<td>" . $row->dt_consulta . "</td>";
    print "<td>" . $row->hr_consulta . "</td>";
    print "<td>

              <button class='btn btn-success' onclick=\"location.href= 
            '?page=editar-reservas&id_reservas={$row->id_reservas}'; \">Editar</button>

             <button class='btn btn-danger' onclick=\"if(confirm('Tem certeza que deseja cancelar?')) { location.href=
                 '?page=salvar-reservas&acao=excluir&id_reservas={$row->id_reservas}'; }\">
                             Cancelar</button>
               </td>";
    print "</tr>";
  }
  print "</table>";
} else {
  print "<p>Não encotrou resultado</p>";
}
?>