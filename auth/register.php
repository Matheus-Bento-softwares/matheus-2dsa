
<?php
include "../config/includes/header.php";



if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['enviartype'])) {

    $registertype = htmlspecialchars($_POST['registertype']);

    if ($registertype === 'user') {
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuário</title>
    <link rel="stylesheet" href="../assets/css/header.css">
    <link rel="stylesheet" href="../assets/css/register.css">
    <link rel="stylesheet" href="../assets/css/register-conn-sucess.css">
    <link rel="stylesheet" href="../assets/css/register-type.css">
    <link rel="stylesheet" href="../assets/css/footer.css">
</head>
<body>
    <main>
        <section id="sctn1">
            <form action="register.php" method="post">
                <h1>Cadastrar-se como Usuário</h1>
                <label for="name">
                    Nome Completo:
                    <input type="text" name="name" id="name" placeholder="Seu nome e sobrenome" required>
                </label>
                <label for="email">
                    Email:
                    <input type="email" name="email" id="email" placeholder="email@email.com" required>
                </label>
                <label for="password">
                    Senha:
                    <input type="password" name="password" id="password" minlength="8" placeholder="Use uma senha forte" required>
                </label>
                <label for="phone">
                    Telefone:
                    <input type="text" name="phone" id="phone" placeholder="Apenas números" required minlength="11" maxlength="13">
                </label>
                <label for="address">
                    Endereço:
                    <input type="text" name="address" id="address" placeholder="Seu endereço" required>
                </label>
                <label for="city">
                    Cidade:
                    <input type="text" name="city" id="city" placeholder="Sua cidade" required>
                </label>
                <label for="state">
                    Estado:
                    <input type="text" name="state" id="state" placeholder="Apenas sigla maiúscula" minlength="2" maxlength="2" required>
                </label>
                <label for="cep">
                    CEP:
                    <input type="text" name="cep" id="cep" placeholder="Apenas números" minlength="8" maxlength="8" required>
                </label>
                <input type="hidden" name="register_type" value="user">
                <button type="submit" class="btn-enviar" name="enviar">Enviar <i class="fas fa-arrow-right"></i></button>
                <a href="login.php">Já tem uma conta? Entrar</a>
            </form>
        </section>
    </main>
</body>
</html>
<?php
    } elseif ($registertype === 'ong') {
    } elseif ($registertype === 'admin') {
    }

} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['enviar'])) {

    require_once "../config/database.php";

    $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, address, city, state, cep, type) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("sssssssss", $name, $email, $password, $phone, $address, $city, $state, $cep, $type);

    if ($stmt->execute()) {
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <link rel="stylesheet" href="../assets/css/register-conn-sucess.css">
</head>
<body>
    <main>
        <section id="sctn-cnx-scss">
            <h1>Conexão bem sucedida!</h1>
        </section>
    </main>
</body>
</html>
<?php
    } else {
        echo "Erro ao cadastrar: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

} else {
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Seleção de Tipo de Cadastro</title>
    <link rel="stylesheet" href="../assets/css/header.css">
    <link rel="stylesheet" href="../assets/css/register-type.css">
    <link rel="stylesheet" href="../assets/css/footer.css">
</head>
<body>
    <main>
        <section id="sctn-type-reg">
            <form action="" method="post">
                <h1>Quem está se cadastrando?</h1>
                <label for="select-type-reg" id="lbl-type-reg">
                    Selecione:
                    <select name="registertype" id="select-type-reg">
                        <option value="user">Usuário</option>
                        <option value="ong">ONG</option>
                        <option value="admin">Admin</option>
                    </select>
                </label>
                <button type="submit" name="enviartype" id="confirmar">
                    Confirmar
                </button>
            </form>
        </section>
    </main>
</body>
</html>
<?php
}
include "../config/includes/footer.php"
?>