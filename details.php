<?php
$page = 'books.php';
include './inc/header.php';
?>


<!-- information in bage details -->

<?php
include "./inc/data.php";

if (isset($_GET['id'])) {
    $city_id = $_GET['id'];

    if (array_key_exists($city_id, $cities)) {
        $city = $cities[$city_id];
    }
}

if (!isset($city)) {
    header("Location: index.php");
    exit();
}
?>

<section class="container my-5 p-5 bg-light rounded shadow " style=" background-color: #F5F0E1;">
    <style>
        body {
            background-color: #FFF8E7;
        }
    </style>

    <div class="row align-items-center g-5">
        <div class="col-md-6">
            <img src="images/<?= $city['img'] ?>" class="img-fluid rounded shadow-sm" alt="<?= $city['title'] ?>">
        </div>
        <div class="col-md-6">
            <h2 class="display-5 fw-bold mb-4" style="color: #2E5E4E !important;"><?= $city['title'] ?></h2>
            <p class="lead mb-4" style="color: #2E5E4E !important;"><?= $city['desc'] ?></p>
            <a href="index.php" class="btn btn-lg" style="background-color:transparent; color:#2E5E4E; border:2px solid #2E5E4E; border-radius:8px; transition:0.3s;">Back to Home</a>
            <style>
                .btn:hover {
                    background-color: #2E5E4E !important;
                    color: #F5F0E1 !important;
                }
            </style>

        </div>
    </div>
</section>



<?php
include './inc/footer.php';
?>