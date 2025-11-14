<?php

namespace Config;

class Midtrans
{
    public $serverKey = 'SB-Mid-server-3ZsE2qDc9vnEmuV3js_sTbt3'; // Ganti dengan Server Key Sandbox/Production
    public $clientKey = 'SB-Mid-client-X_dwp_rIucUe-s_a'; // Ganti dengan Client Key Sandbox/Production
    public $isProduction = false; // false untuk Sandbox, true untuk Production
    public $isSanitized = true; // Aktifkan sanitasi input
    public $is3ds = true; // Aktifkan 3D Secure untuk transaksi kartu kredit
}

