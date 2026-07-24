<?php

$hotels = [

    [
        'name' => 'Hotel Belvedere',
        'description' => 'Hotel Belvedere Descrizione',
        'parking' => true,
        'vote' => 4,
        'distance_to_center' => 10.4
    ],
    [
        'name' => 'Hotel Futuro',
        'description' => 'Hotel Futuro Descrizione',
        'parking' => true,
        'vote' => 2,
        'distance_to_center' => 2
    ],
    [
        'name' => 'Hotel Rivamare',
        'description' => 'Hotel Rivamare Descrizione',
        'parking' => false,
        'vote' => 1,
        'distance_to_center' => 1
    ],
    [
        'name' => 'Hotel Bellavista',
        'description' => 'Hotel Bellavista Descrizione',
        'parking' => false,
        'vote' => 5,
        'distance_to_center' => 5.5
    ],
    [
        'name' => 'Hotel Milano',
        'description' => 'Hotel Milano Descrizione',
        'parking' => true,
        'vote' => 2,
        'distance_to_center' => 50
    ],

];

$parking_requested = false;

if (isset($_GET['parking']) && $_GET['parking'] == 1) {
    //echo "parcheggi richiesti";
    $parking_requested = true;
}
$minimum_vote = 0;

if (isset($_GET['minimum_vote']) && $_GET['minimum_vote'] !== '') {
    $minimum_vote = (int) $_GET['minimum_vote'];
}

?>



<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Hotel</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous">
</head>

<body>
    <main class="container-fluid py-4">
        <h1>Hotel disponibili</h1>
        <hr>
        <h2>Filtri</h2>
        <hr class="mb-3">

        <form method="GET" class="mb-4">
            <div class="d-flex">
                <div class="form-control mb-3">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="parking"
                        value="1"
                        id="parking">

                    <label class="form-check-label" for="parking">
                        Mostra solo hotel con parcheggio
                    </label>
                </div>
                <div class="form-control mb-3">
                    <input id="minimum_vote" name="minimum_vote" type="number" min="1" max="5">
                    <label for="minimum_vote">Voto minimo</label>
                </div>
            </div>


            <button class="btn btn-dark" type="submit">
                Filtra
            </button>
        </form>


        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Descrizione</th>
                        <th>Parcheggio</th>
                        <th>Voto</th>
                        <th>Distanza dal centro</th>
                    </tr>
                </thead>
                <tbody>

                    <?php

                    foreach ($hotels as $hotel) {

                        if ($parking_requested) {

                            if (!$hotel['parking']) {
                                continue;
                            }
                        }
                        if ($hotel['vote'] < $minimum_vote) {
                            continue;
                        }
                        
                        if ($hotel['parking']) {
                            $parking = 'Sì';
                        } else {
                            $parking = 'No';
                        }

                        echo "<tr>";

                        echo "<td>" . $hotel['name'] . "</td>";
                        echo "<td>" . $hotel['description'] . "</td>";
                        echo "<td>" . $parking . "</td>";
                        echo "<td>" . $hotel['vote'] . "</td>";
                        echo "<td>" . $hotel['distance_to_center'] . " km</td>";

                        echo "</tr>";
                    }



                    ?>

                </tbody>
            </table>
        </div>

    </main>


</body>

</html>