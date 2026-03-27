
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home Page</title>

  <link rel="stylesheet" href="css/style.css">

  <script>
    baseUrl = "{{ url('/') }}/";
  </script>

  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

  <!-- ================= HEADER ================= -->
  <header class="header">

    <!-- Hamburger -->
    <button class="header-hamburger">
      <span></span>
      <span></span>
      <span></span>
    </button>

    <!-- Logo -->
    <a class="header-logo" href="{{ route('home') }}">
      <h4>
        <span class="bm-text">DpBoss567</span><span class="matka-text">Quiz</span>
      </h4>
    </a>

  </header>

  <style>
    .header-hamburger {
      background: none;
      border: none;
      display: flex;
      flex-direction: column;
      gap: 4px;
      padding: 8px;
      cursor: pointer;
    }

    .header-hamburger span {
      width: 22px;
      height: 3px;
      background: #fff;
      border-radius: 3px;
    }

    .header {
      background: linear-gradient(90deg, #001a4d, #00357a);
      padding: 8px 10px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      color: #fff;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .header-logo h4 {
      margin: 0;
      font-size: 22px;
      font-weight: 800;
    }

    .bm-text {
      color: #00c853;
    }

    .matka-text {
      color: #ff1744;
    }
  </style>

  <!-- ================= SIDEBAR ================= -->
  <aside class="sidebar">

    <div class="side_tops" style="padding: 6%;">
      <div class="profile-pic">
        <svg aria-hidden="true" viewBox="0 0 448 512" width="35" color="red">
          <path fill="currentColor"
            d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 
            304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512l388.6 0c16.4 0 
            29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 
            304l-91.4 0z"></path>
        </svg>
      </div>

      <div>
        <span>{{ session('user_data')['name'] }}</span><br>
        <span>+91{{ session('user_data')['phone_number'] }}</span>
      </div>
    </div>

    <button class="close-button">✖</button>

    <ul class="menu_left">

      <li>
        <a href="https://wa.me/{{ session('admin_data')['admin_wp'] }}">
          <i class="fab fa-whatsapp"></i> Support
        </a>
      </li>

      <li>
        <a href="{{ route('logout') }}">
          <i class="fas fa-right-from-bracket"></i> Logout
        </a>
      </li>

    </ul>

  </aside>

  <style>
    .sidebar {
      position: fixed;
      top: 0;
      left: -260px;
      width: 260px;
      height: 100%;
      background: #001a4d;
      padding: 20px;
      transition: 0.3s;
      color: #fff;
      z-index: 2000;
    }

    .sidebar.slide {
      left: 0;
    }

    .close-button {
      background: none;
      border: none;
      font-size: 22px;
      color: #fff;
      float: right;
      cursor: pointer;
    }

    .menu_left li {
      margin: 18px 0;
      list-style: none;
    }

    .menu_left li a {
      color: #fff;
      font-size: 18px;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 10px;
    }
  </style>

  <!-- ================= ALERT BAR ================= -->
  <div class="notice-bar">
    <i class="fas fa-bullhorn"></i>
    <marquee>{{ session('admin_data')['alert_message'] }}</marquee>
  </div>

  <style>
    .notice-bar {
      background: #fff3cd;
      color: red;
      border: 1px solid #ffeeba;
      padding: 6px 10px;
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 16px;
    }
  </style>

  <!-- ================= SUPPORT BUTTON ================= -->
  <div class="times_contact">

    <a class="footer-icon"
      href="https://wa.me/{{ session('admin_data')['admin_wp'] }}">
      <div class="action-box green-box">
        <i class="fab fa-whatsapp"></i>
        <span>Support</span>
      </div>
    </a>
  </div>

  <style>
    .times_contact {
      display: flex;
      justify-content: center;
      margin: 8px 0;
    }

    .action-box {
      padding: 8px 14px;
      border-radius: 10px;
      display: flex;
      gap: 6px;
      align-items: center;
      color: #fff;
      font-weight: 700;
    }

    .green-box {
      background: #25D366;
    }
  </style>

  <!-- ================= GAME LIST ================= -->
  <div class="game-list">

    @foreach($games['result'] as $game)

    <div class="game-card play_game" data-game="quiz">

      <div class="game-info">
        <h3 class="game-name">{{ strtoupper($game['games_name']) }}</h3>

        <p class="game-status open">Betting Open</p>

        <div class="game-times">
          <span>Open <b>{{ $game['open_time'] }}</b></span>
          <span>|</span>
          <span>Close <b>{{ $game['close_time'] }}</b></span>
        </div>
      </div>

      <div class="game-right">
        <div class="game-result">
          {{ $game['open_pana'] ?? "***" }} -
          {{ $game['open_digit'] ?? "*" }}{{ $game['close_digit'] ?? "*" }} -
          {{ $game['close_pana'] ?? "***" }}
        </div>

        <div class="chart-icon openPopup"
          data-game_name="{{ str_replace(' ', '_', $game['games_name']) }}">
          <i class="fas fa-chart-pie"></i>
        </div>

        <button class="place-bet">Play Quiz</button>
      </div>

    </div>

    @endforeach

  </div>

  <style>
    .game-list {
      padding: 10px;
    }

    .game-card {
      background: #fff;
      padding: 16px;
      border-radius: 14px;
      margin: 10px 0;
      display: flex;
      justify-content: space-between;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .game-status {
      color: green;
      font-size: 14px;
      margin-bottom: 8px;
    }

    .chart-icon {
      background: #eef2ff;
      padding: 10px;
      border-radius: 50%;
      margin-bottom: 6px;
      cursor: pointer;
    }

    .place-bet {
      background: #d7f7d7;
      color: green;
      border: none;
      padding: 6px 14px;
      border-radius: 8px;
    }
  </style>

  <!-- ================= POPUP ================= -->
  <div id="popup" class="popup">
    <div class="popup-content">
      <div class="pop-head">
        <h2>Chart Info</h2>
        <span class="close-btn">&times;</span>
      </div>

      <a id="jodi_url" class="footer-icon" href="#">
        <div class="child_comp chart-bar">📊 Jodi Chart</div>
      </a>

      <a id="panna_url" class="footer-icon" href="#">
        <div class="child_comp chart-bar">📈 Panna Chart</div>
      </a>

    </div>
  </div>

  <style>
    .popup {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.4);
      justify-content: center;
      align-items: center;
      z-index: 3000;
    }

    .popup-content {
      background: white;
      width: 80%;
      padding: 20px;
      border-radius: 12px;
    }
  </style>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"> </script>

</body>
</html>
<script>
    
// ================= SIDEBAR =================
$(document).on("click", ".header-hamburger", function () {
    $(".sidebar").addClass("slide");
});

$(document).on("click", ".close-button", function () {
    $(".sidebar").removeClass("slide");
});

// ================= CHART POPUP =================
$(document).on("click", ".chart-icon", function (e) {
    e.preventDefault();
    e.stopPropagation(); 

    let gameName = $(this).data("game_name");

    $("#jodi_url").attr("href", baseUrl + "jodi_chart/" + gameName);
    $("#panna_url").attr("href", baseUrl + "panna_chart/" + gameName);

    $("#popup").fadeIn();
});

// Close popup
$(document).on("click", ".close-btn", function () {
    $("#popup").fadeOut();
});

// Close popup if click outside
$(document).on("click", "#popup", function (e) {
    if (e.target.id === "popup") {
        $("#popup").fadeOut();
    }
});

// ================= PLAY QUIZ BUTTON =================
$(document).on("click", ".place-bet", function (e) {
    e.stopPropagation(); 
    window.location.href = baseUrl + "quiz/";
});

// ================= GAME CARD CLICK =================
$(document).on("click", ".play_game", function (e) {

    // IF click came from chart icon → DO NOTHING
    if ($(e.target).closest(".chart-icon").length > 0) {
        return;
    }

    // IF click came from Play button → allow button code above
    if ($(e.target).closest(".place-bet").length > 0) {
        return;
    }

    // Otherwise → Full card click opens quiz
    window.location.href = baseUrl + "quiz/";
});
</script>
</body>

</html>