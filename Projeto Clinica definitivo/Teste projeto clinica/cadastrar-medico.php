<h1>Cadastrar-Medicos</h1>
<form action="?page=salvar-medico" method="POST">
    <input type="hidden" name="acao" value="cadastrar">
    <div class="mb-3">
        <label>Nome
            <input type="text" name="nome_medico" class="form-control"
           placeholder="Dr Pedro">
        </label>
    </div>
    <div class="mb-3">
        <label>E-mail
            <input type="email" name="email_medico" class="form-control"
            placeholder="medico@gmail.com">
        </label>
    </div>
    <div class="mb-3">
        <label>Especialização
            <input type="text" name="espe_medico" class="form-control"
            placeholder="medico geral, cirurgião...">
        </label>
    </div>
    <div class="mb-3">
        <label>Telefone
            <input type="text" name="telefone_medico" class="form-control"
            pattern="\d{10,11}" placeholder="(xx) xxxxx-xxxx">
        </label>
    </div>
    <button type="submit" class="btn btn-primary">Enviar</button>
    </div>
</form>