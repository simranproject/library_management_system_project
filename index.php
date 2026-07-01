<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            min-height: 100vh;
            position: relative;
            text-align: center;
            background-image: url('https://images.unsplash.com/photo-1521587760476-6c12a4b040da?fm=jpg&q=60&w=3000&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8bGlicmFyeXxlbnwwfHwwfHx8MA%3D%3D');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* Overlay */
        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5); 
            z-index: 1;
        }

        h2, h1, button {
            position: relative;
            z-index: 2;
        }

        h2 {
            font-style: italic;
            font-size: 120px;
            color: white;
        }

        h1 {
            font-size: 160px;
            font-style: oblique;
            color: white;
            border: solid 4px white;
            padding: 10px;
        }

        button {
            margin-top: 20px;
            font-size: 40px;
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid white;
            cursor: pointer;
            border-radius: 10px;
        }

        button a {
            text-decoration: none;
            color: white;
            font-weight: bold;
        }

        button:hover {
            background: rgba(255, 255, 255, 0.4);
        }
        @media (max-width: 1200px) {
    h2 {
        font-size: 90px;
    }
    h1 {
        font-size: 120px;
        padding: 8px;
    }
    button {
        font-size: 30px;
        padding: 8px 16px;
    }
}

@media (max-width: 768px) {
    h2 {
        font-size: 60px;
    }
    h1 {
        font-size: 80px;
        padding: 6px;
    }
    button {
        font-size: 25px;
        padding: 6px 12px;
    }
}

@media (max-width: 480px) {
    h2 {
        font-size: 40px;
    }
    h1 {
        font-size: 60px;
        padding: 4px;
    }
    button {
        font-size: 20px;
        padding: 4px 10px;
    }
}
    </style>
</head>
<body>
    <h2><b>Welcome to</b></h2>
    <h1><b>Library</b></h1>
    <button>
        <a href="Loginpage.php">Next →</a>
    </button>
</body>
</html>
