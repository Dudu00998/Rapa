<?php
session_start();
$id_usuario = $_SESSION['id_usuario'] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animais para Adoção</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css_imagens/procura.css">
    <link rel="stylesheet" href="css_imagens/rapa_bootstrap.css">
    <link rel="shortcut icon" href="css_imagens/images/favicon.png" type="image/x-icon">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(function () {
            const userId = <?php echo json_encode($id_usuario); ?>;

            function buscarAnimais() {
                const pesq = $('#pet_pesquisa').val();
                const sexo = $('.filtro_sexo').val();
                const fase = $('.filtro_fase').val();
                const status = $('#status').val();

                $.get('php/consulta.php', {
                    query: pesq,
                    sexo: sexo || '',
                    fase: fase || '',
                    status: status
                }).done(function (response) {
                    $('#resultados').html(response);
                }).fail(function () {
                    alert('Erro ao buscar');
                });
            }

            function fetchInteressados() {
                $.getJSON('php/buscar_interesses.php', function (response) {
                    let html = '';
                    if (response.error) {
                        html = `<div class="alert alert-danger">${response.error}</div>`;
                    } else if (response.length > 0) {
                        response.forEach(item => {
                            html += `
                            <div class="list-group-item d-flex justify-content-between align-items-start border-start border-rapa" id="interesse-${item.id_inter}">
                                <div>
                                    <h6 class="mb-1"><strong>${item.nome_usuario}</strong></h6>
                                    <p class="mb-1">
                                        Email: ${item.email_usuario} <br>
                                        Interesse em: <strong>${item.pet_nome}</strong> <br>
                                        Data: ${item.data_hora}
                                    </p>
                                </div>
                                <button class="btn btn-rapa btn-sm excluir" data-id="${item.id_inter}">Excluir</button>
                            </div>`;
                        });
                    } else {
                        html = '<div class="alert alert-info">Nenhum interessado encontrado.</div>';
                    }
                    $('#interessados-list').html(html);
                }).fail(function () {
                    $('#interessados-list').html('<div class="alert alert-danger">Erro ao buscar os interessados.</div>');
                });
            }

            function abrirModal(id) {
                $('#modal-conteudo').html('<p class="text-center my-4">Carregando informações do animal...</p>');
                $('#modal').fadeIn();

                $.getJSON('php/animal_detalhes.php', { id: id }, function (animal) {
                    if (animal.status === 'erro') {
                        alert(animal.mensagem);
                        fecharModal();
                        return;
                    }

                    const modalContent = `
                        <h2>Detalhes do Animal</h2>
                        <div class="foto_animal_modal text-center my-3">
                            <img src="animal_fotos/${animal.pet_foto}" alt="Imagem do animal" loading="lazy"
                                style="width: 100%; max-width: 300px; height: auto;">
                        </div>
                        <p><strong>Nome:</strong> ${animal.pet_nome}</p>
                        <p><strong>Espécie:</strong> ${animal.pet_especie}</p>
                        <p><strong>Sexo:</strong> ${animal.pet_sexo}</p>
                        <p><strong>Fase:</strong> ${animal.pet_fase}</p>
                        <p><strong>Descrição:</strong> ${animal.pet_desc}</p>

                        <h3 class="mt-4">Informações do Usuário</h3>
                        <p><strong>Nome:</strong> ${animal.nome_usuario}</p>
                        <button class="btn btn-primary mt-3" id="adotarBtn" data-pet-id="${animal.pet_id}">
                            <strong>Adotar</strong>
                        </button>
                    `;

                    $('#modal-conteudo').html(modalContent);
                }).fail(function () {
                    $('#modal-conteudo').html('<p class="text-danger">Erro ao buscar detalhes do animal.</p>');
                });
            }

            function fecharModal() {
                $('#modal').fadeOut();
            }

            // Eventos principais
            $('#pet_pesquisa, .filtro_sexo, .filtro_fase').on('input change', buscarAnimais);
            buscarAnimais();

            $('#usu_mensagens').on('click', function (e) {
                e.preventDefault();
                fetchInteressados();
                new bootstrap.Modal(document.getElementById('interessadosModal')).show();
            });

            $(document).on('click', '.excluir', function () {
                const interesse_id = $(this).data('id');
                $.post('php/excluir_interesse.php', { interesse_id }, function (response) {
                    if (response.status === 'sucesso') {
                        $(`#interesse-${interesse_id}`).fadeOut(300, function () {
                            $(this).remove();
                        });
                    } else {
                        alert(response.mensagem);
                    }
                }, 'json');
            });

            $(document).on('click', '#adotarBtn', function () {
                if (!userId) {
                    alert('Você precisa estar logado para demonstrar interesse.');
                    fecharModal();
                    return;
                }

                const petId = $(this).data('pet-id');
                $.post('php/usu_interesse.php', {
                    id_usuario: userId,
                    pet_id: petId
                }, function (response) {
                    if (response.status === 'success') {
                        alert('Você demonstrou interesse em adotar o animal!');
                        fecharModal();
                    } else {
                        alert('Erro ao registrar interesse: ' + (response.mensagem || 'Erro desconhecido.'));
                    }
                }, 'json').fail(function () {
                    alert('Erro ao enviar interesse.');
                });
            });

            // Expondo abrirModal no escopo global
            window.abrirModal = abrirModal;
            window.fecharModal = fecharModal;
        });
    </script>
</head>
<body class="text-light body-2">
    <header id="header_adotar" class="py-3 bg-success">
        <div class="icon-wrapper">
            <div>
                <a href="index.php" class="btn btn-outline-light">← Retornar</a>
            </div>
            <div class="icon-div" id="div-usu-mensagens">
                <a href="#" id="usu_mensagens">
                <img src="css_imagens/images/caixa_mensagens.png" alt="Mensagens" class="img-fluid icon-img">
                </a>
            </div>
            <div class="icon-div" id="div-usu-link">
                <a href="usuario.php" id="usu_link">
                <img src="css_imagens/images/conta_imagem.png" alt="Conta" class="img-fluid icon-img">
                </a>
            </div>
        </div>
        <h1 class="text-center text-white mt-1">Animais para Adoção</h1>
    </header>

    <!-- Modal -->
    <div id="modal" class="modal">
        <div class="modal-content p-4">
            <span class="fechar" onclick="fecharModal()">&times;</span>
            <div id="modal-conteudo"></div>
        </div>
    </div>

    <!-- Filtros -->
    <nav class="container my-4">
        <div class="d-flex flex-column align-items-center">
            <input type="text" id="pet_pesquisa" class="form-control mb-3" placeholder="Pesquisar animais...">
            <div class="d-flex justify-content-between w-100">
                <label for="filtro_sexo" class="text-black me-2 mb-0">Sexo</label>
                <select class="filtro_sexo form-select w-25 me-2" id="filtro_sexo">
                    <option value="">Sexo</option>
                    <option value="macho">Macho</option>
                    <option value="fêmea">Fêmea</option>
                </select>
                <label for="filtro_fase" class="text-black me-2 mb-0">Fase</label>
                <select class="filtro_fase form-select w-25" id="filtro_fase">
                    <option value="">Fase</option>
                    <option value="Filhote">Filhote</option>
                    <option value="Adoles_jovem">Jovem/Adolescente</option>
                    <option value="Adulto">Adulto</option>
                    <option value="Idulto">Idoso</option>
                </select>
            </div>
        </div>
    </nav>
    <input type="hidden" id="status" value="adocao">
    <div class="container">
        <div id="resultados" class="row">
            <!-- Resultados aparecem aqui -->
        </div>
    </div>
    <div class="modal fade" id="interessadosModal" tabindex="-1" aria-labelledby="interessadosModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header modal-header-rapa">
            <h5 class="modal-title text-white" id="interessadosModalLabel">Pessoas interessadas em seus Animais</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
            <div id="interessados-list" class="list-group"></div>
            </div>
        </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <footer class="bg-success p-3 text-center text-white">
        Desenvolvido por RAPA&copy; 2025
    </footer>
</body>
</html>
