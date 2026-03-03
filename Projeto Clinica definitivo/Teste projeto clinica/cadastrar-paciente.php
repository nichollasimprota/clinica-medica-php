<h1>Cadastrar Pacientes</h1>

<form action="?page=salvar-paciente" method="POST">
    <input type="hidden" name="acao" value="cadastrar">
    
    <div class="mb-3">
        <label>Nome
            <input type="text" name="nome_paciente" class="form-control"
            placeholder="Carlos">
        </label>
    </div>
    
    <div class="mb-3">
        <label>E-mail
            <input type="email" name="email_paciente" class="form-control"
            placeholder="paciente@gmail.com">
        </label>
    </div>
    
    <div class="mb-3">
        <label>CPF
            <input type="text" name="cpf_paciente" class="form-control"
            placeholder="Não use (. ou -)">
        </label>
    </div>
    
    <div class="mb-3">
        <label>Endereço
            <input type="text" name="endereco_paciente" class="form-control"
            placeholder="Rua W3 Sul, casa 23...">
        </label>
    </div>
    
    <div class="mb-3">
        <label>Data de Nascimento
            <input type="date" name="dt_nasc_paciente" class="form-control">
        </label>
    </div>
    
    <div class="mb-3">
        <label>Telefone
            <input type="tel" name="telefone_paciente" class="form-control"
            pattern="\d{10,11}" placeholder="(xx) xxxxx-xxxx">
        </label>
    </div>
    
    <button type="submit" class="btn btn-primary">Enviar</button>
    
    </form>