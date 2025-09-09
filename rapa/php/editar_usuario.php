<?php
function buscar_animais($conn, $query = '', $status = '', $sexo = '', $fase = '') {
    // Inicia a query com a tabela animal
    $sql = "SELECT * FROM animal WHERE 1=1";

    // Adiciona filtros de busca dinâmica
    if (!empty($query)) {
        // Escapa os parâmetros para evitar SQL Injection
        $query = $conn->real_escape_string($query);
        $sql .= " AND (pet_nome LIKE '%$query%' OR pet_especie LIKE '%$query%')";
    }

    if (!empty($status)) {
        // Filtro de status, como 'adocao' ou 'desaparecido'
        $status = $conn->real_escape_string($status);
        $sql .= " AND pet_status = '$status'";
    }

    if (!empty($sexo)) {
        // Filtro de sexo: 'macho' ou 'fêmea'
        $sexo = $conn->real_escape_string($sexo);
        $sql .= " AND pet_sexo = '$sexo'";
    }

    if (!empty($fase)) {
        // Filtro de fase: 'Filhote', 'Adulto', etc.
        $fase = $conn->real_escape_string($fase);
        $sql .= " AND pet_fase = '$fase'";
    }

    // Ordena os resultados pelo nome do animal
    $sql .= " ORDER BY pet_nome ASC";

    // Executa a consulta
    $resultado = $conn->query($sql);

    // Verifica se houve erro na execução da consulta
    if ($resultado === false) {
        echo "<p>Erro ao consultar o banco de dados: " . $conn->error . "</p>";
        return;
    }

    // Verifica se há resultados
    if ($resultado->num_rows > 0) {
        // Se houver resultados, monta os cards para exibição
        while ($card = $resultado->fetch_assoc()) {
            ?>
            <div class="animal-card">
                <div class="foto_animal">
                    <img src="/animal_fotos/<?php echo $card['pet_foto']; ?>" alt="foto do animal">
                </div>
                <div><strong>Nome:</strong> <?php echo $card['pet_nome']; ?></div>
                <div><strong>Espécie:</strong> <?php echo $card['pet_especie']; ?></div>
                <div><strong>Sexo:</strong> <?php echo $card['pet_sexo']; ?></div>
                <div><strong>Fase:</strong> <?php echo $card['pet_fase']; ?></div>
            </div>
            <?php
        }
    } else {
        // Caso não haja resultados, exibe uma mensagem de erro
        echo "<p class='aviso-nulo'>Animal não encontrado em nosso Banco de Dados.</p>";
    }
}
?>