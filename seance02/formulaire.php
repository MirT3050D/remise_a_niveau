<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body class="">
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
                            <a class="nav-link" href="list.php">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="">
        <h2>Nouveau prêt</h2>
        <form action="#" method="post" class="">
            <div class="d-flex flex-column row-gap-3 align-items-center float">
                <div class="col-6 d-flex flex-row">
                    <label class="col-sm-3 col-form-label" for="emprunteur">Nom de l'emprunteur</label>
                    <div class="col-10">
                        <input class="form-control" type="text" id="emprunteur" name="emprunteur" required>
                    </div>
                </div>
                <div class="col-6 d-flex flex-row">
                    <label class="col-sm-3 col-form-label" for="email">E-mail</label>
                    <div class="col-10">
                        <input class="form-control" type="email" id="email" name="email" required>
                    </div>
                </div>
                <div class="col-6 d-flex flex-row">
                    <label class="col-sm-3 col-form-label" for="equipement">Équipement</label>
                    <div class="col-10">
                        <select class="form-select form-select-mb mb-3" id="equipement" name="equipement">
                            <option value="VP-001">Vidéoprojecteur</option>
                            <option value="VP-002">Câble HDMI</option>
                            <option value="VP-003">Micro</option>
                            <option value="VP-004">Enceinte Son</option>
                        </select>
                    </div>
                </div>
                <div class="col-6 d-flex flex-row justify-content-between">
                    <div class="col-6 d-flex flex-row justify-content-between">
                        <label class="col-sm-4 col-form-label" for="date_sortie">Date de sortie</label>
                        <div class="col-6">
                            <input class="form-control" type="date" id="date_sortie" name="date_sortie" required>
                        </div>
                    </div>
                    <div class="col-1">

                    </div>
                    <div class="col-6 d-flex flex-row justify-content-between">

                        <label class="col-sm-4 col-form-label" for="date_retour">Retour prévu</label>
                        <div class="col-6">
                            <input class="form-control" type="date" id="date_retour" name="date_retour" required>
                        </div>
                    </div>
                </div>
                <div class="col-6 d-flex flex-row">
                    <label class="col-sm-3 col-form-label" for="remarques">Remarques</label>
                    <div class="col-10">
                        <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
                    </div>
                </div>
                <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>

            </div>
        </form>
    </main>

    <footer class="blockquote-footer d-flex justify-content-center position-absolute top-100 start-50 translate-middle">
        <p>© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>