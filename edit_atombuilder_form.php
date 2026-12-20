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
 * Editing form for the atom builder question type.
 *
 * @package    qtype_atombuilder
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_atombuilder\local\atom;
use qtype_atombuilder\local\atom_exception;

/**
 * Editing form: the atoms, the kind of diagram and the hints.
 *
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_atombuilder_edit_form extends question_edit_form {
    #[\Override]
    protected function definition_inner($mform) {
        $mform->addElement('header', 'keyhdr', get_string('keyheader', 'qtype_atombuilder'));
        $mform->setExpanded('keyhdr');
        $mform->addElement('select', 'diagram', get_string('diagram', 'qtype_atombuilder'), [
            atom::BOHR => get_string('diagram_bohr', 'qtype_atombuilder'),
            atom::ORBITAL => get_string('diagram_orbital', 'qtype_atombuilder'),
        ]);
        $mform->setDefault('diagram', $this->get_default_value('diagram', atom::BOHR));
        $mform->addElement(
            'textarea',
            'atoms',
            get_string('atoms', 'qtype_atombuilder'),
            ['rows' => 8, 'cols' => 50, 'class' => 'qtype_atombuilder_key', 'spellcheck' => 'false']
        );
        $mform->setType('atoms', PARAM_RAW_TRIMMED);
        $mform->addRule('atoms', null, 'required', null, 'client');
        $mform->addHelpButton('atoms', 'atoms', 'qtype_atombuilder');
        foreach (['nucleus' => 0, 'partialcredit' => 1, 'showcount' => 0, 'showhints' => 1] as $name => $default) {
            $mform->addElement('selectyesno', $name, get_string($name, 'qtype_atombuilder'));
            $mform->setDefault($name, $this->get_default_value($name, $default));
            $mform->addHelpButton($name, $name, 'qtype_atombuilder');
        }
        $mform->hideIf('nucleus', 'diagram', 'eq', atom::ORBITAL);
        $mform->hideIf('partialcredit', 'diagram', 'eq', atom::ORBITAL);
        $mform->hideIf('partialcredit', 'nucleus', 'eq', 0);
        $this->add_combined_feedback_fields(false);
        $this->add_interactive_settings();
    }

    #[\Override]
    protected function data_preprocessing($question) {
        $question = parent::data_preprocessing($question);
        if (isset($question->options)) {
            foreach (qtype_atombuilder::SETTINGS as $f) {
                $question->$f = $question->options->$f;
            }
        }
        $question = $this->data_preprocessing_combined_feedback($question, false);
        return $this->data_preprocessing_hints($question);
    }

    #[\Override]
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        $versions = qtype_atombuilder_question::split_versions($data['atoms'] ?? '');
        $bad = $versions ? [] : [get_string('required')];
        foreach ($versions as $i => $v) {
            try {
                new atom($v['atom'], (int)($data['diagram'] ?? 0), !empty($data['nucleus']));
            } catch (atom_exception $e) {
                $bad[] = get_string('key_line', 'qtype_atombuilder', ['line' => $i + 1,
                    'problem' => get_string('key_' . $e->errorcode, 'qtype_atombuilder', s($e->detail))]);
            }
        }
        if ($bad) {
            $errors['atoms'] = implode('<br>', $bad);
        }
        return $errors;
    }

    #[\Override]
    public function qtype() {
        return 'atombuilder';
    }
}
