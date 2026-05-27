<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Admin::login');
$routes->get('/home/coba-parameter/(:alphanum)/(:num)/(:alphanum)', 'Home::belajar_segment/$1/$2/$3');
$routes->get('test-db', 'Admin::index');
$routes->get('/admin/login-admin', 'Admin::login');
$routes->get('/admin/dashboard-admin', 'Admin::dashboard');
$routes->post('/admin/autentikasi-login', 'Admin::autentikasi');
$routes->get('/admin/logout', 'Admin::logout');

// Routes untuk module admin
$routes->get('/admin/master-data-admin', 'Admin::master_data_admin');
$routes->get('/admin/input-data-admin', 'Admin::input_data_admin');
$routes->post('/admin/simpan-admin', 'Admin::simpan_data_admin');
$routes->get('/admin/edit-data-admin/(:alphanum)', 'Admin::edit_data_admin/$1');
$routes->post('/admin/update-admin', 'Admin::update_data_admin');
$routes->get('/admin/hapus-data-admin/(:alphanum)', 'Admin::hapus_data_admin/$1');

// Routes Anggota
$routes->get('/admin/master-data-anggota', 'Anggota::master_data_anggota');
$routes->get('/admin/input-data-anggota', 'Anggota::input_data_anggota');
$routes->post('/admin/simpan-anggota', 'Anggota::simpan_data_anggota');
$routes->get('/admin/edit-data-anggota/(:alphanum)', 'Anggota::edit_data_anggota/$1');
$routes->post('/admin/update-anggota', 'Anggota::update_data_anggota');
$routes->get('/admin/hapus-data-anggota/(:alphanum)', 'Anggota::hapus_data_anggota/$1');

// Routes Rak
$routes->get('/admin/master-data-rak', 'Rak::master_data_rak');
$routes->get('/admin/input-data-rak', 'Rak::input_data_rak');
$routes->post('/admin/simpan-rak', 'Rak::simpan_data_rak');
$routes->get('/admin/edit-data-rak/(:alphanum)', 'Rak::edit_data_rak/$1');
$routes->post('/admin/update-rak', 'Rak::update_data_rak');
$routes->get('/admin/hapus-data-rak/(:alphanum)', 'Rak::hapus_data_rak/$1');

// Routes Kategori
$routes->get('/admin/master-data-kategori', 'Kategori::master_data_kategori');
$routes->get('/admin/input-data-kategori', 'Kategori::input_data_kategori');
$routes->post('/admin/simpan-kategori', 'Kategori::simpan_data_kategori');
$routes->get('/admin/edit-data-kategori/(:alphanum)', 'Kategori::edit_data_kategori/$1');
$routes->post('/admin/update-kategori', 'Kategori::update_data_kategori');
$routes->get('admin/hapus-data-kategori/(:alphanum)', 'Kategori::hapus_data_kategori/$1');

// Routes buku
$routes->get('/admin/master-data-buku', 'Buku::master_data_buku');
$routes->get('/admin/edit-data-buku/(:alphanum)', 'Buku::edit_data_buku/$1');
$routes->post('/admin/update-data-buku', 'Buku::update_data_buku');
$routes->get('/admin/hapus-data-buku/(:alphanum)', 'Buku::hapus_data_buku/$1');
$routes->get('/admin/input-data-buku', 'Buku::input_data_buku');
$routes->post('/admin/simpan-data-buku', 'Buku::simpan_data_buku');

// Peminjaman
$routes->get('/admin/data-transaksi-peminjaman', 'Peminjaman::data_transaksi_peminjaman');
$routes->get('/admin/peminjaman-step-1', 'Peminjaman::peminjaman_step1');
$routes->get('/admin/tes-qr', 'Peminjaman::tes_qr');
$routes->get('/admin/peminjaman-step-2', 'Peminjaman::peminjaman_step2');
$routes->post('/admin/peminjaman-step-2', 'Peminjaman::peminjaman_step2');
$routes->get('/admin/simpan-temp-pinjam/(:alphanum)', 'Peminjaman::simpan_temp_pinjam/$1');
$routes->get('/admin/hapus-temp/(:alphanum)', 'Peminjaman::hapus_peminjaman/$1');
$routes->get('/admin/simpan-transaksi-peminjaman', 'Peminjaman::simpan_transaksi_peminjaman' );
$routes->get('/admin/detail-peminjaman/(:alphanum)', 'Peminjaman::detail_peminjaman/$1');
$routes->get('/admin/kembalikan-buku/(:alphanum)/(:alphanum)', 'Peminjaman::kembalikan_buku/$1/$2');