<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Tópicos de cursos #23</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Menu de Navegação do Admin -->
    <?php
        include 'menu_admin.php';
    ?>

    <div class="container mt-4">
        <h2>Gerenciar Tópicos de cursos #23</h2>
        <form id="form-cursos" class="mb-4">
            <div class="row g-2">
                <div class="col-md-6"><input type="text" class="form-control" id="tituloTopico" placeholder="Título do Tópico" require></div>
                <div class="col-md-4"><input type="text" class="form-control" id="ordem" placeholder="0" require></div>
                
                
                <div class="col-md-1"><button type="submit" class="btn btn-primary 2-100">Salvar</button></div>
            </div>
        </form>

        <div class="mensagem"></div>

        <table id="tabelaCursos" class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Ordem</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody></tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        const baseURL = "/2IDS/ProjetoUniCorp/";

        function carregarCursos() {
            $.get(baseURL + "api/admin/cursos_listar.php", function(lista){
                const tbody = $('#tabelaCursos tbody');
                tbody.empty();
                lista.forEach(u => {
                    tbody.append(`
                    <tr>
                        <td>${u.id}</td>
                        <td>${u.titulo}</td>
                        <td>${u.ordem}</td>
                        <td>${u.acoes}</td>
                        <td> 
                            <button class="btn btn-warning btn-sm" onclik="editarCurso(${u.id}, ${u.titulo}, ${u.ordem}, ${u.acoes})">Editar</button>
                            <button class="btn btn-danger btn-sm" onclik="excluirCurso(${u.id})">Excluir</button>
                            <button class="btn btn-primary btn-sm" onclik="topicosCurso(${u.id})">Tópicos</button>
                        </td>
                    </tr>`)
                });
            }, 'json');
        }

        $('#formCursos').on('submit', function(e){
            e.preventDefault();
            $.post(baseURL + "api/admin/cursos_adicionar.php", {
                Título: $('#titulo').val(),
                Ordem: $('#ordem').val(),
                Ações: $('#acoes').val()
            }, function(res) {
                $('#mensagem').html(`<div class="alert alert-${res.status=='sucesso'?'success':'danger'}">${res.mensagem}</div>`);
                carregarCursos();
                $('#formCuros')[0].reset();
            }, 'json');
        });

        function excluirCurso(id) {
            if(confirm("Deseja excluir esse curso?")){
                $.post(baseURL + "api/admin/cursos_excluir.php", {id}, function(res){
                    $('#mensagem').html(`<div class="alert alert-${res.status=='sucesso'?'success':'danger'}">${res.mensagem}</div>`);
                    carregarCursos();
                }, 'json');
            }
        }

        function editarCurso(id, nome, descricao, status){
            $('#nome').val(nome);
            $('#descricao').val(descricao);
            $('#status').val(status);
            $('#formCursos').off('submit').on('submit', function(e){
                e.preventDefault();
                $post(baseURL + "api/admin/cursos_editar.php", {
                    id,
                    nome: $('#nome').val(),
                    descricao: $('#descricao').val(),
                    status: $('#status').val()
                
                }, function(res){
                    $('#mensagem').html(`<div class="alert alert-${res.status=='sucesso'?'success':'danger'}">${res.mensagem}</div>`);
                    carregarCursos();
                    $('#formCursos')[0].reset();
                    $('#formCursos').off('submit').on('submit', function(e){
                        e.preventDefault();
                        $.post(baseURL + "api/admin/cursos_adicionar.php", {nome, descricao, status});
                    });
                }, 'json');
            });
        }

        function topicosCurso(id) {
            if(confirm("Deseja ver os tópicos desse curso?")){
                $.post(baseURL + "api/admin/cursos_topicos.php", {id}, function(res){
                    $('#mensagem').html(`<div class="alert alert-${res.status=='sucesso'?'success':'danger'}">${res.mensagem}</div>`);
                    carregarCursos();
                }, 'json');
            }
        }

        $(document).ready(() => carregarCursos());
    </script>

</body>
</html>