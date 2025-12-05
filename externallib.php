<?php
defined('MOODLE_INTERNAL') || die();

// Memuat pustaka dasar Moodle untuk API eksternal.
require_once($CFG->libdir . '/externallib.php');

// Class ini khusus untuk menangani panggilan dari luar.
class block_autoleaderboard_external extends external_api
{

    /**
     * Mendefinisikan parameter yang diterima oleh fungsi.
     */
    public static function get_leaderboard_data_parameters()
    {
        return new external_function_parameters([
            'courseid' => new external_value(PARAM_INT, 'The course id'),
            'groupid' => new external_value(PARAM_INT, 'The group id'),
        ]);
    }

    /**
     * Fungsi utama yang mengambil dan memproses data leaderboard.
     */
    public static function get_leaderboard_data($courseid, $groupid)
    {
        // Memuat konfigurasi Moodle dan pustaka yang diperlukan.
        require_once(__DIR__ . '/../../config.php');
        global $DB, $CFG;
        $board_path = $CFG->dirroot . '/local/leaderboard/classes/manager/board.php';
        require_once($board_path);

        // Validasi parameter menggunakan metode standar Moodle.
        self::validate_parameters(self::get_leaderboard_data_parameters(), ['courseid' => $courseid, 'groupid' => $groupid]);

        $course = $DB->get_record('course', ['id' => $courseid], '*', MUST_EXIST);
        require_login($course);

        // Ambil data leaderboard sesuai parameter.
        if ($groupid == 0) {
            $leaderboarddata = \local_leaderboard\manager\board::get_course_leaderboard($courseid);
        } else {
            $group_leaderboards = \local_leaderboard\manager\board::get_group_leaderboards($courseid);
            $leaderboarddata = $group_leaderboards[$groupid] ?? [];
        }

        // Tambahkan informasi nama lengkap ke data.
        foreach ($leaderboarddata as $key => $row) {
            $userinfo = $DB->get_record('user', ['id' => $row->userid]);
            $leaderboarddata[$key]->fullname = fullname($userinfo);
        }

        // Mengembalikan data sebagai array (akan otomatis diubah ke JSON).
        return array_values($leaderboarddata);
    }

    /**
     * Mendefinisikan struktur data yang akan dikembalikan.
     */
    public static function get_leaderboard_data_returns()
    {
        return new external_multiple_structure(
            new external_single_structure([
                'userid' => new external_value(PARAM_INT, 'user id'),
                'score' => new external_value(PARAM_NUMBER, 'score'),
                'source' => new external_value(PARAM_TEXT, 'source'),
                'total_xp' => new external_value(PARAM_INT, 'total xp'),
                'final_grade' => new external_value(PARAM_NUMBER, 'final grade'),
                'grade_time' => new external_value(PARAM_INT, 'grade time'),
                'fullname' => new external_value(PARAM_TEXT, 'user full name'),
            ])
        );
    }
}
