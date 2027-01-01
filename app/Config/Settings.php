<?php

namespace Config;

use CodeIgniter\Settings\Config\Settings as BaseSettings;

class Settings extends BaseSettings
{
    /**
     * E-Asfarm tidak menggunakan tabel legacy `settings` (Shield/Settings DB handler).
     * Gunakan array handler in-memory agar paket vendor tidak pernah melakukan query DB `settings`.
     *
     * @var string[]
     */
    public $handlers = ['array'];
}
