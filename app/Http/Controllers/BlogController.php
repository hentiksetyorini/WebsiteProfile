<?php

namespace App\Http\Controllers;

class BlogController extends Controller
{
    private $artikels = [
            [
                "judul" => "Pentingnya Backend Developer Dalam Sebuah Website",
                "penulis" => "Aniela",
                "tanggal" => "03 Mei 2025",
                "isi" => "Backend developer adalah seseorang yang bertanggung jawab terhadap proses di balik layar sebuah website. Jika frontend berfokus pada tampilan yang dilihat pengguna, maka backend mengatur bagaimana data diproses, disimpan, dan ditampilkan sesuai kebutuhan sistem."
            ],
            [
                "judul" => "Mengenal Laravel Framework Untuk Pemula",
                "penulis" => "Aniela",
                "tanggal" => "03 Mei 2025",
                "isi" => "Laravel merupakan salah satu framework PHP yang paling populer digunakan untuk membangun website modern. Framework ini dibuat untuk mempermudah proses pengembangan aplikasi web dengan struktur kode yang rapi, aman, dan efisien."
            ],
            [
                "judul" => "TailwindCSS Solusi Desain Website Modern",
                "penulis" => "Aniela",
                "tanggal" => "03 Mei 2025",
                "isi" => "TailwindCSS adalah framework CSS yang banyak digunakan untuk membuat tampilan website modern dan responsif. Berbeda dengan framework lain, Tailwind menggunakan utility class sehingga developer bisa langsung menata elemen HTML."
            ]
        ];

        public function index() 
        {
            return view('blog', ['artikels' => $this->artikels]);
        }

       public function article1()
    {
        $artikel = $this->artikels[0];
        return view('blog.article1', compact('artikel'));
    }


    public function article2()
    {
        $artikel = $this->artikels[1];
        return view('blog.article2', compact('artikel'));
    }

    public function article3()
    {
        $artikel = $this->artikels[2];
        return view('blog.article3', compact('artikel'));
    }

//    public function artikels(int $artikel){
//     return 'artikel dengan ID = '.$artikel;
//    }
    }
