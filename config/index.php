
<?php
require_once "database.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>InternConnect | Find Your Internship</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f8fc;
            color: #1c2b40;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 8%;
            background: white;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #174ea6;
        }

        nav a {
            text-decoration: none;
            color: #334155;
            margin-left: 25px;
            font-weight: 600;
        }

        nav a:hover {
            color: #174ea6;
        }

        .hero {
            text-align: center;
            padding: 100px 20px;
            background: #e8f1ff;
        }

        .hero h1 {
            font-size: 44px;
            color: #123d78;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            color: #52647b;
            margin-bottom: 30px;
        }

        .search {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .search input {
            width: 350px;
            padding: 15px;
            border: 1px solid #ccd6e3;
            border-radius: 6px;
        }

        button {
            padding: 15px 25px;
            background: #174ea6;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #123d78;
        }

        .categories {
            padding: 60px 8%;
            text-align: center;
        }

        .categories h2 {
            margin-bottom: 35px;
            font-size: 30px;
        }

        .category-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .category {
            display: block;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 12px #0000000d;
            font-weight: bold;
            color: #174ea6;
            text-decoration: none;
            transition: 0.3s;
        }

        .category:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px #0000001a;
        }

        footer {
            text-align: center;
            padding: 25px;
            background: #123d78;
            color: white;
            margin-top: 40px;
        }

        @media(max-width: 650px) {
            nav {
                flex-direction: column;
                gap: 20px;
            }

            nav a {
                margin: 8px;
            }

            .hero h1 {
                font-size: 32px;
            }

            .search {
                flex-direction: column;
                align-items: center;
            }

            .search input {
                width: 100%;
            }

            .category-list {
                grid-template-columns: 1fr;
            }
        }
    </style>

</head>

<body>

    <!-- Navigation Bar -->

    <nav>

        <div class="logo">InternConnect</div>

        <div>
            <a href="index.php">Home</a>
            <a href="browse_internships.php">Internships</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </div>

    </nav>


    <!-- Hero Section -->

    <section class="hero">

        <h1>Find Your Dream Internship</h1>

        <p>
            Explore opportunities, build your skills
            and take the first step towards your career.
        </p>

        <form class="search" method="GET"
              action="browse_internships.php">

            <input
                type="text"
                name="search"
                placeholder="Search internships..."
            >

            <button type="submit">Search</button>

        </form>

    </section>


    <!-- Categories Section -->

    <section class="categories">

        <h2>Explore Categories</h2>

        <div class="category-list">

            <a href="browse_internships.php?category=1"
               class="category">
                Web Development
            </a>

            <a href="browse_internships.php?category=2"
               class="category">
                App Development
            </a>

            <a href="browse_internships.php?category=3"
               class="category">
                Artificial Intelligence
            </a>

            <a href="browse_internships.php?category=4"
               class="category">
                Data Science
            </a>

            <a href="browse_internships.php?category=5"
               class="category">
                Cyber Security
            </a>

            <a href="browse_internships.php?category=6"
               class="category">
                Digital Marketing
            </a>

        </div>

    </section>


    <!-- Footer -->

    <footer>

        <p>© 2026 InternConnect. All Rights Reserved.</p>

    </footer>

</body>
</html>

