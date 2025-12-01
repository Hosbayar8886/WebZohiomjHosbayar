<!DOCTYPE html>
<html>
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@400;700&family=Handle&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <style>
            body {
                background-color: #5694f1ff;
                font-family: 'Times New Roman', Times, serif;
            }
            header {
                background-color: rgba(24, 143, 222, 1);
            }
            .navbar-toggler {
                border: 2px solid oldlace !important;
                background-color: oldlace !important;
            }
            .navbar-toggler-icon {
                background-color: oldlace !important;
            }
            .nav-item .dropdown-menu .dropdown-item:hover {
                background-color: rgb(75, 5, 5); 
                color: oldlace; 
            }
        </style>
    </head>
    <body>
        <header>
            <nav class="navbar navbar-expand-lg">
                <div class="container">
                    <a class="navbar-brand" href="index.php" style="color: oldlace;">
                        ZozuMed
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: oldlace;">
                                    Ангилал
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">Эмийн Мэдээлэл</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="#">Эрүүл мэндийн зөвлөмж</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="#">Өвчний мэдээлэл</a></li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: oldlace;">
                                    Цэс
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">Профайл</a></li>
                                    <li><a class="dropdown-item" href="#">Тохиргоо</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="Signin.php">Нэвтрэх</a></li>
                                </ul>
                            </li>
                        </ul>

                        <form class="d-flex" role="search">
                            <input class="form-control me-2" type="search" placeholder="Бичих..." aria-label="Search">
                            <button class="btn btn-outline-light" type="submit">Хайх</button>
                        </form>

                    </div>
                </div>
            </nav>
        </header>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
