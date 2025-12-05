<?php

use core\output\html_writer;

class block_autoleaderboard extends block_base
{
    public function init()
    {
        $this->title = get_string('pluginname', 'block_autoleaderboard');
    }

    public function get_content()
    {
        global $COURSE, $PAGE;

        if ($this->content !== null) {
            return $this->content;
        }

        // Jangan tampilkan apa-apa jika tidak di dalam halaman kursus.
        if (empty($COURSE->id) || $COURSE->id == SITEID) {
            $this->content = new stdClass;
            $this->content->text = '';
            return $this->content;
        }

        $this->content = new stdClass;
        $this->content->footer = '';

        $url = new moodle_url('/blocks/autoleaderboard/view.php', ['id' => $COURSE->id]);
        $link = html_writer::link($url, get_string('viewleaderboard', 'block_autoleaderboard'), ['class' => 'btn btn-primary']);
        $this->content->text = html_writer::div($link, 'text-center');

        return $this->content;
    }

}
