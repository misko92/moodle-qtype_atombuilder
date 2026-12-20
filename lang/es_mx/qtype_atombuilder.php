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
 * Strings for the atom builder question type (es_mx).
 *
 * @package    qtype_atombuilder
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['add'] = 'Agregar un electrón a la capa {$a}';
$string['allright'] = '✅ ¡Correcto! Tu diagrama está bien.';
$string['atoms'] = 'Átomos e iones';
$string['atoms_help'] = 'Un átomo o ion por línea. Cada estudiante recibe una línea al azar.

* `Na` es un átomo de sodio; `Na-23` también da el número de masa.
* `Al^3+` y `Al-27^3+` son iones.
* El texto después de `|` es la nota.

El diagrama correcto se calcula a partir de esto. Los diagramas de Bohr llegan hasta el calcio y los de orbitales hasta el kriptón. Los átomos de cromo y cobre no se incluyen, porque no siguen el orden de llenado.

En el texto de la pregunta y en la retroalimentación, {atom}, {name}, {symbol}, {protons}, {neutrons}, {electrons}, {shells}, {configuration} y {note} se completan con los datos de la línea.';
$string['box'] = '{$a->sublevel}, casilla {$a->n}';
$string['box_empty'] = 'vacía';
$string['box_one'] = 'un electrón';
$string['box_two'] = 'dos electrones';
$string['class_empty'] = 'Sin electrones';
$string['class_few'] = 'Faltan electrones';
$string['class_fourth'] = 'Demasiados electrones en la capa 4';
$string['class_gained'] = 'Agregó electrones a un ion positivo';
$string['class_highest'] = 'Ion: quitó los electrones del subnivel equivocado';
$string['class_hund'] = 'Regla de Hund: emparejó demasiado pronto';
$string['class_lost'] = 'Quitó electrones a un ion negativo';
$string['class_many'] = 'Sobran electrones';
$string['class_massnumber'] = 'Usó el número de masa como neutrones';
$string['class_neutralnegative'] = 'Construyó el átomo neutro, no el ion negativo';
$string['class_neutralpositive'] = 'Construyó el átomo neutro, no el ion positivo';
$string['class_neutrons'] = 'Número de neutrones incorrecto';
$string['class_nonucleus'] = 'Faltan los protones o los neutrones';
$string['class_order'] = 'Se saltó un subnivel';
$string['class_overfull'] = 'Demasiados electrones en una capa';
$string['class_protons'] = 'Número de protones incorrecto';
$string['class_right'] = 'Diagrama correcto';
$string['class_shellorder'] = 'Se saltó una capa';
$string['class_swapped'] = 'Protones y neutrones intercambiados';
$string['class_third'] = 'Más de 8 electrones en la capa 3';
$string['clear'] = 'Empezar de nuevo';
$string['correctdiagram'] = 'El diagrama correcto:';
$string['diagram'] = 'Diagrama';
$string['diagram_bohr'] = 'Diagrama de Bohr';
$string['diagram_orbital'] = 'Diagrama de orbitales';
$string['hint_empty'] = 'Tu diagrama todavía no tiene electrones.';
$string['hint_few'] = 'Pusiste {$a->placed} electrones. {$a->atom} tiene más. Revisa el número atómico.';
$string['hint_fourth'] = 'La capa 4 tiene demasiados electrones. Revisa cuántos quedan después de llenar las primeras tres capas.';
$string['hint_gained'] = 'Un ion positivo perdió electrones; no los ganó.';
$string['hint_highest'] = 'Quita primero los electrones de la capa más alta: 4s antes que 3d.';
$string['hint_hund'] = 'Regla de Hund: en {$a->part}, pon una flecha en cada casilla antes de emparejar.';
$string['hint_lost'] = 'Un ion negativo ganó electrones; no los perdió.';
$string['hint_many'] = 'Pusiste {$a->placed} electrones. {$a->atom} tiene menos. Revisa el número atómico.';
$string['hint_massnumber'] = 'El número de masa cuenta los protones y los neutrones juntos. Resta los protones para obtener los neutrones.';
$string['hint_neutralnegative'] = 'Construiste el átomo neutro. {$a->atom} ganó electrones. La carga te dice cuántos.';
$string['hint_neutralpositive'] = 'Construiste el átomo neutro. {$a->atom} perdió electrones. La carga te dice cuántos.';
$string['hint_neutrons'] = 'Revisa los neutrones: número de masa menos protones.';
$string['hint_nonucleus'] = 'Escribe el número de protones y el número de neutrones.';
$string['hint_order'] = 'Llena {$a->part} por completo antes de poner electrones en {$a->later}.';
$string['hint_overfull'] = 'En la capa {$a->part} caben como máximo {$a->most} electrones.';
$string['hint_protons'] = 'Revisa los protones: son iguales al número atómico.';
$string['hint_shellorder'] = 'Llena la capa {$a->part} por completo antes de poner electrones en la capa {$a->later}.';
$string['hint_swapped'] = 'Los protones y los neutrones están intercambiados. Los protones son iguales al número atómico.';
$string['hint_third'] = 'La capa 3 tiene demasiados electrones aquí. En los primeros 20 elementos tiene 8, y los siguientes electrones van en la capa 4.';
$string['howto'] = 'Cómo construir el diagrama';
$string['howto_boxes'] = '<strong>Flechas:</strong> cada flecha es un electrón. Toca una casilla una vez para ↑ y dos veces para ↑↓.';
$string['howto_nucleus'] = '<strong>Núcleo:</strong> escribe el número de protones y de neutrones.';
$string['howto_remove'] = '<strong>Quitar electrones:</strong> toca − junto a la capa.';
$string['howto_remove_box'] = '<strong>Quitar flechas:</strong> toca una casilla con ↑↓ para vaciarla.';
$string['howto_shells'] = '<strong>Electrones:</strong> toca un círculo, o + junto a la capa, para agregar uno. La capa 1 es el círculo más cercano al núcleo.';
$string['howto_spare'] = '<strong>Capas vacías:</strong> quizá no necesites todas las capas. Deja vacías las demás.';
$string['howto_spare_box'] = '<strong>Casillas vacías:</strong> quizá no necesites todas las casillas. Deja vacías las demás.';
$string['key_atom'] = '"{$a}" no es un átomo como Na, Na-23 o Al-27^3+.';
$string['key_bohr'] = '{$a}: los diagramas de Bohr solo llegan hasta el calcio.';
$string['key_electrons'] = '{$a} necesita de 1 a 36 electrones.';
$string['key_element'] = '"{$a}" no es uno de los primeros 36 elementos.';
$string['key_ion'] = '{$a} tiene más electrones de los que caben en su última capa.';
$string['key_irregular'] = '{$a} no sigue el orden de llenado, así que no se puede usar.';
$string['key_line'] = 'Línea {$a->line}: {$a->problem}';
$string['key_mass'] = '{$a}: este número de masa no puede ser correcto.';
$string['key_nomass'] = '{$a}: escribe también el número de masa, como Na-23, porque se piden los neutrones.';
$string['keyheader'] = 'El diagrama';
$string['neutrons'] = 'Neutrones (n⁰)';
$string['nucleus'] = 'Pedir protones y neutrones';
$string['nucleus_help'] = 'Los estudiantes también escriben el número de protones y de neutrones. Cada uno vale el 20% de la nota, y los electrones el 60%. Cada átomo necesita su número de masa, como Na-23.';
$string['partialcredit'] = 'Crédito parcial';
$string['partialcredit_help'] = 'Sí: los protones, los neutrones y los electrones se califican por separado. Los electrones siempre son todo o nada. No: todo debe estar bien.';
$string['placed'] = 'Electrones colocados: {$a}';
$string['pleaseanswer'] = 'Construye el diagrama.';
$string['pluginname'] = 'Constructor de átomos';
$string['pluginname_help'] = 'Los estudiantes tocan para construir el diagrama de Bohr o el diagrama de orbitales de un átomo o ion. El diagrama se califica automáticamente y las pistas dicen qué corregir.';
$string['pluginnameadding'] = 'Agregar una pregunta de constructor de átomos';
$string['pluginnameediting'] = 'Editar una pregunta de constructor de átomos';
$string['pluginnamesummary'] = 'Los estudiantes tocan para construir el diagrama de Bohr o el diagrama de orbitales de un átomo o ion. Se califica automáticamente.';
$string['privacy:metadata'] = 'El tipo de pregunta constructor de átomos no guarda datos personales propios. Las respuestas las guarda el motor de preguntas.';
$string['protons'] = 'Protones (p⁺)';
$string['regradeissuenumversions'] = 'Cambió el número de versiones.';
$string['shell'] = 'Capa {$a}';
$string['showcount'] = 'Mostrar el conteo de electrones';
$string['showcount_help'] = 'Mientras el estudiante trabaja, muestra cuántos electrones ha colocado.';
$string['showhints'] = 'Mostrar pistas';
$string['showhints_help'] = 'Después de un intento, dice qué está mal. No da los números correctos.';
$string['takeaway'] = 'Quitar un electrón de la capa {$a}';
