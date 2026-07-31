@extends('layouts.app')

@section('title', 'About Our Blog')

@section('content')
    <div style="max-width: 600px; margin: 0 auto; padding: 20px 0;">
        <h1>About Our Application</h1>
        <p>
            Welcome! This application is a lightweight blogging platform built using Laravel 10, 
            PHP, and SQLite. It demonstrates the fundamentals of MVC architecture, database migrations, 
            and Blade templating inheritance.
        </p>
        
        <h3>Core Features Built:</h3>
        <ul>
            <li>Full CRUD capabilities (Create, Read, Update, Delete)</li>
            <li>Master layout inheritance</li>
            <li>Database schema management via Migrations</li>
            <li>Form validation and CSRF protection</li>
        </ul>
    </div>
@endsection
