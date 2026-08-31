<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VillageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    protected function normalizeLocationName($value)
    {
        if (!is_string($value) && !is_numeric($value)) {
            return '';
        }

        $value = trim((string) $value);
        $value = preg_replace('/\s+/', ' ', $value);
        $value = preg_replace('/^(kabupaten|kota)\s+/i', '', $value);

        return strtolower($value);
    }

    public function run()
    {
        $jsonPath = __DIR__ . '/kodepos.json';

        if (!file_exists($jsonPath)) {
            return;
        }

        $districtMap = DB::table('districts')
            ->join('regencies', 'regencies.id', '=', 'districts.regency_id')
            ->join('provinces', 'provinces.id', '=', 'regencies.province_id')
            ->select([
                'districts.id as district_id',
                'provinces.name as province_name',
                'regencies.name as regency_name',
                'districts.name as district_name',
            ])
            ->get()
            ->mapWithKeys(function ($district) {
                $key = $this->normalizeLocationName($district->province_name)
                    . '|' . $this->normalizeLocationName($district->regency_name)
                    . '|' . $this->normalizeLocationName($district->district_name);

                return [$key => (int) $district->district_id];
            })
            ->toArray();

        $handle = fopen($jsonPath, 'rb');

        if ($handle === false) {
            return;
        }

        $buffer = '';
        $insertRows = [];

        while (($chunk = fread($handle, 65536)) !== false && $chunk !== '') {
            $buffer .= $chunk;

            while (true) {
                $start = strpos($buffer, '{');

                if ($start === false) {
                    $buffer = '';
                    break;
                }

                $inString = false;
                $escaped = false;
                $depth = 0;

                $found = false;

                for ($i = $start; $i < strlen($buffer); $i++) {
                    $char = $buffer[$i];

                    if ($inString) {
                        if ($escaped) {
                            $escaped = false;
                            continue;
                        }

                        if ($char === '\\') {
                            $escaped = true;
                            continue;
                        }

                        if ($char === '"') {
                            $inString = false;
                        }

                        continue;
                    }

                    if ($char === '"') {
                        $inString = true;
                        continue;
                    }

                    if ($char === '{') {
                        $depth++;
                        continue;
                    }

                    if ($char === '}') {
                        $depth--;

                        if ($depth === 0) {
                            $object = substr($buffer, $start, $i - $start + 1);
                            $record = json_decode($object, true);

                            if (is_array($record) && isset($record['village'], $record['district'], $record['regency'], $record['province'])) {
                                $districtKey = $this->normalizeLocationName($record['province'])
                                    . '|' . $this->normalizeLocationName($record['regency'])
                                    . '|' . $this->normalizeLocationName($record['district']);
                                $districtId = $districtMap[$districtKey] ?? null;

                                if ($districtId) {
                                    $name = trim((string) $record['village']);
                                    $code = trim((string) $record['code']);

                                    if ($name !== '') {
                                        $uniqueKey = $districtId . '|' . strtolower($name);

                                        if (!isset($insertRows[$uniqueKey])) {
                                            $insertRows[$uniqueKey] = [
                                                'district_id' => $districtId,
                                                'name' => $name,
                                                'code' => $code,
                                                'created_at' => now(),
                                                'updated_at' => now(),
                                            ];
                                        }
                                    }
                                }
                            }

                            $buffer = substr($buffer, $i + 1);
                            $found = true;
                            break;
                        }
                    }
                }

                if (!$found) {
                    break;
                }

                if (count($insertRows) >= 500) {
                    DB::table('villages')->insertOrIgnore(array_values($insertRows));
                    $insertRows = [];
                }
            }
        }

        fclose($handle);

        if (!empty($insertRows)) {
            DB::table('villages')->insertOrIgnore(array_values($insertRows));
        }
    }
}
