<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid bg-light bg-gradient text-dark">
                <a href="index.php" class="navbar-brand">Prêt de matériel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="list.php">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="traitement-formulaire.php">Nouveau prêt</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="d-flex flex-column mb-3, d-flex align-content-center flex-wrap row-gap-3">
        <div>
            <span>
                <img src="icons/arrow-left.svg" alt="1">
            </span>
            <a href="list.php">retour à la liste</a>
        </div>
        <div class="border col-3 border-black d-flex flex-column align-items-start justify-content-center">
            <div class=" d-flex justify-content-start col-7 column-gap-3">
                <div class="col-5">
                    <h4>
                        VP-001
                    </h4>
                </div>
                <div class="mb-3">
                    <h4>
                        Videoprojecteur
                    </h4>
                </div>
                <div class="mb-3">
                    <span class="badge text-bg-info">Disponible</span>
                </div>
            </div>
            <div class="d-flex justify-content-start col-7 column-gap-3">
                <p class="">
                    Salle B12
                </p>
                <p class="">
                    acheté en 2023
                </p>
            </div>
            <div class="align-self-center d-grid gap-2 col-6 mx-auto">
                <button class="btn btn-info">
                    <a class="link-dark fs-3" href="traitement-formulaire.php">Emprunter</a>
                </button>
            </div>
        </div>
        <div>
            <h2> Historique des prêts </h2>
            <table class="table">
                <tr>
                    <td>Rakoto</td>
                    <td>12/11</td>
                    <td>
                        <img src="icons/arrow-right-short.svg" alt="1">
                    </td>
                    <td>14/11</td>
                </tr>
                <tr>
                    <td>Rasoa</td>
                    <td>03/11</td>
                    <td>
                        <img src="icons/arrow-right-short.svg" alt="1">
                    </td>
                    <td>5/11</td>
                </tr>
            </table>
        </div>

    </main>

    <footer class="blockquote-footer d-flex justify-content-center position-absolute top-100 start-50 translate-middle">
        <p class="text-dark">© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>