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
 * Strings for the atom builder question type (en).
 *
 * @package    qtype_atombuilder
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['add'] = 'Add an electron to shell {$a}';
$string['allright'] = '✅ Correct! Your diagram is right.';
$string['atoms'] = 'Atoms and ions';
$string['atoms_help'] = 'One atom or ion per line. Each student gets one line at random.

* "Na" is a sodium atom, "Na-23" gives the mass number too.
* "Al^3+" and "Al-27^3+" are ions.
* Text after "|" is the note.

The right diagram is worked out from this. Bohr diagrams go up to calcium, orbital diagrams up to krypton. Chromium and copper atoms are left out, because they do not follow the filling order.

In the question text and the feedback, {atom}, {name}, {symbol}, {protons}, {neutrons}, {electrons}, {shells}, {configuration} and {note} are filled in from the line.';
$string['box'] = '{$a->sublevel}, box {$a->n}';
$string['box_empty'] = 'empty';
$string['box_one'] = 'one electron';
$string['box_two'] = 'two electrons';
$string['class_empty'] = 'No electrons';
$string['class_few'] = 'Too few electrons';
$string['class_fourth'] = 'Too many electrons in shell 4';
$string['class_gained'] = 'Added electrons to a positive ion';
$string['class_highest'] = 'Ion: took the electrons from the wrong sublevel';
$string['class_hund'] = 'Hund\'s rule: paired too early';
$string['class_lost'] = 'Took electrons away from a negative ion';
$string['class_many'] = 'Too many electrons';
$string['class_massnumber'] = 'Used the mass number as the neutrons';
$string['class_neutralnegative'] = 'Built the neutral atom, not the negative ion';
$string['class_neutralpositive'] = 'Built the neutral atom, not the positive ion';
$string['class_neutrons'] = 'Wrong number of neutrons';
$string['class_nonucleus'] = 'Protons or neutrons missing';
$string['class_order'] = 'Skipped a sublevel';
$string['class_overfull'] = 'Too many electrons in a shell';
$string['class_protons'] = 'Wrong number of protons';
$string['class_right'] = 'Right diagram';
$string['class_shellorder'] = 'Skipped a shell';
$string['class_swapped'] = 'Protons and neutrons swapped';
$string['class_third'] = 'More than 8 electrons in shell 3';
$string['clear'] = 'Start over';
$string['correctdiagram'] = 'The correct diagram:';
$string['diagram'] = 'Diagram';
$string['diagram_bohr'] = 'Bohr diagram';
$string['diagram_orbital'] = 'Orbital diagram';
$string['hint_empty'] = 'Your diagram has no electrons yet.';
$string['hint_few'] = 'You placed {$a->placed} electrons. {$a->atom} has more. Check the atomic number.';
$string['hint_fourth'] = 'Shell 4 has too many electrons. Check how many are left after you fill the first three shells.';
$string['hint_gained'] = 'A positive ion has lost electrons, not gained them.';
$string['hint_highest'] = 'Take the electrons from the highest shell first: 4s before 3d.';
$string['hint_hund'] = 'Hund\'s rule: in {$a->part}, put one arrow in each box before you pair any.';
$string['hint_lost'] = 'A negative ion has gained electrons, not lost them.';
$string['hint_many'] = 'You placed {$a->placed} electrons. {$a->atom} has fewer. Check the atomic number.';
$string['hint_massnumber'] = 'The mass number counts protons and neutrons together. Subtract the protons to get the neutrons.';
$string['hint_neutralnegative'] = 'You built the neutral atom. {$a->atom} has gained electrons. The charge tells you how many.';
$string['hint_neutralpositive'] = 'You built the neutral atom. {$a->atom} has lost electrons. The charge tells you how many.';
$string['hint_neutrons'] = 'Check the neutrons: mass number minus protons.';
$string['hint_nonucleus'] = 'Type the number of protons and the number of neutrons.';
$string['hint_order'] = 'Fill {$a->part} completely before you put electrons in {$a->later}.';
$string['hint_overfull'] = 'Shell {$a->part} holds at most {$a->most} electrons.';
$string['hint_protons'] = 'Check the protons: they are the same as the atomic number.';
$string['hint_shellorder'] = 'Fill shell {$a->part} completely before you put electrons in shell {$a->later}.';
$string['hint_swapped'] = 'The protons and neutrons are switched. The protons are the same as the atomic number.';
$string['hint_third'] = 'Shell 3 has too many electrons here. In the first 20 elements it takes 8, and the next electrons go in shell 4.';
$string['howto'] = 'How to build the diagram';
$string['howto_boxes'] = '<strong>Arrows:</strong> each arrow is one electron. Tap a box once for ↑ and twice for ↑↓.';
$string['howto_nucleus'] = '<strong>Nucleus:</strong> type the number of protons and neutrons.';
$string['howto_remove'] = '<strong>Remove electrons:</strong> tap − next to the shell.';
$string['howto_remove_box'] = '<strong>Remove arrows:</strong> tap a box with ↑↓ to empty it.';
$string['howto_shells'] = '<strong>Electrons:</strong> tap a circle, or + next to the shell, to add one. Shell 1 is the circle closest to the nucleus.';
$string['howto_spare'] = '<strong>Empty shells:</strong> you may not need all the shells. Leave the rest empty.';
$string['howto_spare_box'] = '<strong>Empty boxes:</strong> you may not need all the boxes. Leave the rest empty.';
$string['key_atom'] = '"{$a}" is not an atom like Na, Na-23 or Al-27^3+.';
$string['key_bohr'] = '{$a}: Bohr diagrams only go up to calcium.';
$string['key_electrons'] = '{$a} needs 1 to 36 electrons.';
$string['key_element'] = '"{$a}" is not one of the first 36 elements.';
$string['key_ion'] = '{$a} has more electrons than its outer shell can hold.';
$string['key_irregular'] = '{$a} does not follow the filling order, so it cannot be used.';
$string['key_line'] = 'Line {$a->line}: {$a->problem}';
$string['key_mass'] = '{$a}: this mass number cannot be right.';
$string['key_nomass'] = '{$a}: write the mass number too, like Na-23, because the neutrons are asked for.';
$string['keyheader'] = 'The diagram';
$string['neutrons'] = 'Neutrons (n⁰)';
$string['nucleus'] = 'Ask for protons and neutrons';
$string['nucleus_help'] = 'Students also type the number of protons and neutrons. Each is worth 20% of the mark, and the electrons 60%. Every atom needs its mass number, like Na-23.';
$string['partialcredit'] = 'Partial credit';
$string['partialcredit_help'] = 'Yes: the protons, the neutrons and the electrons are marked separately. The electrons are always all or nothing. No: everything must be right.';
$string['placed'] = 'Electrons placed: {$a}';
$string['pleaseanswer'] = 'Please build the diagram.';
$string['pluginname'] = 'Atom builder';
$string['pluginname_help'] = 'Students tap to build the Bohr diagram or the orbital diagram of an atom or ion. The diagram is marked automatically, and the hints say what to fix.';
$string['pluginnameadding'] = 'Adding an atom builder question';
$string['pluginnameediting'] = 'Editing an atom builder question';
$string['pluginnamesummary'] = 'Students tap to build the Bohr diagram or the orbital diagram of an atom or ion. It is marked automatically.';
$string['privacy:metadata'] = 'The atom builder question type does not store any personal data of its own. Answers are stored by the question engine.';
$string['protons'] = 'Protons (p⁺)';
$string['regradeissuenumversions'] = 'The number of versions has changed.';
$string['shell'] = 'Shell {$a}';
$string['showcount'] = 'Show the electron count';
$string['showcount_help'] = 'While the student works, show how many electrons have been placed.';
$string['showhints'] = 'Show hints';
$string['showhints_help'] = 'After an attempt, say what is wrong. The right numbers are not given.';
$string['takeaway'] = 'Take an electron away from shell {$a}';
