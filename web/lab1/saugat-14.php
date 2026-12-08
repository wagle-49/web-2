<?php
function calculateMinCars($numberOfPeople) {
    $capacityPerCar = 5;
    $people = (int)$numberOfPeople;

    if ($people <= 0) {
        return 0;
    }

    $carsRequired = ceil($people / $capacityPerCar);

    return (int)$carsRequired;
}

$totalPeople = 24;
$minCars = calculateMinCars($totalPeople);

echo "For " . htmlspecialchars((string)$totalPeople, ENT_QUOTES, "UTF-8") . " people, the minimum number of cars required is: <strong>" . htmlspecialchars((string)$minCars, ENT_QUOTES, "UTF-8") . "</strong>";
?>