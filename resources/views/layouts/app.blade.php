<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blog App</title>
    
    {{-- Import "Montserrat" font --}}
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #06402b;
            --secondary-color: #34495e; /* Darker grey for secondary actions/text */
            --accent-color: #f39c12;   /* A subtle gold for highlights if needed */
            --background-light: #ecf0f1; /* Light grey background */
            --text-dark: #2c3e50;
            --text-light: #ffffff;
            --border-light: #bdc3c7;
            --success-bg: #d4edda;
            --success-text: #155724;
            --error-bg: #f8d7da;
            --error-text: #721c24;
        }

        body {
            /* Use "Montserrat" font */
            font-family: 'Montserrat', sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: var(--background-light);
            color: var(--text-dark);
        }

        .container {
            max-width: 960px;
            margin: 40px auto;
            padding: 30px;
            background-color: var(--text-light);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        h1, h2, h3 {
            color: var(--primary-color);
            margin-bottom: 20px;
            font-weight: 700;
        }

        a {
            color: var(--primary-color);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        a:hover {
            color: var(--accent-color);
            text-decoration: underline;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: var(--primary-color);
            color: var(--text-light);
            border-radius: 8px;
            text-decoration: none;
            font-weight: 400;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            font-size: 0.95em;

            /* --- THIS IS THE FIX --- */
            /* Force buttons to inherit the correct font */
            font-family: 'Montserrat', sans-serif; 
            /* Standardize line height to prevent height differences */
            line-height: 1.4; 
            /* ----------------------- */
        }

        .btn:hover {
            background-color: #053322; /* Slightly darker primary */
            text-decoration: none;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background-color: var(--secondary-color);
        }

        .btn-secondary:hover {
            background-color: #2c3e50; /* Slightly darker secondary */
        }

        .btn-danger {
            background-color: #e74c3c; /* A standard red for danger actions */
        }

        .btn-danger:hover {
            background-color: #c0392b;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
            color: var(--secondary-color);
        }

        .form-group input,
        .form-group textarea {
            width: calc(100% - 22px); /* Account for padding and border */
            padding: 12px;
            border: 1px solid var(--border-light);
            border-radius: 8px;
            font-size: 1em;
            color: var(--text-dark);
            box-sizing: border-box; /* Include padding and border in the element's total width and height */
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(6, 64, 43, 0.2); /* Light primary glow */
            outline: none;
        }

        .alert {
            padding: 15px 20px;
            margin-bottom: 25px;
            border-radius: 8px;
            font-weight: 400;
        }

        .alert-success {
            color: var(--success-text);
            background-color: var(--success-bg);
            border: 1px solid #c3e6cb;
        }

        .alert-danger, .error-message { /* For validation errors */
            color: var(--error-text);
            background-color: var(--error-bg);
            border: 1px solid #f5c6cb;
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 8px;
        }

        .post-item {
            background-color: var(--background-light);
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease;
        }

        .post-item:hover {
            transform: translateY(-3px);
        }

        .post-item h2 {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 1.8em;
        }

        .post-item p {
            color: var(--secondary-color);
            margin-bottom: 15px;
        }

        .post-actions {
            margin-top: 15px;
            display: flex; /* Use flexbox for button alignment */
            gap: 10px; /* Space between buttons */
            align-items: center;
        }

        /* This is the rule for same-sized width */
        .post-actions .btn {
            width: 85px; /* Sets a fixed width */
            text-align: center; /* Ensures text is centered */
            box-sizing: border-box; /* Ensures padding is included in the width */
        }

        .post-actions form {
            margin: 0; /* Reset form margin */
        }

        small {
            color: var(--secondary-color);
            font-size: 0.85em;
            display: block; /* Ensures each small tag gets its own line */
            margin-bottom: 5px;
        }

        /* Specific styles for single post page */
        .single-post p {
            font-size: 1.1em;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        /* Adjust button group for single post */
        .single-post-actions {
            margin-top: 30px;
            display: flex;
            gap: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- Check for a success message in the session --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- This is where the content from other pages will go --}}
        @yield('content')
    </div>
</body>
</html>