<?php

namespace Database\Seeders;

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LaporanKarhutla;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SyncWilayahLaporanSeeder extends Seeder
{
    public function run(): void
    {
        $path = public_path('geojson/banyumas.geojson');

        if (!file_exists($path)) {
            throw new RuntimeException(
                'File GeoJSON Banyumas tidak ditemukan: ' . $path
            );
        }

        $geojson = json_decode(
            file_get_contents($path),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $features = $geojson['features'] ?? [];

        $jumlahCocok = 0;
        $jumlahTidakCocok = 0;

        $laporan = LaporanKarhutla::query()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        DB::transaction(function () use (
            $laporan,
            $features,
            &$jumlahCocok,
            &$jumlahTidakCocok
        ) {
            foreach ($laporan as $item) {
                $latitude = (float) $item->latitude;
                $longitude = (float) $item->longitude;

                $wilayahDitemukan = null;

                foreach ($features as $feature) {
                    $geometry = $feature['geometry'] ?? null;
                    $properties = $feature['properties'] ?? [];

                    if (!$geometry) {
                        continue;
                    }

                    if ($this->isInsideGeometry(
                        $longitude,
                        $latitude,
                        $geometry
                    )) {
                        $wilayahDitemukan = [
                            'desa_kelurahan' => $properties['WADMKD'] ?? null,
                            'kecamatan' => $properties['WADMKC'] ?? null,
                        ];

                        break;
                    }
                }

                if ($wilayahDitemukan !== null) {
                    $item->desa_kelurahan =
                        $wilayahDitemukan['desa_kelurahan'];

                    $item->kecamatan =
                        $wilayahDitemukan['kecamatan'];

                    $item->save();

                    $jumlahCocok++;
                } else {
                    $jumlahTidakCocok++;
                }
            }
        });

        $this->command->info(
            "Berhasil mencocokkan: {$jumlahCocok} laporan."
        );

        $this->command->warn(
            "Tidak ditemukan wilayah: {$jumlahTidakCocok} laporan."
        );
    }

    private function isInsideGeometry(
        float $longitude,
        float $latitude,
        array $geometry
    ): bool {
        $type = $geometry['type'] ?? null;
        $coordinates = $geometry['coordinates'] ?? [];

        if ($type === 'Polygon') {
            return $this->isInsidePolygon(
                $longitude,
                $latitude,
                $coordinates
            );
        }

        if ($type === 'MultiPolygon') {
            foreach ($coordinates as $polygon) {
                if ($this->isInsidePolygon(
                    $longitude,
                    $latitude,
                    $polygon
                )) {
                    return true;
                }
            }
        }

        return false;
    }

    private function isInsidePolygon(
        float $longitude,
        float $latitude,
        array $rings
    ): bool {
        if (empty($rings)) {
            return false;
        }

        // Cek batas luar polygon.
        if (!$this->isInsideRing(
            $longitude,
            $latitude,
            $rings[0]
        )) {
            return false;
        }

        // Cek lubang di dalam polygon.
        for ($i = 1; $i < count($rings); $i++) {
            if ($this->isInsideRing(
                $longitude,
                $latitude,
                $rings[$i]
            )) {
                return false;
            }
        }

        return true;
    }

    private function isInsideRing(
        float $longitude,
        float $latitude,
        array $ring
    ): bool {
        $inside = false;
        $count = count($ring);

        if ($count < 3) {
            return false;
        }

        for ($i = 0, $j = $count - 1; $i < $count; $j = $i++) {
            $xi = (float) $ring[$i][0];
            $yi = (float) $ring[$i][1];

            $xj = (float) $ring[$j][0];
            $yj = (float) $ring[$j][1];

            $intersect = (
                (($yi > $latitude) !== ($yj > $latitude))
                &&
                ($longitude < (
                    ($xj - $xi) * ($latitude - $yi)
                    / (($yj - $yi) ?: 0.0000000001)
                    + $xi
                ))
            );

            if ($intersect) {
                $inside = !$inside;
            }
        }

        return $inside;
    }
}
