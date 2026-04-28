<?php include('layouts/header.php'); ?>
<body>

    <nav class="navbar navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-stars me-2"></i>
                Signos do Zodíaco
            </a>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

<?php

// ─── 1. Recebe a data enviada pelo formulário ────────────────────────────────
if (empty($_POST['data_nascimento'])) {
    echo '<div class="alert alert-warning text-center">
            <i class="bi bi-exclamation-triangle me-2"></i>
            Nenhuma data informada. 
            <a href="index.php" class="alert-link">Voltar ao início</a>
          </div>';
    exit;
}

$data_nascimento = trim($_POST['data_nascimento']);

// ─── 2. Valida o formato DD/MM/AAAA ─────────────────────────────────────────
if (!preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $data_nascimento)) {
    echo '<div class="alert alert-danger text-center">
            <i class="bi bi-x-circle me-2"></i>
            Data inválida. Use o formato DD/MM/AAAA. 
            <a href="index.php" class="alert-link">Tentar novamente</a>
          </div>';
    exit;
}

// ─── 3. Carrega o arquivo XML ────────────────────────────────────────────────
$signos = simplexml_load_file("signos.xml");

if ($signos === false) {
    echo '<div class="alert alert-danger text-center">
            Erro ao carregar o arquivo de signos.
          </div>';
    exit;
}

// ─── 4. Funções auxiliares de data ──────────────────────────────────────────

/**
 * Transforma uma data no formato "DD/MM" em timestamp Unix,
 * utilizando o ano fornecido.
 */
function montarTimestamp($dataDDMM, $ano) {
    $partes = explode('/', $dataDDMM);
    $dia    = (int) $partes[0];
    $mes    = (int) $partes[1];
    return mktime(0, 0, 0, $mes, $dia, $ano);
}

// ─── 5. Converte a data de nascimento em timestamp ───────────────────────────
$partes          = explode('/', $data_nascimento);
$diaNasc         = (int) $partes[0];
$mesNasc         = (int) $partes[1];
$anoNasc         = (int) $partes[2];
$tsNascimento    = mktime(0, 0, 0, $mesNasc, $diaNasc, $anoNasc);

// ─── 6. Itera os signos e encontra o correspondente ─────────────────────────
$signoEncontrado = null;

foreach ($signos->signo as $signo) {

    $tsInicio = montarTimestamp((string) $signo->dataInicio, $anoNasc);
    $tsFim    = montarTimestamp((string) $signo->dataFim,    $anoNasc);

    /*
     * Signos que atravessam a virada do ano (ex.: Capricórnio: 22/12 – 19/01)
     * têm dataInicio > dataFim dentro do mesmo ano.
     * Nesses casos, verificamos duas janelas:
     *   a) nasceu entre dataInicio e 31/12 do ano de nascimento
     *   b) nasceu entre 01/01 e dataFim do ano seguinte
     */
    if ($tsInicio > $tsFim) {

        $tsFimProxAno    = montarTimestamp((string) $signo->dataFim, $anoNasc + 1);
        $tsInicioAnoAnt  = montarTimestamp((string) $signo->dataInicio, $anoNasc - 1);

        if (
            ($tsNascimento >= $tsInicio)                ||  // nasceu após o início (virada)
            ($tsNascimento <= $tsFim)                   ||  // nasceu antes do fim (início do ano)
            ($tsNascimento >= $tsInicioAnoAnt && $tsNascimento <= montarTimestamp((string) $signo->dataFim, $anoNasc))
        ) {
            $signoEncontrado = $signo;
            break;
        }

    } else {
        // Caso normal: início e fim no mesmo ano
        if ($tsNascimento >= $tsInicio && $tsNascimento <= $tsFim) {
            $signoEncontrado = $signo;
            break;
        }
    }
}

// ─── 7. Exibe o resultado ────────────────────────────────────────────────────

if ($signoEncontrado) :
    $nome      = (string) $signoEncontrado->signoNome;
    $descricao = (string) $signoEncontrado->descricao;
    $elemento  = (string) $signoEncontrado->elemento;
    $planeta   = (string) $signoEncontrado->planeta;
    $inicio    = (string) $signoEncontrado->dataInicio;
    $fim       = (string) $signoEncontrado->dataFim;

    // Ícone por elemento
    $icones = [
        'Fogo'  => 'bi-fire',
        'Terra' => 'bi-tree-fill',
        'Ar'    => 'bi-wind',
        'Água'  => 'bi-droplet-fill',
    ];
    $icone = $icones[$elemento] ?? 'bi-stars';
?>

                <div class="result-card text-center p-5">

                    <div class="result-icon mb-3">
                        <i class="bi <?= $icone ?>"></i>
                    </div>

                    <h1 class="result-title"><?= htmlspecialchars($nome) ?></h1>

                    <div class="result-badges mb-4">
                        <span class="badge badge-elemento">
                            <i class="bi <?= $icone ?> me-1"></i>
                            <?= htmlspecialchars($elemento) ?>
                        </span>
                        <span class="badge badge-planeta">
                            <i class="bi bi-planet me-1"></i>
                            <?= htmlspecialchars($planeta) ?>
                        </span>
                        <span class="badge badge-data">
                            <i class="bi bi-calendar3 me-1"></i>
                            <?= htmlspecialchars($inicio) ?> – <?= htmlspecialchars($fim) ?>
                        </span>
                    </div>

                    <p class="result-descricao">
                        <?= htmlspecialchars($descricao) ?>
                    </p>

                    <a href="index.php" class="btn btn-voltar mt-3">
                        <i class="bi bi-arrow-left me-2"></i>Consultar outro signo
                    </a>

                </div>

<?php else : ?>

                <div class="alert alert-warning text-center p-4">
                    <i class="bi bi-exclamation-triangle fs-1 d-block mb-3"></i>
                    <h4>Signo não encontrado</h4>
                    <p>Verifique se a data informada é válida.</p>
                    <a href="index.php" class="btn btn-primary">Tentar novamente</a>
                </div>

<?php endif; ?>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLkBzsepRN7L6"
        crossorigin="anonymous">
    </script>

</body>
</html>
