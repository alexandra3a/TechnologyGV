<?php
/**
 * Convert a phpMyAdmin MariaDB SQL dump into portable PostgreSQL SQL.
 * Usage: php scripts/convert-mariadb-to-pgsql.php input.sql output.sql [schema]
 */

if ($argc < 3) {
    fwrite(STDERR, "Usage: php convert-mariadb-to-pgsql.php input.sql output.sql [schema]\n");
    exit(2);
}

$input = $argv[1];
$output = $argv[2];
$schema = $argv[3] ?? 'system';
if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $schema)) {
    throw new InvalidArgumentException('Invalid PostgreSQL schema name.');
}
if (!is_file($input) || !is_readable($input)) {
    throw new RuntimeException('Input dump is missing or unreadable.');
}

function pgIdent(string $name): string
{
    return '"'.str_replace('"', '""', $name).'"';
}

function stripLeadingComments(string $sql): string
{
    $sql = ltrim($sql);
    while ($sql !== '') {
        if (str_starts_with($sql, '--')) {
            $newline = strpos($sql, "\n");
            $sql = $newline === false ? '' : ltrim(substr($sql, $newline + 1));
            continue;
        }
        if (str_starts_with($sql, '/*')) {
            $end = strpos($sql, '*/', 2);
            $sql = $end === false ? '' : ltrim(substr($sql, $end + 2));
            continue;
        }
        break;
    }
    return trim($sql);
}

function mysqlStringToPhp(string $token): string
{
    $raw = substr($token, 1, -1);
    $result = '';
    $length = strlen($raw);
    for ($i = 0; $i < $length; $i++) {
        $char = $raw[$i];
        if ($char === "'" && ($raw[$i + 1] ?? '') === "'") {
            $result .= "'";
            $i++;
            continue;
        }
        if ($char === '\\' && $i + 1 < $length) {
            $next = $raw[++$i];
            $result .= match ($next) {
                '0' => "\0",
                'b' => "\x08",
                'n' => "\n",
                'r' => "\r",
                't' => "\t",
                'Z' => "\x1a",
                default => $next,
            };
            continue;
        }
        $result .= $char;
    }
    return $result;
}

function pgValue(string $token): string
{
    global $zeroDateCount;
    $token = trim($token);
    if (strcasecmp($token, 'NULL') === 0) return 'NULL';
    if (preg_match("/^b'([01])'$/i", $token, $m)) return $m[1] === '1' ? 'TRUE' : 'FALSE';
    if (preg_match('/^0x([0-9a-f]+)$/i', $token, $m)) return "decode('".strtolower($m[1])."','hex')";
    if (preg_match('/^[+-]?(?:\d+(?:\.\d*)?|\.\d+)(?:[eE][+-]?\d+)?$/', $token)) return $token;
    if (strlen($token) >= 2 && $token[0] === "'" && $token[strlen($token) - 1] === "'") {
        $value = mysqlStringToPhp($token);
        if (preg_match('/^0000-00-00(?:[ T]00:00:00)?$/', $value)) {
            $zeroDateCount++;
            return 'NULL';
        }
        if (str_contains($value, "\0")) {
            throw new RuntimeException('Dump has NUL in a text field; PostgreSQL text cannot store NUL bytes.');
        }
        return "'".str_replace("'", "''", $value)."'";
    }
    if (preg_match('/^_utf8mb4\s*(.+)$/is', $token, $m)) return pgValue($m[1]);
    if ($token === '0000-00-00 00:00:00') {
        $zeroDateCount++;
        return 'NULL';
    }
    throw new RuntimeException('Unsupported SQL value token: '.substr($token, 0, 100));
}

function parseTuples(string $values, ?callable $onField = null): array
{
    $tuples = [];
    $len = strlen($values);
    $i = 0;
    while ($i < $len) {
        while ($i < $len && (ctype_space($values[$i]) || $values[$i] === ',')) $i++;
        if ($i >= $len) break;
        if ($values[$i] !== '(') throw new RuntimeException('Expected tuple in INSERT data.');
        $i++;
        $fields = [];
        $token = '';
        $quoted = false;
        while ($i < $len) {
            $char = $values[$i];
            if ($quoted) {
                $token .= $char;
                if ($char === '\\' && $i + 1 < $len) {
                    $token .= $values[++$i];
                } elseif ($char === "'" && ($values[$i + 1] ?? '') === "'") {
                    $token .= $values[++$i];
                } elseif ($char === "'") {
                    $quoted = false;
                }
                $i++;
                continue;
            }
            if ($char === "'") {
                $quoted = true;
                $token .= $char;
                $i++;
                continue;
            }
            if ($char === ',') {
                if ($onField) $onField($token, count($tuples), count($fields));
                $fields[] = pgValue($token);
                $token = '';
                $i++;
                continue;
            }
            if ($char === ')') {
                if ($onField) $onField($token, count($tuples), count($fields));
                $fields[] = pgValue($token);
                $tuples[] = '('.implode(', ', $fields).')';
                $token = '';
                $i++;
                break;
            }
            $token .= $char;
            $i++;
        }
        if ($quoted) throw new RuntimeException('Unterminated SQL string in INSERT.');
    }
    return $tuples;
}

function pgType(string $definition): string
{
    $definition = preg_replace('/\s+UNSIGNED\b/i', '', $definition);
    $definition = preg_replace('/\b(bigint|int|integer|smallint|tinyint|mediumint)\s*\(\d+\)/i', '$1', $definition);
    $definition = preg_replace('/\bdouble\s+precision\b/i', 'DOUBLE PRECISION', $definition);
    $definition = preg_replace('/\bdouble\b/i', 'DOUBLE PRECISION', $definition);
    $definition = preg_replace('/\blongtext\b|\bmediumtext\b|\blongblob\b|\bmediumblob\b/i', 'TEXT', $definition);
    $definition = preg_replace('/\b(datetime|timestamp)\b/i', 'TIMESTAMP', $definition);
    $definition = preg_replace('/\btinyint\b/i', 'SMALLINT', $definition);
    $definition = preg_replace('/\bmediumint\b/i', 'INTEGER', $definition);
    $definition = preg_replace('/\bint\b/i', 'INTEGER', $definition);
    $definition = preg_replace('/\bbit\s*\(\s*1\s*\)/i', 'BOOLEAN', $definition);
    $definition = preg_replace('/\bbit\s*\(\s*\d+\s*\)/i', 'TEXT', $definition);
    $definition = preg_replace('/\bAUTO_INCREMENT\b/i', '', $definition);
    $definition = preg_replace('/\bCHARACTER SET\s+[a-zA-Z0-9_]+/i', '', $definition);
    $definition = preg_replace('/\bCOLLATE\s+[a-zA-Z0-9_]+/i', '', $definition);
    $definition = trim(preg_replace('/\s+/', ' ', $definition));
    $definition = preg_replace("/DEFAULT b'([01])'/i", 'DEFAULT $1', $definition);
    $definition = preg_replace('/current_timestamp\s*\(\s*\)/i', 'CURRENT_TIMESTAMP', $definition);
    if (preg_match('/^BOOLEAN\b/i', $definition)) {
        $definition = preg_replace('/\bDEFAULT\s+1\b/i', 'DEFAULT TRUE', $definition);
        $definition = preg_replace('/\bDEFAULT\s+0\b/i', 'DEFAULT FALSE', $definition);
    }
    return $definition;
}

$raw = file_get_contents($input);
$length = strlen($raw);
$statements = [];
$start = 0;
$quote = null;
$lineComment = false;
$blockComment = false;
for ($i = 0; $i < $length; $i++) {
    $char = $raw[$i];
    $next = $raw[$i + 1] ?? '';
    if ($lineComment) {
        if ($char === "\n") $lineComment = false;
        continue;
    }
    if ($blockComment) {
        if ($char === '*' && $next === '/') { $blockComment = false; $i++; }
        continue;
    }
    if ($quote !== null) {
        if ($quote === "'" && $char === '\\' && $i + 1 < $length) { $i++; continue; }
        if ($char === $quote) {
            if (($raw[$i + 1] ?? '') === $quote && $quote !== '`') { $i++; continue; }
            $quote = null;
        }
        continue;
    }
    if ($char === '-' && $next === '-' && (($raw[$i + 2] ?? ' ') === ' ' || ctype_space($raw[$i + 2] ?? ' '))) { $lineComment = true; $i++; continue; }
    if ($char === '/' && $next === '*') { $blockComment = true; $i++; continue; }
    if ($char === "'" || $char === '"' || $char === '`') { $quote = $char; continue; }
    if ($char === ';') {
        $statements[] = substr($raw, $start, $i - $start + 1);
        $start = $i + 1;
    }
}
if (trim(substr($raw, $start)) !== '') $statements[] = substr($raw, $start);

$schemaSql = pgIdent($schema);
$out = "SET client_encoding = 'UTF8';\nSET standard_conforming_strings = on;\nSET search_path = {$schemaSql};\nBEGIN;\n";
$nullableColumns = [];
foreach ($statements as $statement) {
    $sql = stripLeadingComments($statement);
    if (!preg_match('/^INSERT INTO\s+`([^`]+)`\s*\((.*?)\)\s*VALUES\s*(.*);?$/is', $sql, $m)) continue;
    preg_match_all('/`([^`]+)`/', $m[2], $columnMatches);
    $table = $m[1];
    parseTuples(rtrim(trim($m[3]), ';'), function ($value, $tupleIndex, $columnIndex) use (&$nullableColumns, $table, $columnMatches) {
        if (strcasecmp(trim($value), 'NULL') === 0 || preg_match("/^'0000-00-00(?:[ T]00:00:00)?'$/", trim($value))) {
            $nullableColumns[$table][$columnMatches[1][$columnIndex]] = true;
        }
    });
}
$zeroDateCount = 0;
$autoStarts = [];
$autoTables = [];
foreach ($statements as $statement) {
    $sql = stripLeadingComments($statement);
    if (preg_match('/^ALTER TABLE\s+`([^`]+)`\s+MODIFY\s+`id`\s+.*?AUTO_INCREMENT(?:\s*,\s*AUTO_INCREMENT\s*=\s*(\d+))?\s*;?$/is', $sql, $m)) {
        $autoTables[$m[1]] = isset($m[2]) ? (int) $m[2] : 1;
    }
}
$created = 0;
$rows = 0;
foreach ($statements as $statement) {
    $sql = stripLeadingComments($statement);
    if ($sql === '' || preg_match('/^SET\b/i', $sql) || preg_match('/^START TRANSACTION/i', $sql) || preg_match('/^COMMIT\b/i', $sql) || preg_match('/^USE\b/i', $sql)) continue;
    if (preg_match('/^CREATE TABLE\s+`([^`]+)`\s*\((.*)\)\s*ENGINE=/is', $sql, $m)) {
        $table = $m[1];
        $body = $m[2];
        $columns = [];
        foreach (preg_split('/,\s*\n/', $body) as $definition) {
            if (!preg_match('/^\s*`([^`]+)`\s+(.+)$/is', $definition, $cm)) continue;
            $column = $cm[1];
            $type = pgType(trim($cm[2]));
            if (isset($nullableColumns[$table][$column])) {
                $type = preg_replace('/\bNOT NULL\b/i', '', $type);
            }
            if (strtolower($column) === 'id' && isset($autoTables[$table])) {
                $type = preg_replace('/\bNOT NULL\b/i', '', $type);
                $type = 'BIGINT GENERATED BY DEFAULT AS IDENTITY NOT NULL';
                $autoStarts[$table] = $autoTables[$table];
            }
            $columns[] = pgIdent($column).' '.$type;
        }
        if (!$columns) throw new RuntimeException('No columns parsed for table '.$table);
        $out .= 'CREATE TABLE '.$schemaSql.'.'.pgIdent($table)." (\n  ".implode(",\n  ", $columns)."\n);\n";
        $created++;
        continue;
    }
    if (preg_match('/^INSERT INTO\s+`([^`]+)`\s*\((.*?)\)\s*VALUES\s*(.*);?$/is', $sql, $m)) {
        $table = $m[1];
        preg_match_all('/`([^`]+)`/', $m[2], $columnMatches);
        $columns = array_map('pgIdent', $columnMatches[1]);
        $tuples = parseTuples(rtrim(trim($m[3]), ';'));
        if ($tuples) {
            $out .= 'INSERT INTO '.$schemaSql.'.'.pgIdent($table).' ('.implode(', ', $columns).") VALUES\n".implode(",\n", $tuples).";\n";
            $rows += count($tuples);
        }
        continue;
    }
    if (preg_match('/^ALTER TABLE\s+`([^`]+)`\s+ADD PRIMARY KEY\s*\((.*?)\)\s*;?$/is', $sql, $m)) {
        preg_match_all('/`([^`]+)`/', $m[2], $keyMatches);
        $keys = array_map('pgIdent', $keyMatches[1]);
        $out .= 'ALTER TABLE '.$schemaSql.'.'.pgIdent($m[1]).' ADD PRIMARY KEY ('.implode(', ', $keys).");\n";
        continue;
    }
    if (preg_match('/^ALTER TABLE\s+`([^`]+)`\s+MODIFY\s+`id`\s+.*?AUTO_INCREMENT(?:\s*,\s*AUTO_INCREMENT\s*=\s*(\d+))?\s*;?$/is', $sql, $m)) {
        $autoStarts[$m[1]] = isset($m[2]) ? (int) $m[2] : 1;
        continue;
    }
    if (preg_match('/^ALTER TABLE\s+`/i', $sql)) continue;
    if (preg_match('/^CREATE\s+(?:DATABASE|SCHEMA|INDEX|UNIQUE INDEX)/i', $sql)) continue;
    if (preg_match('/^DROP\s+/i', $sql) || preg_match('/^LOCK\s+/i', $sql) || preg_match('/^UNLOCK\s+/i', $sql)) continue;
    if (str_starts_with($sql, '/*!')) continue;
}
foreach ($autoStarts as $table => $startValue) {
    $startValue = max(1, $startValue);
    $out .= 'SELECT setval(pg_get_serial_sequence('."'".$schema.".".$table."'".', '."'id'".'), GREATEST(COALESCE((SELECT MAX("id") FROM '.$schemaSql.'.'.pgIdent($table).'), 0), '.($startValue).'), COALESCE((SELECT MAX("id") FROM '.$schemaSql.'.'.pgIdent($table).'), 0) >= '.($startValue).');' . "\n";
}
$out .= 'GRANT USAGE, CREATE ON SCHEMA '.$schemaSql.' TO postgres;'."\n";
$out .= "COMMIT;\n";
file_put_contents($output, $out);
echo json_encode(['output' => $output, 'tables' => $created, 'rows' => $rows, 'zero_dates' => $zeroDateCount, 'nullable_exceptions' => $nullableColumns, 'bytes' => strlen($out)], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)."\n";
