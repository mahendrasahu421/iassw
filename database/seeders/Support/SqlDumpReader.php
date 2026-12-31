<?php

namespace Database\Seeders\Support;

use Generator;

/**
 * Streams a phpMyAdmin / mysqldump .sql file and yields the data rows of every
 * INSERT statement, without loading the whole file in memory.
 *
 * yields: ['table' => string, 'columns' => string[], 'rows' => array[]]
 */
class SqlDumpReader
{
    public function __construct(private string $path) {}

    /** Yield complete SQL statements (handles ';' and newlines inside quoted strings). */
    public function statements(): Generator
    {
        $fh = fopen($this->path, 'rb');
        if (! $fh) {
            throw new \RuntimeException("Cannot open {$this->path}");
        }
        $buf = '';
        $inString = false;

        while (($line = fgets($fh)) !== false) {
            if ($buf === '' && ! $inString) {
                $t = ltrim($line);
                if ($t === '' || str_starts_with($t, '--') || str_starts_with($t, '#')) {
                    continue;
                }
            }
            $buf .= $line;
            $inString = $this->scanQuotes($line, $inString);

            if (! $inString && substr(rtrim($line), -1) === ';') {
                yield $buf;
                $buf = '';
            }
        }
        fclose($fh);
        if (trim($buf) !== '') {
            yield $buf;
        }
    }

    /** Yield one array per INSERT statement. */
    public function inserts(): Generator
    {
        foreach ($this->statements() as $sql) {
            if (! str_starts_with($sql, 'INSERT INTO')) {
                continue;
            }
            if (! preg_match('/^INSERT INTO `([^`]+)` \((.*?)\) VALUES\s*/s', $sql, $m)) {
                continue;
            }
            $columns = array_map(fn ($c) => trim($c, " `"), explode(',', $m[2]));
            $body = rtrim(substr($sql, strlen($m[0])));
            $body = rtrim($body, ';');

            yield ['table' => $m[1], 'columns' => $columns, 'rows' => $this->parseRows($body, count($columns))];
        }
    }

    /** Update "inside a quoted string" state after scanning one line. */
    private function scanQuotes(string $line, bool $in): bool
    {
        $i = 0;
        $n = strlen($line);
        while ($i < $n) {
            if ($in) {
                $i += strcspn($line, "\\'", $i);
                if ($i >= $n) {
                    break;
                }
                if ($line[$i] === '\\') {
                    $i += 2;
                    continue;
                }
                if (($line[$i + 1] ?? '') === "'") { // doubled quote
                    $i += 2;
                    continue;
                }
                $in = false;
                $i++;
            } else {
                $p = strpos($line, "'", $i);
                if ($p === false) {
                    break;
                }
                $in = true;
                $i = $p + 1;
            }
        }
        return $in;
    }

    /** @return array[] list of rows (numeric arrays) */
    private function parseRows(string $s, int $colCount): array
    {
        $rows = [];
        $i = 0;
        $n = strlen($s);

        while (($i = strpos($s, '(', $i)) !== false) {
            $i++;
            $row = [];
            while (true) {
                while ($i < $n && ($s[$i] === ' ' || $s[$i] === "\n" || $s[$i] === "\r")) {
                    $i++;
                }
                if ($s[$i] === "'") {
                    $i++;
                    $val = '';
                    while (true) {
                        $j = strcspn($s, "\\'", $i);
                        $val .= substr($s, $i, $j);
                        $i += $j;
                        if ($s[$i] === '\\') {
                            $val .= $this->unescape($s[$i + 1]);
                            $i += 2;
                        } elseif (($s[$i + 1] ?? '') === "'") {
                            $val .= "'";
                            $i += 2;
                        } else {
                            $i++;
                            break;
                        }
                    }
                    $row[] = ($val === '0000-00-00 00:00:00' || $val === '0000-00-00') ? null : $val;
                } else {
                    $j = strcspn($s, ',)', $i);
                    $tok = trim(substr($s, $i, $j));
                    $i += $j;
                    if (strcasecmp($tok, 'NULL') === 0) {
                        $row[] = null;
                    } elseif (str_starts_with($tok, '0x')) {
                        $row[] = hex2bin(substr($tok, 2));
                    } else {
                        $row[] = $tok;
                    }
                }
                $c = $s[$i++];
                if ($c === ')') {
                    break;
                }
            }
            $rows[] = $row;
        }
        return $rows;
    }

    private function unescape(string $c): string
    {
        return match ($c) {
            'n' => "\n", 'r' => "\r", 't' => "\t", '0' => "\0", 'b' => "\x08", 'Z' => "\x1a",
            default => $c,
        };
    }
}
