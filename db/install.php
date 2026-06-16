<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 *
 * @package    	block_calendar_course_timetable
 * @author  	Sanjay Kumar sanjay.kumar001@gmail.com
 *
**/

defined('MOODLE_INTERNAL') || die();

function xmldb_block_calendar_course_timetable_install() {
    global $DB;

    if ($DB->count_records('block_instances') < 1) {
        return;
    }

    if ($defaultmypage = $DB->get_record('my_pages', array('userid' => null, 'name' => '__default', 'private' => 1))) {
        $subpagepattern = $defaultmypage->id;
    } else {
        $subpagepattern = null;
    }

    $page = new moodle_page();
    $systemcontext = context_system::instance();
    $page->set_context($systemcontext);
    $page->blocks->add_region('content');
    $page->blocks->add_block('calendar_course_timetable', 'content', 0, false, 'my-index', $subpagepattern);

    $sql = "SELECT parentcontextid, subpagepattern
              FROM {block_instances}
             WHERE pagetypepattern = 'my-index'
                   AND parentcontextid != ?";
    $params = [$systemcontext->id];
    $existingrecords = $DB->get_recordset_sql($sql, $params);
    $blockinstances = [];
    $seencontexts = [];
    $now = time();

    foreach ($existingrecords as $existingrecord) {
        $parentcontextid = $existingrecord->parentcontextid;
        if (isset($seencontexts[$parentcontextid])) {
            continue;
        } else {
            $seencontexts[$parentcontextid] = true;
        }

        $blockinstances[] = [
            'blockname' => 'calendar_course_timetable',
            'parentcontextid' => $parentcontextid,
            'showinsubcontexts' => false,
            'pagetypepattern' => 'my-index',
            'subpagepattern' => $existingrecord->subpagepattern,
            'defaultregion' => 'content',
            'defaultweight' => 0,
            'configdata' => '',
            'timecreated' => $now,
            'timemodified' => $now,
        ];

        if (count($blockinstances) >= 1000) {
            $DB->insert_records('block_instances', $blockinstances);
            $blockinstances = [];
        }
    }

    $existingrecords->close();

    if (!empty($blockinstances)) {
        $DB->insert_records('block_instances', $blockinstances);
    }
}
