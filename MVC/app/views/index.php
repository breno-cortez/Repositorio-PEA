<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- 👈 ESSENCIAL -->
    <title>Agenda Escolar MVC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../public/resources/style.css">
</head>
<body class="body">
<div class="container-fluid py-4 px-3 px-md-5">
    <h1 class="text-center mb-4">Agenda de Atividades Escolares (PEA)</h1>
<head>
<div class="card p-4 shadow-sm mb-4">
    <h4 class="text-center mb-4">Adicionar Nova Tarefa</h4>
    <form method="POST" class="row g-3 form-row-vr">
        <div class="col-6 col-md-3">
            <label class="form-label">Dia</label>
            <input type="number" name="dia" class="form-control" min="1" max="31" required>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label">Mês</label>
            <input type="number" name="mes" class="form-control" min="1" max="12" required>
        </div>
        <div class="col-12 col-md-3">
            <label class="form-label">Ano</label>
            <input type="number" name="ano" class="form-control" min="2025" required>
        </div>
        
        <!-- Matéria -->
        <div class="col-12 col-md-3">
            <label class="form-label">Matéria</label>
            <select name="materia" class="form-control" required>
                <option value="">Selecione...</option>
                <option value="Matemática">Matemática</option>
                <option value="Português">Português</option>
                <option value="História">História</option>
                <option value="Geografia">Geografia</option>
                <option value="Inglês">Inglês</option>
            </select>
        </div>

        <!-- Tipo: Atividade ou Prova -->
        <div class="col-12 col-md-3">
            <label class="form-label">Atividade/Prova</label>
            <select name="tipo" class="form-control" required>
                <option value="">Selecione...</option>
                <option value="Atividade">Atividade</option>
                <option value="Prova">Prova</option>
            </select>
        </div>

        <!-- Botão principal -->
        <div class="col-12 text-center mt-3">
            <button type="submit" class="btn btn-dark px-5 py-2 w-100 w-md-auto">Adicionar Tarefa</button>
        </div>

        <!-- Botões lado a lado -->
        <div class="col-12 d-flex justify-content-center gap-3 mt-3">
            <button type="button" class="btn btn-dark px-5 py-2">Cadastrar Turma</button>
            <button type="button" class="btn btn-dark px-5 py-2">Cadastrar Disciplina</button>
        </div>
    </form>
</div>

<div class="card p-3 shadow-sm">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3">
        <h4 class="mb-2 mb-md-0 text-center text-md-start">📅 Lista de Tarefas</h4>
        <small class="text-muted">Total: <?= count($tarefas) ?> tarefa(s)</small>
    </div>

    <div class="table-responsive">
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
                <?php foreach ($tarefas as $tarefa): ?>
                <tr>
                    <td><?= htmlspecialchars($tarefa['dia']) ?></td>
                    <td><?= htmlspecialchars($tarefa['mes']) ?></td>
                    <td><?= htmlspecialchars($tarefa['ano']) ?></td>
                    <td><?= htmlspecialchars($tarefa['materia']) ?></td>
                    <td><?= htmlspecialchars($tarefa['tipo']) ?></td>
                    <td class="text-center">
                        <form method="POST" action="/" style="display:inline;">
                            <input type="hidden" name="excluir" value="<?= $tarefa['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i> Excluir
                            </button>
                        </form>
                    </td>

                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>