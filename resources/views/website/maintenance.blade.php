<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Maintenance</title>
  <style>
    :root {
      --top-orange: #FF7B20;
      --mid-orange: #FFA000;
      --deep-blue: #0000FF;
      --sky-blue: #4DB8FF;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      height: 100vh;
      background: linear-gradient(to bottom, var(--top-orange), var(--mid-orange) 40%, var(--deep-blue) 60%, var(--sky-blue));
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      text-align: center;
      padding: 20px;
    }

    .container {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 40px 30px;
      max-width: 650px;
      width: 100%;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    }

    .logo {
      width: 100px;
      margin-bottom: 25px;
      animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

    h1 {
      font-size: 2.5rem;
      margin-bottom: 15px;
      color: #fffce0;
    }

    p {
      font-size: 1.1rem;
      margin-bottom: 30px;
      color: #f8f8f8;
    }

    .countdown {
      display: flex;
      justify-content: center;
      gap: 15px;
      flex-wrap: wrap;
      margin-bottom: 30px;
    }

    .countdown div {
      background: rgba(255, 255, 255, 0.15);
      padding: 18px 22px;
      border-radius: 12px;
      min-width: 80px;
    }

    .countdown div span {
      font-size: 2.3rem;
      font-weight: bold;
      display: block;
      color: #ffffff;
    }

    .countdown div small {
      font-size: 0.85rem;
      color: #ffe0b3;
    }

    footer {
      font-size: 0.9rem;
      color: #eee;
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <div class="container">
<img src="{{ asset('assets/images/logo/01.png') }}" alt="Syotech Logo" class="logo" />

    <h1>We’ll Be Back Soon</h1>
    <p>Maintenance is scheduled. We'll return shortly with improvements.</p>

    <div class="countdown">
      <div><span id="days">00</span><small>Days</small></div>
      <div><span id="hours">00</span><small>Hours</small></div>
      <div><span id="minutes">00</span><small>Minutes</small></div>
      <div><span id="seconds">00</span><small>Seconds</small></div>
    </div>

    <footer>&copy; 2025 Syotech Solution LLP. All rights reserved.</footer>
  </div>

  <script>
    // Convert Blade variable to JS datetime
    const endTime = new Date("{{ \Carbon\Carbon::parse($end_time)->format('Y-m-d H:i:s') }}").getTime();

    function updateCountdown() {
      const now = new Date().getTime();
      const gap = endTime - now;

      if (gap <= 0) {
        document.querySelector('.countdown').innerHTML = "<h2>We're Back Online!</h2>";
        return;
      }

      const days = Math.floor(gap / (1000 * 60 * 60 * 24));
      const hours = Math.floor((gap % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      const minutes = Math.floor((gap % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((gap % (1000 * 60)) / 1000);

      document.getElementById("days").innerText = days.toString().padStart(2, '0');
      document.getElementById("hours").innerText = hours.toString().padStart(2, '0');
      document.getElementById("minutes").innerText = minutes.toString().padStart(2, '0');
      document.getElementById("seconds").innerText = seconds.toString().padStart(2, '0');
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
  </script>
</body>
</html>
