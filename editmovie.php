<?php
    require_once __DIR__ . "/templates/header.php";

    require_once("dao/UserDAO.php");
    require_once("models/User.php");
    require_once("dao/MovieDAO.php");

    $user = new User();
    $userDao = new UserDAO($conn, $BASE_URL);

    $UserData = $userDao->verifyToken();

    $movieDao = new MovieDAO($conn, $BASE_URL);

    $id = filter_input(INPUT_GET, "id");

    if (empty($id)) {
        
        $message->setMessage("O filme não foi encontrado!", "error", "index.php");

    } else {
        
        $movie = $movieDao->findById($id);

        if (!$movie) {
            $message->setMessage("O filme não foi encontrado!", "error", "index.php");
        }

    }

     if ($movie->image == "") {
        $movie->image = "movie_cover.png";
    }
?>
    <div id="main-container" class="container-fluid">
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-6 offset-md-1">
                    <h1><?= $movie->title ?></h1>
                    <p class="page-description">Altere os dados do filme no formulário abaixo:</p>
                    <form id="edit-movie-form" action="movie_process.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="type" value="update">
                        <input type="hidden" name="id" value="<?= $movie->id ?>">
                        <div class="form-group mb-3">
                            <label for="title">Título:</label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="Digite o título do seu filme" value="<?= $movie->title ?>">
                        </div>
                        <div class="form-group mb-3">
                            <label for="image">Imagem:</label>
                            <input type="file" class="form-control-file" id="image" name="image">
                        </div>
                        <div class="form-group mb-3">
                            <label for="length">Duração:</label>
                            <input type="text" class="form-control" id="length" name="length" placeholder="Digite a duração do filme" value="<?= $movie->length ?>">
                        </div>
                        <div class="form-group mb-3">
                            <label for="category">Categoria:</label>
                            <select name="category" class="form-control" id="category">
                                <option value="">Selecione uma categoria</option>
                                <option value="Ação" <?= $movie->category === "Ação" ? "selected" : "" ?>>Ação</option>
                                <option value="Drama" <?= $movie->category === "Drama" ? "selected" : "" ?>>Drama</option>
                                <option value="Romance" <?= $movie->category === "Roamance" ? "selected" : "" ?>>Romance</option>
                                <option value="Besteirol" <?= $movie->category === "Besteirol" ? "selected" : "" ?>>Besteirol</option>
                            </select>    
                        </div>
                        <div class="form-group mb-3">
                            <label for="trailer">Trailer:</label>
                            <input type="text" class="form-control" id="trailer" name="trailer" placeholder="Insira o link do trailer" value="<?= $movie->trailer ?>">
                        </div>
                        <div class="form-group mb-3">
                            <label for="description">Descrição:</label>
                            <textarea class="form-control" id="description" name="description" rows="5" placeholder="Descreva o filme..." ><?= $movie->description ?>
                            </textarea>
                        </div>
                        <input type="submit" class="btn card-btn" value="Editar filme">
                    </form>
                </div>
                <div class="col-md-3">
                    <div class="movie-image-container" style="background-image: url('img/movies/<?= $movie->image ?>')"></div>
                </div>
            </div>
        </div>
    </div>


<?php
    require_once __DIR__ . "/templates/footer.php";
?>
