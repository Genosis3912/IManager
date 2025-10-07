<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login & Register</title>
<style>
    * { box-sizing: border-box; margin:0; padding:0; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body { display:flex; justify-content:center; align-items:center; min-height:100vh; background:#f0f2f5; overflow:hidden; }

    /* Container split: form + image */
    .container {
        display: flex;
        width: 60%;
        max-width: 1000px;
        min-height: 500px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        overflow: hidden;
        position: relative;
        z-index: 2;
    }

    /* Left form card */
    .card {
        flex: 1;
        position: relative;
        transform-style: preserve-3d;
        margin: 5px;
        transition: transform 1.2s;
        box-shadow: 0px 0px 5px 5px #c3bfeb;
    }

    .card.flipped { transform: rotateY(180deg); }

    .form-box {
        position: absolute;
        width: 100%;
        height: 100%;
        backface-visibility: hidden;
        top: 0; left: 0;
        background: #fff;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .form-box.back { transform: rotateY(180deg); }

    h2 { text-align:center; margin-bottom:20px; color:#333; }
    form { display:flex; flex-direction:column; }
    button { padding:12px; background:#007bff; color:white; border:none; border-radius:5px; font-size:1rem; cursor:pointer; }
    button:hover { background:#0056b3; }
    .switch-link { text-align:center; margin-top:10px; }
    .switch-link a { color:#007bff; text-decoration:none; cursor:pointer; }
    .switch-link a:hover { text-decoration:underline; }

    .input-group { position: relative; margin-bottom: 20px; }
    .input-group input {
        width: 100%; padding: 12px 15px;
        border: 1px solid #ccc; border-radius: 5px;
        font-size: 1rem; background: none; outline: none;
    }
    .input-group label {
        position: absolute; left: 15px; top: 12px;
        color: #aaa; font-size: 1rem;
        pointer-events: none;
        transition: 0.3s ease all;
        background: #fff; padding: 0 5px;
    }
    .input-group input:focus + label,
    .input-group input:not(:placeholder-shown) + label {
        top: -8px; left: 10px; font-size: 0.8rem; color: #007bff;
    }

    /* Right side image */
    .simg { flex: 1; display: flex; justify-content: center; align-items: center; overflow: hidden; }
    .simg img { width: 100%; height: 100%; object-fit: cover; }

    /* Responsive */
    @media(max-width: 768px) {
        .container { flex-direction: column; min-height: auto; }
        .card, .simg { flex: none; width: 100%; height: auto; }
        .simg img { height: 200px; }
    }

    /* Floating icons */
    .floating-icon {
        position: absolute;
        color: rgba(0,0,0,0.15);
        z-index: 1;
        opacity: 0;
        animation-name: float;
        animation-timing-function: linear;
        animation-iteration-count: infinite;
    }

    /* float animation with fade in/out */
    @keyframes float {
        0%   { transform: translateY(var(--startY)) rotate(0deg); opacity: 0; }
        10%  { opacity: 0.3; }
        50%  { opacity: 0.5; }
        90%  { opacity: 0.4; }
        100% { transform: translateY(-120px) rotate(360deg); opacity: 0; }
    }



      /* Background shapes */
    .shape {
        position: absolute;
        border-radius: 50%;
        opacity: 0.2;
        z-index: 0;
    }

    .shape.one {
        width: 250px;
        height: 250px;
        background: #007bff;
        top: -80px;
        left: -80px;
    }

    .shape.two {
        width: 300px;
        height: 300px;
        background: #ff4081;
        bottom: -100px;
        right: -100px;
    }

    .shape.three {
        width: 180px;
        height: 180px;
        background: #ffc107;
        top: 20%;
        right: -60px;
    }
    .shape.four {
        width: 180px;
        height: 180px;
        background: #45cc33ff;
        bottom: -50px;
        left: -60px;
    }
</style>
</head>
<body>
     <div class="shape one"></div>
    <div class="shape two"></div>
    <div class="shape three"></div>
    <div class="shape four"></div>

    <div class="container">
        <!-- Left side form -->
        <div class="card" id="card">
            <div class="form-box front">
                <h2>Login</h2>
                <form method="post" action="<?= base_url('auth/login') ?>">
                   <div class="input-group">
                        <input type="email" name="email" placeholder=" " required>
                        <label>Email</label>
                    </div>
                    <div class="input-group">
                        <input type="password" name="password" placeholder=" " autocomplete="new-password" required>
                        <label>Password</label>
                    </div>
                    <button type="submit">Login</button>
                </form>
                <div class="switch-link">
                    <a id="showRegister">Don't have an account? Register</a>
                </div>
            </div>

            <div class="form-box back">
                <h2>Register</h2>
                <form method="post" action="<?= base_url('auth/register') ?>">
                    <div class="input-group">
                        <input type="text" name="username" placeholder=" " required>
                        <label>Username</label>
                    </div>
                    <div class="input-group">
                        <input type="email" name="email" placeholder=" " required>
                        <label>Email</label>
                    </div>
                    <div class="input-group">
                        <input type="password" name="password" placeholder=" " autocomplete="new-password" required>
                        <label>Password</label>
                    </div>
                    <button type="submit">Register</button>
                </form>
                <div class="switch-link">
                    <a id="showLogin">Already have an account? Login</a>
                </div>
            </div>
        </div>

        <div class="simg">
            <img src="<?= base_url('assets/image/Designer.png') ?>" alt="Designer">
        </div>
    </div>

<script>
    // Flip effect
    const card = document.getElementById('card');
    document.getElementById('showRegister').onclick = () => card.classList.add('flipped');
    document.getElementById('showLogin').onclick = () => card.classList.remove('flipped');

    const icons = ["📦", "🛒", "💰", "📊", "🧾", "🏷️"];
    const body = document.body;

    for (let i = 0; i < 15; i++) {
        let span = document.createElement("span");
        span.classList.add("floating-icon");
        span.innerText = icons[Math.floor(Math.random() * icons.length)];

        // Random horizontal position
        span.style.left = Math.random() * 100 + "vw";
        // Random vertical start (so they don't all appear at bottom)
        const startY = Math.random() * window.innerHeight + "px";
        span.style.setProperty('--startY', startY);
        // Random animation duration
        span.style.animationDuration = (5 + Math.random() * 10) + "s";
        // Random font size
        span.style.fontSize = (20 + Math.random() * 30) + "px";
        // Random animation delay
        span.style.animationDelay = (Math.random() * 5) + "s";

        body.appendChild(span);
    }

</script>
</body>
</html>
