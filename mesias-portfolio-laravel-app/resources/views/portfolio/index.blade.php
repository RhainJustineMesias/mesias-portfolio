<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Your Portfolio</title>
    <link rel="stylesheet" href="portfolio.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Welcome to My Portfolio</h1>
            <h2>Hi, I'm Rhain Justine Mesias</h2>
            

            <nav>
                <ul>
                    <li><a href="#about">About Me</a></li>
                    <li><a href="#projects">Projects</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section id="about">
        <div class="container">
            <h2>About Me</h2>
            <p>I'm a game developer skilled in Unity, Unreal Engine, and C#, with a passion for creating immersive worlds and engaging gameplay.</p>
            <button id="toggle-bio">Read More</button>
            <p id="bio" style="display:none;">
                I love creating beautiful, functional websites. I've worked on a variety of projects, including e-commerce sites and personal blogs.
            </p>
        </div>
    </section>

    <section id="projects">
        <div class="container">
            <h2>My Projects</h2>
            <div class="project-card">
                <h3>Project 1</h3>
                <p>Developed a 3D adventure game using Unity, focusing on dynamic environments, puzzle-solving mechanics, and smooth player controls.</p>
            </div>
            <div class="project-card">
                <h3>Project 2</h3>
                <p>Developed a 2D platformer game in Unity, focusing on dynamic environments, precise character controls, and engaging obstacles.</p>
            </div>
        </div>
    </section>

    <section id="contact">
        <div class="container">
            <h2>Contact Me</h2>
            <form id="contact-form">
                <input type="text" id="name" placeholder="Your Name" required>
                <input type="email" id="email" placeholder="Your Email" required>
                <textarea id="message" placeholder="Your Message" required></textarea>
                <button type="submit">Send Message</button>
            </form>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Rhain Justine Mesias</p>
    </footer>

    <script src="java.js"></script>
</body>
</html>