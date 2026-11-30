PBO PRAKTIKUM PERTEMUAN 09 - POLIMORFISME

Isi folder:
- hewan_classes.php : class dasar dan fungsi bunyikan() PHP
- polimorfisme.php : contoh polimorfisme PHP
- polimorfisme.cpp : contoh polimorfisme C++ (C++11 atau lebih baru)
- Main.java         : contoh polimorfisme Java
- kumpulan_php.php  : eksperimen kumpulan objek PHP (memanggil contoh PHP)
- README.txt        : petunjuk penggunaan

PHP / XAMPP:
1. Salin folder ini ke C:\xampp\htdocs\pbo09 (ubah nama folder menjadi pbo09).
2. Jalankan Apache di XAMPP.
3. Buka http://localhost/pbo09/polimorfisme.php
4. Kumpulan objek: buka http://localhost/pbo09/kumpulan_php.php

PHP CLI (opsional): php polimorfisme.php dan php kumpulan_php.php
C++ (MinGW): g++ -std=c++11 polimorfisme.cpp -o polimorfisme.exe lalu .\polimorfisme.exe
Java: javac Main.java lalu java Main

Output utama yang diharapkan:
Meong!
Guk guk!
Kukuruyuk!

Latihan modul: tambahkan class Sapi/Bebek, hapus suara() Kucing, ubah urutan objek,
tambahkan objek Hewan, dan tambahkan class baru tanpa mengubah fungsi bunyikan().
