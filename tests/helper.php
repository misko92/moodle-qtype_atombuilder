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
 * Test helper for the atom builder question type.
 *
 * @package    qtype_atombuilder
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_atombuilder_test_helper extends question_test_helper {
    /** @var array name => problems */
    const EXAMPLES = [
        'sodium' => 'Na-23 | a metal',
        'versions' => "N
Fe^2+",
    ];

    #[\Override]
    public function get_test_questions() {
        return array_keys(self::EXAMPLES);
    }

    /**
     * Makes a question object.
     *
     * @param string $which a name from EXAMPLES
     * @return qtype_atombuilder_question
     */
    public function make(string $which): qtype_atombuilder_question {
        question_bank::load_question_definition_classes('atombuilder');
        $q = new qtype_atombuilder_question();
        test_question_maker::initialise_a_question($q);
        $q->name = "atom builder $which";
        $q->questiontext = 'Draw {atom}.';
        $q->generalfeedback = 'Note: {note}';
        $q->atoms = self::EXAMPLES[$which];
        $q->diagram = $which === 'versions' ? 1 : 0;
        $q->nucleus = 1 - $q->diagram;
        test_question_maker::set_standard_combined_feedback_fields($q);
        $q->qtype = question_bank::get_qtype('atombuilder');
        return $q;
    }

    /**
     * Makes the form data for a question.
     *
     * @param string $which a name from EXAMPLES
     * @return stdClass
     */
    protected function form(string $which): stdClass {
        $form = new stdClass();
        $form->name = "atom builder $which";
        $form->questiontext = ['text' => 'Draw {atom}.', 'format' => FORMAT_HTML];
        $form->generalfeedback = ['text' => 'Note: {note}', 'format' => FORMAT_HTML];
        $form->defaultmark = 1;
        $form->penalty = 0.3333333;
        $form->status = \core_question\local\bank\question_version_status::QUESTION_STATUS_READY;
        $form->atoms = self::EXAMPLES[$which];
        $form->diagram = $which === 'versions' ? 1 : 0;
        $form->nucleus = 1 - $form->diagram;
        $form->partialcredit = 1;
        $form->showcount = 0;
        $form->showhints = 1;
        test_question_maker::set_standard_combined_feedback_form_data($form);
        $form->hint = [['text' => 'Start with the nucleus.', 'format' => FORMAT_HTML]];
        return $form;
    }

    /**
     * The sodium question.
     *
     * @return qtype_atombuilder_question
     */
    public function make_atombuilder_question_sodium() {
        return $this->make('sodium');
    }

    /**
     * The form data of the sodium question.
     *
     * @return stdClass
     */
    public function get_atombuilder_question_form_data_sodium() {
        return $this->form('sodium');
    }

    /**
     * The versions question.
     *
     * @return qtype_atombuilder_question
     */
    public function make_atombuilder_question_versions() {
        return $this->make('versions');
    }

    /**
     * The form data of the versions question.
     *
     * @return stdClass
     */
    public function get_atombuilder_question_form_data_versions() {
        return $this->form('versions');
    }
}
