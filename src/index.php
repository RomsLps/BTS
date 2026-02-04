<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100%;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: black;
            background-image: radial-gradient(circle at center, rgba(255, 255, 255, 0.1) 0%, #111 10%, black 60%);
            font-family: "Fira Code", Consolas, monospace;
            overflow: hidden;
        }

        /* Triangle background effect */
        .wrap {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            transform-style: preserve-3d;
            perspective: 800px;
            pointer-events: none;
            z-index: 0;
        }

        .tri {
            height: 0;
            width: 0;
            position: absolute;
            top: 50%;
            left: 50%;
            filter: grayscale(1);
            opacity: 0;
        }

        .container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 500px;
            margin: 1rem;
        }

        .glitch-card {
            background-color: rgba(13, 13, 13, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.1), inset 0 0 10px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.3);
            padding: 0.5em 1em;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 0.5em;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #ffffff;
        }

        .card-title svg {
            width: 1.2em;
            height: 1.2em;
            stroke: #ffffff;
        }

        .card-dots span {
            width: 8px;
            height: 8px;
            background: #333;
            border-radius: 50%;
            display: inline-block;
            margin-left: 5px;
        }

        .card-body {
            padding: 1.5rem;
        }

        .nav-link {
            display: block;
            padding: 1rem;
            margin-bottom: 0.75rem;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #e5e5e5;
            text-decoration: none;
            font-family: inherit;
            font-size: 0.9rem;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .nav-link:last-child {
            margin-bottom: 0;
        }

        .nav-link:hover {
            border-color: #ffffff;
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.2);
            transform: translateX(5px);
        }

        .nav-link .link-title {
            color: #ffffff;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 0.25rem;
        }

        .nav-link .link-desc {
            font-size: 0.75rem;
            opacity: 0.7;
        }

        .nav-link::before {
            content: ">>";
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #ffffff;
            opacity: 0;
            transition: all 0.3s;
        }

        .nav-link:hover::before {
            opacity: 1;
            right: 0.75rem;
        }

        .section-label {
            color: #ffffff;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            margin: 1.5rem 0 0.75rem 0;
            opacity: 0.6;
        }

        .section-label:first-child {
            margin-top: 0;
        }
    </style>
</head>
<body>
    <div class="wrap" id="triangles"></div>

    <div class="container">
        <div class="glitch-card">
            <div class="card-header">
                <div class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span>NAVIGATION_HUB</span>
                </div>
                <div class="card-dots"><span></span><span></span><span></span></div>
            </div>

            <div class="card-body">
                <div class="section-label">// AUTHENTIFICATION</div>

                <a href="/Functions/login/form.php" class="nav-link">
                    <div class="link-title">LOGIN</div>
                    <div class="link-desc">Connexion utilisateur</div>
                </a>

                <a href="/Functions/login/register.php" class="nav-link">
                    <div class="link-title">REGISTER</div>
                    <div class="link-desc">Creer un nouveau compte</div>
                </a>

                <div class="section-label">// FONCTIONS</div>

                <a href="/Functions/fmoyenne.php" class="nav-link">
                    <div class="link-title">MOYENNE</div>
                    <div class="link-desc">Calcul de moyenne ponderee</div>
                </a>

                <div class="section-label">// ADMIN</div>

                <a href="/Functions/admin/users.php" class="nav-link">
                    <div class="link-title">USER_MANAGEMENT</div>
                    <div class="link-desc">Gerer les utilisateurs</div>
                </a>

                <a href="/Functions/admin/logs.php" class="nav-link">
                    <div class="link-title">ACTIVITY_LOGS</div>
                    <div class="link-desc">Historique des actions (RGPD)</div>
                </a>

                <div class="section-label">// SYSTEME</div>

                <a href="/phpinfo.php" class="nav-link">
                    <div class="link-title">PHP_INFO</div>
                    <div class="link-desc">Informations systeme PHP</div>
                </a>

                <a href="/dbtest.php" class="nav-link">
                    <div class="link-title">DB_TEST</div>
                    <div class="link-desc">Test connexion MySQL</div>
                </a>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const total = 200;
            const time = 10;
            const wrap = document.getElementById('triangles');
            let styles = '';

            for (let i = 1; i <= total; i++) {
                // Create triangle
                const tri = document.createElement('div');
                tri.className = 'tri';
                wrap.appendChild(tri);

                // Random values
                const size = Math.random() * 50 + 1;
                const rotate = Math.random() * 360;
                const hue = Math.random() * 360;
                const delay = -i * (time / total);
                const endX = (Math.random() - 0.5) * 2000;
                const endY = (Math.random() - 0.5) * 2000;

                // Generate keyframes and styles
                styles += `
                    .tri:nth-child(${i}) {
                        border-top: ${size}px solid hsla(${hue}, 100%, 50%, 1);
                        border-right: ${size}px solid transparent;
                        border-left: ${size}px solid transparent;
                        margin-left: -${size / 2}px;
                        margin-top: -${size / 2}px;
                        transform: rotate(${rotate}deg) translate3d(0, 0, -1500px) scale(0);
                        animation: anim${i} ${time}s infinite linear;
                        animation-delay: ${delay}s;
                    }
                    @keyframes anim${i} {
                        0% {
                            opacity: 1;
                            transform: rotate(${rotate * 1.5}deg) translate3d(${endX}px, ${endY}px, 1000px) scale(1);
                        }
                        100% {
                            opacity: 0;
                            transform: rotate(${rotate}deg) translate3d(0, 0, -1500px) scale(0);
                        }
                    }
                `;
            }

            // Inject styles
            const styleSheet = document.createElement('style');
            styleSheet.textContent = styles;
            document.head.appendChild(styleSheet);
        })();
    </script>
</body>
</html>
