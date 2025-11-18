<?php

require_once "./app/components/header.php";
require_once "./app/components/footer.php";
require_once "./app/components/doctype.php";


$errors = [];

   $email = $_POST["email"] ?? "";
    $firstname = $_POST["firstname"] ?? "";
    $lastname = $_POST["lastname"] ?? "";
    $age = $_POST["age"] ?? "";

if(isset($_POST["submit"])) {
   if (empty($firstname)) {
        $errors["firstname"] = "un prenom doit etre fournis.";
    }
    if (empty($lastname)) {
        $errors["lastname"] = "un nom doit etre fournis.";
    }
    if (empty($email)) {
        $errors["email"] = "une adresse email doit etre fournis.";
    }elseif (!str_contains($email, "@")) {
        $errors["email"] = "l'adresse email doit containir un arobas.";
    }


    if (empty($age)) {
        $errors["age"] = "l'age doit etre un nombre.";
    }elseif ($age < 18) {
        $errors["age"] = "vous devez etre majeure pour collectioner des pokemons.";
    }

    print_r($errors);
  
    // require_once "./app/database/connect.php";

    // $stmt = $pdo->prepare("
    //     insert into users (email, firstname, lastname, age)
    //     values (:email, :firstname, :lastname, :age)
    // ");

    // $stmt->bindValue(":email", $email, PDO::PARAM_STR);
    // $stmt->bindValue(":firstname", $firstname, PDO::PARAM_STR);
    // $stmt->bindValue(":lastname", $lastname, PDO::PARAM_STR);
    // $stmt->bindValue(":age", $age, PDO::PARAM_INT);

    // $stmt->execute();

    // header("Location: ./index.php");
    // exit;
}
?>


<?php  makeDoctype(["links" => ["./public/stylesheets/pages/signup.css"]]);  ?>
<?php  makeHeader();  ?>
<main class="container mt-5">
    <h1 class= "text-center mb-4"> Inscription</h1>
    <form method= "post" action="<?= $_SERVER ["PHP_SELF"]?>" class="row" novalidate>
    
           <div class=" mb-3 col-md-6 col-lg-3"> 
             <label for="firstname" class="form-label "> Nom:
                    <input type="text"
                            name="firstname" 
                            id="firstname"
                            class="form-control"
                            placeholder="doe">
              </label>
         </div> 
       
        <div class=" mb-3 col-md-6 col-lg-3"> 
             <label for="lastname" class="form-label"> Prénom:
                    <input type="text"
                            name="lastname" 
                            id="lastname"
                            class="form-control"
                            placeholder="bob">
              </label>
         </div>

           <div class=" mb-3 col-md-6 col-lg-3"> 
             <label for="emai" class="form-label"> Adresse email:
                    <input type="email"
                            name="email" 
                            id="email"
                            class="form-control"
                            placeholder="bob@gmail.com">
              </label>
         </div>

           <div class=" mb-3 col-md-6 col-lg-3"> 
             <label for="age" class="form-label "> Age:
                    <input type="number"
                            name="age" 
                            id="age"
                            class="form-control"
                            placeholder="22">
              </label>
         </div>

         <div class=" mb-3 col-md-6r">
            <button class="btn btn-primary" name="submit"> Soumettre </button>
         </div>

    </form>

</main>
<?php  makeFooter();  ?>