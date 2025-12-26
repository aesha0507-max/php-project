<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <style>
        .carousel-item img {
            width: 100%;
            height: 100vh;
            object-fit: cover;
            filter: brightness(1.1) contrast(1.1);
            box-shadow: none;
        }

        .card-img-top {
            height: 250px;
            object-fit: cover;
            border-bottom: 1px solid #ddd;
        }
    </style>

<body>


    <nav class="navbar navbar-expand-sm border-bottom  border-3" style="background-color: #F5F0E1;">
        <div class="container">
            <a style="color: #2E5E4E !important;" class="navbar-brand fw-bold" href="./index.php"> The Reading Garden </a>
            <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapsibleNavId" aria-controls="collapsibleNavId" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="collapsibleNavId">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a style="color: #2E5E4E !important;" class="nav-link  <?= ($page == 'home') ? 'active fw-bold text-dark' : '' ?>" href="index.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a style="color: #2E5E4E !important;" class="nav-link <?= ($page == 'books') ? 'active fw-bold text-dark' : '' ?>" href="books.php">Books</a>
                    </li>

                    <li class="nav-item">
                        <a style="color: #2E5E4E !important;" class="nav-link  <?= ($page == 'contact') ? 'active fw-bold text-dark' : '' ?>" href="contact.php">Contact</a>
                    </li>

                    <li class="nav-item">
                        <a style="color: #2E5E4E !important;" class="nav-link  <?= ($page == 'about') ? 'active fw-bold text-dark' : '' ?>" href="about.php">About Us</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>


    <?php
    $current_page = basename($_SERVER['PHP_SELF']);

    $titles = [
        'index.php' => 'The Reading Garden',
        'about.php' => 'About Us',
        'books.php' => 'Books',
        'contact.php' => 'Contact',
        'details.php' => 'Details',

    ];
    $page_title = $titles[$current_page];

    ?>

    <header class="py-5 text-center text-light"
        style="background-color: #2E5E4E; border-bottom: 5px solid #F5F0E1;">
        <div class="container">
            <h1 class="display-4 fw-bold text-uppercase" style="color: #F5F0E1;">
                <?= $page_title ?>
            </h1>
        </div>
    </header>