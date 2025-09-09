<?php
include('conexao.php');

$query = $_GET['query'] ?? '';
$sexo = $_GET['sexo'] ?? '';
$fase = $_GET['fase'] ?? '';
$status = $_GET['status'] ?? '';

$sql = "SELECT * FROM animal WHERE 1=1";
$params = [];
$types = "";

if ($status !== '') {
    $sql .= " AND pet_status = ?";
    $types .= "s";
    $params[] = $status;
}

if ($query !== '') {
    $sql .= " AND (pet_nome LIKE ? OR pet_especie LIKE ?)";
    $types .= "ss";
    $query_like = "%$query%";
    $params[] = $query_like;
    $params[] = $query_like;
}

if ($sexo !== '') {
    $sql .= " AND pet_sexo = ?";
    $types .= "s";
    $params[] = $sexo;
}

if ($fase !== '') {
    $sql .= " AND pet_fase = ?";
    $types .= "s";
    $params[] = $fase;
}

$sql .= " ORDER BY pet_nome ASC";

$stmt = $conn->prepare($sql);

if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    die('Erro na consulta: ' . $conn->error);
}

if ($result->num_rows > 0) {
    echo "<div class='row'>";

    while ($row = $result->fetch_assoc()) {
        echo "<div class='col-sm-6 col-md-4 col-lg-3 mb-4'>";
        echo "<div class='card h-100 text-center shadow border-0'>";
        echo "<img src='../animal_fotos/" . htmlspecialchars($row['pet_foto']) . "' class='card-img-top' alt='foto do animal' style='height:160px; object-fit:cover;'>";
        
        // Card body centralizado
        echo "<div class='card-body d-flex flex-column justify-content-center align-items-center'>";
        echo "<h5 class='card-title'>" . htmlspecialchars($row['pet_nome']) . "</h5>";
        echo "<p class='card-text mb-1'><strong>Espécie:</strong> " . htmlspecialchars($row['pet_especie']) . "</p>";
        echo "<p class='card-text mb-1'><strong>Sexo:</strong> " . htmlspecialchars($row['pet_sexo']) . "</p>";
        echo "<p class='card-text mb-1'><strong>Fase:</strong> " . htmlspecialchars($row['pet_fase']) . "</p>";
        echo "<p class='card-text mb-2'><strong>Status:</strong> " . htmlspecialchars($row['pet_status']) . "</p>";
        echo "<button class='btn btn-success' onclick='abrirModal(" . intval($row['pet_id']) . ")'>Ver Detalhes</button>";
        echo "</div>";  // Fim do card-body
        echo "</div>";  // Fim do card
        echo "</div>";  // Fim da coluna
    }

    echo "</div>";  // Fim da row
} else {
    echo "<p class='text-center text-black'>Nenhum animal encontrado.</p>";
}
?>