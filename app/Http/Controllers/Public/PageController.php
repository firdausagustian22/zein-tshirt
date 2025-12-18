<?php

namespace App\Http\Controllers\Public; // Pastikan namespace ini benar

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Menampilkan halaman Beranda (Homepage).
     */
    public function home(): View
    {
        // Data Produk Unggulan (jika masih digunakan, jika tidak bisa dihapus)
        // $featuredProducts = [ ... ];

        // Data Ringkasan Katalog (yang menyebabkan error)
        $catalogSummary = [
            ['title' => 'Kaos 30s', 'subtitle' => 'Kaos Combed 30s', 'desc' => 'Pilihan populer, nyaman & adem. Tersedia lengan pendek & panjang.', 'link' => route('catalog.index') . '#harga', 'icon' => 'fas fa-tshirt'],
            ['title' => 'Kaos 24s', 'subtitle' => 'Kaos Combed 24s', 'desc' => 'Lebih tebal dari 30s. Cocok untuk cuaca lebih dingin.', 'link' => route('catalog.index') . '#harga', 'icon' => 'fas fa-tshirt'],
            ['title' => 'Kaos Polo', 'subtitle' => 'Kaos Polo Pique', 'desc' => 'Tampilan kasual rapi dengan bahan Combed & CVC Pique.', 'link' => route('catalog.index') . '#harga', 'icon' => 'fas fa-user-tie'],
            ['title' => 'Rib & Tunik', 'subtitle' => 'Kaos Rib & Tunik', 'desc' => 'Produk akan segera hadir. Hubungi kami untuk info.', 'link' => route('contact'), 'icon' => 'fas fa-female'],
            ['title' => 'Sablon DTF', 'subtitle' => 'Jasa Sablon DTF', 'desc' => 'Cetak desain custom Anda dengan kualitas terbaik pada kaos polos.', 'link' => route('catalog.index') . '#harga', 'icon' => 'fas fa-paint-brush'],
            ['title' => 'Warna & Ukuran', 'subtitle' => 'Pilihan Lengkap', 'desc' => 'Jelajahi galeri warna dan temukan ukuran pas Anda.', 'link' => route('catalog.index') . '#warna', 'icon' => 'fas fa-palette'],
        ];

        // Kirim data ke view
        // return view('pages.home', compact('featuredProducts', 'catalogSummary')); // Jika featuredProducts masih dipakai
        return view('pages.home', compact('catalogSummary')); // Kirim hanya catalogSummary
    }

    /**
     * Menampilkan halaman Tentang Kami.
     */
    public function about(): View
    {
        return view('pages.about');
    }

    /**
     * Menampilkan halaman Kontak.
     */
    public function contact(): View
    {
        return view('pages.contact');
    }
}

