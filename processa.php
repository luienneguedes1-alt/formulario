
<?php
// Receber os dados do formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $Usuario = htmlspecialchars(trim($_POST['Usuario']));
    $Matricula = htmlspecialchars(trim($_POST['Matricula']));
    $Idade = htmlspecialchars(trim($_POST['Idade']));
    $Curso = htmlspecialchars(trim($_POST['Curso']));

    // Verifica se todos os campos foram preenchidos
    if (!empty($Usuario) && !empty($Matricula) && !empty($Idade) && !empty($Curso)) {
        // Exibe os dados
        $linha = "$Usuario | $Matricula | $Idade | $Curso" . PHP_EOL;
        file_put_contents("usuarios.txt", $linha, FILE_APPEND);

        echo "<h1>Dados Cadastrados</h1>";
        echo "<p><a href='index.html'>Voltar</a></p>";
    } else {
        echo "<p>Preencha todos os campos.</p>";
    }

} else {
    echo "<p>Acesso inválido.</p>";
}
?>





