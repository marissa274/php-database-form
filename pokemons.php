<?php
require_once "./app/db/database.php";
require_once "./app/components/doctype.php";
require_once "./app/components/header.php";
require_once "./app/components/footer.php";

$db = db_connect();
$result = db_query($db, "select * from pokemon");
?>

<?php makeDoctype([
    "title" => "Liste des pokemons",
    "links" => ["./public/stylesheets/pages/pokemons.css"]
]); ?>
<?php makeHeader(); ?>
    <main class="container">
        <div class="container">
            <div class="pokemon-filter">
                <div>
                    <button class="is-selected">All</button>
                </div>

                <!-- Chaque type de pokémon -->
                <div>
                    <button>Fire</button>
                </div>
                <div>
                    <button>Water</button>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <?php while ($row = pg_fetch_assoc($result)) {
                    $formattedId = str_pad($row["id"], 3, "0", STR_PAD_LEFT);
                    ?>
                    <a class="pokemon col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2" href="./pokemon.php?id=<?= $row['id'] ?>">
                        <figure>
                            <img loading="lazy" src="https://assets.pokemon.com/assets/cms2/img/pokedex/detail/<?= $formattedId ?>.png" alt="<?= $row["name"] ?>">
                        </figure>
                        <div class="pokemon-info">
                            <span>#<?= $formattedId ?></span>
                            <h4><?= $row["name"] ?></h4>
                            <div class="types">
                                <?php
                                $sql = "select t.type from pokemon_type pt
                                join type t on pt.type_id = t.id 
                                where pokemon_id = " . $row["id"];

                                $typeResult = db_query($db, $sql);
                                while ($type = pg_fetch_assoc($typeResult)) {
                                    $type = $type["type"];
                                    $minimizeType = strtolower($type);
                                    ?>
                                    <span class="<?= $minimizeType ?>-type"><?= $type ?></span>
                                <?php } ?>
                            </div>
                        </div>
                    </a>
                <?php } ?>
            </div>
        </div>
    </main>
<?php makeFooter(); ?>