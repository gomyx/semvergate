<?php
declare(strict_types=1);
namespace SemverGate;

final class Range
{
    /** @return array{int,int,int} */
    private static function parse(string $v): array
    {
        $v = ltrim(trim($v), 'v=');
        $p = explode('.', preg_replace('/[-+].*$/', '', $v) ?? '');
        return [(int) ($p[0] ?? 0), (int) ($p[1] ?? 0), (int) ($p[2] ?? 0)];
    }

    private static function cmp(string $a, string $b): int
    {
        return self::parse($a) <=> self::parse($b);
    }

    private static function one(string $version, string $c): bool
    {
        $c = trim($c);
        if ($c === '' || $c === '*') { return true; }
        if (preg_match('/^(\^|~)(.+)$/', $c, $m)) {
            [$maj, $min, $pat] = self::parse($m[2]);
            $parts = count(explode('.', $m[2]));
            if ($m[1] === '^') { $upper = $maj > 0 ? [$maj + 1, 0, 0] : ($min > 0 ? [0, $min + 1, 0] : [0, 0, $pat + 1]); }
            else { $upper = $parts >= 2 ? [$maj, $min + 1, 0] : [$maj + 1, 0, 0]; }
            return self::cmp($version, $m[2]) >= 0 && self::parse($version) < $upper;
        }
        if (preg_match('/^(\d+)(?:\.(\d+))?\.[x*]$|^(\d+)\.[x*]$/', $c)) {
            $want = explode('.', $c); $have = self::parse($version);
            foreach ($want as $i => $w) { if ($w !== 'x' && $w !== '*' && (int) $w !== $have[$i]) { return false; } }
            return true;
        }
        if (preg_match('/^(>=|<=|>|<|=)?\s*(.+)$/', $c, $m)) {
            $r = self::cmp($version, $m[2]);
            return match ($m[1]) { '>=' => $r >= 0, '<=' => $r <= 0, '>' => $r > 0, '<' => $r < 0, default => $r === 0 };
        }
        return false;
    }

    public static function satisfies(string $version, string $range): bool
    {
        foreach (explode('||', $range) as $alt) {
            $parts = preg_split('/\s+(?=[<>=^~]|\d)/', trim($alt)) ?: [];
            $all = true;
            foreach ($parts as $c) { if (!self::one($version, $c)) { $all = false; break; } }
            if ($all) { return true; }
        }
        return false;
    }
}
