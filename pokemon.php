<?php
require_once "./app/db/database.php";
require_once "./app/components/doctype.php";
require_once "./app/components/header.php";
require_once "./app/components/footer.php";

$id = $_GET['id'] ?? "0";

$db = db_connect();
$result = db_query($db, "select * from pokemon where id = $id");
$pokemon = pg_fetch_assoc($result);

$formattedId = str_pad($pokemon["id"], 3, "0", STR_PAD_LEFT);
?>

<?php makeDoctype([
    "title" => "Détail de " . $pokemon['name'],
    "links" => ["./public/stylesheets/pages/pokemon.css"]
]); ?>
<?php makeHeader(); ?>
    <main>
        <div class="container">
            <div class="row">
                <!-- Add details/stats for the pokemon -->
                <div class="pokemon col-12 col-md-4 col-lg-3 col-xl-2" data-pokemon="<?= $pokemon["name"] ?>" data-pokemon-id="<?= $pokemon["id"] ?>">
                    <figure>
                        <img loading="lazy" src="https://assets.pokemon.com/assets/cms2/img/pokedex/detail/<?= $formattedId ?>.png" alt="<?= $pokemon["name"] ?>">
                    </figure>
                    <div class="pokemon-info">
                        <span>#<?= $formattedId ?></span>
                        <h4><?= $pokemon["name"] ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </main>
<?php makeFooter(); ?>