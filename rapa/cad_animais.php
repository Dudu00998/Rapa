<?php
session_start();

if (!isset($_SESSION['id_usuario']) || !is_numeric($_SESSION['id_usuario'])) {
    header('Location: login.html');
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>RAPA - Cadastrar Animais</title>

    <!-- Bootstrap CSS + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link rel="stylesheet" href="css_imagens/rapa_bootstrap.css" />
    <link rel="shortcut icon" href="css_imagens/images/favicon.png" type="image/x-icon" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  </head>

  <body class="text-white body-2">
    <header id="header_adotar" class="py-3 bg-success">
      <div class="icon-wrapper">
        <div>
          <a href="index.php" class="btn btn-outline-light">← Retornar</a>
        </div>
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
      <h1 class="text-center text-white mt-1">Animais Desaparecidos</h1>
    </header>

    <main class="container-fluid px-5 py-4">
      <form id="form" method="post" enctype="multipart/form-data" class="row g-4">
        <!-- Coluna esquerda -->
        <div class="col-md-6">
          <div class="mb-3">
            <label for="pet_nome" class="form-label text-black">Nome:</label>
            <input type="text" name="pet_nome" id="pet_nome" class="form-control" required />
          </div>

          <div class="mb-3">
            <label for="pet_especie" class="form-label text-black">Espécie do Animal:</label>
            <select name="pet_especie" id="pet_especie" required>
              <option value="canino">Canino</option>
              <option value="felino">Felino</option>
              <option value="equinos">Equinos</option>
              <option value="bovídeos">Bovíno</option>
              <option value="peixe">Peixe</option>
              <option value="ave">Ave</option>
              <option value="boidae">Boidae (jibóias)</option>
              <option value="leporidae">Leporidae (Lebre/Coelho)</option>
              <option value="Suidae">Suidae(Porco)</option>
            </select>
          </div>

          <fieldset class="mb-3 text-black">
            <legend class="col-form-label pt-0">Sexo:</legend>
            <div class="form-check form-check-inline">
              <input
                class="form-check-input"
                type="radio"
                name="pet_sexo"
                id="pet_macho"
                value="macho"
                required
              />
              <label class="form-check-label" for="pet_macho">Macho</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="pet_sexo" id="pet_femea" value="fêmea" />
              <label class="form-check-label" for="pet_femea">Fêmea</label>
            </div>
          </fieldset>

          <div class="mb-3">
            <label for="pet_fase" class="form-label text-black">Seu animal é:</label>
            <select name="pet_fase" id="pet_fase" class="form-select" required>
              <option value="">Selecione...</option>
              <option value="Filhote">Filhote</option>
              <option value="Jovem">Adolescente/Jovem</option>
              <option value="Adulto">Adulto</option>
              <option value="Idoso">Idoso</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="pet_status" class="form-label text-black">Status:</label>
            <select name="pet_status" id="pet_status" class="form-select" required>
              <option value="">Selecione...</option>
              <option value="desaparecido">Desaparecido</option>
              <option value="adocao">Para adoção</option>
            </select>
          </div>
        </div>

        <div class="col-md-6">
          <div class="mb-4">
            <label for="pet_imagem" class="form-label text-black">Imagem do animal:</label>
            <div id="drop-area" class="border border-success rounded text-center p-4" style="cursor: pointer;">
              <p class="mb-2 text-black"><i class="bi bi-cloud-arrow-up-fill fs-2"></i><br>Arraste uma imagem aqui ou clique para selecionar</p>
              <input type="file" name="pet_imagem" id="pet_imagem" class="form-control d-none" accept="image/*" required />
              <img id="preview" src="#" alt="Preview da imagem" class="img-fluid mt-3 shadow" style="display: none;" />
            </div>
          </div>

          <div>
            <label for="desc_pet" class="form-label text-black">Descrição do animal:</label>
            <textarea
              name="pet_descricao"
              id="desc_pet"
              rows="8"
              class="form-control"
              placeholder="Descreva seu animal aqui..."
            ></textarea>
          </div>
        </div>

        <!-- Checkbox para aceitar a Política de Privacidade -->
        <div class="mb-3 form-check text-black">
          <input
            type="checkbox"
            class="form-check-input"
            id="aceita_privacidade"
            name="responsabilidade"
            value="1"
            required
          />
          <label class="form-check-label" for="aceita_privacidade">
            Eu li e concordo com a
            <button
              type="button"
              class="btn btn-link p-0 align-baseline"
              data-bs-toggle="modal"
              data-bs-target="#privacidadeModal"
            >
              Política de Privacidade
            </button>
          </label>
        </div>

        <!-- Botão Enviar -->
        <div class="col-12 text-center">
          <button type="submit" class="btn btn-success btn-lg px-5">Enviar Dados</button>
        </div>

        <!-- Modal -->
        <div
          class="modal fade"
          id="privacidadeModal"
          tabindex="-1"
          aria-labelledby="privacidadeModalLabel"
          aria-hidden="true"
        >
          <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content bg-success text-white">
              <div class="modal-header">
                <h5 class="modal-title" id="privacidadeModalLabel">
                  Política de Privacidade © 2024 RAPA
                </h5>
                <button
                  type="button"
                  class="btn-close btn-close-white"
                  data-bs-dismiss="modal"
                  aria-label="Fechar"
                ></button>
              </div>
              <div
                class="modal-body"
                style="max-height: 70vh; overflow-y: auto"
              >
                <p>
                  O RAPA desenvolveu um serviço gratuito, sem nenhum custo para os
                  usuários e deve ser usado exatamente dessa forma...
                </p>
                <p>
                  Esta página tem como objetivo informar os visitantes sobre nossas
                  políticas relacionadas à coleta, uso e divulgação de informações
                  pessoais, caso alguém decida usar nosso serviço.
                </p>
                <p>
                  Ao usar nosso serviço, você concorda com os termos e informações
                  contidos nesta política. As informações pessoais que coletamos são
                  usadas para fornecer e melhorar constantemente nosso serviço. Em
                  nenhuma circunstância, iremos utilizar ou compartilhar as
                  informações coletadas com outras pessoas, empresas ou instituições,
                  exceto conforme descrito nesta Política de Privacidade.
                </p>
                <p>
                  Nosso site atua em parceira com ONGs, proteção e bem-estar dos
                  animais. As informações de animais disponíveis para adoção podem
                  ser fornecidas por essas organizações, seus dados poderão ser
                  compartilhados com as ONGs responsável, exclusivamente para fins de
                  adoção ou resgate de animal. As ONGs, se comprometem a utilizar os
                  dados dos usuários de forma ética e responsável, conforme as boas
                  práticas de proteção de dados.
                </p>
                <h6>Coleta e Uso de Informações</h6>
                <p>
                  Para usar nosso serviço, solicitamos que o usuário forneça algumas
                  informações pessoais que serão utilizadas para contato e verificação
                  do cadastro.
                </p>
                <h6>Proteção das Informações</h6>
                <p>
                  Implementamos medidas de segurança para proteger suas informações
                  pessoais contra acesso não autorizado ou divulgação.
                </p>
                <h6>Cookies e Tecnologias Semelhantes</h6>
                <p>
                  Nosso site pode usar cookies para melhorar a experiência do usuário.
                  Os usuários podem optar por desativar os cookies no navegador, mas
                  isso pode afetar a funcionalidade do site.
                </p>
                <h6>Alterações nesta Política de Privacidade</h6>
                <p>
                  Reservamos o direito de modificar esta política a qualquer momento.
                  Recomendamos que os usuários revisem esta página periodicamente para
                  se manterem informados.
                </p>
                <p>
                  Caso tenha dúvidas ou sugestões, entre em contato conosco pelo e-mail:
                  rapa.animal@gmail.com
                </p>
              </div>
              <div class="modal-footer">
                <button
                  type="button"
                  class="btn btn-outline-light"
                  data-bs-dismiss="modal"
                >
                  Fechar
                </button>
              </div>
            </div>
          </div>
        </div>
      </form>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
      $('form').on('submit', function (event) {
        event.preventDefault();

        if (!$('#aceita_privacidade').is(':checked')) {
          alert('Você deve concordar com a Política de Privacidade para cadastrar o animal.');
          return false;
        }

        let formData = new FormData(this);
        cadastrarAnimal(formData);
      });

      function limparFormulario() {
        $('#pet_nome').val('');
        $('#pet_especie').val('');
        $('input[name="pet_sexo"]').prop('checked', false);
        $('#pet_fase').val('');
        $('#pet_status').val('');
        $('#desc_pet').val('');
        $('#pet_imagem').val('');
        $('#preview').hide().attr('src', '#');
      }

        function cadastrarAnimal(formData) {
          $.ajax({
            url: 'php/cadastrar_animal.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (data) {
              if (data.status === 'sucesso') {
                alert('Animal cadastrado com sucesso!');
                limparFormulario();
              } else {
                alert('Erro: ' + data.mensagem);
              }
            },
            error: function (xhr, status, error) {
              console.error('Erro AJAX:', status, error);
              alert('Erro de comunicação com o servidor. Verifique o console para mais detalhes.');
            }
          });
        }

      // Drag & Drop
      const dropArea = document.getElementById('drop-area');
      const inputImagem = document.getElementById('pet_imagem');
      const preview = document.getElementById('preview');

      dropArea.addEventListener('click', () => inputImagem.click());

      dropArea.addEventListener('dragover', e => {
        e.preventDefault();
        dropArea.classList.add('dragover');
      });

      dropArea.addEventListener('dragleave', () => {
        dropArea.classList.remove('dragover');
      });

      dropArea.addEventListener('drop', e => {
        e.preventDefault();
        dropArea.classList.remove('dragover');
        const files = e.dataTransfer.files;
        if (files.length) {
          inputImagem.files = files;
          mostrarPreview(files[0]);
        }
      });

      inputImagem.addEventListener('change', () => {
        if (inputImagem.files.length) {
          mostrarPreview(inputImagem.files[0]);
        }
      });

      function mostrarPreview(file) {
        const reader = new FileReader();
        reader.onload = function (e) {
          const img = new Image();
          img.onload = function () {
            const maxWidth = 300;
            const maxHeight = 300;

            let width = img.width;
            let height = img.height;

            if (width > maxWidth || height > maxHeight) {
              const widthRatio = maxWidth / width;
              const heightRatio = maxHeight / height;
              const ratio = Math.min(widthRatio, heightRatio);

              width = width * ratio;
              height = height * ratio;
            }

            preview.src = e.target.result;
            preview.style.width = width + 'px';
            preview.style.height = height + 'px';
            preview.style.display = 'block';
            preview.style.margin = 'auto';  // força centralização horizontal

            // Como #drop-area é flex com align-items:center, imagem fica verticalmente centralizada também
          };
          img.src = e.target.result;
        };
        reader.readAsDataURL(file);
      }
    </script>
    <footer class="bg-success p-3 text-center text-white">
      Desenvolvido por RAPA&copy; 2025
    </footer>
  </body>
</html>