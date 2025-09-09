<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    $_SESSION['url_destino'] = $_SERVER['REQUEST_URI'];
    header("Location: login.html");
    exit;
}

// Conectar ao banco de dados
$hostname = "localhost";
$username = "root";
$password = "";
$database = "rapa";

$conn = mysqli_connect($hostname, $username, $password, $database);

if (!$conn) {
    echo json_encode(['status' => 'erro', 'erros' => ["Falha ao se conectar com o banco de dados"]]);
    exit;
}

// Buscar os dados do usuário
$usuario_id = $_SESSION['id_usuario'];
$query = "SELECT nome_usuario, email_usuario, tel_usuario FROM usuario WHERE id_usuario = $usuario_id";
$result = mysqli_query($conn, $query);

// Verificar se o usuário foi encontrado
if (mysqli_num_rows($result) > 0) {
    $usuario = mysqli_fetch_assoc($result);
} else {
    echo 'Usuário não encontrado';
    exit;
}

// Verifica se o botão de logout foi clicado
if (isset($_POST['logout'])) {
    session_destroy(); // Destrói a sessão do usuário
    header('Location: index.php'); // Redireciona para a página inicial
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Meus Dados Cadastrais</title>
    <link rel="stylesheet" href="css_imagens/conta.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="icon" type="image/png" href="css_imagens/images/favicon.png" />
</head>
<body class="text-light body-2">
    <div class="container my-4 p-4 rounded shadow text-white" style="max-width: 900px;">
        <a href="index.php" class="btn btn-outline-light">← Retornar</a>

        <h1 class="mb-4">Meus Dados Cadastrais</h1>

        <div class="mb-3 d-flex gap-2">
            <span class="fw-semib text-black bg-white rounded-pill fw-bold px-4 mb-4">Nome:</span>
            <span id="nome" class="flex-grow-1 text-black bg-white px-4 mb-4">
                <?php echo isset($usuario['nome_usuario']) ? htmlspecialchars($usuario['nome_usuario']) : 'Nome não encontrado'; ?>
            </span>
        </div>

        <div class="mb-3 d-flex gap-2">
            <span class="fw-semib text-black bg-white rounded-pill fw-bold px-4 mb-4">Email:</span>
            <span id="email" class="flex-grow-1 text-black bg-white px-4 mb-4">
                <?php echo isset($usuario['email_usuario']) ? htmlspecialchars($usuario['email_usuario']) : 'Email não encontrado'; ?>
            </span>
        </div>

        <div class="mb-4 d-flex gap-2">
            <span class="fw-semib text-black bg-white rounded-pill fw-bold px-4 mb-4">Telefone:</span>
            <span id="telefone" class="flex-grow-1 text-black bg-white px-4 mb-4">
                <?php echo isset($usuario['tel_usuario']) ? htmlspecialchars($usuario['tel_usuario']) : 'Telefone não encontrado'; ?>
            </span>
        </div>

        <form method="POST" action="" class="mb-3">
            <button type="submit" name="logout" class="btn btn-light text-black rounded-pill fw-bold px-4">Sair</button>
        </form>

        <a href="javascript:void(0)" class="btn btn-light text-black rounded-pill fw-bold px-4 mb-4" onclick="toggleEditForm()">Alterar Meus Dados</a>

        <div class="edit-form bg-dark p-3 rounded-3" id="edit-form" style="display:none;">
            <h2 class="text-info mb-3">Alterar Meus Dados Cadastrais</h2>
            <form id="form-edicao" onsubmit="event.preventDefault(); salvarEdicao();">
                <h3 class="mb-3">Dados Pessoais</h3>
                <input type="text" id="edit-nome" placeholder="Nome" value="<?php echo isset($usuario['nome_usuario']) ? htmlspecialchars($usuario['nome_usuario']) : ''; ?>" class="form-control mb-3" required />
                <input type="email" id="edit-email" placeholder="Email" value="<?php echo isset($usuario['email_usuario']) ? htmlspecialchars($usuario['email_usuario']) : ''; ?>" class="form-control mb-3" required />
                <input type="text" id="edit-telefone" placeholder="Telefone" value="<?php echo isset($usuario['tel_usuario']) ? htmlspecialchars($usuario['tel_usuario']) : ''; ?>" class="form-control mb-3" required />
                <button type="submit" class="btn btn-light text-success rounded-pill fw-bold px-4">Salvar Alterações</button>
            </form>
        </div>

        <hr class="my-4 border-info" />

        <h1 class="mb-4">Meus Animais</h1>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php
            $query_animal = "SELECT pet_id, pet_nome, pet_especie, pet_fase, pet_desc, pet_sexo, pet_status, pet_foto FROM animal WHERE usuario_id = $usuario_id";
            $result_animais = mysqli_query($conn, $query_animal);
            if (mysqli_num_rows($result_animais) > 0):
                while ($animal = mysqli_fetch_assoc($result_animais)):
            ?>
            <div class="col">
                <div class="card h-100 text-white border-0 shadow-sm">
                    <img src="../animal_fotos/<?php echo htmlspecialchars($animal['pet_foto']); ?>" class="card-img-top" alt="Foto do Animal" style="height: 180px; object-fit: cover;" />
                    <div class="card-body d-flex flex-column">
                        <h3 class="card-title text-info"><?php echo htmlspecialchars($animal['pet_nome']); ?></h3>
                        <p class="card-text mb-1"><strong>Espécie:</strong> <?php echo htmlspecialchars($animal['pet_especie']); ?></p>
                        <p class="card-text mb-1"><strong>Raça:</strong> <?php echo htmlspecialchars($animal['pet_fase']); ?></p>
                        <p class="card-text mb-1"><strong>Sexo:</strong> <?php echo htmlspecialchars($animal['pet_sexo']); ?></p>
                        <p class="card-text mb-1"><strong>Status:</strong> <?php echo htmlspecialchars($animal['pet_status']); ?></p>
                        <p class="card-text mb-3"><strong>Descrição:</strong> <?php echo htmlspecialchars($animal['pet_desc']); ?></p>
                        <button onclick="abrirModal(<?php echo $animal['pet_id']; ?>)" class="btn btn-light text-white rounded-pill mt-auto fw-semibold bg-success">Mudar Informações</button>
                    </div>
                </div>
            </div>
            <?php
                endwhile;
            else:
                echo "<p>Você ainda não cadastrou nenhum animal.</p>";
            endif;
            ?>
        </div>
    </div>

    <!-- Modal -->
    <div id="modal-edicao" class="modal" style="display:none;">
        <div class="modal-conteudo p-4 text-white rounded" style="max-width: 500px; margin: auto; position: relative;">
            <span class="fechar" onclick="fecharModal()" style="cursor:pointer; position: absolute; top: 10px; right: 15px; font-size: 24px;">×</span>
            <h2 class="text-info mb-3">Alterar Informações do Animal</h2>
            <form id="form-edicao-animal" onsubmit="event.preventDefault(); salvarEdicaoAnimal();">
                <label for="edit-foto">Foto do Animal</label><br />
                <img id="preview-foto" src="" alt="Preview da Foto" style="width: 150px; height: 150px; object-fit: cover; border-radius: 12px; margin-bottom: 10px;" />
                <input type="file" id="edit-foto" accept="image/*" /><br />
                <input type="hidden" id="pet_id" />
                <label for="edit-nome-animal">Nome</label>
                <input type="text" id="edit-nome-animal" placeholder="Nome do Animal" class="form-control mb-2" required /><br />
                <label for="edit-especie">Espécie</label>
                <input type="text" id="edit-especie" placeholder="Espécie" class="form-control mb-2" required /><br />
                <label for="edit-status">Status</label>
                <select id="edit-status" class="form-select mb-2">
                    <option value="desaparecido">Desaparecido</option>
                    <option value="achado">Achado</option>
                    <option value="adocao">Para Adoção</option>
                </select><br />
                <label for="edit-fase">Fase</label>
                <input type="text" id="edit-fase" placeholder="Fase" class="form-control mb-2" /><br />
                <label for="edit-sexo">Sexo</label>
                <input type="text" id="edit-sexo" placeholder="Sexo" class="form-control mb-2" /><br />
                <textarea id="edit-descricao" placeholder="Descrição" class="form-control mb-3"></textarea>
                <button type="submit" class="btn btn-light text-success rounded-pill fw-bold px-4">Salvar Alterações</button>
                <button onclick="excluirAnimal(<?php echo $animal['pet_id']; ?>)" class="btn btn-danger mt-2">Excluir Animal</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function toggleEditForm() {
            const form = document.getElementById("edit-form");
            form.style.display = form.style.display === "block" ? "none" : "block";
        }

        function salvarEdicao() {
            const nome = document.getElementById("edit-nome").value;
            const email = document.getElementById("edit-email").value;
            const telefone = document.getElementById("edit-telefone").value;

            fetch('php/editar_usuario.php', {
                method: 'POST',
                body: JSON.stringify({ nome, email, telefone }),
                headers: {
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'sucesso') {
                    alert('Alterações salvas com sucesso!');
                    window.location.reload();
                } else {
                    alert('Erro ao salvar alterações');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                alert('Erro ao salvar alterações');
            });
        }

        function abrirModal(id) {
            $.ajax({
                url: 'php/animal_detalhes.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    // Preenche os campos
                    document.getElementById('pet_id').value = response.pet_id;
                    document.getElementById('edit-nome-animal').value = response.pet_nome;
                    document.getElementById('edit-especie').value = response.pet_especie;
                    document.getElementById('edit-status').value = response.pet_status;
                    document.getElementById('edit-fase').value = response.pet_fase;
                    document.getElementById('edit-sexo').value = response.pet_sexo;
                    document.getElementById('edit-descricao').value = response.pet_desc;

                    // Atualiza o botão de exclusão com o ID correto
                    const excluirBtn = document.createElement('button');
                    excluirBtn.textContent = 'Excluir Animal';
                    excluirBtn.className = 'btn btn-danger mt-2';
                    excluirBtn.onclick = function () {
                        excluirAnimal(response.pet_id);
                    };

                    // Substitui o botão antigo
                    const form = document.getElementById('form-edicao-animal');
                    const botaoAntigo = document.querySelector('#form-edicao-animal .btn-danger');
                    if (botaoAntigo) botaoAntigo.remove();
                    form.appendChild(excluirBtn);

                    // Preview da foto
                    if(response.pet_foto) {
                        document.getElementById('preview-foto').src = '../animal_fotos/' + response.pet_foto;
                    } else {
                        document.getElementById('preview-foto').src = '';
                    }

                    document.getElementById('modal-edicao').style.display = 'block';
                }
            });
        }

        function fecharModal() {
            document.getElementById('modal-edicao').style.display = 'none';
        }

        // Atualizar preview da foto ao escolher um arquivo
        document.getElementById('edit-foto').addEventListener('change', function(event) {
            const [file] = event.target.files;
            if (file) {
                document.getElementById('preview-foto').src = URL.createObjectURL(file);
            }
        });

        function salvarEdicaoAnimal() {
            const petId = document.getElementById('pet_id').value;
            const nome = document.getElementById('edit-nome-animal').value;
            const especie = document.getElementById('edit-especie').value;
            const status = document.getElementById('edit-status').value;
            const fase = document.getElementById('edit-fase').value;
            const sexo = document.getElementById('edit-sexo').value;
            const descricao = document.getElementById('edit-descricao').value;
            const fotoInput = document.getElementById('edit-foto');

            let formData = new FormData();
            formData.append('pet_id', petId);
            formData.append('nome', nome);
            formData.append('especie', especie);
            formData.append('status', status);
            formData.append('fase', fase);
            formData.append('sexo', sexo);
            formData.append('descricao', descricao);
            if(fotoInput.files.length > 0) {
                formData.append('foto', fotoInput.files[0]);
            }

            $.ajax({
                url: 'php/animal_mudanca.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'sucesso') {
                        alert('Informações do animal atualizadas com sucesso!');
                        window.location.reload();
                    } else {
                        alert('Erro ao atualizar as informações!');
                    }
                },
                error: function(error) {
                    console.error('Erro ao salvar alterações: ', error);
                    alert('Erro ao salvar alterações!');
                }
            });
        }

        function excluirAnimal(petId) {
            if (confirm("Tem certeza que deseja excluir este animal?")) {
                fetch('../php/excluir_animal.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'pet_id=' + encodeURIComponent(petId)
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.mensagem);
                    if (data.status === 'sucesso') {
                        window.location.reload();
                    }
                })
                .catch(error => {
                    console.error("Erro ao excluir animal:", error);
                    alert("Erro ao excluir animal.");
                });
            }
            return false; // Impede o envio do formulário padrão
        }
    </script>
</body>
</html>