<?php

namespace App\Services;

/**
 * Safe recursive-descent arithmetic/ternary expression evaluator.
 * Evaluates PuskoPabri's customizable formulas without using PHP eval().
 * Supports: numbers, identifiers, + - * / %, parentheses, comparisons (> < >= <= == !=),
 * logical ops (&& || !), and ternary (cond ? a : b).
 */
class FormulaEvaluator
{
    /** @var array<int, array{type: string, value: string}> */
    private array $tokens = [];
    private int $pos = 0;
    /** @var array<string, float> */
    private array $vars = [];

    /** @param array<string, float|int> $variables */
    public function evaluate(string $expression, array $variables): float
    {
        $this->vars = [];
        foreach ($variables as $k => $v) {
            $this->vars[$k] = is_numeric($v) ? (float) $v : 0.0;
        }

        $this->tokens = $this->tokenize($expression);
        $this->pos = 0;

        if (empty($this->tokens)) {
            return 0.0;
        }

        $result = $this->parseTernary();

        return is_finite($result) ? $result : 0.0;
    }

    /** @return array<int, array{type: string, value: string}> */
    private function tokenize(string $expr): array
    {
        $tokens = [];
        $len = strlen($expr);
        $i = 0;

        while ($i < $len) {
            $ch = $expr[$i];

            if (ctype_space($ch)) {
                $i++;
                continue;
            }

            if (ctype_digit($ch) || ($ch === '.' && $i + 1 < $len && ctype_digit($expr[$i + 1]))) {
                $start = $i;
                while ($i < $len && (ctype_digit($expr[$i]) || $expr[$i] === '.')) {
                    $i++;
                }
                $tokens[] = ['type' => 'num', 'value' => substr($expr, $start, $i - $start)];
                continue;
            }

            if (ctype_alpha($ch) || $ch === '_') {
                $start = $i;
                while ($i < $len && (ctype_alnum($expr[$i]) || $expr[$i] === '_')) {
                    $i++;
                }
                $tokens[] = ['type' => 'id', 'value' => substr($expr, $start, $i - $start)];
                continue;
            }

            $two = substr($expr, $i, 2);
            if (in_array($two, ['>=', '<=', '==', '!=', '&&', '||'], true)) {
                $tokens[] = ['type' => 'op', 'value' => $two];
                $i += 2;
                continue;
            }

            if (str_contains('+-*/%()?:><!', $ch)) {
                $tokens[] = ['type' => 'op', 'value' => $ch];
                $i++;
                continue;
            }

            throw new \InvalidArgumentException("Unexpected character '{$ch}' in formula expression.");
        }

        return $tokens;
    }

    private function peek(): ?array
    {
        return $this->tokens[$this->pos] ?? null;
    }

    private function consume(): ?array
    {
        return $this->tokens[$this->pos++] ?? null;
    }

    private function matchOp(string ...$ops): ?string
    {
        $tok = $this->peek();
        if ($tok && $tok['type'] === 'op' && in_array($tok['value'], $ops, true)) {
            $this->pos++;
            return $tok['value'];
        }
        return null;
    }

    private function parseTernary(): float
    {
        $cond = $this->parseLogicalOr();
        if ($this->matchOp('?')) {
            $truthy = $this->parseTernary();
            if (!$this->matchOp(':')) {
                throw new \InvalidArgumentException('Expected ":" in ternary expression.');
            }
            $falsy = $this->parseTernary();
            return $cond != 0.0 ? $truthy : $falsy;
        }
        return $cond;
    }

    private function parseLogicalOr(): float
    {
        $left = $this->parseLogicalAnd();
        while ($this->matchOp('||')) {
            $right = $this->parseLogicalAnd();
            $left = ($left != 0.0 || $right != 0.0) ? 1.0 : 0.0;
        }
        return $left;
    }

    private function parseLogicalAnd(): float
    {
        $left = $this->parseComparison();
        while ($this->matchOp('&&')) {
            $right = $this->parseComparison();
            $left = ($left != 0.0 && $right != 0.0) ? 1.0 : 0.0;
        }
        return $left;
    }

    private function parseComparison(): float
    {
        $left = $this->parseAdditive();
        while ($op = $this->matchOp('>', '<', '>=', '<=', '==', '!=')) {
            $right = $this->parseAdditive();
            $left = match ($op) {
                '>' => $left > $right ? 1.0 : 0.0,
                '<' => $left < $right ? 1.0 : 0.0,
                '>=' => $left >= $right ? 1.0 : 0.0,
                '<=' => $left <= $right ? 1.0 : 0.0,
                '==' => abs($left - $right) < 1e-9 ? 1.0 : 0.0,
                '!=' => abs($left - $right) >= 1e-9 ? 1.0 : 0.0,
            };
        }
        return $left;
    }

    private function parseAdditive(): float
    {
        $left = $this->parseMultiplicative();
        while ($op = $this->matchOp('+', '-')) {
            $right = $this->parseMultiplicative();
            $left = $op === '+' ? $left + $right : $left - $right;
        }
        return $left;
    }

    private function parseMultiplicative(): float
    {
        $left = $this->parseUnary();
        while ($op = $this->matchOp('*', '/', '%')) {
            $right = $this->parseUnary();
            $left = match ($op) {
                '*' => $left * $right,
                '/' => abs($right) < 1e-12 ? 0.0 : $left / $right,
                '%' => abs($right) < 1e-12 ? 0.0 : fmod($left, $right),
            };
        }
        return $left;
    }

    private function parseUnary(): float
    {
        if ($op = $this->matchOp('+', '-', '!')) {
            $val = $this->parseUnary();
            return match ($op) {
                '+' => $val,
                '-' => -$val,
                '!' => $val == 0.0 ? 1.0 : 0.0,
            };
        }
        return $this->parsePrimary();
    }

    private function parsePrimary(): float
    {
        $tok = $this->consume();
        if (!$tok) {
            return 0.0;
        }

        if ($tok['type'] === 'num') {
            return (float) $tok['value'];
        }

        if ($tok['type'] === 'id') {
            return $this->vars[$tok['value']] ?? 0.0;
        }

        if ($tok['type'] === 'op' && $tok['value'] === '(') {
            $val = $this->parseTernary();
            if (!$this->matchOp(')')) {
                throw new \InvalidArgumentException('Unclosed "(" in formula expression.');
            }
            return $val;
        }

        throw new \InvalidArgumentException("Unexpected token '{$tok['value']}' in formula expression.");
    }
}
