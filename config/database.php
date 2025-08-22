 <?php
 /* Users-ong-admin */
 $name = htmlspecialchars($_POST['name']);
 $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
 $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password
 $phone = htmlspecialchars($_POST['phone']);
 $address = htmlspecialchars($_POST['address']);
 $city = htmlspecialchars($_POST['city']);
 $state = htmlspecialchars($_POST['state']);
 $cep = htmlspecialchars($_POST['cep']);
 $type = htmlspecialchars($_POST['register_type']);
/*
type

/* ong
cnpj
description
logo
website

/* pets
name
species
breed
age
size
gender
color
description
health_info
is_vaccinated
is_castrated
status

/* imagem pet
image_path

/* adoções
statu
adoption_date
notes

/* mensagen/contato
sender_id
receiver_id
subject
message
is_read
created_at
*/

$conn = new mysqli('localhost', 'root', '', 'pet_adoption_db');
?>