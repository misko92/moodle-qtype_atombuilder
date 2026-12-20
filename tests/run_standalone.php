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

/**
 * Tests of the checking that need no Moodle: php tests/run_standalone.php.
 *
 * @package    qtype_atombuilder
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// phpcs:disable moodle.Files.MoodleInternal.MoodleInternalGlobalState

use qtype_atombuilder\local\atom;
use qtype_atombuilder\local\atom_exception;

if (PHP_SAPI !== 'cli') {
    die();
}
require(__DIR__ . '/../classes/local/atom_exception.php');
require(__DIR__ . '/../classes/local/atom.php');

$passed = 0;
$failed = 0;
$check = function (string $what, $got, $want) use (&$passed, &$failed) {
    if ($got === $want) {
        $passed++;
        return;
    }
    $failed++;
    echo "FAILED $what: got ", json_encode($got, JSON_UNESCAPED_UNICODE);
    echo ', wanted ', json_encode($want, JSON_UNESCAPED_UNICODE), "\n";
};
$codes = fn(atom $a, array $r) => array_column($a->grade($r)['codes'], 'code');

// Every atom and common ion: the key gets full marks and has the right number of electrons.
foreach (array_keys(atom::ELEMENTS) as $i => $symbol) {
    foreach (['', '^+', '^2+', '^3+', '^-', '^2-', '^3-'] as $charge) {
        foreach ([atom::BOHR, atom::ORBITAL] as $diagram) {
            try {
                $a = new atom($symbol . $charge, $diagram);
            } catch (atom_exception $e) {
                continue;
            }
            $grade = $a->grade($a->correct_response());
            $check("key $symbol$charge $diagram", [$grade['fraction'], $grade['codes']], [1.0, []]);
            $check("electrons $symbol$charge $diagram", array_sum($a->count($a->read($a->key()))), $i + 1 - $a->charge);
        }
    }
}

// Known diagrams.
foreach (
    ['He' => '2,0,0,0', 'C' => '2,4,0,0', 'Al' => '2,8,3,0', 'Ar' => '2,8,8,0', 'K' => '2,8,8,1', 'Ca' => '2,8,8,2',
    'Na^+' => '2,8,0,0', 'O^2-' => '2,8,0,0', 'Cl^-' => '2,8,8,0', 'K^+' => '2,8,8,0'] as $text => $key
) {
    $check("bohr $text", (new atom($text))->key(), $key);
}
foreach (
    ['H' => '1,0,000,0,000,0', 'N' => '2,2,111,0,000,0', 'O' => '2,2,211,0,000,0', 'Al' => '2,2,222,2,100,0',
    'K' => '2,2,222,2,222,1,00000,000', 'Fe' => '2,2,222,2,222,2,21111,000', 'Fe^2+' => '2,2,222,2,222,0,21111,000',
    'Fe^3+' => '2,2,222,2,222,0,11111,000', 'Cu^+' => '2,2,222,2,222,0,22222,000', 'Cr^3+' => '2,2,222,2,222,0,11100,000',
    'Zn^2+' => '2,2,222,2,222,0,22222,000', 'Br^-' => '2,2,222,2,222,2,22222,222', 'S^2-' => '2,2,222,2,222,0'] as $text => $key
) {
    $check("orbital $text", (new atom($text, atom::ORBITAL))->key(), $key);
}

// Mistakes in a Bohr diagram.
$na = new atom('Na-23', atom::BOHR, true);
$check('nucleus', $na->correct_response(), ['d' => '2,8,1,0', 'p' => '11', 'n' => '12']);
$check('mass number', $codes($na, ['d' => '2,8,1,0', 'p' => '11', 'n' => '23']), ['massnumber']);
$check('swapped', $codes($na, ['d' => '2,8,1,0', 'p' => '12', 'n' => '11']), ['swapped']);
$check('no nucleus', $codes($na, ['d' => '2,8,1,0', 'p' => '11']), ['nonucleus']);
$check('protons', $codes($na, ['d' => '2,8,1,0', 'p' => '10', 'n' => '12']), ['protons']);
$check('nothing', $codes($na, []), ['empty', 'nonucleus']);
$check('nothing scores nothing', $na->grade([])['fraction'], 0.0);
$check('third electron in shell 1', $codes(new atom('Li'), ['d' => '3,0,0,0']), ['overfull']);
$check('few', $codes(new atom('Cl'), ['d' => '2,8,6,0']), ['few']);
$check('shell order', $codes(new atom('Mg'), ['d' => '2,7,3,0']), ['shellorder']);
$check('third shell', $codes(new atom('K'), ['d' => '2,8,9,0']), ['third']);
$check('fourth shell', $codes(new atom('K'), ['d' => '2,8,6,3']), ['fourth', 'shellorder']);
$check('neutral +', $codes(new atom('Al^3+'), ['d' => '2,8,3,0']), ['neutralpositive']);
$check('neutral -', $codes(new atom('F^-'), ['d' => '2,7,0,0']), ['neutralnegative']);
$check('gained', $codes(new atom('Na^+'), ['d' => '2,8,2,0']), ['gained']);
$check('lost', $codes(new atom('O^2-'), ['d' => '2,4,0,0']), ['lost']);
$plainna = new atom('Na');
$check('unreadable', [$plainna->grade(['d' => '2,8,x,0'])['fraction'], $plainna->grade(['d' => '2,8'])['fraction']], [0.0, 0.0]);
$check('all or nothing', (new atom('Mg'))->grade(['d' => '2,8,1,0'])['fraction'], 0.0);
$mg = new atom('Mg-24^2+', atom::BOHR, true);
$check('neutral atom scores the nucleus only', $mg->grade(['d' => '2,8,2,0', 'p' => '12', 'n' => '12'])['fraction'], 0.4);
$check('electrons only', $na->grade(['d' => '2,8,1,0'])['fraction'], 0.6);

// Mistakes in an orbital diagram.
$n = new atom('N', atom::ORBITAL);
$check('hund', $codes($n, ['d' => '2,2,210,0,000,0']), ['hund']);
$check('hund part', $n->grade(['d' => '2,2,210,0,000,0'])['codes'][0]['a']['part'], '2p');
$check('any box', $codes(new atom('O', atom::ORBITAL), ['d' => '2,2,112,0,000,0']), []);
$check('any two boxes', $codes(new atom('C', atom::ORBITAL), ['d' => '2,2,101,0,000,0']), []);
$check('order', $codes($n, ['d' => '2,1,112,0,000,0']), ['order']);
$check('3d before 4s', $codes(new atom('Sc', atom::ORBITAL), ['d' => '2,2,222,2,222,0,11100,000']), ['order']);
$check('4s first', $codes(new atom('Fe^2+', atom::ORBITAL), ['d' => '2,2,222,2,222,2,11110,000']), ['highest']);
$check('neutral Fe', $codes(new atom('Fe^2+', atom::ORBITAL), ['d' => '2,2,222,2,222,2,21111,000']), ['neutralpositive']);

// The text.
$al = new atom('Al-27^3+');
$check(
    'titles',
    [$al->title(), $al->title('es_mx'), $na->title(), (new atom('Na'))->title()],
    ['Al^3+ (aluminum-27)', 'Al^3+ (aluminio-27)', 'sodium-23', 'sodium (Na)']
);
$check('pretty', [$al->pretty(), $al->configuration(), (new atom('Cl^-'))->pretty()], ['Al³⁺', '1s² 2s² 2p⁶', 'Cl⁻']);
$check(
    'write',
    [$na->write(['d' => '2,8,1,0', 'p' => '11']), $n->write(['d' => '2,2,210,0,000,0'])],
    ['11 p⁺, ? n⁰; 2, 8, 1', '1s ↑↓, 2s ↑↓, 2p ↑↓ ↑ _']
);

$h = new atom('H-1', atom::BOHR, true);
$check('no neutrons', [$h->write($h->correct_response()), $h->grade($h->correct_response())['fraction']], ['1 p⁺, 0 n⁰; 1', 1.0]);

// Keys that cannot be used.
foreach (
    ['na' => 'atom', 'Xx' => 'element', 'Rb' => 'element', 'H^+' => 'electrons', 'Na-3' => 'mass', 'Na-230' => 'mass',
        'Sc' => 'bohr',
    'Na3+' => 'atom', 'Na' => 'nomass', 'Ca^2-' => 'bohr', 'Ne^-' => 'ion'] as $text => $code
) {
    try {
        new atom($text, atom::BOHR, true);
        $check("bad $text", 'fine', $code);
    } catch (atom_exception $e) {
        $check("bad $text", $e->errorcode, $code);
    }
}
try {
    new atom('Cr', atom::ORBITAL);
    $check('Cr', 'fine', 'irregular');
} catch (atom_exception $e) {
    $check('Cr', $e->errorcode, 'irregular');
}

echo "$passed passed, $failed failed\n";
exit($failed ? 1 : 0);
