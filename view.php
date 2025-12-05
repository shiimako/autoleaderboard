<?php

require_once('../../config.php');
require_once($CFG->dirroot . '/local/leaderboard/classes/manager/board.php');

use core\output\html_writer;
use core_table\output\html_table;
use core_table\output\html_table_cell;
use core_table\output\html_table_row;
use local_leaderboard\manager\board;

$courseid = required_param('id', PARAM_INT);
$groupid  = optional_param('group', 0, PARAM_INT);

$course = $DB->get_record('course', ['id' => $courseid], '*', MUST_EXIST);
require_login($course);

$PAGE->set_url('/blocks/autoleaderboard/view.php', ['id' => $courseid]);
$PAGE->set_context(context_course::instance($courseid));
$PAGE->set_title(get_string('leaderboard', 'block_autoleaderboard'));
$PAGE->set_heading($course->fullname);

function display_leaderboard_table($users, $sourceplugin)
{
    global $DB;
    $table = new html_table();

    $table->head = [
        get_string('rank', $sourceplugin),
        get_string('user', $sourceplugin),
        get_string('xp', 'block_autoleaderboard'),
        get_string('grade', 'block_autoleaderboard'),
        get_string('submissiontime', 'block_autoleaderboard')
    ];
    $table->attributes['class'] = 'generaltable boxaligncenter';

    $rank = 1;
    foreach ($users as $user) {
        $user = (object)$user;
        $userinfo = $DB->get_record('user', ['id' => $user->userid]);

        $rankdisplay = $rank;
        if ($rank == 1) $rankdisplay = '🥇';
        if ($rank == 2) $rankdisplay = '🥈';
        if ($rank == 3) $rankdisplay = '🥉';

        $row = new html_table_row();
        $row->cells[] = new html_table_cell($rankdisplay);
        $row->cells[] = new html_table_cell(fullname($userinfo));
        $row->cells[] = new html_table_cell(round($user->total_xp));
        $row->cells[] = new html_table_cell(round($user->final_grade));

        $timestring = '-';
        if (!empty($user->grade_time)) {
            $timestring = userdate($user->grade_time, '%m/%d/%Y, %I:%M:%S %p');
        }
        $row->cells[] = new html_table_cell($timestring);

        $table->data[] = $row;
        $rank++;
    }
    return html_writer::table($table);
}

echo $OUTPUT->header();

$tabs = [];
$allcourseurl = new moodle_url('/blocks/autoleaderboard/view.php', ['id' => $courseid, 'group' => 0]);
$tabs[] = new tabobject('0', $allcourseurl, get_string('allcourse', 'block_autoleaderboard'));

$groups = groups_get_all_groups($courseid);
if (!empty($groups)) {
    foreach ($groups as $group) {
        $groupurl = new moodle_url('/blocks/autoleaderboard/view.php', ['id' => $courseid, 'group' => $group->id]);
        $tabs[] = new tabobject($group->id, $groupurl, $group->name);
    }
}
echo $OUTPUT->tabtree($tabs, $groupid);

if ($groupid == 0) {
    echo html_writer::tag('h2', get_string('leaderboardallcourse', 'block_autoleaderboard'), ['class' => 'text-center']);
    $topusers = board::get_course_leaderboard($courseid);
    if (empty($topusers)) {
        echo $OUTPUT->notification(get_string('noleaderboarddata', 'block_autoleaderboard'));
    } else {
        echo display_leaderboard_table($topusers, 'block_autoleaderboard');
    }
} else {
    $groupname = $DB->get_field('groups', 'name', ['id' => $groupid]);
    echo html_writer::tag('h2', get_string('leaderboardgroup', 'block_autoleaderboard', $groupname), ['class' => 'text-center']);
    $group_leaderboards = board::get_group_leaderboards($courseid);

    if (empty($group_leaderboards) || !isset($group_leaderboards[$groupid])) {
        echo $OUTPUT->notification(get_string('noleaderboarddata', 'block_autoleaderboard'));
    } else {
        echo display_leaderboard_table($group_leaderboards[$groupid], 'block_autoleaderboard');
    }
}

$PAGE->requires->js_call_amd('block_autoleaderboard/init', 'init', [$courseid, $groupid]);

echo $OUTPUT->footer();