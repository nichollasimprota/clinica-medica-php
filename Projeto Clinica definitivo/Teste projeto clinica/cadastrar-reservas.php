<h1>Cadastrar Consultas</h1>

<form action="?page=salvar-reservas" method="POST">
    <input type="hidden" name="acao" value="cadastrar">
    <div class="mb-3">
        <label>Nome do paciente
            <input type="text" name="nome_reservas" class="form-control">
        </label>
    </div>
    <div class="mb-3">
        <label>Desejo Consultar com
            <input type="text" name="nome_doutor" class="form-control">
        </label>
    </div>
    <div class="mb-3">
        <label>Data da consulta 
            <input type="date" name="dt_consulta" class="form-control">
        </label>
    </div>
    <div class="mb-3">
        <label>Horário
            <input type="time" name="hr_consulta" class="form-control">
        </label>
    </div>
    <div>
        <button type="submit" class="btn btn-primary">Enviar</button>
    </div>
</form>            