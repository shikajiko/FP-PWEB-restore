<?php
$loginUrl = '/pages/authentication/login.php';
$registerUrl = '/pages/authentication/register.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at 20% 20%, #f4f0ff 0, #e8e3ff 25%, #d9d0ff 50%, #c0b6ff 75%, #b3a4ff 100%);
            font-family: "Inter", Arial, sans-serif;
            color: #1f1b2d;
        }
        .hero {
            padding: 120px 0;
        }
        .badge-pill {
            background: rgba(111, 66, 193, 0.15);
            color: #6f42c1;
            border-radius: 999px;
            padding: 6px 14px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .btn-primary {
            background: #6f42c1;
            border-color: #6f42c1;
            box-shadow: 0 10px 25px rgba(111, 66, 193, 0.35);
        }
        .btn-outline {
            border: 1px solid #6f42c1;
            color: #6f42c1;
        }

        #particles-foreground {
            position: fixed;
            inset: 0;
            z-index: 10;            /* above content */
            pointer-events: none;   /* allow clicks through */
        }

    </style>
    <link href="styles/globals.css"><link/>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-transparent py-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/pages/landing.php">EduHub</a>
            <div class="ms-auto d-flex align-items-center gap-3">
                <a class="btn btn-outline btn-sm px-4" href="<?= $loginUrl ?>">Login</a>
                <a class="btn btn-primary btn-sm px-4" href="<?= $registerUrl ?>">Register</a>
            </div>
        </div>
    </nav>

    <div id="particles-foreground"></div>
    <main class="container hero">
        <div class="d-flex flex-row h-100 w-100 align-items-center gap-5 slide-up">
            <div class="col mb-5 mb-lg-0 m-2">
                <h1 class="display-4 fw-bold mt-3" style="color: #6f42c1;">Kelola kelas, tugas, dan dosen dalam satu dashboard.</h1>
                <p class="lead mt-3">Semua file, satu tempat. Tanpa ribet.</p>
                <div class="d-flex gap-3 mt-4">
                    <a class="btn btn-primary btn-lg px-4" href="<?= $registerUrl ?>">Mulai Daftar</a>
                    <a class="btn btn-outline btn-lg px-4" href="<?= $loginUrl ?>">Masuk</a>
                </div>
            </div>
            <div class="col ms-2 floating">
                <img src="img/landing-img.svg" alt="">
            </div>
        </div>
    </main>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

<script>
    particlesJS("particles-foreground", {
        particles: {
            number: {
                value: 60,
                density: { enable: true, value_area: 800 }
            },
            color: { value: "#FFFFFF" },
            shape: { type: "circle" },
            opacity: {
                value: 0.4,
                random: true
            },
            size: {
                value: 10,
                random: true
            },
            line_linked: {
                enable: false
            },
            move: {
                enable: true,
                speed: 3,
                direction: "none",
                out_mode: "out"
            }
        },
        interactivity: {
            detect_on: "canvas",
            events: {
                onhover: { enable: false },
                onclick: { enable: false }
            }
        },
        retina_detect: true
    });
</script>

</html>
