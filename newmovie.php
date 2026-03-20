<?php
    require_once __DIR__ . "/templates/header.php";

    require_once("dao/UserDAO.php");
    require_once("models/User.php");

    $user = new User();
    $userDao = new UserDAO($conn, $BASE_URL);

    $UserData = $userDao->verifyToken();
?>
    <div id="main-container" class="container-fluid">
        <div class="offset-md-4 col-md-4 new-movie-container">
            <h1 class="page-title">Adicionar Filme</h1>
            <p class="page-description">Adicione sua crítica e compartilhe seu filme!</p>
            <form action="movie_process.php" id="add-movie-form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="type" value="create">
                <div class="form-group mb-3">
                    <label for="title">Título:</label>
                    <input type="text" class="form-control" id="title" name="title" placeholder="Digite o título do seu filme">
                </div>
                <div class="form-group mb-3">
                    <label for="image">Imagem:</label>
                    <input type="file" class="form-control-file" id="image" name="image">
                </div>
                <div class="form-group mb-3">
                    <label for="length">Duração:</label>
                    <input type="text" class="form-control" id="length" name="length" placeholder="Digite a duração do filme">
                </div>
                <div class="form-group mb-3">
                    <label for="category">Categoria:</label>
                    <select name="category" class="form-control" id="category">
                        <option value="">Selecione uma categoria</option>
                        <option value="Ação">Ação</option>
                        <option value="Drama">Drama</option>
                        <option value="Romance">Romance</option>
                        <option value="Besteirol">Besteirol</option>
                    </select>    
                </div>
                <div class="form-group mb-3">
                    <label for="trailer">Trailer:</label>
                    <input type="text" class="form-control" id="trailer" name="trailer" placeholder="Insira o link do trailer">
                </div>
                <div class="form-group mb-3">
                    <label for="description">Descrição:</label>
                    <textarea class="form-control" id="description" name="description" rows="5" placeholder="Descreva o filme..">
                    </textarea>
                </div>
                <input type="submit" class="btn card-btn" value="Adicionar filme">
            </form>
        </div>
    </div>

<?php
    require_once __DIR__ . "/templates/footer.php";
?>


