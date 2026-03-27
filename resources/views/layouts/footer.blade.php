<!-- ✅ BLUE THEME FOOTER -->
<footer class="bottom-nav">

   @if(session('user_data')['status']==1)
   <a href="{{route('account_statement')}}" class="nav-item {{ request()->routeIs('account_statement') ? 'active' : '' }}">
      <img src="{{ asset('img/notes.png')}}" class="nav-icon">
      <span>History</span>
   </a>

   <a href="{{route('all_bids')}}" class="nav-item {{ request()->routeIs('all_bids') ? 'active' : '' }}">
      <img src="{{ asset('img/auction.png')}}" class="nav-icon">
      <span>Bids</span>
   </a>
   @endif

   <a href="{{route('home')}}" class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
      <img src="{{ asset('img/home.png')}}" class="nav-icon">
      <span>Home</span>
   </a>

   @if(session('user_data')['status']==1)
   <a href="{{route('wallet_history')}}" class="nav-item {{ request()->routeIs('wallet_history') ? 'active' : '' }}">
      <img src="{{ asset('img/wallet.png')}}" class="nav-icon">
      <span>Wallet</span>
   </a>

   <a href="https://wa.me/{{ session('admin_data')['admin_wp'] }}" class="nav-item" target="_blank">
      <img src="{{ asset('img/website.png')}}" class="nav-icon">
      <span>Support</span>
   </a>
   @endif

</footer>

<style>
.bottom-nav{
  position:fixed;
  left:0;
  right:0;
  bottom:0;
  padding:8px 6px;
  background:#fff;
  border-radius:22px 22px 0 0;
  box-shadow:0 -6px 20px rgba(0,0,0,.18);
  z-index:999999;
  display:flex;
  justify-content:space-around;
  align-items:center;
}

.nav-item{
  flex:1;
  text-align:center;
  text-decoration:none;
  color:#4b4b4b;
  font-weight:600;
  font-size:11px;
  transition:.25s ease;
}

.nav-icon{
  width:25px;
  height:25px;
  margin-bottom:2px;
  filter:drop-shadow(0 1px 3px rgba(0,0,0,.12));
}

.nav-item span{
  display:block;
  font-size:10px;
  margin-top:1px;
}

.nav-item:hover{
  transform:translateY(-4px) scale(1.04);
}

.nav-item.active{
  color:#0a57c6;
  transform:translateY(-5px) scale(1.10);
}

.nav-item.active .nav-icon{
  filter:drop-shadow(0 0 8px rgba(10,86,198,.55));
}

/* LAST CARD SAFE */
.container{
  padding-bottom:130px !important;
}
</style>