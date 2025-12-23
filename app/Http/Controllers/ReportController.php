<?php

namespace App\Http\Controllers;

use App\Models\Matkul;
use App\Models\Presence;
use App\Models\Mahasiswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isDosen()) {
            $matkuls = Matkul::where('dosen_id', $user->id)->get();
            return view('reports.index', compact('matkuls'));
        } else {
            // For mahasiswa, show their own reports
            $mahasiswa = $user->mahasiswa;
            $matkuls = $mahasiswa->matkuls;
            return view('reports.student-reports', compact('matkuls'));
        }
    }

    public function generate(Request $request)
    {
        $request->validate([
            'matkul_id' => 'required|exists:matkuls,id',
            'month' => 'nullable|date_format:Y-m',
            'type' => 'required|in:pdf,excel'
        ]);

        $matkul = Matkul::with(['mahasiswas.user', 'presences', 'dosen'])->findOrFail($request->matkul_id);

        // Check if user has access to this matkul
        $user = auth()->user();
        if ($user->isDosen() && $matkul->dosen_id !== $user->id) {
            abort(403);
        }
        if ($user->isMahasiswa() && !$user->mahasiswa->matkuls->contains($matkul)) {
            abort(403);
        }

        $month = $request->month ?: now()->format('Y-m');
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth();

        // Get attendance data
        $attendanceData = [];
        foreach ($matkul->mahasiswas as $mahasiswa) {
            $presences = Presence::where('matkul_id', $matkul->id)
                ->where('mahasiswa_id', $mahasiswa->id)
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->get()
                ->keyBy('tanggal');

            $stats = [
                'hadir' => 0,
                'izin' => 0,
                'sakit' => 0,
                'alpha' => 0,
                'total' => 0
            ];

            foreach ($presences as $presence) {
                $stats[$presence->status]++;
                $stats['total']++;
            }

            $attendanceData[] = [
                'mahasiswa' => $mahasiswa,
                'presences' => $presences,
                'stats' => $stats,
                'percentage' => $stats['total'] > 0 ? round(($stats['hadir'] / $stats['total']) * 100, 2) : 0
            ];
        }

        $data = [
            'matkul' => $matkul,
            'month' => $month,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'attendanceData' => $attendanceData,
            'generated_at' => now()
        ];

        if ($request->type === 'pdf') {
            $pdf = Pdf::loadView('reports.attendance-pdf', $data);
            return $pdf->download("laporan-presensi-{$matkul->nama}-{$month}.pdf");
        }

        // For Excel (CSV format)
        if ($request->type === 'excel') {
            return $this->generateExcelReport($matkul, $month, $attendanceData, $startDate, $endDate);
        }

        return back()->with('error', 'Tipe export tidak dikenal');
    }

    private function generateExcelReport($matkul, $month, $attendanceData, $startDate, $endDate)
    {
        $filename = "laporan-presensi-" . str_replace(' ', '-', $matkul->nama) . "-{$month}.xls";
        
        $callback = function () use ($matkul, $month, $attendanceData, $startDate, $endDate) {
            // Generate HTML table that Excel can open
            $html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
            $html .= '<head>';
            $html .= '<meta http-equiv="Content-Type" content="text/html; charset=utf-8">';
            $html .= '<!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>Laporan Presensi</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]-->';
            $html .= '<style>
                body { font-family: Calibri, Arial, sans-serif; }
                table { border-collapse: collapse; width: 100%; }
                .title { font-size: 18px; font-weight: bold; color: #1E40AF; text-align: center; padding: 15px; }
                .info { font-weight: bold; padding: 5px 10px; }
                .header { 
                    background-color: #1E40AF; 
                    color: white; 
                    font-weight: bold; 
                    text-align: center; 
                    padding: 10px;
                    border: 1px solid #1E40AF;
                }
                .data { 
                    border: 1px solid #CCCCCC; 
                    padding: 8px; 
                }
                .data-center { 
                    border: 1px solid #CCCCCC; 
                    padding: 8px; 
                    text-align: center; 
                }
                .percentage { 
                    border: 1px solid #CCCCCC; 
                    padding: 8px; 
                    text-align: center; 
                    background-color: #DCFCE7;
                    font-weight: bold;
                }
                .summary-header {
                    background-color: #E0F2FE;
                    font-weight: bold;
                    color: #1E40AF;
                    padding: 8px;
                }
                .summary-data {
                    background-color: #F0F9FF;
                    padding: 8px;
                }
                .spacer { height: 20px; }
            </style>';
            $html .= '</head><body>';
            
            // Title
            $html .= '<table>';
            $html .= '<tr><td colspan="9" class="title">LAPORAN PRESENSI MAHASISWA</td></tr>';
            $html .= '<tr><td colspan="9" class="spacer"></td></tr>';
            
            // Info
            $html .= '<tr><td colspan="9" class="info">Mata Kuliah: ' . htmlspecialchars($matkul->nama) . '</td></tr>';
            $html .= '<tr><td colspan="9" class="info">Dosen: ' . htmlspecialchars($matkul->dosen->name) . '</td></tr>';
            $html .= '<tr><td colspan="9" class="info">Periode: ' . $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y') . '</td></tr>';
            $html .= '<tr><td colspan="9" class="info">Tanggal Export: ' . now()->format('d/m/Y H:i:s') . '</td></tr>';
            $html .= '<tr><td colspan="9" class="spacer"></td></tr>';
            
            // Header
            $html .= '<tr>';
            $html .= '<td class="header">No</td>';
            $html .= '<td class="header">NIM</td>';
            $html .= '<td class="header">Nama Mahasiswa</td>';
            $html .= '<td class="header">Hadir</td>';
            $html .= '<td class="header">Izin</td>';
            $html .= '<td class="header">Sakit</td>';
            $html .= '<td class="header">Alpha</td>';
            $html .= '<td class="header">Total</td>';
            $html .= '<td class="header">Kehadiran (%)</td>';
            $html .= '</tr>';
            
            // Data rows
            $no = 1;
            foreach ($attendanceData as $data) {
                $html .= '<tr>';
                $html .= '<td class="data-center">' . $no++ . '</td>';
                $html .= '<td class="data">' . htmlspecialchars($data['mahasiswa']->nim) . '</td>';
                $html .= '<td class="data">' . htmlspecialchars($data['mahasiswa']->user->name) . '</td>';
                $html .= '<td class="data-center">' . $data['stats']['hadir'] . '</td>';
                $html .= '<td class="data-center">' . $data['stats']['izin'] . '</td>';
                $html .= '<td class="data-center">' . $data['stats']['sakit'] . '</td>';
                $html .= '<td class="data-center">' . $data['stats']['alpha'] . '</td>';
                $html .= '<td class="data-center">' . $data['stats']['total'] . '</td>';
                $html .= '<td class="percentage">' . $data['percentage'] . '%</td>';
                $html .= '</tr>';
            }
            
            $html .= '</table>';
            
            // Summary section
            $totalHadir = array_sum(array_map(fn($d) => $d['stats']['hadir'], $attendanceData));
            $totalIzin = array_sum(array_map(fn($d) => $d['stats']['izin'], $attendanceData));
            $totalSakit = array_sum(array_map(fn($d) => $d['stats']['sakit'], $attendanceData));
            $totalAlpha = array_sum(array_map(fn($d) => $d['stats']['alpha'], $attendanceData));
            $totalMahasiswa = count($attendanceData);
            
            $html .= '<br><br>';
            $html .= '<table>';
            $html .= '<tr><td colspan="2" class="summary-header">RINGKASAN STATISTIK</td></tr>';
            $html .= '<tr><td class="summary-data">Total Mahasiswa</td><td class="summary-data">' . $totalMahasiswa . '</td></tr>';
            $html .= '<tr><td class="summary-data">Total Kehadiran</td><td class="summary-data">' . $totalHadir . '</td></tr>';
            $html .= '<tr><td class="summary-data">Total Izin</td><td class="summary-data">' . $totalIzin . '</td></tr>';
            $html .= '<tr><td class="summary-data">Total Sakit</td><td class="summary-data">' . $totalSakit . '</td></tr>';
            $html .= '<tr><td class="summary-data">Total Alpha</td><td class="summary-data">' . $totalAlpha . '</td></tr>';
            $html .= '</table>';
            
            $html .= '</body></html>';
            
            echo $html;
        };
        
        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }

    public function studentReport(Request $request)
    {
        $user = auth()->user();
        $mahasiswa = $user->mahasiswa;
        $matkuls = $mahasiswa->matkuls()->with('dosen')->get();

        $matkulId = $request->get('matkul_id');
        if (!$matkulId && $matkuls->count() > 0) {
            $matkulId = $matkuls->first()->id;
        }

        $matkul = null;
        $presences = collect();
        $stats = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0, 'total' => 0];

        if ($matkulId) {
            $matkul = $matkuls->find($matkulId);
            if ($matkul) {
                $presences = Presence::where('matkul_id', $matkul->id)
                    ->where('mahasiswa_id', $mahasiswa->id)
                    ->orderBy('tanggal', 'desc')
                    ->get();

                foreach ($presences as $presence) {
                    $stats[$presence->status]++;
                    $stats['total']++;
                }
            }
        }

        return view('reports.student-reports', compact('mahasiswa', 'matkuls', 'matkul', 'presences', 'stats'));
    }
}