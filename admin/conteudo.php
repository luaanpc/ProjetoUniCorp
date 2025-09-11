<!-- conteudos.php -->
<?php
if (!isset($_GET['topico_id'])) {
    die("Tópico não especificado.");
}

$topico_id = intval($_GET['topico_id']);

// Conexão
include '../db/conexao.php';

// Busca o curso_id correspondente ao tópico
$sql = "SELECT curso_id, titulo FROM topicos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $topico_id);
$stmt->execute();
$result = $stmt->get_result();
$topico = $result->fetch_assoc();

if (!$topico) {
    die("Tópico não encontrado.");
}

$curso_id = $topico['curso_id'];
$topico_titulo = $topico['titulo'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conteúdos do Tópico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'menu_admin.php'; ?>

<div class="container mt-4">
    <h2>Conteúdos do Tópico: <?= htmlspecialchars($topico_titulo) ?></h2>
    <a href="topicos.php?id=<?= $curso_id ?>" class="btn btn-secondary mb-3">Voltar</a>

    <!-- Formulário -->
    <form id="formConteudos" class="mb-4">
        <div class="row g-2">
            <input type="hidden" id="topico_id" value="<?= $topico_id ?>">
            <div class="col-md-2">
                <select id="tipo" class="form-select" required>
                    <option value="texto">Texto</option>
                    <option value="video">Vídeo</option>
                </select>
            </div>
            <div class="col-md-6">
                <input type="text" class="form-control" id="conteudo" placeholder="Conteúdo (texto ou URL do vídeo)" required>
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control" id="ordem" placeholder="Ordem" value="0" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Salvar</button>
            </div>
        </div>
    </form>

    <div id="mensagem"></div>

    <!-- Tabela -->
    <table id="tabelaConteudos" class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>Conteúdo</th>
                <th>Ordem</th>
                <th>Ação</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
const baseURL = "/2IDS/ProjetoUniCorp/";

function carregarConteudos() {
    $.get(baseURL + "api/admin/conteudos_listar.php", { topico_id: $('#topico_id').val() }, function(lista) {
        const tbody = $('#tabelaConteudos tbody');
        tbody.empty();
        lista.forEach(c => {
            tbody.append(`
                <tr>
                    <td>${c.id}</td>
                    <td>${c.tipo}</td>
                    <td>${c.conteudo}</td>
                    <td>${c.ordem}</td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="editarConteudo('${c.id}', '${c.tipo}', '${c.conteudo}', '${c.ordem}')">Editar</button>
                        <button class="btn btn-danger btn-sm" onclick="excluirConteudo('${c.id}')">Excluir</button>
                    </td>
                </tr>
            `);
        });
    }, 'json');
}

$('#formConteudos').on('submit', function(e){
    e.preventDefault();
    $.post(baseURL + "api/admin/conteudos_adicionar.php", {
        topico_id: $('#topico_id').val(),
        tipo: $('#tipo').val(),
        conteudo: $('#conteudo').val(),
        ordem: $('#ordem').val()
    }, function(res) {
        $('#mensagem').html(`<div class="alert alert-${res.status == 'sucesso' ? 'success' : 'danger'}">${res.mensagem}</div>`);
        carregarConteudos();
        $('#formConteudos')[0].reset();
    }, 'json');
});

function excluirConteudo(id) {
    if(confirm("Deseja excluir este conteúdo?")) {
        $.post(baseURL + "api/admin/conteudos_excluir.php", { id }, function(res) {
            $('#mensagem').html(`<div class="alert alert-${res.status == 'sucesso' ? 'success' : 'danger'}">${res.mensagem}</div>`);
            carregarConteudos();
        }, 'json');
    }
}

function editarConteudo(id, tipo, conteudo, ordem) {
    $('#tipo').val(tipo);
    $('#conteudo').val(conteudo);
    $('#ordem').val(ordem);

    $('#formConteudos').off('submit').on('submit', function(e) {
        e.preventDefault();
        $.post(baseURL + "api/admin/conteudos_editar.php", {
            id,
            tipo: $('#tipo').val(),
            conteudo: $('#conteudo').val(),
            ordem: $('#ordem').val()
        }, function(res) {
            $('#mensagem').html(`<div class="alert alert-${res.status == 'sucesso' ? 'success' : 'danger'}">${res.mensagem}</div>`);
            carregarConteudos();
            $('#formConteudos')[0].reset();

            // volta para modo adicionar
            $('#formConteudos').off('submit').on('submit', function(e){
                e.preventDefault();
                $.post(baseURL + "api/admin/conteudos_adicionar.php", {
                    topico_id: $('#topico_id').val(),
                    tipo: $('#tipo').val(),
                    conteudo: $('#conteudo').val(),
                    ordem: $('#ordem').val()
                }, function(res) {
                    $('#mensagem').html(`<div class="alert alert-${res.status == 'sucesso' ? 'success' : 'danger'}">${res.mensagem}</div>`);
                    carregarConteudos();
                    $('#formConteudos')[0].reset();
                }, 'json');
            });
        }, 'json');
    });
}

$(document).ready(() => carregarConteudos());
</script>

</body>
</html>
