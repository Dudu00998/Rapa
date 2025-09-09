<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Animais Encontrados</title>
  <link rel="stylesheet" href="css_imagens/rapa_bootstrap.css" />
  <link rel="shortcut icon" href="css_imagens/images/favicon.ico" type="image/x-icon" />

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Bootstrap JS Bundle (Popper e Bootstrap JS juntos) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
  $(function () {
    // Buscar animais
    function buscarAnimais() {
      var pesq = $('#pet_pesquisa').val();
      var sexo = $('.filtro_sexo').val();
      var fase = $('.filtro_fase').val();
      var status = $('#status').val();

      $.ajax({
        url: 'php/consulta.php',
        type: 'GET',
        data: {
          query: pesq,
          sexo: sexo !== '' ? sexo : '',
          fase: fase !== '' ? fase : '',
          status: status
        },
        success: function (response) {
          $('#resultados').html(response);
        },
        error: function () {
          alert('Erro ao buscar');
        }
      });
    }

    buscarAnimais();

    $('#pet_pesquisa, .filtro_sexo, .filtro_fase').on('input change', buscarAnimais);

    // Função global para abrir modal e preencher conteúdo
    window.abrirModal = function (id) {
      $.ajax({
        url: 'php/animal_detalhes.php',
        method: 'GET',
        data: { id: id },
        dataType: 'json',
        success: function (response) {
          if (response.status === 'erro') {
            alert(response.mensagem);
            return;
          }

          $('#modal-conteudo').html(`
            <div class="foto_animal_modal text-center mb-3">
              <img src="../animal_fotos/${response.pet_foto}" alt="Imagem do animal" style="max-width: 300px; max-height: 300px; object-fit: cover;">
            </div>
            <p><strong>Nome:</strong> ${response.pet_nome}</p>
            <p><strong>Espécie:</strong> ${response.pet_especie}</p>
            <p><strong>Sexo:</strong> ${response.pet_sexo}</p>
            <p><strong>Fase:</strong> ${response.pet_fase}</p>
            <p><strong>Descrição:</strong> ${response.pet_desc}</p>
            <h3>Informações do Usuário</h3>
            <p><strong>Nome:</strong> ${response.nome_usuario}</p>
          `);

          // Inicializa e exibe o modal apenas aqui
          const modalEl = document.getElementById('modal');
          const bsModal = new bootstrap.Modal(modalEl);
          bsModal.show();
        },
        error: function () {
          alert('Erro ao buscar detalhes.');
        }
      });
    };

    // Modal Interessados
    $('#usu_mensagens').on('click', function (event) {
      event.preventDefault();
      fetchInteressados();
      const modalInteressados = new bootstrap.Modal(document.getElementById('interessadosModal'));
      modalInteressados.show();
    });

    function fetchInteressados() {
      $.ajax({
        url: 'php/buscar_interesses.php',
        type: 'GET',
        dataType: 'json',
        success: function (response) {
          let html = '';

          if (response.error) {
            html = `<div class="alert alert-danger">${response.error}</div>`;
          } else if (response.length > 0) {
            response.forEach(function (item) {
              html += `<div class="list-group-item d-flex justify-content-between align-items-start border-start border-rapa" id="interesse-${item.id_inter}">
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
        },
        error: function () {
          $('#interessados-list').html('<div class="alert alert-danger">Erro ao buscar os interessados.</div>');
        }
      });
    }

    $(document).on('click', '.excluir', function () {
      const interesse_id = $(this).data('id');
      $.ajax({
        url: 'php/excluir_interesse.php',
        type: 'POST',
        dataType: 'json',
        data: { interesse_id: interesse_id },
        success: function (response) {
          if (response.status === 'sucesso') {
            $(`#interesse-${interesse_id}`).fadeOut(300, function () {
              $(this).remove();
            });
          } else {
            alert(response.mensagem);
          }
        },
        error: function () {
          alert('Erro ao excluir interesse.');
        }
      });
    });
  });
</script>
</head>
<body class="text-light body-2">
  <header id="header_adotar" class="py-3 bg-success">
    <div class="icon-wrapper d-flex justify-content-between align-items-center px-3">
      <div>
        <a href="index.php" class="btn btn-outline-light">← Retornar</a>
      </div>
      <div class="d-flex gap-3">
        <div class="icon-div" id="div-usu-mensagens">
          <a href="#" id="usu_mensagens">
            <img src="css_imagens/images/caixa_mensagens.png" alt="Mensagens" class="img-fluid icon-img" />
          </a>
        </div>
        <div class="icon-div" id="div-usu-link">
          <a href="usuario.php" id="usu_link">
            <img src="css_imagens/images/conta_imagem.png" alt="Conta" class="img-fluid icon-img" />
          </a>
        </div>
      </div>
    </div>
    <h1 class="text-center text-white mt-1">Animais Encontrados</h1>
  </header>

  <!-- Modal de Detalhes -->
  <div id="modal" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content text-dark">
        <div class="modal-header">
          <h5 class="modal-title">Detalhes do Animal</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
        </div>
        <div id="modal-conteudo" class="modal-body"></div>
      </div>
    </div>
  </div>

  <!-- Modal Interessados -->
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

  <!-- Filtros de pesquisa -->
  <nav class="container my-4">
    <div class="d-flex flex-column align-items-center">
      <input
        type="text"
        name="pet_pesquisa"
        id="pet_pesquisa"
        class="form-control mb-3"
        placeholder="Pesquisar animais..."
      />
      <div class="d-flex justify-content-between w-100 align-items-center">
        <label for="filtro_sexo" class="text-black me-2 mb-0">Sexo</label>
        <select id="filtro_sexo" name="filtro_sexo" class="filtro_sexo form-select w-25 me-4">
          <option value="">Todos</option>
          <option value="macho">Macho</option>
          <option value="fêmea">Fêmea</option>
        </select>

        <label for="filtro_fase" class="text-black me-2 mb-0">Fase</label>
        <select id="filtro_fase" name="filtro_fase" class="filtro_fase form-select w-25">
          <option value="">Todas</option>
          <option value="Filhote">Filhote</option>
          <option value="Adoles_jovem">Jovem/Adolescente</option>
          <option value="Adulto">Adulto</option>
          <option value="Idulto">Idoso</option>
        </select>
      </div>
    </div>
  </nav>

  <input type="hidden" id="status" value="achado" />

  <div class="container">
    <div id="resultados" class="row">
      <!-- Resultados dos animais -->
    </div>
  </div>
  <footer class="bg-success p-3 text-center text-white">
    Desenvolvido por RAPA&copy; 2025
  </footer>
</body>
</html>