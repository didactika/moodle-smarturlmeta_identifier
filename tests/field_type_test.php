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

namespace smarturlmeta_identifier;

use mod_smarturl\local\metadata\field_types;
use mod_smarturl\local\metadata\metadata_repository;
use mod_smarturl\local\metadata\metadata_type_manager;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(field_type::class)]
/**
 * Tests the ISBN field type, alone and as Smart URL uses it.
 *
 * @package    smarturlmeta_identifier
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \smarturlmeta_identifier\field_type
 */
final class field_type_test extends \advanced_testcase {
    /**
     * An ISBN-10 or ISBN-13 with a valid check digit is kept without spaces or hyphens, and with its X in capitals.
     */
    public function test_keeps_a_valid_isbn_in_its_canonical_form(): void {
        $type = new field_type();
        $this->assertSame('ISBN', $type->key());
        $this->assertSame('0306406152', $type->normalise('0-306-40615-2'));
        $this->assertSame('080442957X', $type->normalise(' 0 8044 2957 x '));
        $this->assertSame('9780306406157', $type->normalise('978-0-306-40615-7'));
        $this->assertSame('9791090636071', $type->normalise('979-10-90636-07-1'));
    }

    /**
     * A wrong check digit, a wrong length or a prefix that is not 978 or 979 is refused.
     */
    public function test_refuses_what_is_not_an_isbn(): void {
        $type = new field_type();
        foreach (['0306406153', '9780306406158', '977030640615', '12345', 'ISBN 0306406152', '9770306406157', ''] as $value) {
            try {
                $type->normalise($value);
                $this->fail("'{$value}' was taken as an ISBN.");
            } catch (\invalid_parameter_exception $e) {
                $this->assertStringContainsString(get_string('invalidisbn', 'smarturlmeta_identifier'), $e->getMessage());
            }
        }
    }

    /**
     * Smart URL offers the type for its metadata, and stores a value of it checked and in its canonical form.
     */
    public function test_smart_url_stores_isbn_metadata(): void {
        $this->resetAfterTest();
        $this->assertArrayHasKey('ISBN', field_types::extensions());

        $course = $this->getDataGenerator()->create_course();
        $smarturl = $this->getDataGenerator()->create_module('smarturl', ['course' => $course->id]);
        $type = metadata_type_manager::save([
            'shortname' => 'isbn',
            'name' => 'ISBN',
            'group_name' => 'Bibliographic',
            'datatype' => 'ISBN',
            'display_priority' => 'PRIMARY',
        ]);
        $this->assertSame('ISBN', $type->datatype);

        metadata_repository::replace_for_instance((int)$smarturl->id, [['key' => 'isbn', 'value' => '978-0-306-40615-7']]);
        $entries = metadata_repository::for_instance((int)$smarturl->id);
        $this->assertSame(['9780306406157'], array_column($entries, 'value'));
        $this->assertSame(['ISBN'], array_column($entries, 'datatype'));

        $this->expectException(\invalid_parameter_exception::class);
        metadata_repository::replace_for_instance((int)$smarturl->id, [['key' => 'isbn', 'value' => '978-0-306-40615-8']]);
    }
}
