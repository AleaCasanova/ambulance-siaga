<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\SettingAplikasi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KuitansiController extends Controller
{
    public function donasi(string $id)
    {
        $donasi = Donasi::findOrFail($id);

        // Terbilang dalam bahasa Indonesia
        $terbilang = $this->terbilang((int) $donasi->nominal) . ' Rupiah';

        // Nomor Kuitansi Format: KWT-SIAGA/YYYY/MM/XXXX
        // Gunakan 4 digit hash/numeric dari ID donasi agar unik dan konsisten
        $cleanId = preg_replace('/[^0-9]/', '', md5($donasi->id));
        $uniqueNum = str_pad(substr($cleanId, 0, 4), 4, '0', STR_PAD_LEFT);
        $nomorKuitansi = 'KWT-SIAGA/' . $donasi->created_at->format('Y/m') . '/' . $uniqueNum;

        // Nama organisasi dan info kontak dari pengaturan
        $namaOrg = SettingAplikasi::getVal('nama_organisasi', 'Jaringan Kemitraan Ambulans Siaga');
        $telepon = SettingAplikasi::getVal('telepon_darurat', '0812-3456-7890');
        $email = SettingAplikasi::getVal('email_organisasi', 'info@ambulansiaga.id');
        $alamat = SettingAplikasi::getVal('alamat_kantor', 'Posko Pusat Layanan Ambulans Siaga Terpadu');

        $tanggalIndo = Carbon::parse($donasi->created_at)->locale('id')->isoFormat('D MMMM Y');
        $waktuIndo = Carbon::parse($donasi->created_at)->locale('id')->isoFormat('D MMMM Y HH:mm') . ' WIB';

        return view('kuitansi.donasi', [
            'donasi' => $donasi,
            'terbilang' => $terbilang,
            'nomorKuitansi' => $nomorKuitansi,
            'namaOrg' => $namaOrg,
            'telepon' => $telepon,
            'email' => $email,
            'alamat' => $alamat,
            'tanggalIndo' => $tanggalIndo,
            'waktuIndo' => $waktuIndo,
        ]);
    }

    private function terbilang(float $angka): string
    {
        $angka = abs($angka);
        $baca = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];

        if ($angka < 12) {
            return $baca[(int) $angka];
        } elseif ($angka < 20) {
            return $this->terbilang($angka - 10) . ' Belas';
        } elseif ($angka < 100) {
            $sisa = $angka % 10;
            return $this->terbilang((int) ($angka / 10)) . ' Puluh' . ($sisa ? ' ' . $this->terbilang($sisa) : '');
        } elseif ($angka < 200) {
            $sisa = $angka - 100;
            return 'Seratus' . ($sisa ? ' ' . $this->terbilang($sisa) : '');
        } elseif ($angka < 1000) {
            $sisa = $angka % 100;
            return $this->terbilang((int) ($angka / 100)) . ' Ratus' . ($sisa ? ' ' . $this->terbilang($sisa) : '');
        } elseif ($angka < 2000) {
            $sisa = $angka - 1000;
            return 'Seribu' . ($sisa ? ' ' . $this->terbilang($sisa) : '');
        } elseif ($angka < 1000000) {
            $sisa = $angka % 1000;
            return $this->terbilang((int) ($angka / 1000)) . ' Ribu' . ($sisa ? ' ' . $this->terbilang($sisa) : '');
        } elseif ($angka < 1000000000) {
            $sisa = $angka % 1000000;
            return $this->terbilang((int) ($angka / 1000000)) . ' Juta' . ($sisa ? ' ' . $this->terbilang($sisa) : '');
        } elseif ($angka < 1000000000000) {
            $sisa = fmod($angka, 1000000000);
            return $this->terbilang((int) ($angka / 1000000000)) . ' Miliar' . ($sisa ? ' ' . $this->terbilang($sisa) : '');
        } else {
            $sisa = fmod($angka, 1000000000000);
            return $this->terbilang((int) ($angka / 1000000000000)) . ' Triliun' . ($sisa ? ' ' . $this->terbilang($sisa) : '');
        }
    }
}
