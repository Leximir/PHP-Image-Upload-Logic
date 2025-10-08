<?php

var_dump($_FILES);

if(! isset($_FILES['profileImage'])){
    die("Niste proslijedili sliku");
}

// Size Check
$imageSize = $_FILES['profileImage']['size'];

$maxFileSize = 2 * 1024 * 1024; // 2mb in bytes

if($imageSize >$maxFileSize){
    die("Slika je prevelika");
}

// Resolution check
list($width, $height) = getimagesize($_FILES['profileImage']['tmp_name']);

if($width > 1920 || $height > 1024){
    die('Maksimalna sirina slike moze biti 1920px a visina 1024px');
}

// Extensions Check
$allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

$imageType = pathinfo($_FILES['profileImage']['name'], PATHINFO_EXTENSION);

if(!in_array($imageType, $allowedExtensions)){
    die("Format slike nije dobar, mora biti: " . implode(',', $allowedExtensions));
}

// Image Name generation
$imageName = time().".".$imageType;
var_dump($imageName);

$finalPath = "./uploads/{$imageName}";
$tmpFileName = $_FILES['profileImage']['tmp_name'];

if(! is_dir('./uploads')){
    mkdir('./uploads', 0755, true);
}

$imageUploaded = move_uploaded_file($tmpFileName, $finalPath);

if($imageUploaded){
    die("Uspjesno dodavanje slike");
} else {
    die("Neuspjesno dodavanje slike");
}