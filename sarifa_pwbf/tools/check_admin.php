<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$u = User::where('email', 'admin@example.com')->first();
if (! $u) {
    echo "NOT_FOUND\n";
    exit(0);
}

echo "FOUND\n";
echo "id: " . $u->id . "\n";
echo "email: " . $u->email . "\n";
echo "role: " . $u->role . "\n";
echo "password: " . $u->password . "\n";
echo "check: " . (Hash::check('password', $u->password) ? 'OK' : 'BAD') . "\n";
