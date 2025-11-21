<?php

class Rozvrh{

public static function VypisRozvrh() : string{

        $grid = RozvrhGrid::PripavGrid();

        $dny = ["Pondělí", "Úterý", "Středa", "Čtvrtek","Pátek"];
        $hodiny = range(0,9,1);
        $casy = ["7:10 - 7:55","8:00 - 8:45","8:50 - 9:35","9:50 - 10:35","10:40 - 11:25","11:30 - 12:15","12:25 - 13:10","13:15 - 14:00","14:05 - 14:50","14:55 - 15:40"];

        $tabulka = '<table border="1">';
        $tabulka .= '<thead><tr><th>Den / Hodina</th>';
        
        $index = 0;

        foreach($hodiny as $hodina) { // napise header tabulky vypise hodiny a casy hodin
            $cas = $casy[$index];
            $index++;
            $tabulka .= "<th> <h4>$hodina</h4> <h4>$cas</h4> </th>";
        }

        $tabulka .= '</tr></thead><tbody>';
        
        foreach($dny as $den):
            $tabulka .= "<tr><td><strong>$den</strong></td>";
            
            foreach($hodiny as $hodina):
                $tabulka .= "<td>";
                if(isset($grid[$den][$hodina])) { //pokud najde v poli na pozici [$den][$hodina] vypise informace o hodine
                    foreach($grid[$den][$hodina] as $item): // pokud by v rozvrhu bylo více hodiny v jeden den a hodinu vypise vsechny takove

                        $tabulka .= "<div>";
                        
                        if($item->numberOfGroups > 1) {
                            $tabulka .= "S{$item->group}      ";
                            
                        }
                        $tabulka .= "{$item->class}<br>";
                        $tabulka .= "<strong>{$item->subject}</strong><br>";
                        $tabulka .= "{$item->teacher}<br>";
                        $tabulka .= "</div>";
                    endforeach;
                }
                $tabulka .= '</td>';
            endforeach;
            $tabulka .= '</tr>';
        endforeach; 
        $tabulka .= '</tbody></table>';
        
        return $tabulka;
    }
}