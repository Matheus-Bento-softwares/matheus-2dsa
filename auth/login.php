<?php
include "../config/includes/header.php";
?>
<head>
    <link rel="stylesheet" href="../assets/css/header.css">
    <link rel="stylesheet" href="../assets/css/footer.css">
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<main>
    <section id="sctn1">

        <form action="">
                    <h1>Login</h1>
            <label for="" id="lbl-email">
                Email:
                <input type="email" name="" id="input-email">
            </label>
            <br>
            <label for="" id="lbl-senha">
                Senha:
                <input type="text" name="" id="input-senha">
                <br>
                <button type="submit" class="btn-enviar">Enviar<i class="fas fa-arrow-right"></i></button>
                <br>
                <br>
                <a href="">Esqueceu a senha?</a>
                <br>
                <a href="register.php">Não criou uma conta? Cadastrar</a>
        </form>
    </section>
</main>
<?php
include "../config/includes/footer.php";
?>