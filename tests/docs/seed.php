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
 * Example data of the documentation captures. It creates accounts, a role, a course, the ISBN resource field and a Smart
 * URL with invented names, turns the extension on, and it can run again.
 *
 * Options: --remove deletes the example data.
 *
 * @package    smarturlmeta_identifier
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../../../../../../config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->libdir . '/testing/generator/lib.php');
require_once($CFG->dirroot . '/user/lib.php');
require_once($CFG->dirroot . '/course/lib.php');

[$options] = cli_get_params(['remove' => false]);

\core\session\manager::set_user(get_admin());

set_config('disabled', 0, 'smarturlmeta_identifier');
\core_plugin_manager::reset_caches();

$people = [
    'idadmin' => ['Elena', 'Pizarro'],
    'idmanager' => ['Ramiro', 'Escudero'],
    'idteacher' => ['Carla', 'Ibarrola'],
    'idstudent' => ['Dario', 'Lasheras'],
];
$system = context_system::instance();

if ($options['remove']) {
    if ($course = $DB->get_record('course', ['shortname' => 'ID-LIB'])) {
        delete_course($course, false);
    }
    foreach (array_keys($people) as $username) {
        if ($user = $DB->get_record('user', ['username' => $username, 'deleted' => 0])) {
            delete_user($user);
        }
    }
    if ($roleid = $DB->get_field('role', 'id', ['shortname' => 'idsiteadmin'])) {
        delete_role($roleid);
    }
    $field = $DB->get_record('smarturl_meta_type', ['shortname' => 'isbn', 'datatype' => 'ISBN']);
    if ($field) {
        \mod_smarturl\local\metadata\metadata_type_manager::delete((int)$field->id);
    }
    cli_writeln('Example data removed.');
    exit(0);
}

$password = getenv('DOCS_PASSWORD');
if (!$password) {
    cli_error('Set DOCS_PASSWORD with the password of the example accounts.');
}

$generator = new testing_data_generator();
$ids = [];
foreach ($people as $username => [$firstname, $lastname]) {
    $ids[$username] = (int)$DB->get_field('user', 'id', ['username' => $username, 'deleted' => 0])
        ?: (int)$generator->create_user([
            'username' => $username,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $username . '@example.com',
            'password' => $password,
            'lang' => 'en',
        ])->id;
}

$roleid = (int)$DB->get_field('role', 'id', ['shortname' => 'idsiteadmin']);
if (!$roleid) {
    $roleid = create_role('Documentation identifier administrator', 'idsiteadmin', '');
    set_role_contextlevels($roleid, [CONTEXT_SYSTEM]);
}
assign_capability('moodle/site:config', CAP_ALLOW, $roleid, $system->id, true);
role_assign($roleid, $ids['idadmin'], $system->id);
$managerrole = (int)$DB->get_field('role', 'id', ['shortname' => 'manager'], MUST_EXIST);
role_assign($managerrole, $ids['idadmin'], $system->id);
role_assign($managerrole, $ids['idmanager'], $system->id);

$courseid = (int)$DB->get_field('course', 'id', ['shortname' => 'ID-LIB']);
if (!$courseid) {
    $course = $generator->create_course([
        'shortname' => 'ID-LIB',
        'fullname' => 'Science Reading Club',
        'numsections' => 2,
        'startdate' => time() - WEEKSECS,
    ]);
    $courseid = (int)$course->id;
    $generator->enrol_user($ids['idteacher'], $courseid, 'editingteacher');
    $generator->enrol_user($ids['idstudent'], $courseid, 'student');
}

if (!$DB->record_exists('smarturl_meta_type', ['shortname' => 'isbn'])) {
    \mod_smarturl\local\metadata\metadata_type_manager::save([
        'shortname' => 'isbn',
        'name' => 'ISBN',
        'group_name' => 'Bibliographic',
        'datatype' => 'ISBN',
        'display_priority' => 'PRIMARY',
    ]);
}

$modules = get_coursemodules_in_course('smarturl', $courseid);
if ($modules) {
    $module = reset($modules);
    $cmid = (int)$module->id;
    $instance = (int)$module->instance;
} else {
    $created = $generator->create_module('smarturl', [
        'course' => $courseid,
        'section' => 1,
        'name' => 'Field guide to tide pools',
        'externalurl' => 'https://library.example.org/tide-pools',
        'intro' => 'A guide to the animals of rocky shores.',
    ]);
    $cmid = (int)$created->cmid;
    $instance = (int)$created->id;
}
\mod_smarturl\local\metadata\metadata_repository::replace_for_instance($instance, [
    ['key' => 'authors', 'value' => 'Lucia Ansorena'],
    ['key' => 'isbn', 'value' => '978-0-306-40615-7'],
]);
rebuild_course_cache($courseid, true);

cli_writeln("Example data ready. Course {$courseid}, Smart URL {$cmid}.");
