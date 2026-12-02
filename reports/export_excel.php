
<?php
ob_start();

session_start();

require_once __DIR__ . "/../app/config/Database.php";
require_once __DIR__ . "/../vendor/autoload.php";

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

if (!isset($_SESSION["username"])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION["role"] !== "admin") {
    die("Anda tidak memiliki akses.");
}

// Validasi tanggal
$start_date = $_GET["start_date"] ?? date("Y-m-01");
$end_date = $_GET["end_date"] ?? date("Y-m-d");

function validDate($date)
{
    $d = DateTime::createFromFormat("!Y-m-d", $date);
    return $d && $d->format("Y-m-d") === $date;
}

if (
    !validDate($start_date) ||
    !validDate($end_date) ||
    $start_date > $end_date
) {
    die("Rentang tanggal tidak valid.");
}

try {
    $database = new Database();
    $conn = $database->connect();

    // Mengambil data transaksi
    $sql = "SELECT
                p.id_payment,
                p.payment_method,
                p.amount_paid,
                p.change_amount,
                p.paid_at,
                o.order_code,
                o.customer_name,
                o.total_amount,
                u.full_name
            FROM payments p
            JOIN orders o ON p.id_order = o.id_order
            JOIN users u ON o.id_user = u.id_user
            WHERE p.payment_status = 'paid'
            AND p.paid_at >= :start_date
            AND p.paid_at < DATE_ADD(:end_date, INTERVAL 1 DAY)
            ORDER BY p.paid_at ASC";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        "start_date" => $start_date . " 00:00:00",
        "end_date" => $end_date . " 00:00:00"
    ]);

    $reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Membuat workbook Excel
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $sheet->setTitle("Laporan Penjualan");

    // Judul laporan
    $sheet->mergeCells("A1:J1");
    $sheet->setCellValue("A1", "LAPORAN PENJUALAN RESTORAN");

    $sheet->mergeCells("A2:J2");
    $sheet->setCellValue(
        "A2",
        "Periode: " .
        date("d-m-Y", strtotime($start_date)) .
        " sampai " .
        date("d-m-Y", strtotime($end_date))
    );

    // Header tabel
    $headers = [
        "No",
        "Kode Pesanan",
        "Pelanggan",
        "Kasir",
        "Metode Pembayaran",
        "Total Tagihan",
        "Uang Dibayarkan",
        "Uang Kembalian",
        "Status",
        "Tanggal Pembayaran"
    ];

    $sheet->fromArray($headers, NULL, "A4");

    // Memasukkan data transaksi
    $row = 5;
    $no = 1;

    $total_penjualan = 0;
    $total_dibayar = 0;
    $total_kembalian = 0;

    foreach ($reports as $report) {

        $sheet->fromArray([
            $no++,
            $report["order_code"],
            $report["customer_name"],
            $report["full_name"],
            strtoupper($report["payment_method"]),
            (float) $report["total_amount"],
            (float) $report["amount_paid"],
            (float) $report["change_amount"],
            "PAID",
            $report["paid_at"]
        ], NULL, "A" . $row);

        $total_penjualan += (float) $report["total_amount"];
        $total_dibayar += (float) $report["amount_paid"];
        $total_kembalian += (float) $report["change_amount"];

        $row++;
    }

    // Baris total
    $totalRow = $row;

    $sheet->setCellValue("E" . $totalRow, "TOTAL");
    $sheet->setCellValue("F" . $totalRow, $total_penjualan);
    $sheet->setCellValue("G" . $totalRow, $total_dibayar);
    $sheet->setCellValue("H" . $totalRow, $total_kembalian);

    // Format judul
    $sheet->getStyle("A1:J1")->applyFromArray([
        "font" => [
            "bold" => true,
            "size" => 16
        ],
        "alignment" => [
            "horizontal" => Alignment::HORIZONTAL_CENTER
        ]
    ]);

    $sheet->getStyle("A2:J2")->applyFromArray([
        "font" => [
            "italic" => true
        ],
        "alignment" => [
            "horizontal" => Alignment::HORIZONTAL_CENTER
        ]
    ]);

    // Format header
    $sheet->getStyle("A4:J4")->applyFromArray([
        "font" => [
            "bold" => true,
            "color" => [
                "rgb" => "FFFFFF"
            ]
        ],
        "fill" => [
            "fillType" => Fill::FILL_SOLID,
            "startColor" => [
                "rgb" => "212529"
            ]
        ],
        "alignment" => [
            "horizontal" => Alignment::HORIZONTAL_CENTER
        ]
    ]);

    // Format total
    $sheet->getStyle("E" . $totalRow . ":H" . $totalRow)
        ->applyFromArray([
            "font" => [
                "bold" => true
            ],
            "fill" => [
                "fillType" => Fill::FILL_SOLID,
                "startColor" => [
                    "rgb" => "D9EAD3"
                ]
            ]
        ]);

    // Format angka rupiah
    if ($totalRow > 5) {
        $sheet->getStyle("F5:H" . $totalRow)
            ->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');
    }

    // Border tabel
    $sheet->getStyle("A4:J" . $totalRow)
        ->getBorders()
        ->getAllBorders()
        ->setBorderStyle(Border::BORDER_THIN);

    // Lebar kolom otomatis
    foreach (range("A", "J") as $column) {
        $sheet->getColumnDimension($column)->setAutoSize(true);
    }

    $sheet->freezePane("A5");
    $sheet->setAutoFilter("A4:J" . max(4, $totalRow));

    // Nama file
    $filename = "Laporan_Penjualan_" .
        $start_date . "_sampai_" . $end_date . ".xlsx";

    // Membersihkan output sebelum mengirim file
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    // Header download Excel
    header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header("Cache-Control: max-age=0");

    // Menghasilkan file XLSX
    $writer = new Xlsx($spreadsheet);
    $writer->save("php://output");

    $spreadsheet->disconnectWorksheets();
    exit;

} catch (Throwable $e) {

    error_log($e->getMessage());

    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    http_response_code(500);
    echo "Gagal membuat laporan Excel. Periksa error log PHP.";
    exit;
}
