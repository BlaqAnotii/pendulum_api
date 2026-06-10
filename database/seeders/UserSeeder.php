
---

## 📁 File 27: `database/seeders/UserSeeder.php`

```php
<?php
/**
 * PENDULUM360 - User Seeder
 * Creates sample users for testing
 */

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../app/Models/User.php';

use App\Models\User;

$userModel = new User();

// Create sample editor
$userModel->createUser([
    'fullname' => 'John Editor',
    'email' => 'editor@pendulum360.com',
    'password' => 'Editor123!',
    'role' => 'editor'
]);

// Create sample journalist
$userModel->createUser([
    'fullname' => 'Jane Journalist',
    'email' => 'journalist@pendulum360.com',
    'password' => 'Journalist123!',
    'role' => 'journalist'
]);

// Create sample subscriber
$userModel->createUser([
    'fullname' => 'Mike Subscriber',
    'email' => 'subscriber@pendulum360.com',
    'password' => 'Subscriber123!',
    'role' => 'subscriber'
]);

echo "Sample users created successfully!\n";
echo "Editor: editor@pendulum360.com / Editor123!\n";
echo "Journalist: journalist@pendulum360.com / Journalist123!\n";
echo "Subscriber: subscriber@pendulum360.com / Subscriber123!\n";