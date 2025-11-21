<?php

require_once 'PoleRozvrhu.php';

class Rozvrh{
    
    public int $pocetSkupin;
    private array $data = [];

    public function __construct(string $jsonFile) {
        $jsonContent = file_get_contents($jsonFile);
        $jsonData = json_decode($jsonContent, true);
        
        // Převedeme JSON data na objekty PoleRozvrhu
        foreach($jsonData as $item){
            if(!empty($item)){
                $this->data[] = new PoleRozvrhu($item);
            }
        }
        
        // Zjistíme maximální počet skupin
        $this->pocetSkupin = 1;
        foreach($this->data as $pole){
            if($pole->numberOfGroups > $this->pocetSkupin){
                $this->pocetSkupin = $pole->numberOfGroups;
            }
        }
    }

    public static function VypisRozvrh(string $jsonFile){
        $rozvrh = new self($jsonFile);
        
        $dny = ['Po', 'Út', 'St', 'Čt', 'Pá'];
        $hodiny = range(0, 9);
        
        // Připravíme data do struktury [den][hodina][skupina]
        $tabulka = [];
        foreach($dny as $den){
            foreach($hodiny as $hodina){
                for($sk = 1; $sk <= $rozvrh->pocetSkupin; $sk++){
                    $tabulka[$den][$hodina][$sk] = null;
                }
            }
        }
        
        // Naplníme tabulku daty
        foreach($rozvrh->data as $pole){
            if($pole->numberOfGroups == 1){
                // Pokud je jen 1 skupina, naplníme všechny skupiny stejnými daty
                for($sk = 1; $sk <= $rozvrh->pocetSkupin; $sk++){
                    $tabulka[$pole->day][$pole->lesson][$sk] = $pole;
                }
            } else {
                // Pokud je více skupin, naplníme jen konkrétní skupinu
                $tabulka[$pole->day][$pole->lesson][$pole->group] = $pole;
            }
        }
        
        // Vykreslíme HTML tabulku
        echo '<style>
            table { border-collapse: collapse; width: 100%; }
            th, td { border: 1px solid #333; padding: 8px; text-align: center; }
            th { background-color: #4CAF50; color: white; }
            .skupina-container { display: flex; }
            .skupina { flex: 1; padding: 5px; border-right: 1px solid #ddd; }
            .skupina:last-child { border-right: none; }
            .predmet { font-weight: bold; font-size: 14px; }
            .ucitel { font-size: 12px; color: #666; }
            .cislo-skupiny { font-size: 10px; color: #999; }
        </style>';
        
        echo '<table>';
        echo '<thead><tr><th>Hodina</th>';
        foreach($dny as $den){
            echo "<th>$den</th>";
        }
        echo '</tr></thead><tbody>';
        
        foreach($hodiny as $hodina){
            echo "<tr><td><strong>$hodina</strong></td>";
            foreach($dny as $den){
                echo "<td>";
                
                // Zkontrolujeme, jestli existují data pro tuto buňku
                $maData = false;
                for($sk = 1; $sk <= $rozvrh->pocetSkupin; $sk++){
                    if($tabulka[$den][$hodina][$sk] !== null){
                        $maData = true;
                        break;
                    }
                }
                
                if($maData){
                    // Zjistíme, jestli všechny skupiny mají stejná data
                    $prvniPole = $tabulka[$den][$hodina][1];
                    $stejneData = true;
                    
                    if($prvniPole !== null && $prvniPole->numberOfGroups > 1){
                        $stejneData = false;
                    }
                    
                    if($stejneData && $prvniPole !== null){
                        // Všechny skupiny mají stejná data - zobrazíme jen jednou
                        echo "<div class='predmet'>{$prvniPole->subject}</div>";
                        echo "<div class='ucitel'>{$prvniPole->teacher}</div>";
                    } else {
                        // Různá data pro různé skupiny - rozdělíme buňku
                        echo "<div class='skupina-container'>";
                        for($sk = 1; $sk <= $rozvrh->pocetSkupin; $sk++){
                            echo "<div class='skupina'>";
                            $pole = $tabulka[$den][$hodina][$sk];
                            if($pole !== null){
                                echo "<div class='predmet'>{$pole->subject}</div>";
                                echo "<div class='ucitel'>{$pole->teacher}</div>";
                                echo "<div class='cislo-skupiny'>Sk. $sk</div>";
                            } else {
                                echo "-";
                            }
                            echo "</div>";
                        }
                        echo "</div>";
                    }
                } else {
                    echo "-";
                }
                
                echo "</td>";
            }
            echo '</tr>';
        }
        
        echo '</tbody></table>';
    }
}