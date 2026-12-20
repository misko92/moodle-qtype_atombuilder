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

namespace qtype_atombuilder;

use question_attempt_step;
use question_bank;
use question_state;
use test_question_maker;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/engine/tests/helpers.php');
require_once($CFG->dirroot . '/question/format/xml/format.php');

/**
 * Tests for the atom builder question: grading, versions, saving, XML export and import.
 *
 * @package    qtype_atombuilder
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\qtype_atombuilder_question::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\qtype_atombuilder::class)]
final class question_test extends \advanced_testcase {
    public function test_grading(): void {
        $q = test_question_maker::make_question('atombuilder', 'sodium');
        $q->start_attempt(new question_attempt_step(), 1);
        $this->assertEquals([1.0, question_state::$gradedright], $q->grade_response($q->get_correct_response()));
        $wrong = ['d' => '2,9,0,0', 'p' => '11', 'n' => '23'];
        $this->assertEqualsWithDelta(0.2, $q->grade_response($wrong)[0], 1e-9);
        $this->assertEquals('overfull', $q->classify_response($wrong)[$q->id]->responseclassid);
        $this->assertEquals('11 p⁺, 23 n⁰; 2, 9', $q->summarise_response($wrong));
        $q->partialcredit = 0;
        $this->assertEquals([0.0, question_state::$gradedwrong], $q->grade_response($wrong));
        $this->assertFalse($q->is_complete_response(['d' => '0,0,0,0', 'p' => ' ']));
        $this->assertTrue($q->is_complete_response(['p' => '11']));
        $this->assertNull($q->summarise_response([]));
    }

    public function test_every_mistake_has_its_strings(): void {
        foreach (\qtype_atombuilder_question::CLASSES as $code) {
            $this->assertTrue(get_string_manager()->string_exists("class_$code", 'qtype_atombuilder'), $code);
            $this->assertTrue(get_string_manager()->string_exists("hint_$code", 'qtype_atombuilder'), $code);
        }
    }

    /**
     * Renders a question before, during and after an attempt.
     *
     * @param string $which the example
     * @param array $wrong a wrong response
     * @return string[] the three pages
     */
    protected function render(string $which, array $wrong): array {
        $this->resetAfterTest();
        $this->setAdminUser();
        $quba = \question_engine::make_questions_usage_by_activity('core_question_preview', \context_system::instance());
        $quba->set_preferred_behaviour('adaptivenopenalty');
        $slot = $quba->add_question(test_question_maker::make_question('atombuilder', $which));
        $quba->start_question($slot, 1);
        $out = [$quba->render_question($slot, new \question_display_options())];
        $quba->process_action($slot, $wrong + ['-submit' => 1]);
        $out[] = $quba->render_question($slot, new \question_display_options());
        $quba->finish_all_questions();
        $options = new \question_display_options();
        $options->readonly = true;
        $out[] = $quba->render_question($slot, $options);
        return $out;
    }

    public function test_rendering_bohr(): void {
        [$start, $checked, $finished] = $this->render('sodium', ['d' => '2,9,0,0', 'p' => '11', 'n' => '12']);
        $this->assertStringContainsString('Draw sodium-23.', $start);
        $this->assertEquals(8, substr_count($start, 'data-action="shell"'));
        $this->assertStringContainsString('Shell 2 holds at most 8 electrons.', $checked);
        $this->assertEquals(11, substr_count($checked, 'r="7.5"'));
        $this->assertStringContainsString('The correct diagram:', $finished);
        $this->assertStringNotContainsString('data-action', $finished);
    }

    public function test_rendering_orbitals(): void {
        [$start, $checked, $finished] = $this->render('versions', ['d' => '2,2,210,0,000,0']);
        $this->assertEquals(10, substr_count($start, 'data-action="box"'));
        $this->assertStringContainsString('in 2p, put one arrow in each box', $checked);
        $this->assertStringContainsString('2p, box 1: two electrons', $checked);
        $this->assertStringNotContainsString('data-action', $finished);
    }

    public function test_versions(): void {
        $q = test_question_maker::make_question('atombuilder', 'versions');
        $this->assertEquals(2, $q->get_num_variants());
        $step = new question_attempt_step();
        $q->start_attempt($step, 2);
        $this->assertStringContainsString('Fe^2+ (iron)', $q->get_question_summary());
        $again = test_question_maker::make_question('atombuilder', 'versions');
        $again->apply_attempt_state($step);
        $this->assertEquals(1.0, $again->grade_response($q->get_correct_response())[0]);
        $other = test_question_maker::make_question('atombuilder', 'sodium');
        $this->assertNotNull($q->validate_can_regrade_with_other_version($other));
    }

    public function test_save_and_xml_round_trip(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator()->get_plugin_generator('core_question');
        $category = $generator->create_question_category([]);
        $saved = $generator->create_question('atombuilder', 'sodium', ['category' => $category->id, 'partialcredit' => 0,
            'showcount' => 1]);
        $q = question_bank::load_question($saved->id);
        $this->assertEquals([0, 1, 0, 1, 1], [$q->diagram, $q->nucleus, $q->partialcredit, $q->showcount, $q->showhints]);
        $this->assertEquals(1.0, $q->grade_response($q->get_correct_response())[0]);

        $format = new \qformat_xml();
        $xml = $format->writequestion(question_bank::load_question_data($saved->id));
        $parsed = (new \core\xml_parser())->parse($xml);
        $imported = $format->try_importing_using_qtypes($parsed['question'], null, null, 'atombuilder');
        $this->assertEquals('atombuilder', $imported->qtype);
        foreach (['atoms', 'diagram', 'nucleus', 'partialcredit', 'showcount', 'showhints'] as $field) {
            $this->assertEquals($q->$field, $imported->$field, $field);
        }
        $this->assertCount(1, $imported->hint);
    }
}
