<?php
    require_once __DIR__ . "/templates/header.php";

    require_once("dao/MovieDAO.php");

    $movieDao = new MovieDAO($conn, $BASE_URL);

    $q = filter_input(INPUT_GET, "q");

    $movies = $movieDao->findByTitle($q);

?>
    <div id="main-container" class="container-fluid">
        <h2 class="section-title" id="search-title">Buscando por: <span id="search-result"><?= $q ?></span></h2>
        <p class="section-description">Resultados de busca</p>
        <div class="movies-container">
            <?php foreach($movies as $movie): ?>
                <?php require("templates/movie_card.php"); ?>
            <?php endforeach; ?>
            <?php if(count($movies) === 0): ?>
                <p class="empty-list">Ainda não há filmes para busca, <a class="back-link" href="index.php">Voltar</a></p>
            <?php endif; ?>

        </div>
    </div>

<?php
    require_once __DIR__ . "/templates/footer.php";
?>


