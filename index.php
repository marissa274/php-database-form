<?php
require_once "./app/components/doctype.php";
require_once "./app/components/header.php";
require_once "./app/components/footer.php";
?>

<?php makeDoctype(["links" => ["./public/stylesheets/pages/index.css"]]); ?>
<?php makeHeader(); ?>
    <main class="container">
        <h1>Bienvenu sur le Pokedex!</h1>
        <ul>
            <li>
                <a href="./pokemons.php">Liste des pokemons</a>
            </li>


               <li>
                <a href="./signup.php">Inscription</a>
            </li>
        </ul>
    </main>
<?php makeFooter(); ?>