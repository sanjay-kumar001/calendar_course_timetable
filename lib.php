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
 * The timetable block helper functions and callbacks
 *
 * @package    	block_calendar_course_timetable
 * @author  	Sanjay Kumar sanjay.kumar001@gmail.com
 *
**/


if (!defined('MOODLE_INTERNAL')) {
    die('Direct access to this script is forbidden.');    ///  It must be included from a Moodle page
}

require_once($CFG->dirroot.'/calendar/lib.php');
define('TIMETABLE_URL', $CFG->wwwroot.'/blocks/calendar_course_timetable/');

function calendar_course_timetable_get_view(\calendar_information $calendar, $view, context $context){

	global $PAGE, $CFG;
	$includenavigation = true;
	$skipevents = false;
	$lookahead = null;

	$renderer = $PAGE->get_renderer('core_calendar');
	$type = \core_calendar\type_factory::get_calendar_instance();
	$calendardate = $type->timestamp_to_date_array($calendar->time);

	$date = new \DateTime('now', core_date::get_user_timezone_object(99));

	$eventlimit = 0;
        $tstart = $type->convert_to_timestamp($calendardate['year'], $calendardate['mon'], $calendardate['mday']);
        $date->setTimestamp($tstart);
        $date->modify('+7 day');


	$date->modify('-1 second');
	$tend = $date->getTimestamp();

    list($userparam, $groupparam, $courseparam, $categoryparam) = array_map(function($param) {
        // If parameter is true, return null.
        if ($param === true) {
            return null;
        }

        // If parameter is false, return an empty array.
        if ($param === false) {
            return [];
        }

        // If the parameter is a scalar value, enclose it in an array.
        if (!is_array($param)) {
            return [$param];
        }

        // No normalisation required.
        return $param;
    }, [$calendar->users, $calendar->groups, $calendar->courses, $calendar->categories]);

    if ($skipevents) {
        $events = [];
    } else {
        $events = \core_calendar\local\api::get_events(
            $tstart,
            $tend,
            null,
            null,
            null,
            null,
            $eventlimit,
            null,
            $userparam,
            $groupparam,
            $courseparam,
            $categoryparam,
            true,
            true,
            function ($event) {
                if ($proxy = $event->get_course_module()) {
                    $cminfo = $proxy->get_proxied_instance();
                    return $cminfo->uservisible;
                }

                if ($proxy = $event->get_category()) {
                    $category = $proxy->get_proxied_instance();

                    return $category->is_uservisible();
                }

                return true;
            }
        );
    }

	$related = [
		'events' => $events,
		'cache' => new \core_calendar\external\events_related_objects_cache($events),
		'type' => $type,
	];

	$data = [];
	$day = new \core_calendar\external\calendar_day_exporter($calendar, $related);
	$data = $day->export($renderer);
	$data->viewingday = true;
	$template = 'block_calendar_course_timetable/calendar_course_timetable';

	calendar_course_timetable_enrich_data($data);

	$data = calendar_course_timetable_build_timetable_map($data);
	return [$data, $template];
}

function calendar_course_timetable_enrich_data($data) {
	$currentweekday = calendar_course_timetable_get_weekday(usergetdate(time())[0]);
	foreach($data->events as &$event){
		$event->weekday = calendar_course_timetable_get_weekday($event->timestart);
		$event->active = ($event->weekday==$currentweekday) ? "active" : "";
		$event->timeend = $event->timestart + $event->timeduration;
	    	$event->shortdate = calendar_course_timetable_get_short_date($event->timestart);
	    	$event->timeslot = calendar_time_representation($event->timestart) . " - ". calendar_time_representation($event->timeend);
		$event->timetableurl = TIMETABLE_URL;
	}
}

function calendar_course_timetable_get_course_teacher($courseid, $role){
	console_log(">>> get role");
	$context = context_course::instance($courseid);
	console_log($context);
	$teachers = get_role_users($role->id, $context);
	$teacher = 'Not Available';
	if(!empty($teachers)){
		$teacher = current($teachers)->firstname.' '. current($teachers)->lastname;
	}
	return $teacher;
}

function calendar_course_timetable_get_course_activities($courseid, $modname=null){
	console_log(">>> get activities");
	$activities = (object) get_array_of_activities($courseid);
	console_log($activities);
	$context = context_course::instance($courseid);
	#$course_modinfo = get_fast_modinfo($context);
	#$sections = $course_modinfo->get_section_info_all();

	console_log(">>> get context");
	console_log($context);	
	#console_log($course_modinfo);	
	#console_log($sections);	
	if(!$modname){
		return $activities;
	}
	foreach($activities as $activity){
		if($activity->mod == $modname){
			return $activity;
		}
	}
}

function calendar_course_timetable_get_course_sections($courseid, $sectionname=null){
	$course = new stdClass;
	$course->id = (string) $courseid;
	$course->format = "topics";
	$format = course_get_format($course);
	$course = $format->get_course();
	$sections = $format->get_sections();
	if(!$sectionname){
		return $sections;
	}
	foreach($sections as $section){
		$title = $format->get_section_name($section);
		if($title == $sectionname){
			return $section;
		}
	}
}

function calendar_course_timetable_get_course_user_role($courseid, $userid){
	$context = context_course::instance($courseid);
	return get_user_roles($context, $user->id);
}

function calendar_course_timetable_get_course_members($courseid){
	$context = context_course::instance($courseid);
	return get_enrolled_users($context);
}


function calendar_course_timetable_get_short_date($timestamp) {
	$shortformat = '%d/%m';
	return userdate($timestamp, $shortformat);
}

function calendar_course_timetable_get_weekday($timestamp) {
	return date('D', $timestamp);
}

function calendar_course_timetable_get_week_start_end_day($timestamp) {
	$startdate = date("Y-m-d", strtotime('monday this week'));
	$enddate = date("Y-m-d", strtotime('sunday this week'));
	return date('D', $timestamp);
}

function get_calendar_course_sections($course , $section=null){
	global $DB;
//A standard module already have this data in an object usually called $cm.
//Just call $cm->section to get what you need.

	$sql = "SELECT id FROM mdl_course_sections where course = ?"; // and name = ? ";
	$sections = $DB->get_records_sql($sql, array($course)); //, $section));
	console_log($sections);
	return $sections;
}

function get_role(){
	global $DB;
	return $DB->get_record('role', array('shortname' => 'editingteacher'));
}

function calendar_course_timetable_build_timetable_map($data) {
	$role = get_role();
	$result = new stdClass;
	$timetable = new stdClass;

	foreach($data->events as &$event){
		$key = $event->weekday;
		if(!property_exists($timetable, $key)) {
			$timetable->$key = new stdClass;
			$timetable->$key->weekday = $key;
			$timetable->$key->shortdate = $event->shortdate;
			$timetable->$key->timestart = $event->timestart;
			$timetable->$key->active = $event->active;
			$timetable->name = $event->name;
		}
		$shortname = '';
		$courseviewurl = '';
		$coursecategory = '';
		$teacher = null;
		if($event->eventtype == "course") {
			$shortname = $event->course->shortname;
			$coursecategory =  $event->course->coursecategory;
			$courseviewurl = $event->course->viewurl;
			$teacher = calendar_course_timetable_get_course_teacher($event->course->id, $role);
			$bbburl = calendar_course_timetable_get_course_bbb_url($event->course->id);
			//$nextcloudurl = get_course_customfield_value($event->course->id, 'nextcloud');
		}elseif($event->eventtype == "category"){
			$shortname = $event->category->name;
		}
		$period = new stdClass;
		$period->shortname = $shortname;
		$period->coursecategory = $coursecategory;
		$period->teacher = $teacher;
		$period->timeslot = $event->timeslot;
		$period->location = $event->location;
		$period->courseviewurl = $courseviewurl;
		$period->baseurl = $event->timetableurl;
		$period->bbburl = $bbburl;
		$period->bbbicon = $event->timetableurl.'pix/bbb.ico';
		$period->nextcloudurl = $nextcloudurl;
		$period->nextcloudicon = $event->timetableurl.'pix/nextcloud.ico';
		$timetable->$key->period[] = $period;
	}
	foreach($timetable as $value){
		if(!property_exists($value, 'weekday')) {
			continue;
		}
		$result->timetable[] = $value;
	}
	return $result;
}

function calendar_course_timetable_get_course_bbb_url($courseid){
	global $CFG;
	$modinfo = calendar_course_timetable_get_course_activities($courseid, "bigbluebuttonbn");
	if($modinfo){
		return $CFG->wwwroot.'/mod/bigbluebuttonbn/view.php?id='.$modinfo->cm;
	}
/*
<img src="http://moodle.local/theme/image.php/moove/bigbluebuttonbn/1603111646/icon" class="iconlarge activityicon" alt="" role="presentation" aria-hidden="true">

*/
}

function calendar_course_timetable_get_course_customfield_value($courseid, $shortname) {
    $handler = \core_customfield\handler::get_handler('core_course', 'course');
    $datas = $handler->get_instance_data($courseid);
    $value = null;
    foreach ($datas as $data) {
	if($data->get_field()->get('shortname') == $shortname){
		$value = $data->get_value();
		break;
	}
    }
    return $value;
}

function console_log($output) {
	echo "<script>console.log(".json_encode($output).")</script>";
}

