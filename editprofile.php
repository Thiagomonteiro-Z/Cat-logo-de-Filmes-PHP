<?php
    require_once __DIR__ . "/templates/header.php";

    require_once("dao/UserDAO.php");
    require_once("models/User.php");

    $user = new User();
    $userDao = new UserDAO($conn, $BASE_URL);

    $UserData = $userDao->verifyToken();

    $fullname = $user->getFullName($UserData);

    if ($userData->image == "") {
        $userData->image = "user.png";
    }

?>
    <div id="main-container" class="container-fluid edit-profile-page">
        <div class="col-md-12">
            <form action="user_process.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="type" value="update">
                    <div class="row">
                        <div class="col-md-4">
                            <h1><?= $fullname ?> </h1>
                            <p class="page-description">Altere seus dados no formulário abaixo:</p>
                            <div class="form-group">
                                <label for="name">Nome:</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Digite o seu nome" value="<?= $userData->name ?>">
                            </div>
                            <div class="form-group">
                                <label for="lastname">Sobrenome:</label>
                                <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Digite o seu sobrenome" value="<?= $userData->lastname ?>">
                            </div>
                            <div class="form-group">
                                <label for="email">E-mail:</label>
                                <input type="text" readonly class="form-control disabled" id="email" name="email" placeholder="Digite o seu email" value="<?= $userData->email ?>">
                            </div>
                            <input type="submit" class="btn card-btn" value="Alterar">
                        </div>
                        <div class="col-md-4">
                            <div id="profile-image-container" style="background-image: url('img/users/<?= $userData->image ?>')" ></div>
                            <div class="form-group">
                                <label for="image">Foto:</label>
                                <input type="file" class="form-control-file" id="image" name="image" placeholder="Digite o seu nome" value="<?= $userData->image ?>">
                            </div>
                            <div class="form-group">
                                <label for="bio">Sobre você:</label>
                                <textarea class="form-control" id="bio" name="bio" rows="5" placeholder="Fale sobre você, um breve resumo."><?= $userData->bio ?></textarea>
                            </div>

                        </div>
                    </div>
            </form>
            <div class="row" id="change-password-container">
                <div class="col-md-4">
                    <h2>Alterar senha:</h2>
                    <p class="page-description">Digite sua senha e confirme:</p>
                    <form action="user_process.php" method="post">
                        <input type="hidden" name="type" value="changepassword">                        
                        <div class="form-group">
                            <label for="password">Senha:</label>
                            <input type="password" class="form-control" name="password" id="password" placeholder="Digite sua nova senha">
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">Confirme sua senha:</label>
                            <input type="password" class="form-control" name="confirm_password" id="confirm_password" placeholder="Confirme sua senha">
                        </div>
                        <input type="submit" class="btn card-btn" value="Alterar Senha">
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php
    require_once __DIR__ . "/templates/footer.php";
?>


