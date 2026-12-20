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
 * Renderer for the atom builder question type.
 *
 * @package    qtype_atombuilder
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_atombuilder\local\atom;

/**
 * Shows the Bohr diagram or orbital diagram, to work on or finished, and the hints.
 *
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_atombuilder_renderer extends qtype_with_combined_feedback_renderer {
    /** @var int Radius of the first shell. */
    const FIRSTSHELL = 64;
    /** @var int Distance between shells. */
    const SHELLGAP = 28;

    #[\Override]
    public function formulation_and_controls(question_attempt $qa, question_display_options $options) {
        /** @var qtype_atombuilder_question $question */
        $question = $qa->get_question();
        $response = [];
        foreach (array_keys($question->get_expected_data()) as $field) {
            $response[$field] = trim((string)$qa->get_last_qt_var($field, ''));
        }
        $out = html_writer::div($question->format_questiontext($qa), 'qtext');
        if ($options->readonly) {
            $grade = $options->correctness ? $question->grade_details($response) : null;
            $out .= html_writer::div($this->finished($question->get_atom(), $response, $grade), 'ablock');
        } else {
            $out .= html_writer::div($this->workspace($question, $qa, $response), 'ablock');
        }
        if ($qa->get_state() == question_state::$invalid) {
            $out .= html_writer::div($question->get_validation_error($qa->get_last_qt_data()), 'validationerror');
        }
        return $out;
    }

    /**
     * The diagram to work on. The script keeps the diagram in one hidden field.
     *
     * @param qtype_atombuilder_question $question
     * @param question_attempt $qa
     * @param array $response
     * @return string
     */
    protected function workspace(qtype_atombuilder_question $question, question_attempt $qa, array $response): string {
        $atom = $question->get_atom();
        $bohr = $atom->diagram === atom::BOHR;
        $drawn = $atom->read($response['d']);
        $howto = $bohr ? array_merge($atom->nucleus ? ['nucleus'] : [], ['shells', 'remove', 'spare'])
            : ['boxes', 'remove_box', 'spare_box'];
        $out = html_writer::tag('details', html_writer::tag('summary', $this->str('howto'))
            . html_writer::alist(array_map(fn($h) => $this->str("howto_$h"), $howto)), ['class' => 'qtype_atombuilder_howto']);
        $out .= $bohr
            ? html_writer::div(
                $this->bohr($atom, $drawn, $response) . $this->controls($atom, $qa, $drawn, $response),
                'qtype_atombuilder_bohr'
            )
            : $this->orbitals($atom, $drawn, true);
        $bar = '';
        if ($question->showcount) {
            $bar .= html_writer::span($this->str('placed', html_writer::span(
                array_sum($atom->count($drawn)),
                '',
                ['data-region' => 'count']
            )), 'qtype_atombuilder_count', ['role' => 'status']);
        }
        $bar .= html_writer::tag('button', $this->str('clear'), ['type' => 'button', 'data-action' => 'clear',
            'class' => 'btn btn-outline-secondary']);
        $out .= html_writer::div($bar, 'qtype_atombuilder_bar');
        $out .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => $qa->get_qt_field_name('d'),
            'value' => $response['d'], 'data-region' => 'diagram']);
        $id = html_writer::random_id('atombuilder');
        $this->page->requires->js_call_amd('qtype_atombuilder/builder', 'init', [$id]);
        return html_writer::div($out, 'qtype_atombuilder', ['id' => $id, 'data-start' => implode(',', $drawn)]);
    }

    /**
     * A string of this plugin.
     *
     * @param string $name
     * @param mixed $a
     * @return string
     */
    protected function str(string $name, $a = null): string {
        return get_string($name, 'qtype_atombuilder', $a);
    }

    /**
     * The picture of a Bohr diagram. The script draws the electrons the same way.
     *
     * @param atom $atom
     * @param string[] $drawn see atom::read()
     * @param array $response
     * @return string
     */
    protected function bohr(atom $atom, array $drawn, array $response): string {
        $text = fn($y, $content, $region) => html_writer::tag('text', s($content), ['x' => 160, 'y' => $y,
            'data-region' => $region]);
        if ($atom->nucleus) {
            $written = fn($v, $symbol) => ($v === '' ? '?' : $v) . ' ' . $symbol;
            $nucleus = $text(153, $written($response['p'] ?? '', 'p⁺'), 'p')
                . $text(175, $written($response['n'] ?? '', 'n⁰'), 'n');
        } else {
            $nucleus = $text(166, $atom->symbol, 'symbol');
        }
        $out = html_writer::tag('circle', '', ['cx' => 160, 'cy' => 160, 'r' => 36, 'class' => 'qtype_atombuilder_nucleus'])
            . $nucleus;
        foreach ($drawn as $shell => $n) {
            $r = self::FIRSTSHELL + ($shell - 1) * self::SHELLGAP;
            $electrons = '';
            for ($i = 0; $i < $n; $i++) {
                $angle = 2 * M_PI * $i / $n;
                $electrons .= html_writer::tag('circle', '', ['cx' => round(160 + $r * sin($angle), 1),
                    'cy' => round(160 - $r * cos($angle), 1), 'r' => 7.5]);
            }
            $out .= html_writer::tag(
                'g',
                html_writer::tag('circle', '', ['cx' => 160, 'cy' => 160, 'r' => $r,
                'class' => 'qtype_atombuilder_ring'])
                . html_writer::tag('g', $electrons, ['class' => 'qtype_atombuilder_electrons'])
                . html_writer::tag('circle', '', ['cx' => 160, 'cy' => 160, 'r' => $r, 'class' => 'qtype_atombuilder_hit']),
                ['data-shell' => $shell - 1, 'data-radius' => $r, 'class' => $n ? '' : 'qtype_atombuilder_empty']
            );
        }
        return html_writer::tag('svg', $out, ['viewBox' => '0 0 320 320', 'role' => 'img', 'class' => 'qtype_atombuilder_picture',
            'aria-label' => $this->str('diagram_bohr'), 'xmlns' => 'http://www.w3.org/2000/svg']);
    }

    /**
     * The boxes for protons and neutrons, and a minus and plus button for every shell.
     *
     * @param atom $atom
     * @param question_attempt $qa
     * @param string[] $drawn
     * @param array $response
     * @return string
     */
    protected function controls(atom $atom, question_attempt $qa, array $drawn, array $response): string {
        $out = '';
        foreach ($atom->nucleus ? ['p' => 'protons', 'n' => 'neutrons'] : [] as $field => $name) {
            $id = html_writer::random_id('atombuilder');
            $out .= html_writer::div(
                html_writer::label($this->str($name), $id, false)
                    . html_writer::empty_tag('input', ['type' => 'text', 'inputmode' => 'numeric', 'maxlength' => 3,
                        'autocomplete' => 'off', 'class' => 'form-control', 'id' => $id, 'data-nucleus' => $field,
                        'name' => $qa->get_qt_field_name($field), 'value' => $response[$field]]),
                'qtype_atombuilder_row'
            );
        }
        foreach ($drawn as $shell => $n) {
            $button = fn($step, $sign, $label) => html_writer::tag('button', $sign, ['type' => 'button', 'data-action' => 'shell',
                'data-shell' => $shell - 1, 'data-step' => $step, 'class' => 'btn btn-outline-secondary',
                'aria-label' => $this->str($label, $shell)]);
            $out .= html_writer::div(
                html_writer::span($this->str('shell', $shell)) . html_writer::span($button(-1, '−', 'takeaway')
                    . html_writer::span((int)$n, 'qtype_atombuilder_number', ['data-number' => $shell - 1, 'aria-live' => 'polite'])
                    . $button(1, '+', 'add'), 'qtype_atombuilder_stepper'),
                'qtype_atombuilder_row'
            );
        }
        return html_writer::div($out, 'qtype_atombuilder_controls');
    }

    /**
     * The boxes of an orbital diagram.
     *
     * @param atom $atom
     * @param string[] $drawn
     * @param bool $active can the boxes be tapped?
     * @param array|null $good see atom::grade(); null = do not mark what is right
     * @return string
     */
    protected function orbitals(atom $atom, array $drawn, bool $active, ?array $good = null): string {
        $out = '';
        $states = [$this->str('box_empty'), $this->str('box_one'), $this->str('box_two')];
        foreach (array_keys($drawn) as $i => $name) {
            $boxes = '';
            foreach (str_split($drawn[$name]) as $k => $n) {
                $where = $this->str('box', ['sublevel' => $name, 'n' => $k + 1]);
                $attributes = ['class' => 'qtype_atombuilder_box', 'aria-label' => "$where: {$states[(int)$n]}"];
                $arrows = html_writer::span(atom::arrows($n), '', ['aria-hidden' => 'true']);
                $boxes .= $active
                    ? html_writer::tag('button', $arrows, $attributes + ['type' => 'button', 'data-action' => 'box',
                        'data-part' => $i, 'data-box' => $k, 'data-label' => $where])
                    : html_writer::tag('span', $arrows, $attributes + ['role' => 'img']);
            }
            $mark = $good && ($drawn[$name] !== str_repeat('0', strlen($drawn[$name])) || !$good[$name])
                ? $this->feedback_image($good[$name] ? 1 : 0) : '';
            $out .= html_writer::div(
                html_writer::div($boxes, 'qtype_atombuilder_boxes') . html_writer::div($name . $mark, 'qtype_atombuilder_name'),
                'qtype_atombuilder_sublevel'
            );
        }
        return html_writer::div($out, 'qtype_atombuilder_orbitals', ['data-states' => json_encode($states)]);
    }

    /**
     * A finished diagram.
     *
     * @param atom $atom
     * @param array $response
     * @param array|null $grade see atom::grade(); null = do not mark what is right
     * @return string
     */
    protected function finished(atom $atom, array $response, ?array $grade = null): string {
        $drawn = $atom->read((string)($response['d'] ?? ''));
        if ($atom->diagram === atom::ORBITAL) {
            return html_writer::div($this->orbitals($atom, $drawn, false, $grade['good'] ?? null), 'qtype_atombuilder');
        }
        $row = fn($label, $value, $good) => html_writer::div(
            html_writer::span($label) . html_writer::span(s($value) . ($grade ? ' ' . $this->feedback_image($good ? 1 : 0) : '')),
            'qtype_atombuilder_row'
        );
        $rows = '';
        if ($atom->nucleus) {
            $rows .= $row($this->str('protons'), ($response['p'] ?? '') === '' ? '–' : $response['p'], $grade['protons'] ?? null)
                . $row($this->str('neutrons'), ($response['n'] ?? '') === '' ? '–' : $response['n'], $grade['neutrons'] ?? null);
        }
        foreach ($drawn as $shell => $n) {
            if ((int)$n || ($grade && !$grade['good'][$shell])) {
                $rows .= $row($this->str('shell', $shell), (int)$n, $grade['good'][$shell] ?? null);
            }
        }
        return html_writer::div(html_writer::div(
            $this->bohr($atom, $drawn, $response) . html_writer::div($rows, 'qtype_atombuilder_controls'),
            'qtype_atombuilder_bohr'
        ), 'qtype_atombuilder qtype_atombuilder_finished');
    }

    #[\Override]
    public function specific_feedback(question_attempt $qa) {
        /** @var qtype_atombuilder_question $question */
        $question = $qa->get_question();
        $response = $qa->get_last_qt_data();
        $out = '';
        if ($question->is_gradable_response($response)) {
            $grade = $question->grade_details($response);
            if (!$grade['codes'] && trim(strip_tags((string)$question->correctfeedback)) === '') {
                $out = html_writer::div($this->str('allright'), 'qtype_atombuilder_allright');
            } else if ($question->showhints && $grade['codes']) {
                $out = html_writer::alist(
                    array_map(fn($c) => $this->str('hint_' . $c['code'], array_map(fn($v) => s($v), $c['a'])), $grade['codes']),
                    ['class' => 'qtype_atombuilder_hints']
                );
            }
        }
        return $out . $this->combined_feedback($qa);
    }

    #[\Override]
    public function correct_response(question_attempt $qa) {
        $atom = $qa->get_question()->get_atom();
        return html_writer::div($this->str('correctdiagram')) . $this->finished($atom, $atom->correct_response());
    }
}
