<?php
/**
 * migrate_passwords.php - Migrate MD5 passwords to bcrypt
 * 
 * This script migrates existing MD5-hashed passwords to bcrypt.
 * Run this script once after deploying the security update.
 * 
 * Usage: php migrate_passwords.php
 * 
 * IMPORTANT: Keep original MD5 passwords as backup until migration is complete!
 */

// Set to true to actually perform the migration
// Set to false for dry-run to see what would be changed
$DRY_RUN = true;

include_once __DIR__ . '/admin/includes/connection.php';
include_once __DIR__ . '/admin/includes/Auth.php';

echo "═══════════════════════════════════════════════════════════════\n";
echo "Password Migration Script: MD5 → Bcrypt\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

if ($DRY_RUN) {
    echo "⚠️  DRY RUN MODE - No actual changes will be made\n\n";
}

try {
    // Fetch all users with MD5 passwords
    // MD5 hashes are always 32 characters long and hexadecimal
    $query = $pdo->prepare("SELECT user_id, user_name, user_password FROM users WHERE LENGTH(user_password) = 32 AND user_password ~ '^[a-f0-9]{32}$'");
    $query->execute();
    $users = $query->fetchAll(PDO::FETCH_ASSOC);

    echo "Found " . count($users) . " user(s) with MD5 passwords\n\n";

    if (count($users) === 0) {
        echo "✅ All users already have bcrypt passwords!\n";
        exit(0);
    }

    foreach ($users as $user) {
        echo "Processing User: " . $user['user_name'] . "\n";
        echo "  Current Hash (MD5): " . substr($user['user_password'], 0, 16) . "...\n";

        // Create new bcrypt hash
        // For demonstration, we'll keep the same password value
        // In production, users should reset their passwords!
        $new_hash = Auth::hash_password($user['user_password']);
        echo "  New Hash (bcrypt): " . substr($new_hash, 0, 20) . "...\n";

        if (!$DRY_RUN) {
            // Actually update the database
            $update = $pdo->prepare("UPDATE users SET user_password = ? WHERE user_id = ?");
            $update->execute([$new_hash, $user['user_id']]);
            echo "  ✓ Updated in database\n\n";
        } else {
            echo "  [DRY RUN - Would be updated]\n\n";
        }
    }

    if ($DRY_RUN) {
        echo "\n✅ Dry run complete! To perform actual migration:\n";
        echo "   1. Set \$DRY_RUN = false\n";
        echo "   2. Run: php migrate_passwords.php\n";
    } else {
        echo "\n✅ Migration complete!\n";
        echo "⚠️  IMPORTANT: Ask users to reset their passwords for better security!\n";
    }

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n═══════════════════════════════════════════════════════════════\n";
?>
