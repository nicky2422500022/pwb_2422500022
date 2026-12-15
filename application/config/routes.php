<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'dashboard';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['admin'] = 'administrator/Admin_dashboard_controller/index';
$route['admin/login'] = 'administrator/Admin_auth_controller/index';
$route['admin/logout'] = 'administrator/Admin_auth_controller/logout';
$route['admin/kategori'] = 'administrator/Kategori_controller/index';
$route['admin/kategori/tambah'] = 'administrator/Kategori_controller/tambah_kategori';
$route['admin/kategori/hapus/(:num)'] = 'administrator/Kategori_controller/hapus_kategori/$1';
$route['admin/kategori/ubah/(:num)'] = 'administrator/Kategori_controller/ubah_kategori/$1';
$route['admin/produk'] = 'administrator/Produk_controller/index';
$route['admin/produk/tambah'] = 'administrator/Produk_controller/tambah_produk';
$route['admin/produk/ubah/(:num)'] = 'administrator/Produk_controller/ubah_produk/$1';
$route['admin/produk/hapus/(:num)'] = 'administrator/Produk_controller/hapus_produk/$1';
$route['admin/produk/hapus_gambar/(:num)/(:num)'] = 'administrator/Produk_controller/hapus_gambar/$1/$2';
$route['admin/produk/ubah_gambar/(:num)/(:num)'] = 'administrator/Produk_controller/ubah_gambar/$1/$2';

$route['admin/kota'] = 'administrator/Kota2422500022_controller/index';
$route['admin/kota/tambah'] = 'administrator/Kota2422500022_controller/tambah_kota';
$route['admin/kota/hapus/(:num)'] = 'administrator/Kota2422500022_controller/hapus_kota/$1';
$route['admin/kota/ubah/(:num)'] = 'administrator/Kota2422500022_controller/ubah_kota/$1';

$route['login'] = 'pelanggan_controller/login';
$route['register'] = 'pelanggan_controller/register';
$route['logout'] = 'pelanggan_controller/logout';
$route['profil'] = 'pelanggan_controller/profil';

$route['produk'] = 'produk_controller/detail';
$route['produk/(:num)'] = 'produk_controller/detail/$1';

$route['keranjang'] = 'keranjang_controller/index';
$route['keranjang/tambah'] = 'keranjang_controller/tambah';
$route['keranjang/ubah'] = 'keranjang_controller/ubah_keranjang';
$route['keranjang/hapus'] = 'keranjang_controller/hapus_produk_keranjang';

$route['pesanan'] = 'pesanan_controller/index';
$route['pesanan/tambah'] = 'pesanan_controller/tambah_pesanan';

$route['pembayaran/(:num)'] = 'pembayaran_controller/index/$1';

$route['admin/pesanan'] = 'administrator/admin_pesanan_controller/index';
$route['admin/pesanan/cetak/(:num)'] = 'administrator/admin_pesanan_controller/cetak_struk/$1';
$route['admin/pesanan/input-kirim/(:num)'] = 'administrator/admin_pesanan_controller/input_pengiriman/$1';
$route['admin/pesanan/data-kirim/(:num)'] = 'administrator/admin_pesanan_controller/data_kirim/$1';
$route['admin/pesanan/cetak-kirim/(:num)'] = 'administrator/admin_pesanan_controller/cetak_kirim/$1';

$route['admin/laporan'] = 'administrator/admin_laporan_controller/index';
