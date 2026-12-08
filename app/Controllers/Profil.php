<?php

namespace App\Controllers;

class Profil extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'  => 'Profil Mahasiswa',
            'active' => 'profil',
            'user'   => $this->user(),
        ];

        return view('profil', $data);
    }
}