<?php

// 1
$a = 10;
$b = 2;

if ($b != 0) {
    $x = $a / $b;
    echo "1. Wynik: $x <br>";
} else {
    echo "1. Nie można dzielić przez 0. <br>";
}

// 2
$a = 8;
$b = 2;
$c = 6;
$d = 3;

if ($b != 0 && $d != 0) {
    $x = $a / $b + $c / $d;
    echo "2. Wynik: $x <br>";
} else {
    echo "2. Nie można dzielić przez 0. <br>";
}

// 3
$a = 10;
$b = 8;

if (($b - 4) != 0) {
    $x = ($a + 6) / ($b - 4);
    echo "3. Wynik: $x <br>";
} else {
    echo "3. Nie można dzielić przez 0. <br>";
}

// 4
$liczba = 12;

if ($liczba % 2 == 0) {
    echo "4. Liczba jest parzysta. <br>";
} else {
    echo "4. Liczba jest nieparzysta. <br>";
}

// 5
$a = 20;
$b = 5;

if ($b != 0) {
    if ($a % $b == 0) {
        echo "5. Pierwsza liczba jest podzielna przez drugą. <br>";
    } else {
        echo "5. Pierwsza liczba nie jest podzielna przez drugą. <br>";
    }
} else {
    echo "5. Nie można dzielić przez 0. <br>";
}

// 6
$liczba = -7;

if ($liczba > 0) {
    echo "6. Liczba dodatnia. <br>";
} elseif ($liczba < 0) {
    echo "6. Liczba ujemna. <br>";
} else {
    echo "6. Liczba równa 0. <br>";
}

// 7
$a = 5;
$b = 9;
$c = 3;

$max = max($a, $b, $c);

echo "7. Największa liczba: $max <br>";

// 8
$liczby = [7, 2, 9];

sort($liczby);

echo "8. Liczby rosnąco: ";

foreach ($liczby as $liczba) {
    echo $liczba . " ";
}

echo "<br>";

// 9
$rokUrodzenia = 2000;
$obecnyRok = 2026;

$wiek = $obecnyRok - $rokUrodzenia;

if ($wiek >= 18) {
    echo "9. Osoba jest pełnoletnia. <br>";
} else {
    echo "9. Osoba nie jest pełnoletnia. <br>";
}

// 10
$znak = "A";

if (ctype_upper($znak)) {
    echo "10. Duża litera. <br>";
} elseif (ctype_lower($znak)) {
    echo "10. Mała litera. <br>";
} elseif (ctype_digit($znak)) {
    echo "10. Cyfra. <br>";
} else {
    echo "10. Inny znak. <br>";
}

// 11
$liczba = 121;

if ($liczba == strrev($liczba)) {
    echo "11. Liczba jest palindromem. <br>";
} else {
    echo "11. Liczba nie jest palindromem. <br>";
}

// 12
$liczba = 22;

$cyfra1 = intdiv($liczba, 10);
$cyfra2 = $liczba % 10;

if (($cyfra1 % 2 == 0 && $cyfra2 % 2 == 0) || ($cyfra1 + $cyfra2 == 4)) {
    echo "12. Warunek został spełniony. <br>";
} else {
    echo "12. Warunek nie został spełniony. <br>";
}

// 13
$punkty = 85;

if ($punkty >= 0 && $punkty <= 29) {
    echo "13. Ocena niedostateczna";
} elseif ($punkty <= 59) {
    echo "13. Ocena dopuszczająca";
} elseif ($punkty <= 74) {
    echo "13. Ocena dostateczna";
} elseif ($punkty <= 89) {
    echo "13. Ocena dobra";
} elseif ($punkty <= 99) {
    echo "13. Ocena bardzo dobra";
} elseif ($punkty == 100) {
    echo "13. Ocena celująca";
} else {
    echo "13. Nieprawidłowa liczba punktów";
}

?>