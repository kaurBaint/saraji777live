<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Dpboss567 App')</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

<style>
/* GLOBAL THEME */
:root{
  --blue:#0a57c6;
  --blue-dark:#0849aa;
  --white:#ffffff;
  --bg:#f1f3f7;
  --radius:20px;
  --shadow:0 6px 18px rgba(0,0,0,.15);
}

*{margin:0;padding:0;box-sizing:border-box;font-family:system-ui,Roboto,Arial;}
body{background:var(--bg);padding-bottom:90px;}

/* HEADER */
.topbar{
  background:linear-gradient(180deg,#0a56c6,#0849aa);
  padding:14px 18px;
  color:#fff;
  display:flex;
  align-items:center;
  justify-content:space-between;
  border-radius:0 0 22px 22px;
  box-shadow:var(--shadow);
}
.topbar h1{
  font-size:19px;
  font-weight:800;
  letter-spacing:.5px;
}

/* SIDEBAR */
.sidebar{
  position:fixed;
  left:-260px;
  top:0;
  width:260px;
  height:100vh;
  background:#073c8a;
  transition:.3s;
  z-index:9999;
  padding:20px;
  color:#fff;
  box-shadow:6px 0 20px rgba(0,0,0,.35);
}
.sidebar.slide{left:0;}

.profile-box{
  display:flex;
  align-items:center;
  gap:12px;
  margin-bottom:20px;
}
.profile-pic{
  width:52px;height:52px;border-radius:14px;
  background:#1c5bd6;
  display:grid;place-items:center;
  font-size:26px;color:#fff;
}

.side-menu{list-style:none;margin-top:16px;}
.side-menu li{margin-bottom:12px;}
.side-menu a{
  text-decoration:none;
  color:#fff;
  font-size:15px;
  background:#1b5bd6;
  padding:13px;
  border-radius:12px;
  display:flex;
  align-items:center;
  gap:12px;
  box-shadow:0 3px 12px rgba(0,0,0,.2);
}

/* MAIN CONTENT */
.container{
  padding:16px;
}

/* BOTTOM NAV */
.bottom-nav{
  position:fixed;
  left:0;right:0;bottom:0;
  background:#fff;
  border-radius:22px 22px 0 0;
  padding:10px 6px;
  box-shadow:0 -6px 20px rgba(0,0,0,.18);
  display:flex;
  justify-content:space-around;
  align-items:center;
  z-index:99999;
}
.bottom-nav a{
  text-decoration:none;
  color:#222;
  display:flex;
  flex-direction:column;
  align-items:center;
  font-size:13px;
}
.bottom-nav a.active{color:var(--blue);}
.bottom-nav i{font-size:22px;margin-bottom:3px;}

/* TOAST */
#toastContainer{
  position:fixed;
  bottom:100px;
  left:50%;
  transform:translateX(-50%);
  z-index:999999;
}
.toastMsg{
  padding:13px 18px;
  background:#fff;
  border-radius:12px;
  margin-top:10px;
  box-shadow:var(--shadow);
  border-left:5px solid #d62828;
  font-weight:700;
}
.toastSuccess{border-left-color:#2ecc71;}
</style>

<script>
const baseUrl = "{{ url('/') }}/";
</script>

</head>
<body>

{{-- HEADER --}}
<header class="topbar">
  <button class="menuBtn" style="background:none;border:0;color:#fff;font-size:26px;">
    <i class="fa-solid fa-bars"></i>
  </button>

  <h1>Dpboss567 App</h1>

  <a href="https://wa.me/{{ session('admin_data')['admin_wp'] ?? '919999999999' }}" style="color:#fff;font-size:24px">
    <i class="fa-brands fa-whatsapp"></i>
  </a>
</header>

{{-- SIDEBAR --}}
<aside class="sidebar">
  <div class="profile-box">
    <div class="profile-pic">👤</div>
    <div>
      <strong>{{ session('user_data')['name'] ?? 'Guest User' }}</strong><br>
      <small>+91{{ session('user_data')['phone_number'] ?? '0000000000' }}</small>
    </div>
  </div>

  <ul class="side-menu">
    <li><a href="{{ url('quiz') }}"><i class="fa-solid fa-house"></i> Home</a></li>
    <li><a href="{{ url('quiz/profile') }}"><i class="fa-solid fa-user"></i> Profile</a></li>
    <li><a href="{{ url('quiz/terms') }}"><i class="fa-solid fa-file-contract"></i> Terms</a></li>
    <li><a href="{{ url('logout') }}"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
  </ul>
</aside>

{{-- MAIN PAGE CONTENT --}}
@yield('content')

<div id="toastContainer"></div>

{{-- BOTTOM NAV --}}
<nav class="bottom-nav">
  <a href="{{ url('home') }}" class="{{ request()->is('quiz') ? 'active' : '' }}">
    <i class="fa-solid fa-house"></i><span>Home</span>
  </a>

  <a href="{{ url('quiz/profile') }}" class="{{ request()->is('quiz/profile') ? 'active' : '' }}">
    <i class="fa-solid fa-user"></i><span>Profile</span>
  </a>

  <a href="https://wa.me/{{ session('admin_data')['admin_wp'] ?? '919999999999' }}">
    <i class="fa-brands fa-whatsapp"></i><span>Support</span>
  </a>

  <a href="{{ url('quiz/terms') }}" class="{{ request()->is('quiz/terms') ? 'active' : '' }}">
    <i class="fa-solid fa-file-contract"></i><span>Terms</span>
  </a>
</nav>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
// OPEN SIDEBAR
$(".menuBtn").click(()=> $(".sidebar").addClass("slide"));
$(".sidebar").click(function(e){
  if(e.target===this) $(".sidebar").removeClass("slide");
});
</script>

</body>
</html>