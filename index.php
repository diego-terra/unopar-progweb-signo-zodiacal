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
            <div class="col-md-6 col-lg-5">

                <div class="card shadow-lg border-0 form-card">
                    <div class="card-body p-5 text-center">

                        <div class="mb-4">
                            <i class="bi bi-moon-stars-fill icon-star"></i>
                        </div>

                        <h1 class="card-title mb-1">Descubra seu signo:</h1>
                        <hr class="divider">

                        <form id="signo-form" method="POST" action="show_zodiac_sign.php">

                            <div class="mb-4">
                                <label for="data_nascimento" class="form-label label-custom">
                                    Data de nascimento
                                </label>
                                <input
                                    type="text"
                                    class="form-control input-custom text-center"
                                    id="data_nascimento"
                                    name="data_nascimento"
                                    placeholder="Ex.: 21/05/1992"
                                    pattern="\d{2}/\d{2}/\d{4}"
                                    title="Informe a data no formato DD/MM/AAAA"
                                    required
                                >
                                <div class="form-text text-muted mt-1">Formato: DD/MM/AAAA</div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-descubrir w-100">
                                <i class="bi bi-search me-2"></i>Descobrir
                            </button>

                        </form>

                    </div>
                </div>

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
