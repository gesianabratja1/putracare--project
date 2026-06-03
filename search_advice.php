<?php
include("db.php");
?>

<!DOCTYPE html>
<html lang="sq">

<head>

<meta charset="UTF-8">

<title>Këshilla për Kafshët</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

.result-card{
    margin-top:20px;
    padding:20px;
    border-radius:10px;
    background:#f8f9fa;
    border-left:5px solid #0d6efd;
}

</style>

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card p-4 shadow">

        <h2>🐾 Kërko Këshillë për Kafshën</h2>

        <form method="GET">

            <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Shkruaj simptomën..."
            required>

            <br>

            <button class="btn btn-primary">
                Kërko
            </button>

        </form>

        <hr>

<?php

if(isset($_GET['search'])){

    $search = trim($_GET['search']);

    $pdo = getPdo();

    $statement = $pdo->prepare(
        "SELECT * FROM pet_advice
         WHERE keyword LIKE :search"
    );

    $statement->execute([
        'search' => "%{$search}%"
    ]);

    $results = $statement->fetchAll();

    if(count($results) > 0){

        foreach($results as $row){

            echo "

            <div class='result-card'>

                <h4>{$row['keyword']}</h4>

                <p>{$row['answer']}</p>

            </div>

            ";

        }

    } else {

        echo "

        <div class='alert alert-danger'>

            Nuk u gjet informacion për këtë simptomë.

        </div>

        ";

    }

}

?>

    </div>

</div>

</body>
</html>