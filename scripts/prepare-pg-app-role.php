<?php
/** Create a temporary SQL file using the existing TechnologyGV app login, without printing its secret. */
require __DIR__.'/../vendor/autoload.php';
$project = dirname(__DIR__);
$env = Dotenv\Dotenv::createImmutable($project)->load();
$user = $env['DB_USERNAME'] ?? '';
$password = $env['DB_PASSWORD'] ?? '';
if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $user) || $password === '') {
    throw new RuntimeException('TechnologyGV DB_USERNAME/DB_PASSWORD must be set in its .env.');
}
$quoteIdent = fn (string $v) => '"'.str_replace('"', '""', $v).'"';
$quoteLiteral = fn (string $v) => "'".str_replace("'", "''", $v)."'";
$salt = random_bytes(16);
$iterations = 4096;
$salted = hash_pbkdf2('sha256', $password, $salt, $iterations, 32, true);
$clientKey = hash_hmac('sha256', 'Client Key', $salted, true);
$storedKey = hash('sha256', $clientKey, true);
$serverKey = hash_hmac('sha256', 'Server Key', $salted, true);
$verifier = 'SCRAM-SHA-256$'.$iterations.':'.base64_encode($salt).'$'.base64_encode($storedKey).':'.base64_encode($serverKey);
$role = $quoteIdent($user);
$sql = 'DO $do$ BEGIN IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = '.$quoteLiteral($user).') THEN CREATE ROLE '.$role.' LOGIN; ELSE ALTER ROLE '.$role.' LOGIN; END IF; END $do$;'."\n";
$sql .= "ALTER ROLE {$role} PASSWORD ".$quoteLiteral($verifier).";\n";
$sql .= "GRANT CONNECT ON DATABASE technology_gv TO {$role};\n";
$sql .= "GRANT USAGE, CREATE ON SCHEMA system TO {$role};\n";
$sql .= "GRANT SELECT, INSERT, UPDATE, DELETE, TRUNCATE, REFERENCES, TRIGGER ON ALL TABLES IN SCHEMA system TO {$role};\n";
$sql .= "GRANT USAGE, SELECT, UPDATE ON ALL SEQUENCES IN SCHEMA system TO {$role};\n";
$sql .= "ALTER DEFAULT PRIVILEGES FOR ROLE postgres IN SCHEMA system GRANT SELECT, INSERT, UPDATE, DELETE, TRUNCATE, REFERENCES, TRIGGER ON TABLES TO {$role};\n";
$sql .= "ALTER DEFAULT PRIVILEGES FOR ROLE postgres IN SCHEMA system GRANT USAGE, SELECT, UPDATE ON SEQUENCES TO {$role};\n";
$path = sys_get_temp_dir().DIRECTORY_SEPARATOR.'technology_gv_pg_role_'.bin2hex(random_bytes(6)).'.sql';
file_put_contents($path, $sql, LOCK_EX);
echo $path.PHP_EOL;
