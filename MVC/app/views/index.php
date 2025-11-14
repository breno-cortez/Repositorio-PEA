<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $titulo?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="body bg-dark">
<div class="container-fluid py-4 px-3 px-md-5">
    <h1 class="text-center mb-4">Agenda de Atividades Escolares (PEA)</h1>
    <!-- Professor -->
    <div class="card p-4 shadow-sm mb-4">
        <h4 class="text-center mb-4">Adicionar Nova Tarefa</h4>
        <form method="POST" class="row g-3 justify-content-center" action="/cadastrar">
            <!-- Nome -->
            <div class="col-12 col-md-3 d-flex flex-column align-items-center">
                <label class="form-label text-center" for="nome">Nome</label>
                <input type="text" name="nome" id="nome" class="form-control" required>
            </div>

            <!-- Data -->
            <div class="col-12 col-md-2 d-flex flex-column align-items-center">
                <label class="form-label text-center" for="data">Data</label>
                <input type="date" name="data" id="data" class="form-control" required>
            </div>

            <!-- Hora -->
            <div class="col-12 col-md-2 d-flex flex-column align-items-center">
                <label class="form-label text-center" for="hora">Hora</label>
                <input type="time" name="hora" id="hora" class="form-control" step="60" required>
            </div>

            <!-- Sala -->
            <div class="col-12 col-md-2 d-flex flex-column align-items-center">
                <label class="form-label text-center" for="sala">Sala</label>
                <input type="text" name="sala" id="sala" class="form-control" required>
            </div>

            <!-- Disciplinas -->
            <div class="col-12 col-md-2 d-flex flex-column align-items-center">
                <label class="form-label text-center" for="disciplina">Disciplina</label>
                <select name="disciplina" id="disciplina" class="form-control" required>
                    <option value="">Selecione...</option>
                    <option value="Matemática">Matemática</option>
                    <option value="Português">Português</option>
                    <option value="História">História</option>
                    <option value="Geografia">Geografia</option>
                    <option value="Inglês">Inglês</option>
                </select>
            </div>

            <div class="col-12 text-center mt-3">
                <button type="submit" class="btn btn-dark px-5 py-2 w-100 w-md-auto">Adicionar Tarefa</button>
            </div>
        </form>
            <!-- Coordenador -->
        <div class="col-12 d-flex justify-content-center gap-3 mt-3">
            <button type="button" class="btn btn-dark px-5 py-2 rounded-2">Cadastrar Turma</button>
            <button type="button" class="btn btn-dark px-5 py-2 rounded-2">Cadastrar Disciplina</button>
        </div>
    </div>

    <div class="card p-3 shadow-sm">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3">
        <h4 class="mb-2 mb-md-0 text-center text-md-start">Lista de Tarefas</h4>
        <!-- Adicionar contador de quantidade de tarefas pela frente -->
    </div>

    <div class="table-responsive rounded-1">
        <table class="table table-striped table-hover align-middle table-vr">
            <thead class="table-header-dark">
                <tr>
                    <th>Dia</th>
                    <th>Mês</th>
                    <th>Ano</th>
                    <th>Matéria</th>
                    <th>Atividade/Prova</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <!-- Adicionar select das atividades -->
            </tbody>
        </table>
    </div>
</div>

</body>
</html>