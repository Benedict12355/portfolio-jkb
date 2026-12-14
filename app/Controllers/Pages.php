<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function projects()
    {
        $data['projects'] = [
            [
                'title' => 'Campus Enrollment System',
                'roles' => [
                    'Project Manager' => 'Katrina',
                    'System Analyst' => 'Janon',
                    'Lead Developer' => 'Mark'
                ],
                'desc'  => 'A web-based system designed to streamline the enrollment process for Senior High School students, featuring real-time status updates and automated document verification.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=800&auto=format&fit=crop'
            ],
            [
                'title' => 'MathQuest Mobile Game',
                'roles' => [
                    'Technical Writer' => 'Katrina',
                    'System Designer' => 'Janon',
                    'Game Developer' => 'Mark'
                ],
                'desc'  => 'An interactive 2D mobile game developed for the Mathematics Department to help students practice problem-solving skills through gamification and rewarding level systems.',
                'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=800&auto=format&fit=crop'
            ],
            [
                'title' => 'Faculty Management System',
                'roles' => [
                    'Documentation Lead' => 'Katrina',
                    'Database Architect' => 'Janon',
                    'C# Programmer' => 'Mark'
                ],
                'desc'  => 'A C# desktop application integrated with a SQL database. The system features full CRUD (Create, Read, Update, Delete) functionality, allowing administrators to seamlessly add new faculty members, view staff directories, update records, and remove entries.',
                'image' => 'https://images.unsplash.com/photo-1555949963-aa79dcee981c?q=80&w=800&auto=format&fit=crop'
            ]
        ];

        $data['pageTitle'] = 'Projects - Team Portfolio';
        $data['pageDescription'] = 'Academic projects built by our team.';

        return view('pages/projects', $data);
    }

    public function school()
    {
        $data['pageTitle'] = 'Our School - City College of Calapan';
        $data['pageDescription'] = 'Vision, Mission, Philosophy, and Core Values of City College of Calapan.';

        return view('pages/school', $data);
    }

    public function developers()
    {
        $data['pageTitle'] = 'Developer Info - Team Portfolio';
        $data['pageDescription'] = 'Details about the team members behind this portfolio.';

        return view('pages/developers', $data);
    }

    public function contact()
    {
        $data['pageTitle'] = 'Contact Us - Team Portfolio';
        $data['pageDescription'] = 'Contact information and message form.';

        return view('pages/contact', $data);
    }

    public function contactSubmit()
    {
        $rules = [
            'name'    => 'required|min_length[3]',
            'email'   => 'required|valid_email',
            'message' => 'required|min_length[10]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Validates inputs, does NOT save on database
        return redirect()->back()->with('success', 'Your message has been validated and sent successfully! (Not saved to DB)');
    }
}