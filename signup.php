<?php

require_once "./app/db/database.php";
require_once "./app/utils/redirect.php";
require_once "./app/components/doctype.php";
require_once "./app/components/header.php";
require_once "./app/components/footer.php";
require_once "./app/components/input.php";



$errors = [];

   $email = $_POST['email'] ?? "";
    $firstname = $_POST['firstname'] ?? "";
    $lastname = $_POST['lastname'] ?? "";
    $age = $_POST['age'] ?? "";

if(isset($_POST['submit'])) {
   if (empty($firstname)) {
        $errors['firstname'] = "un prenom doit etre fournis.";
    }
    if (empty($lastname)) {
        $errors['lastname'] = "un nom doit etre fournis.";
    }
    if (empty($email)) {
        $errors['email'] = "une adresse email doit etre fournis.";
    }elseif (!str_contains($email, "@")) {
        $errors['email'] = "l'adresse email doit containir un arobas.";
    }


    if (empty($age)) {
        $errors['age'] = "l'age doit etre un nombre.";
    }elseif ($age < 18) {
        $errors['age'] = "vous devez etre majeure pour collectioner des pokemons.";
    }

    if(empty($errors)) {
        $db = db_connect();

        $sql = "INSERT INTO users (firstname, lastname, email, age) 
                VALUES ('$firstname', '$lastname', '$email', $age);";
        db_query($db, $sql);

        redirect("/pokemons.php");
        exit();
       


    }

    
  

}
?>


<?php  makeDoctype(["links" => ["./public/stylesheets/pages/signup.css"]]);  ?>
<?php  makeHeader();  ?>
<main class="container mt-5">
    <h1 class= "text-center mb-4"> Inscription</h1>
    <form method= "post" action="<?= $_SERVER ["PHP_SELF"]?>" class="row" novalidate>
    
           <div class=" mb-3 col-md-6 col-lg-3"> 
                <?php makeInput([
                    "label" => " Prenom:",
                    "name" => "firstname",
                    "type" => "text",
                    "value" => $firstname,
                    "placeholder" => "bob",
                    "error" => $errors["firstname"] ?? ""
                ]); ?>

         </div> 
       
      <div class=" mb-3 col-md-6 col-lg-3"> 
                <?php makeInput([
                    "label" => " Nom:",
                    "name" => "lastname",
                    "type" => "text",
                    "value" => $lastname,
                    "placeholder" => "dupond",
                    "error" => $errors["lastname"] ?? ""
                ]); ?>

         </div> 

        <div class=" mb-3 col-md-6 col-lg-3"> 
                <?php makeInput([
                    "label" => " Email:",
                    "name" => "email",
                    "type" => "email",
                    "value" => $email,
                    "placeholder" => " @EMAIL.COM",
                    "error" => $errors["email"] ?? ""
                ]); ?>

         </div> 

        <div class=" mb-3 col-md-6 col-lg-3"> 
                <?php makeInput([
                    "label" => " Age:",
                    "name" => "age",
                    "type" => "number",
                    "value" => $age,
                    "placeholder" => "18",
                    "error" => $errors["age"] ?? ""
                ]); ?>

         </div> 

         <div class=" mb-3 col-md-6r">
            <button class="btn btn-primary" name="submit"> Soumettre </button>
         </div>

    </form>

</main>
<?php  makeFooter();  ?>