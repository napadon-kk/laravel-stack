<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // 1. PHP Version
    $phpVersion = phpversion();

    // 2. Extensions
    $extensions = get_loaded_extensions();
    sort($extensions);

    // 3. Database Drivers
    $availableDrivers = PDO::getAvailableDrivers();
    $dbDrivers = [
        'MySQL / MariaDB' => in_array('mysql', $availableDrivers),
        'PostgreSQL' => in_array('pgsql', $availableDrivers),
        'SQL Server' => in_array('sqlsrv', $availableDrivers),
        'SQLite' => in_array('sqlite', $availableDrivers),
    ];

    // 4. System Tools
    $systemTools = [
        'Node.js' => shell_exec('node -v 2>&1') ?? null,
        'NPM' => shell_exec('npm -v 2>&1') ?? null,
        'Bash' => shell_exec('bash --version 2>&1 | head -n 1') ?? null,
        'Nano' => shell_exec('nano --version 2>&1 | head -n 1') ?? null,
        'Git' => shell_exec('git --version 2>&1') ?? null,
        'Composer' => shell_exec('composer --version 2>&1 | head -n 1') ?? null,
    ];

    // Clean up versions (trim whitespace)
    $systemTools = array_map(fn($v) => $v ? trim($v) : null, $systemTools);

    return view('status', compact('phpVersion', 'extensions', 'dbDrivers', 'systemTools'));
});
