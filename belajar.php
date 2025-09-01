<?php
$barang = [
    ["nomor" => 1, "namaBuku" => "Sapiens", "harga" => 100000],
    ["nomor" => 2, "namaBuku" => "Psychology of money", "harga" => 80000],
    ["nomor" => 3, "namaBuku" => "Filosofi teras", "harga" => 80000],
    ["nomor" => 4, "namaBuku" => "Laut bercerita", "harga" => 95000],
    ["nomor" => 5, "namaBuku" => "Seporsi mie ayam sebelum mati", "harga" => 50000],
];

$total = 0;
$nama = readline("Masukkan nama pelanggan: ");

echo "\nDaftar Buku:\n";
foreach ($barang as $b) {
    echo $b["nomor"] . ". " . $b["namaBuku"] . " (Rp " . $b["harga"], 0, ',', '.' . ")\n";
}

$pilihanInput = readline("\nMasukkan nomor buku yang dibeli (pisahkan dengan koma): ");
$pilihan = array_map('intval', explode(',', $pilihanInput));

echo "===== STRUK PEMBELIAN =====\n";
echo "Nama Pelanggan : $nama\n";
echo "Buku yang dibeli:\n";
foreach ($pilihan as $buku) {
    foreach ($barang as $id) {
        if ($id["nomor"] == $buku) {
            echo "- " . $id["namaBuku"] . " (Rp " . $id["harga"], 0, ',', '.' . ")\n";
            $total += $id["harga"];
        }
    }
}
echo "----------------------------\n";
echo "Total Bayar : Rp " . $total, 0, ',', '.' . "\n";
echo "============================\n";