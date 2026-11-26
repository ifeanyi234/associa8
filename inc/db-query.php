<?php
/**
 * Prepared-statement helpers.
 *
 * Every value that reaches SQL must travel as a bound parameter. Use these helpers
 * instead of interpolating variables into SQL strings or calling mysqli_query()
 * with user-influenced input.
 *
 *   $result = db_query($conn, 'SELECT id FROM zones WHERE org_id = ? AND name = ?', [$orgId, $name]);
 *   while ($row = mysqli_fetch_assoc($result)) { ... }
 *
 * SQL identifiers (table/column names, sort directions) cannot be bound; pass them
 * through db_identifier() or an explicit allow-list.
 */

if (!function_exists('db_query')) {
    /**
     * Prepare, bind and execute a statement.
     *
     * @param array<int, int|float|string|bool|null> $params Positional values for each `?`.
     * @return mysqli_result|bool A result set for SELECT-like statements, true for writes, false on failure.
     */
    function db_query(mysqli $conn, string $sql, array $params = []): mysqli_result|bool
    {
        $statement = mysqli_prepare($conn, $sql);
        if (!$statement) {
            error_log('Database statement could not be prepared: ' . mysqli_error($conn));
            return false;
        }

        if ($params !== []) {
            $types = '';
            $values = [];
            foreach (array_values($params) as $value) {
                if (is_bool($value)) {
                    $value = (int) $value;
                }
                $types .= match (true) {
                    is_int($value) => 'i',
                    is_float($value) => 'd',
                    default => 's',
                };
                $values[] = $value === null ? null : (is_int($value) || is_float($value) ? $value : (string) $value);
            }
            if (!mysqli_stmt_bind_param($statement, $types, ...$values)) {
                error_log('Database statement parameters could not be bound: ' . mysqli_stmt_error($statement));
                mysqli_stmt_close($statement);
                return false;
            }
        }

        if (!mysqli_stmt_execute($statement)) {
            error_log('Database statement failed: ' . mysqli_stmt_error($statement));
            mysqli_stmt_close($statement);
            return false;
        }

        $result = mysqli_stmt_get_result($statement);
        if ($result === false) {
            // No result set: INSERT/UPDATE/DELETE or DDL succeeded.
            $ok = mysqli_stmt_errno($statement) === 0;
            mysqli_stmt_close($statement);
            return $ok;
        }
        mysqli_stmt_close($statement);
        return $result;
    }

    /** Fetch the first row of a query, or null. */
    function db_fetch_one(mysqli $conn, string $sql, array $params = []): ?array
    {
        $result = db_query($conn, $sql, $params);
        if (!$result instanceof mysqli_result) {
            return null;
        }
        $row = mysqli_fetch_assoc($result);
        mysqli_free_result($result);
        return $row ?: null;
    }

    /** Fetch every row of a query (empty array on failure). */
    function db_fetch_all(mysqli $conn, string $sql, array $params = []): array
    {
        $result = db_query($conn, $sql, $params);
        if (!$result instanceof mysqli_result) {
            return [];
        }
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_free_result($result);
        return $rows;
    }

    /** Validate a SQL identifier (alias, table or column name) before it is placed in SQL. */
    function db_identifier(string $identifier): string
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/D', $identifier)) {
            throw new InvalidArgumentException('Invalid SQL identifier.');
        }
        return $identifier;
    }

    /** Build "?, ?, ?" for an IN (...) list. Returns "NULL" for an empty list so the SQL stays valid. */
    function db_placeholders(array $values): string
    {
        return $values === [] ? 'NULL' : implode(', ', array_fill(0, count($values), '?'));
    }

    /** Escape LIKE wildcards in user input; pair with a bound parameter. */
    function db_like(string $value): string
    {
        return '%' . addcslashes($value, '%_\\') . '%';
    }
}
