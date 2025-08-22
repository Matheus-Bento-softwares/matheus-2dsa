<!doctype html>
<html lang="pt-br">
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>
    <header class="header">
        <div class="logo">petshopping</div>
        <nav class="nav">
            <?php
            if (basename($_SERVER['PHP_SELF']) == 'index.php') {
                echo '<a href="" id="home" >Home</a>';
                
            } else {
                echo '<a href="../index.php">Home</a>';
            }
            ?>
            <a href="#">Adotar</a>
            <a href="#">Doe</a>
            <a href="#">Sobre nós</a>
            <a href="#">Contato</a>

        </nav>
    </header>