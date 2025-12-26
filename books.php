<?php
$page = 'books';
$page_title = 'Books';
include './inc/header.php';
include './inc/data.php';
include 'cards.php';
?>

<?php

$cities = [
    1 => [
        "title" => "Book1",
        "img"   => "book12.jpg",
        "desc"  => "Lorem ipsum dolor sit, amet consectetur adipisicing elit. Reiciendis distinctio qui commodi rem suscipit cupiditate"
    ],
    2 => [
        "title" => "Book2",
        "img"   => "book13.jpg",
        "desc"  => "Lorem ipsum dolor sit, amet consectetur adipisicing elit. Reiciendis distinctio qui commodi rem suscipit cupiditate"
    ],
    3 => [
        "title" => "Book3",
        "img"   => "book20.jpg",
        "desc"  => "Lorem ipsum dolor sit, amet consectetur adipisicing elit. Reiciendis distinctio qui commodi rem suscipit cupiditate"
    ],
    4 => [
        "title" => "Book4",
        "img"   => "book21.jpg",
        "desc"  => "Lorem ipsum dolor sit, amet consectetur adipisicing elit. Reiciendis distinctio qui commodi rem suscipit cupiditate"
    ],
];
?>

<?php
include './inc/footer.php';
?>
