<?php

require_once('./LuasLingkaran.php'); // panggil file

use App\Math\LuasLingkaran; // panggil class

$lingkaran = new LuasLingkaran(10);
$lingkaran->tampil('roda');

LuasLingkaran::testing();