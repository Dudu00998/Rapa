<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>RAPA</title>
  <link rel="shortcut icon" href="css_imagens/images/favicon.png" type="image/x-icon" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="css_imagens/rapa_bootstrap.css" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="text-light body-2">

  <!-- Cabeçalho com ícones -->
  <header role="banner" class="header-rapa border-bottom py-2">
    <div class="container d-flex justify-content-end align-items-center icon-wrapper">
      <a href="#" id="usu_mensagens" class="icon-div" aria-label="Abrir mensagens de interessados">
        <img src="css_imagens/images/caixa_mensagens.png" class="icon-img" alt="Ícone de Mensagens" />
      </a>
      <a href="usuario.php" class="icon-div" aria-label="Ir para a conta do usuário">
        <img src="css_imagens/images/conta_imagem.png" class="icon-img" alt="Ícone da Conta" />
      </a>
    </div>

    <!-- Logotipo Responsivo -->
    <div class="text-center my-2">
      <img src="css_imagens/images/favicon.png" alt="Logotipo RAPA" class="favicon-lar img-fluid" role="img" />
    </div>

    <!-- Navegação -->
    <nav class="navbar navbar-expand-lg navbar-rapa mt-3 fs-5 py-2 px-3" role="navigation" aria-label="Menu principal">
      <div class="container">
        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navBarRapa" aria-controls="navBarRapa" aria-expanded="false" aria-label="Abrir menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-center" id="navBarRapa">
          <ul class="navbar-nav text-center">
            <li class="nav-item"><a class="nav-link text-light" href="index.php">Início</a></li>
            <li class="nav-item"><a class="nav-link text-light" href="about.html">O que é RAPA's?</a></li>
            <li class="nav-item"><a class="nav-link text-light" href="cad_animais.php">Cadastrar Animais</a></li>
            <li class="nav-item"><a class="nav-link text-light" href="desap_animais.html">Animais Desaparecidos</a></li>
            <li class="nav-item"><a class="nav-link text-light" href="animais_achados.php">Animais Encontrados</a></li>
            <li class="nav-item"><a class="nav-link text-light" href="adotar.php">Animais para Adoção</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <!-- Conteúdo principal -->
  <main role="main" class="container my-4 text-center img-logo">
    <img src="css_imagens/images/logo-site.jpeg" alt="Logo do site RAPA com animais" />
  </main>

  <!-- Footer fixo na base da tela -->
  <footer class="bg-success p-3 text-center text-white">
    Desenvolvido por RAPA&copy; 2025
  </footer>

  <!-- Modal de interessados -->
  <div class="modal fade" id="interessadosModal" tabindex="-1" aria-labelledby="interessadosModalLabel" aria-describedby="interessados-list" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header modal-header-rapa">
          <h5 class="modal-title text-white" id="interessadosModalLabel">Pessoas interessadas em seus Animais</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
        </div>
        <div class="modal-body">
          <div id="interessados-list" class="list-group" aria-live="polite" aria-atomic="true"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $(document).ready(function () {
      $('#usu_mensagens').on('click', function (e) {
        e.preventDefault();
        fetchInteressados();
        new bootstrap.Modal(document.getElementById('interessadosModal')).show();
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
              response.forEach(item => {
                html += `<div class="list-group-item d-flex justify-content-between align-items-start border-start border-rapa" id="interesse-${item.id_inter}">
                          <div>
                            <h6 class="mb-1"><strong>${item.nome_usuario}</strong></h6>
                            <p class="mb-1">
                              Email: ${item.email_usuario} <br>
                              Interesse em: <strong>${item.pet_nome}</strong> <br>
                              Data: ${item.data_hora}
                            </p>
                          </div>
                          <button class="btn btn-rapa btn-sm excluir" data-id="${item.id_inter}" aria-label="Excluir interesse de ${item.nome_usuario}">Excluir</button>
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
    });
  </script>
</body>
</html>