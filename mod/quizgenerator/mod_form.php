<?php

require_once($CFG->dirroot . '/course/moodleform_mod.php');

class mod_quizgenerator_mod_form extends moodleform_mod
{
    function definition()
    {
        $mform = $this->_form;

        // ✅ Tambahkan field 'name'
        $mform->addElement('text', 'name', get_string('quizgeneratorname', 'quizgenerator'));
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');

        // ✅ Tambahkan elemen intro
        $this->standard_intro_elements();

        // ✅ Tambahkan elemen standar modul course
        $this->standard_coursemodule_elements();

        // ✅ Tambahkan tombol submit
        $this->add_action_buttons();
    }
}
