<div id="toast" class="toast"></div>
<footer class="sticky-footer">
   <div class="footer-content">
    @if(session('user_data')['status']==1)
    <a class="footer-icon" href="{{route('account_statement')}}" data-discover="true">
        <img class="images-icon-footer" src="{{ asset('img/notes.png')}}" alt="Home">
        <span>History</span>
    </a>
    <a class="footer-icon" href="{{route('all_bids')}}" data-discover="true">
        <img class="images-icon-footer" src="{{ asset('img/auction.png')}}" alt="Home">
        <span>All Bids</span>
    </a>
    @endif
    <a class="footer-icon" href="{{route('home')}}" data-discover="true">
        <img class="images-icon-footer" src="{{ asset('img/home.png')}}" alt="Home">
        <span>Home</span>
    </a>
      @if(session('user_data')['status']==1)
    <a class="footer-icon" href="{{route('wallet_history')}}" data-discover="true">
        <img class="images-icon-footer" src="{{ asset('img/wallet.png')}}" alt="Home">
        <span>wallet</span>
    </a>
    <a class="footer-icon" href="" target="_blank">
        <img class="images-icon-footer" src="{{ asset('img/website.png')}}" alt="Home">
        <span>Website</span>
    </a>
    @endif
</div>
</footer>
<script>
     function showToast(message, isError = false) {
		let toast = document.getElementById("toast");
		toast.innerHTML = message;
		toast.className = "toast show" + (isError ? " error" : "");
		setTimeout(() => { toast.className = "toast"; }, 3000);
	}

</script>
<script>
  const Loader = {
    el: document.getElementById('app-loader'),
    show(){
      this.el.hidden = false;          // remove hidden
      this.el.style.display = "grid";  // restore display
      document.body.style.overflow = 'hidden';
    },
    hide(){
      this.el.hidden = true;           // hide again
      this.el.style.display = "none";  // collapse overlay
      document.body.style.overflow = '';
    }
  };

  // Example demo:
  // Loader.show();
  // setTimeout(() => Loader.hide(), 2000);
</script>
<script>
  // Show loader when ANY AJAX request starts
  $(document).ajaxStart(function () {
    Loader.show();
  });

  // Hide loader when ALL AJAX requests complete
  $(document).ajaxStop(function () {
    Loader.hide();
  });

  // --- For XHR (vanilla JavaScript) ---
  (function(open, send) {
    let activeRequests = 0;

    XMLHttpRequest.prototype.open = function() {
      return open.apply(this, arguments);
    };

    XMLHttpRequest.prototype.send = function() {
      activeRequests++;
      Loader.show();

      this.addEventListener("loadend", function() {
        activeRequests--;
        if (activeRequests <= 0) {
          Loader.hide();
        }
      });

      return send.apply(this, arguments);
    };
  })(XMLHttpRequest.prototype.open, XMLHttpRequest.prototype.send);
</script>