<?php
require __DIR__.'/module.php';
render_module($pdo, 'Perpustakaan', 'library_books', ['book_code' => ['label' => 'Kode Buku', 'type' => 'text', 'required' => true], 'title' => ['label' => 'Judul Buku', 'type' => 'text', 'required' => true], 'author' => ['label' => 'Penulis', 'type' => 'text', 'required' => false], 'publisher' => ['label' => 'Penerbit', 'type' => 'text', 'required' => false], 'stock' => ['label' => 'Stok', 'type' => 'number', 'required' => true]]);
