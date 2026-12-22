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
                <a href="index.list" class="navbar-brand">Prêt de matériel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="index.list">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="list.list">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="formulaire.list">Nouveau prêt</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="d-flex flex-column mb-3, d-flex align-content-center flex-wrap row-gap-3">
        <h2>Équipements</h2>
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Désignation</th>
                    <th>État</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>VP-001</td>
                    <td>Vidéoprojecteur</td>
                    <td>
                        <span class="badge text-bg-info">En panne</span>
                    </td>
                    <td>
                        <button type="button" class="btn btn-primary btn-sm">
                            <a class="link-light" href="detail.list">Voir</a>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td>VP-002</td>
                    <td>Câble HDMI</td>
                    <td>
                        <span class="badge text-bg-danger">En panne</span>
                    </td>
                    <td>
                        <button type="button" class="btn btn-primary btn-sm">Voir</button>
                    </td>
                </tr>
                <tr>
                    <td>VP-003</td>
                    <td>Micro</td>
                    <td>
                        <span class="badge text-bg-danger">En panne</span>
                    </td>
                    <td>
                        <button type="button" class="btn btn-primary btn-sm">Voir</button>
                    </td>
                </tr>
                <tr>
                    <td>VP-004</td>
                    <td>Enceinte son</td>
                    <td>
                        <span class="badge text-bg-warning">Prêté</span>
                    </td>
                    <td>
                        <button type="button" class="btn btn-primary btn-sm">Voir</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </main>

    <footer class="blockquote-footer d-flex justify-content-center position-absolute top-100 start-50 translate-middle">
        <p>© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>