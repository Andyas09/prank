<?php
namespace App\Exports;

use App\Models\Panggilan;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class PanggilanExport implements FromView
{
protected $endDate;
protected $kategori;

public function __construct($endDate = null, $kategori = 'Prank')
{
$this->endDate = $endDate;
$this->kategori = $kategori;
}

public function view(): View
{
$query = Panggilan::where('kategori', $this->kategori);

if ($this->endDate) {
$query->whereDate('waktu_laporan', $this->endDate);
}

$panggilan = $query->orderByDesc('waktu_laporan')->get();

return view('exports.panggilan_excel', compact('panggilan'));
}
}