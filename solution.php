<?php
$count = 0;
while (true) {
    $answer = trim(fgets(STDIN));
    $lastSymbol = substr($answer, -1);
    if ($lastSymbol == "!") {
        if ($answer == "ПОКА!") {
            $year = rand(1930, 1950);
            echo "НЕТ, НИ РАЗУ С $year ГОДА!\n";
            $count += 1;
            if ($count == 3) {
                echo "ДО СВИДАНИЯ, МИЛЫЙ!";
                break;
            }
        } else {
            $year = rand(1930, 1950);
            echo "НЕТ, НИ РАЗУ С $year ГОДА!\n";
            $count = 0;
        }
    } else {
        echo "АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
        $count = 0;
    }
}