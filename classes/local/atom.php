<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace qtype_atombuilder\local;

/**
 * One atom or ion: its particles, its Bohr diagram or orbital diagram, and the grading.
 *
 * Written as "Na", "Na-23" (mass number) or "Al-27^3+" (charge). Everything else is worked out from that.
 *
 * A diagram is written as one part per shell or sublevel: "2,8,1,0" for a Bohr diagram, and one digit per box for an
 * orbital diagram: "2,2,222,1,000,0" (0 = empty, 1 = one arrow, 2 = two arrows).
 *
 * @package    qtype_atombuilder
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class atom {
    /** @var int A Bohr diagram. */
    const BOHR = 0;
    /** @var int An orbital diagram. */
    const ORBITAL = 1;

    /** @var array The elements by atomic number: symbol => [English name, Spanish name]. */
    const ELEMENTS = [
        'H' => ['hydrogen', 'hidrógeno'], 'He' => ['helium', 'helio'], 'Li' => ['lithium', 'litio'],
        'Be' => ['beryllium', 'berilio'], 'B' => ['boron', 'boro'], 'C' => ['carbon', 'carbono'],
        'N' => ['nitrogen', 'nitrógeno'], 'O' => ['oxygen', 'oxígeno'], 'F' => ['fluorine', 'flúor'],
        'Ne' => ['neon', 'neón'], 'Na' => ['sodium', 'sodio'], 'Mg' => ['magnesium', 'magnesio'],
        'Al' => ['aluminum', 'aluminio'], 'Si' => ['silicon', 'silicio'], 'P' => ['phosphorus', 'fósforo'],
        'S' => ['sulfur', 'azufre'], 'Cl' => ['chlorine', 'cloro'], 'Ar' => ['argon', 'argón'],
        'K' => ['potassium', 'potasio'], 'Ca' => ['calcium', 'calcio'], 'Sc' => ['scandium', 'escandio'],
        'Ti' => ['titanium', 'titanio'], 'V' => ['vanadium', 'vanadio'], 'Cr' => ['chromium', 'cromo'],
        'Mn' => ['manganese', 'manganeso'], 'Fe' => ['iron', 'hierro'], 'Co' => ['cobalt', 'cobalto'],
        'Ni' => ['nickel', 'níquel'], 'Cu' => ['copper', 'cobre'], 'Zn' => ['zinc', 'zinc'],
        'Ga' => ['gallium', 'galio'], 'Ge' => ['germanium', 'germanio'], 'As' => ['arsenic', 'arsénico'],
        'Se' => ['selenium', 'selenio'], 'Br' => ['bromine', 'bromo'], 'Kr' => ['krypton', 'kriptón'],
    ];
    /** @var int[] The sublevels in filling order, with their number of boxes. */
    const SUBLEVELS = ['1s' => 1, '2s' => 1, '2p' => 3, '3s' => 1, '3p' => 3, '4s' => 1, '3d' => 5, '4p' => 3];
    /** @var int[] How many electrons each shell takes before the next one starts, up to calcium. */
    const SHELLS = [1 => 2, 2 => 8, 3 => 8, 4 => 2];
    /** @var int The most electrons a student can put in one shell. */
    const MOST = 18;

    /** @var string */
    public string $symbol;
    /** @var int */
    public int $protons;
    /** @var int|null Mass number, if it is given. */
    public ?int $mass = null;
    /** @var int */
    public int $charge = 0;
    /** @var int */
    public int $electrons;

    /**
     * Reads an atom.
     *
     * @param string $text like "Al-27^3+"
     * @param int $diagram BOHR or ORBITAL
     * @param bool $nucleus are protons and neutrons asked for too?
     * @throws atom_exception
     */
    public function __construct(
        string $text,
        /** @var int BOHR or ORBITAL. */
        public int $diagram = self::BOHR,
        /** @var bool Are protons and neutrons asked for too? */
        public bool $nucleus = false
    ) {
        $text = trim($text);
        if (!preg_match('/^([A-Z][a-z]?)(?:-(\d{1,3}))?(?:\^(\d?)([+\-−]))?$/u', $text, $m)) {
            throw new atom_exception('atom', $text);
        }
        $number = array_search($m[1], array_keys(self::ELEMENTS), true);
        if ($number === false) {
            throw new atom_exception('element', $m[1]);
        }
        $this->symbol = $m[1];
        $this->protons = $number + 1;
        if (!empty($m[4])) {
            $this->charge = ($m[3] === '' ? 1 : (int)$m[3]) * ($m[4] === '+' ? 1 : -1);
        }
        $this->electrons = $this->protons - $this->charge;
        if ($this->electrons < 1 || $this->electrons > 36) {
            throw new atom_exception('electrons', $text);
        }
        // A negative ion fills its outer shell at most.
        if ($this->charge < 0 && array_filter([2, 10, 18, 36], fn($full) => $this->protons <= $full && $this->electrons > $full)) {
            throw new atom_exception('ion', $text);
        }
        if (($m[2] ?? '') !== '') {
            $this->mass = (int)$m[2];
            if ($this->mass < $this->protons || $this->mass > 3 * $this->protons) {
                throw new atom_exception('mass', $text);
            }
        }
        if ($diagram === self::BOHR) {
            if (max($this->protons, $this->electrons) > 20) {
                throw new atom_exception('bohr', $text);
            }
            if ($nucleus && $this->mass === null) {
                throw new atom_exception('nomass', $text);
            }
        } else {
            $this->nucleus = false;
            if ($this->charge <= 0 && in_array($this->symbol, ['Cr', 'Cu'], true)) {
                throw new atom_exception('irregular', $text);
            }
        }
    }

    /**
     * Fills the sublevels in order.
     *
     * @param int $electrons
     * @return int[] sublevel => number of electrons
     */
    protected static function fill(int $electrons): array {
        $out = [];
        foreach (self::SUBLEVELS as $name => $boxes) {
            $out[$name] = min($electrons, 2 * $boxes);
            $electrons -= $out[$name];
        }
        return $out;
    }

    /**
     * The electrons in each sublevel. A positive ion loses them from its highest shell first, so 4s before 3d.
     *
     * @return int[] sublevel => number of electrons, in filling order
     */
    public function sublevels(): array {
        if ($this->charge <= 0) {
            return self::fill($this->electrons);
        }
        $out = self::fill($this->protons);
        if (in_array($this->symbol, ['Cr', 'Cu'], true)) {
            $out['4s']--;
            $out['3d']++;
        }
        $outside = array_keys($out);
        usort($outside, fn($a, $b) => [(int)$b, strpos('spdf', $b[1])] <=> [(int)$a, strpos('spdf', $a[1])]);
        $left = $this->charge;
        foreach ($outside as $name) {
            $lost = min($left, $out[$name]);
            $out[$name] -= $lost;
            $left -= $lost;
        }
        return $out;
    }

    /**
     * The electrons in each of the four shells.
     *
     * @return int[] shell => number of electrons
     */
    public function shells(): array {
        $out = array_fill_keys(array_keys(self::SHELLS), 0);
        foreach ($this->sublevels() as $name => $n) {
            $out[(int)$name] += $n;
        }
        return $out;
    }

    /**
     * The parts of the diagram. There is always more room than this atom needs, so that the empty diagram gives nothing away.
     *
     * @return int[] shell or sublevel => number of boxes (1 for a shell)
     */
    public function parts(): array {
        if ($this->diagram === self::BOHR) {
            return array_fill_keys(array_keys(self::SHELLS), 1);
        }
        return $this->protons <= 18 ? array_slice(self::SUBLEVELS, 0, 6) : self::SUBLEVELS;
    }

    /**
     * The finished diagram: the electrons of a shell, or of each box of a sublevel.
     *
     * @return string
     */
    public function key(): string {
        if ($this->diagram === self::BOHR) {
            return implode(',', $this->shells());
        }
        $out = [];
        $n = $this->sublevels();
        foreach ($this->parts() as $name => $boxes) {
            $out[] = self::boxes($n[$name], $boxes);
        }
        return implode(',', $out);
    }

    /**
     * Electrons in the boxes of one sublevel, following Hund's rule.
     *
     * @param int $electrons
     * @param int $boxes
     * @return string one digit per box
     */
    protected static function boxes(int $electrons, int $boxes): string {
        $out = '';
        for ($i = 0; $i < $boxes; $i++) {
            $out .= ($electrons > $i ? 1 : 0) + ($electrons > $boxes + $i ? 1 : 0);
        }
        return $out;
    }

    /**
     * A correct response.
     *
     * @return string[]
     */
    public function correct_response(): array {
        return ['d' => $this->key()]
            + ($this->nucleus ? ['p' => (string)$this->protons, 'n' => (string)($this->mass - $this->protons)] : []);
    }

    /**
     * Reads a diagram.
     *
     * @param string $text
     * @return string[] shell or sublevel => electrons (shell) or digits (sublevel). An unreadable diagram is empty.
     */
    public function read(string $text): array {
        $parts = $this->parts();
        $values = explode(',', $text);
        $ok = count($values) === count($parts);
        foreach (array_values($parts) as $i => $boxes) {
            $ok = $ok && ($this->diagram === self::BOHR
                ? ctype_digit($values[$i]) && strlen($values[$i]) < 3 && (int)$values[$i] <= self::MOST
                : preg_match('/^[012]{' . $boxes . '}$/D', $values[$i]));
        }
        return $ok ? array_combine(array_keys($parts), $values) : array_map(fn($boxes) => str_repeat('0', $boxes), $parts);
    }

    /**
     * The electrons in each part of a diagram.
     *
     * @param string[] $drawn see read()
     * @return int[]
     */
    public function count(array $drawn): array {
        return array_map(fn($v) => $this->diagram === self::BOHR ? (int)$v : array_sum(str_split($v)), $drawn);
    }

    /**
     * Grades a response.
     *
     * The electrons are all or nothing. With a nucleus they are worth 60%, and the protons and the neutrons 20% each.
     *
     * @param array $response d, p and n
     * @return array fraction, good (shell or sublevel => bool), protons (bool), neutrons (bool), and codes: what is wrong,
     *     as [['code' => ..., 'a' => [...]], ...], the most important one first
     */
    public function grade(array $response): array {
        $drawn = $this->read((string)($response['d'] ?? ''));
        $has = $this->count($drawn);
        $needs = $this->diagram === self::BOHR ? $this->shells() : array_intersect_key($this->sublevels(), $has);
        $total = array_sum($has);
        $codes = [];
        $add = function (string $code, array $a = []) use (&$codes) {
            $codes[] = ['code' => $code, 'a' => $a + ['atom' => $this->pretty(), 'lost' => abs($this->charge)]];
        };

        if (!$total) {
            $add('empty');
        } else if ($this->charge && $total === $this->protons) {
            $add($this->charge > 0 ? 'neutralpositive' : 'neutralnegative');
        } else if ($this->charge && $total === $this->protons + $this->charge) {
            $add($this->charge > 0 ? 'gained' : 'lost');
        } else if ($total !== $this->electrons) {
            $add($total < $this->electrons ? 'few' : 'many', ['placed' => $total]);
        }

        $good = [];
        foreach ($needs as $name => $n) {
            // Only whether the arrows are spread out matters, not which of the boxes are used.
            $singles = $this->diagram === self::BOHR ? 0 : substr_count($drawn[$name], '1');
            $spread = $this->diagram === self::BOHR
                || $singles === substr_count(self::boxes($has[$name], self::SUBLEVELS[$name]), '1');
            $good[$name] = $has[$name] === $n && $spread;
            if (!$spread) {
                $add('hund', ['part' => $name]);
            }
        }
        if ($this->diagram === self::BOHR) {
            foreach (self::SHELLS as $shell => $most) {
                if ($has[$shell] > $most) {
                    $add($shell < 3 ? 'overfull' : ($shell === 3 ? 'third' : 'fourth'), ['part' => $shell, 'most' => $most]);
                }
            }
        }
        if ($this->charge > 0 && $this->protons > 20) {
            // Here 4s is empty before 3d is, so the filling order does not help.
            if ($total === $this->electrons && $has !== $needs) {
                $add('highest');
            }
        } else if ($gap = $this->gap($has)) {
            $add($this->diagram === self::BOHR ? 'shellorder' : 'order', $gap);
        }

        $protons = $neutrons = true;
        $right = !in_array(false, $good, true);
        $fraction = $right ? 1.0 : 0.0;
        if ($this->nucleus) {
            $p = $this->number($response['p'] ?? '');
            $n = $this->number($response['n'] ?? '');
            $need = $this->mass - $this->protons;
            $protons = $p === $this->protons;
            $neutrons = $n === $need;
            if ($p === null || $n === null) {
                $add('nonucleus');
            } else if (!$protons && !$neutrons && $p === $need && $n === $this->protons) {
                $add('swapped');
            } else {
                if (!$protons) {
                    $add('protons');
                }
                if (!$neutrons) {
                    $add($n === $this->mass ? 'massnumber' : 'neutrons');
                }
            }
            $fraction = $right && $protons && $neutrons ? 1.0 : ($right ? 0.6 : 0) + ($protons ? 0.2 : 0) + ($neutrons ? 0.2 : 0);
        }
        return ['fraction' => (float)$fraction, 'good' => $good, 'protons' => $protons,
            'neutrons' => $neutrons, 'codes' => $codes];
    }

    /**
     * The first shell or sublevel that is not full although a later one has electrons.
     *
     * @param int[] $has electrons per part
     * @return string[]|null the one that is not full, and the one after it that has electrons
     */
    protected function gap(array $has): ?array {
        $open = null;
        foreach ($has as $name => $n) {
            if ($open !== null && $n) {
                return ['part' => $open, 'later' => $name];
            }
            $most = $this->diagram === self::BOHR ? self::SHELLS[$name] : 2 * self::SUBLEVELS[$name];
            if ($open === null && $n < $most) {
                $open = $name;
            }
        }
        return null;
    }

    /**
     * Reads a typed whole number.
     *
     * @param string $text
     * @return int|null
     */
    protected function number(string $text): ?int {
        return preg_match('/^\s*(\d{1,3})\s*$/', $text, $m) ? (int)$m[1] : null;
    }

    /**
     * The name of the element.
     *
     * @param string $lang language code
     * @return string
     */
    public function name(string $lang = 'en'): string {
        return self::ELEMENTS[$this->symbol][str_starts_with($lang, 'es') ? 1 : 0];
    }

    /**
     * The symbol with its charge as plain text, for the formula filter: Al^3+.
     *
     * @return string
     */
    public function formula(): string {
        $n = abs($this->charge);
        return $this->symbol . ($n ? '^' . ($n > 1 ? $n : '') . ($this->charge > 0 ? '+' : '-') : '');
    }

    /**
     * The symbol with its charge: Al³⁺.
     *
     * @return string
     */
    public function pretty(): string {
        $n = abs($this->charge);
        return $this->symbol . ($n ? self::superscript($n > 1 ? (string)$n : '') . ($this->charge > 0 ? '⁺' : '⁻') : '');
    }

    /**
     * Digits as superscripts.
     *
     * @param string $digits
     * @return string
     */
    protected static function superscript(string $digits): string {
        return strtr($digits, ['0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶', '7' => '⁷',
            '8' => '⁸', '9' => '⁹']);
    }

    /**
     * The atom as it is called in a question: sodium (Na), sodium-23, Al^3+ or Al^3+ (aluminum-27).
     *
     * @param string $lang language code
     * @return string
     */
    public function title(string $lang = 'en'): string {
        $name = $this->name($lang) . ($this->mass !== null ? "-$this->mass" : '');
        if ($this->charge) {
            return $this->formula() . " ($name)";
        }
        return $this->mass !== null ? $name : "$name ($this->symbol)";
    }

    /**
     * The electron configuration: 1s² 2s² 2p⁶.
     *
     * @return string
     */
    public function configuration(): string {
        $n = array_filter($this->sublevels());
        return implode(' ', array_map(fn($name, $e) => $name . self::superscript((string)$e), array_keys($n), $n));
    }

    /**
     * A response in one line.
     *
     * @param array $response
     * @return string
     */
    public function write(array $response): string {
        $drawn = $this->read((string)($response['d'] ?? ''));
        if ($this->diagram === self::BOHR) {
            $out = implode(', ', array_slice($drawn, 0, (int)array_key_last(array_filter($drawn))));
            $typed = fn($v) => trim($v) === '' ? '?' : trim($v);
            return ($this->nucleus ? $typed($response['p'] ?? '') . ' p⁺, ' . $typed($response['n'] ?? '') . ' n⁰; ' : '')
                . ($out === '' ? '-' : $out);
        }
        $used = array_filter($drawn, fn($v) => trim($v, '0') !== '');
        $out = array_map(
            fn($name, $v) => $name . ' ' . implode(' ', array_map(fn($b) => self::arrows($b) ?: '_', str_split($v))),
            array_keys($used),
            $used
        );
        return $out ? implode(', ', $out) : '-';
    }

    /**
     * The arrows in a box.
     *
     * @param string $n 0, 1 or 2
     * @return string
     */
    public static function arrows(string $n): string {
        return ['', '↑', '↑↓'][(int)$n];
    }
}
