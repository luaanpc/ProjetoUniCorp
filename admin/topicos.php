<!-- topicos.php -->
<?php
if (!isset($_GET['id'])) {
    die("Curso não especificado.");
}
$curso_id = intval($_GET['id']); // evita SQL Injection
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Tópicos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'menu_admin.php'; ?>

<div class="container mt-4">
    <h2>Tópicos do Curso <?= $curso_id ?></h2>
    <a href="cursos.php" class="btn btn-secondary mb-3">Voltar</a>

    <!-- Formulário -->
    <form id="formTopicos" class="mb-4">
        <div class="row g-2">
            <input type="hidden" id="curso_id" value="<?= $curso_id ?>">
            <div class="col-md-5">
                <input type="text" class="form-control" id="titulo" placeholder="Título do Tópico" required>
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control" id="ordem" placeholder="Ordem" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Salvar</button>
            </div>
        </div>
    </form>

    <div id="mensagem"></div>

    <!-- Tabela -->
    <table id="tabelaTopicos" class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Título</th>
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

    function carregarTopicos() {
        $.get(baseURL + "api/admin/topicos_listar.php", { curso_id: $('#curso_id').val() }, function(lista){
            const tbody = $('#tabelaTopicos tbody');
            tbody.empty();
            lista.forEach(t => {
                tbody.append(`
                    <tr>
                        <td>${t.id}</td>
                        <td>${t.titulo}</td>
                        <td>${t.ordem}</td>
                        <td>
                            <button class="btn btn-warning btn-sm" onclick="editarTopico('${t.id}', '${t.titulo}', '${t.ordem}')">Editar</button>
                            <button class="btn btn-danger btn-sm" onclick="excluirTopico('${t.id}')">Excluir</button>
                            <a href="conteudo.php?topico_id=${t.id}" class="btn btn-primary btn-sm">Conteúdo</a>
                        </td>
                    </tr>
                `);
            });
        }, 'json');
    }

    $('#formTopicos').on('submit', function(e){
        e.preventDefault();
        $.post(baseURL + "api/admin/topicos_adicionar.php", {
            curso_id: $('#curso_id').val(),
            titulo: $('#titulo').val(),
            ordem: $('#ordem').val()
        }, function(res) {
            $('#mensagem').html(`<div class="alert alert-${res.status == 'sucesso' ? 'success' : 'danger'}">${res.mensagem}</div>`);
            carregarTopicos();
            $('#formTopicos')[0].reset();
        }, 'json');
    });

    function excluirTopico(id) {
        if (confirm("Deseja excluir este tópico?")) {
            $.post(baseURL + "api/admin/topicos_excluir.php", {id}, function(res) {
                $('#mensagem').html(`<div class="alert alert-${res.status == 'sucesso' ? 'success' : 'danger'}">${res.mensagem}</div>`);
                carregarTopicos();
            }, 'json');
        }
    }

    function editarTopico(id, titulo, ordem) {
        $('#titulo').val(titulo);
        $('#ordem').val(ordem);

        $('#formTopicos').off('submit').on('submit', function(e) {
            e.preventDefault();
            $.post(baseURL + "api/admin/topicos_editar.php", {
                id,
                titulo: $('#titulo').val(),
                ordem: $('#ordem').val()
            }, function(res) {
                $('#mensagem').html(`<div class="alert alert-${res.status == 'sucesso' ? 'success' : 'danger'}">${res.mensagem}</div>`);
                carregarTopicos();
                $('#formTopicos')[0].reset();

                // volta para modo adicionar
                $('#formTopicos').off('submit').on('submit', function(e){
                    e.preventDefault();
                    $.post(baseURL + "api/admin/topicos_adicionar.php", {
                        curso_id: $('#curso_id').val(),
                        titulo: $('#titulo').val(),
                        ordem: $('#ordem').val()
                    }, function(res) {
                        $('#mensagem').html(`<div class="alert alert-${res.status == 'sucesso' ? 'success' : 'danger'}">${res.mensagem}</div>`);
                        carregarTopicos();
                        $('#formTopicos')[0].reset();
                    }, 'json');
                });
            }, 'json');
        });
    }

    $(document).ready(() => carregarTopicos());
</script>

</body>
</html>
