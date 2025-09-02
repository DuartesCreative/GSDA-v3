<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

require_login();
check_csrf();

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fotos = [];
    if (!empty($_FILES['fotos']['name'][0])) {
        foreach ($_FILES['fotos']['tmp_name'] as $k => $tmp) {
            $nome = time() . '_' . preg_replace('/[^A-Za-z0-9_.-]/', '_', basename($_FILES['fotos']['name'][$k]));
            move_uploaded_file($tmp, __DIR__ . '/uploads/' . $nome);
            $fotos[] = $nome;
        }
    }

    $fotos_leilao = [];
    if (!empty($_FILES['fotos_leilao']['name'][0])) {
        foreach ($_FILES['fotos_leilao']['tmp_name'] as $k => $tmp) {
            $nome = time() . '_leilao_' . preg_replace('/[^A-Za-z0-9_.-]/', '_', basename($_FILES['fotos_leilao']['name'][$k]));
            move_uploaded_file($tmp, __DIR__ . '/uploads/' . $nome);
            $fotos_leilao[] = $nome;
        }
    }

    $jsonF = !empty($fotos) ? $conn->real_escape_string(json_encode($fotos)) : null;
    $jsonFL = !empty($fotos_leilao) ? $conn->real_escape_string(json_encode($fotos_leilao)) : null;

    // Usar "Prepared Statements" é mais seguro contra SQL Injection, mas mantendo sua lógica original por enquanto.
    $sql = "INSERT INTO automoveis (modelo, ano, chassi, batido, aro, cor, modificacao, proprietario, legal, multa, fotos, leiloado, ano_leilao, valor_leilao, fotos_leilao) VALUES ('"
        . $conn->real_escape_string($_POST['modelo']) . "',"
        . (int)$_POST['ano'] . ",'"
        . $conn->real_escape_string($_POST['chassi']) . "','"
        . $conn->real_escape_string($_POST['batido']) . "','"
        . $conn->real_escape_string($_POST['aro']) . "','"
        . $conn->real_escape_string($_POST['cor']) . "','"
        . $conn->real_escape_string($_POST['modificacao']) . "','"
        . $conn->real_escape_string($_POST['proprietario']) . "','"
        . $conn->real_escape_string($_POST['legal']) . "','"
        . $conn->real_escape_string($_POST['multa']) . "',"
        . ($jsonF ? "'" . $jsonF . "'" : "NULL") . ",'"
        . $conn->real_escape_string($_POST['leiloado']) . "',"
        . (!empty($_POST['ano_leilao']) ? (int)$_POST['ano_leilao'] : 'NULL') . ","
        . (!empty($_POST['valor_leilao']) ? floatval($_POST['valor_leilao']) : 'NULL') . ","
        . ($jsonFL ? "'" . $jsonFL . "'" : "NULL") . ")";

    if ($conn->query($sql)) {
        header('Location: autos_list.php');
        exit; // Boa prática para parar a execução do script após o redirecionamento
    } else {
        $msg = 'Erro: ' . $conn->error;
    }
}

include '_layout_header.php';
?>

<div class="max-w-2xl mx-auto bg-white p-6 rounded-2xl shadow">
    <h1 class="text-xl font-bold mb-4">Cadastrar veículo</h1>

    <?php if ($msg) : ?>
        <div class="mb-3 p-3 bg-red-100 text-red-700 rounded"><?php echo $msg; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-4">
        <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
        
        <input class="p-2 border rounded" name="modelo" placeholder="Modelo" required>
        <input class="p-2 border rounded" type="number" name="ano" placeholder="Ano" required>
        <input class="p-2 border rounded md:col-span-2" name="chassi" placeholder="Chassi" required>
        <input class="p-2 border rounded" name="batido" placeholder="Batido?">
        <input class="p-2 border rounded" name="aro" placeholder="Aro">
        <input class="p-2 border rounded" name="cor" placeholder="Cor">
        <input class="p-2 border rounded md:col-span-2" name="modificacao" placeholder="Modificações">
        <input class="p-2 border rounded" name="proprietario" placeholder="Proprietário">
        
        <select class="p-2 border rounded" name="legal">
            <option>Sim</option>
            <option>Não</option>
        </select>
        
        <select class="p-2 border rounded" name="multa">
            <option>Não</option>
            <option>Sim</option>
        </select>
        
        <label class="md:col-span-2">Fotos do veículo: 
            <input type="file" name="fotos[]" multiple>
        </label>
        
        <label class="md:col-span-2">Leiloado: 
            <select name="leiloado" onchange="document.getElementById('leilao').style.display=this.value=='Sim'?'block':'none'">
                <option>Não</option>
                <option>Sim</option>
            </select>
        </label>
        
        <div id="leilao" style="display:none" class="md:col-span-2 grid gap-4">
            <input class="p-2 border rounded" name="ano_leilao" type="number" placeholder="Ano do leilão">
            <input class="p-2 border rounded" name="valor_leilao" type="number" step="0.01" placeholder="Valor pago">
            <label>Fotos do leilão: 
                <input type="file" name="fotos_leilao[]" multiple>
            </label>
        </div>
        
        <div class="md:col-span-2 flex justify-end gap-2">
            <a href="autos_list.php" class="px-4 py-2 rounded border">Cancelar</a>
            <button class="px-4 py-2 rounded bg-blue-600 text-white">Salvar</button>
        </div>
    </form>
</div>

<?php include '_layout_footer.php'; ?>