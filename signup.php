<?php

require_once "./app/components/header.php";
require_once "./app/components/footer.php";
require_once "./app/components/doctype.php";
?>


<?php  makeDoctype(["links" => ["./public/stylesheets/pages/signup.css"]]);  ?>
<?php  makeHeader();  ?>
<main class="container mt-5">
    <h1 class= "text-center mb-4"> Inscription</h1>
    <form method= "post" action="<?= $_SERVER ["PHP_SELF"]?>" class="row">
    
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
            <button class="btn btn-primary"> Soumettre </button>
         </div>

    </form>

</main>
<?php  makeFooter();  ?>