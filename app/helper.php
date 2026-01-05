<?php

use App\Models\Perusahaan;

if(!function_exists('getPerusahaan')){
    function getPerusahaan()
    {
        return Perusahaan::findOrFail(session('perusahaan_id'));
    }
}