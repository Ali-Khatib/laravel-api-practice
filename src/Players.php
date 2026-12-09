<?php

declare(strict_types=1);

namespace App;

class Players
{
    public function parse(string $csv): array
    {

        if (trim($csv) === '') {
            return [];
        }
        $rows = str_getcsv($csv, "\n", '"', '');
        $headers = str_getcsv(array_shift($rows), ',', '"', ' ');
        $result = [];

        foreach ($rows as $row) {
            $columns = str_getcsv($row, ',', '"', '');
            if (count($headers) !== count($columns)) {
                throw new \InvalidArgumentException('CSV row has an incorrect number of columns');
            }
            $player = array_combine($headers, $columns);
            if (empty($player['name']) || empty($player['email']) || trim($player['score']) === '') {
                throw new \InvalidArgumentException('Player name, email and score are required');
            }
            $player['score'] = (int) $player['score'];
            $result[] = $player;
        }

        return $result;
    }
}
