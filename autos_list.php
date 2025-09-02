<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

require_login();

$title = 'Veículos';
$q = trim($_GET['q'] ?? '');

$sql = "SELECT id, modelo, ano, chassi, proprietario, cor, multa FROM automoveis";
$params = [];

if ($q !== '') {
    $sql .= " WHERE modelo LIKE ? OR chassi LIKE ? OR proprietario LIKE ?";
    $like = "%$q%";
    $params = [$like, $like, $like];
}

$sql .= " ORDER BY id DESC";
$stmt = $conn->prepare($sql);

// Verifica se existem parâmetros para vincular
if ($params) {
    // A função bind_param precisa de uma string de tipos ('sss') e os valores
    $stmt->bind_param(str_repeat('s', count($params)), ...$params);
}

$stmt->execute();
$res = $stmt->get_result();

include '_layout_header.php';
?>

<div class="bg-white rounded-2xl shadow p-5">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-bold">Veículos</h1>
        <a href="autos_create.php" class="bg-blue-600 text-white px-3 py-2 rounded">Novo</a>
    </div>

    <form method="GET" class="mb-4 flex gap-2">
        <input class="flex-1 p-2 border rounded" type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Buscar...">
        <button class="px-4 rounded bg-gray-800 text-white">Buscar</button>
    </form>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="text-left border-b">
                    <th class="py-2 pr-3">Modelo</th>
                    <th class="py-2 pr-3">Ano</th>
                    <th class="py-2 pr-3">Chassi</th>
                    <th class="py-2 pr-3">Proprietário</th>
                    <th class="py-2 pr-3">Cor</th>
                    <th class="py-2 pr-3">Multa</th>
                    <th class="py-2">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $res->fetch_assoc()) : ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-2 pr-3"><?php echo htmlspecialchars($row['modelo']); ?></td>
                        <td class="py-2 pr-3"><?php echo (int)$row['ano']; ?></td>
                        <td class="py-2 pr-3"><?php echo htmlspecialchars($row['chassi']); ?></td>
                        <td class="py-2 pr-3"><?php echo htmlspecialchars($row['proprietario']); ?></td>
                        <td class="py-2 pr-3"><?php echo htmlspecialchars($row['cor']); ?></td>
                        <td class="py-2 pr-3"><?php echo htmlspecialchars($row['multa']); ?></td>
                        <td class="py-2 flex gap-2">
                            <a class="text-blue-600" href="autos_view.php?id=<?php echo $row['id']; ?>">Ver</a>
                            <a class="text-yellow-600" href="autos_edit.php?id=<?php echo $row['id']; ?>">Editar</a>
                            <form method="POST" action="autos_delete.php" onsubmit="return confirm('Remover este registro?');">
                                <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button class="text-red-600">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '_layout_footer.php'; ?>