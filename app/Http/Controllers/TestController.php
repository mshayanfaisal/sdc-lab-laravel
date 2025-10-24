<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    //Info Page – Passing Basic Data
    public function info()
    {
        $name = "Shayan";
        $course = "Software Construction and Development";
        $semester = "5th Semester";

        return view('info', compact('name', 'course', 'semester'));
    }

    //  Students Page – Passing Array + Logic
    public function students()
    {
        $students = ['Ali', 'Sara', 'Zain', 'Hira', 'Usman'];
        $count = count($students);

        if ($count > 3) {
            $status = "Full Class";
        } else {
            $status = "Seats Available";
        }

        return view('students', compact('students', 'count', 'status'));
    }

    //  Product Page – Associative Array + Blade Logic
    public function product()
    {
        $product = [
            'name' => 'Gaming Mouse',
            'price' => 2500,
            'available' => true,
            'description' => '<b>RGB Wireless Mouse with 6 buttons</b>'
        ];

        return view('product', compact('product'));
    }

    //  Profile Page – Passing Multiple Data Types
    public function profile()
    {
        $name = "Ali";
        $age = 21;
        $skills = ['Laravel', 'PHP', 'MySQL', 'HTML', 'CSS'];

        return view('profile', compact('name', 'age', 'skills'));
    }

    //  GET: Display Form (for POST demo)
    public function showForm()
    {
        return view('contact');
    }
    //  POST: Handle Form Submission
    public function handleForm(Request $request)
    {
        // Getting data from form input
        $name = $request->input('name');
        $email = $request->input('email');
        $message = $request->input('message');

        // Simple logic
        if ($name && $email && $message) {
            $status = "Form submitted successfully!";
        } else {
            $status = "Please fill all fields.";
        }

        // Passing submitted data back to view
        return view('formresponse', compact('name', 'email', 'message', 'status'));
    }
}