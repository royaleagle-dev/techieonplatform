<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Course catalogue
    |--------------------------------------------------------------------------
    |
    | Grouped list of the courses that are offered. The admin uses these names
    | to assign physical / online prices, and they must match the course names
    | rendered on the public courses page (courses.blade.php).
    |
    */

    'names' => [
        'Technology & Development' => [
            'Front End Development',
            'Back End Development',
            'Cybersecurity',
            'Mobile App Development',
        ],
        'Design & Creative Media' => [
            'Video Editing & Motion Graphics',
            'UI/UX Design & Product Design',
            'Social Media Marketing',
        ],
        'Artificial Intelligence and Management' => [
            'AI Agents & Chatbot',
            'Product Management',
        ],
        'Data and others' => [
            'Virtual Assistance',
            'Robotics',
        ],
    ],

];
