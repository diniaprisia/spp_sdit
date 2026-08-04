<?php
$keep = \App\Models\SlipGaji::where('unit','SDIT KOPAJA')
    ->selectRaw('MAX(id) as id')
    ->groupBy('nama_pegawai','bulan','tahun')
    ->pluck('id');

$deleted = \App\Models\SlipGaji::where('unit','SDIT KOPAJA')
    ->whereNotIn('id', $keep)
    ->forceDelete();

echo "Dihapus: " . $deleted . " Sisa: " . \App\Models\SlipGaji::where('unit','SDIT KOPAJA')->count();
