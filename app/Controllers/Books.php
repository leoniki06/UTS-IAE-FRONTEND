<?php

namespace App\Controllers;

class Books extends BaseController
{
    private $apiUrl = 'http://localhost:8000/api/books';

    public function index()
    {
        $client = \Config\Services::curlrequest();
        
        try {
            $response = $client->get($this->apiUrl);
            $books = json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            $books = [];
        }

        $data = [
            'title' => 'Daftar Buku',
            'books' => $books
        ];

        return view('books/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Buku Baru',
            'kategori_options' => ['Fiksi', 'Non-Fiksi', 'Komik']
        ];

        return view('books/create', $data);
    }

    public function store()
    {
        $client = \Config\Services::curlrequest();
        
        $data = [
            'judul' => $this->request->getPost('judul'),
            'pengarang' => $this->request->getPost('pengarang'),
            'penerbit' => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
            'jumlah_halaman' => $this->request->getPost('jumlah_halaman'),
            'kategori' => $this->request->getPost('kategori'),
            'isbn' => $this->request->getPost('isbn'),
        ];

        try {
            $response = $client->post($this->apiUrl, [
                'json' => $data
            ]);
            
            return redirect()->to('/books')->with('success', 'Buku berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan buku: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $client = \Config\Services::curlrequest();
        
        try {
            $response = $client->get($this->apiUrl . '/' . $id);
            $book = json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return redirect()->to('/books')->with('error', 'Buku tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Buku',
            'book' => $book,
            'kategori_options' => ['Fiksi', 'Non-Fiksi', 'Komik'],
            'status_options' => ['Tersedia', 'Dipinjam']
        ];

        return view('books/edit', $data);
    }

    public function update($id)
    {
        $client = \Config\Services::curlrequest();
        
        $data = [
            'judul' => $this->request->getPost('judul'),
            'pengarang' => $this->request->getPost('pengarang'),
            'penerbit' => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
            'jumlah_halaman' => $this->request->getPost('jumlah_halaman'),
            'kategori' => $this->request->getPost('kategori'),
            'isbn' => $this->request->getPost('isbn'),
            'status' => $this->request->getPost('status'),
        ];

        try {
            $response = $client->put($this->apiUrl . '/' . $id, [
                'json' => $data
            ]);
            
            return redirect()->to('/books')->with('success', 'Buku berhasil diupdate');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengupdate buku: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        $client = \Config\Services::curlrequest();
        
        try {
            $response = $client->delete($this->apiUrl . '/' . $id);
            return redirect()->to('/books')->with('success', 'Buku berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->to('/books')->with('error', 'Gagal menghapus buku: ' . $e->getMessage());
        }
    }
}
