<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the application returns a successful response', function () {
    $this->get('/')->assertStatus(200);
    $this->get('/organisasi/tentang')->assertStatus(200);
    $this->get('/organisasi/susunan-pengurus')->assertStatus(200);
    $this->get('/organisasi/8-pokok-pikiran')->assertStatus(200);
    $this->get('/organisasi/contact')->assertStatus(200);
    $this->get('/berita')->assertStatus(200);
    $this->get('/pengumuman')->assertStatus(200);
    $this->get('/admin/login')->assertStatus(200);
    $this->get('/admin/dashboard')->assertRedirect('/admin/login');
});
