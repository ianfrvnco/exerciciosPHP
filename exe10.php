<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados dos Exercícios de PHP</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            background-color: #373c40ff;
            color: #212529;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            overflow: hidden; /* Para conter o box-shadow */
        }
        h1 {
            background-color: #007bff;
            color: white;
            padding: 20px;
            margin: 0;
            text-align: center;
        }
        .exercicio {
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
        }
        .exercicio:last-child {
            border-bottom: none;
        }
        .exercicio h3 {
            margin-top: 0;
            color: #0056b3;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }
        .resultado {
            background-color: #e9f5ff;
            border: 1px solid #b3d7ff;
            padding: 10px 15px;
            border-radius: 4px;
            margin-top: 10px;
        }
        .resultado strong {
            color: #004a99;
        }
        code {
            background-color: #e8e8e8;
            padding: 2px 5px;
            border-radius: 3px;
        }
        ul, ol {
            padding-left: 20px;
        }
    </style>
</head>










<body>


    <div class="container">
        <h1>Resultados dos Exercícios de PHP</h1>


        <?php
        // Bloco de código PHP começa aqui


        // ----------------------------------------------------
        // Exercício Exemplo: Quadrado de um número
        echo "<div class='exercicio'>";
        echo "<h3>Vogal ou Consoante?</h3>";
        $let1 = "b";
        echo "<p>Letra: <code>$let1</code></p>";
        
        switch ($let1){
            case "a":
                echo "<h4>Vogal</h4>";
                break;
            case "e":
                echo "<h4>Vogal/h4>";
                break;
            case "i":
                echo "<h4>Vogal</h4>";
                break;
            case "o":
                echo "<h4>Vogal</h4>";
                break;
            case "u":
                echo "<h4>Vogal</h4>";
                break;
            default: 
                echo "<h4>Consoante</h4>";
                break;
        }        
        echo "</div>";

        // Fim do bloco PHP
        ?>
    </div>
</body>
</html>


