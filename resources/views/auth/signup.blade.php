<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: "Poppins", sans-serif;
      background: #f5f6fb;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .container {
      display: flex;
      width: 90%;
      max-width: 900px;
      height: 90vh;
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.08);
      overflow: hidden;
    }

    /* Left form section */
    .form-section {
      flex: 1;
      padding: 50px 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .title_Form {
      text-align: left;
      margin-bottom: 25px;
    }

    .title_Form h1 {
      color: #2a2fb8;
      font-size: 24px;
      font-weight: 700;
      margin-bottom: 6px;
    }

    .title_Form p {
      color: #7c7c7c;
      font-size: 14px;
      margin: 0;
    }

    .input-group {
      position: relative;
      margin: 16px 0;
    }

    .input-group input {
      width: 100%;
      padding: 12px 45px 12px 18px;
      border: none;
      outline: none;
      background: #f8f9fc;
      border-radius: 40px;
      font-size: 14px;
      box-shadow: inset 0 0 0 1px #e1e1e1;
      transition: box-shadow 0.3s ease;
    }

    .input-group input:focus {
      box-shadow: inset 0 0 0 1.5px #2a2fb8;
    }

    .input-group i {
      position: absolute;
      top: 50%;
      right: 15px;
      transform: translateY(-50%);
      color: #2a2fb8;
      font-size: 16px;
    }

    .continue-button {
      background: #2a2fb8;
      color: #fff;
      font-size: 16px;
      padding: 12px;
      border: none;
      border-radius: 40px;
      width: 100%;
      margin-top: 25px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .continue-button:hover {
      background: #1f2390;
    }

    .form-footer {
      text-align: center;
      font-size: 14px;
      margin-top: 18px;
      color: #444;
    }

    .form-footer a {
      color: #2a2fb8;
      font-weight: 600;
      text-decoration: none;
    }

    /* Right image section */
    .image-section {
      flex: 1;
      background: url('img/signup-side.jpg') center center/cover no-repeat;
    }

    /* Toast styling */
    .toast {
      visibility: hidden;
      min-width: 250px;
      background-color: #333;
      color: #fff;
      text-align: center;
      border-radius: 4px;
      padding: 14px;
      position: fixed;
      z-index: 1;
      left: 50%;
      bottom: 30px;
      transform: translateX(-50%);
      font-size: 14px;
    }

    .toast.show {
      visibility: visible;
      animation: fadein 0.5s, fadeout 0.5s 2.5s;
    }

    @keyframes fadein {
      from { bottom: 0; opacity: 0; }
      to { bottom: 30px; opacity: 1; }
    }

    @keyframes fadeout {
      from { bottom: 30px; opacity: 1; }
      to { bottom: 0; opacity: 0; }
    }

    /* Responsive layout */
    @media(max-width: 768px) {
      .container {
        flex-direction: column;
        height: auto;
      }
      .image-section {
        display: none;
      }
      .form-section {
        width: 100%;
        padding: 40px 25px;
      }
    }
  </style>
</head>
<body>

  <div id="toast" class="toast"></div>

  <div class="container">
    <div class="form-section">
      <form id="signUpForm" method="post">
        @csrf

        <div class="title_Form">
          <h1>SIGN UP</h1>
          <p>Create your new account</p>
        </div>

        <div class="input-group">
          <input type="text" name="user_name" placeholder="Enter the name" required>
          <i class="fas fa-user"></i>
        </div>

        <div class="input-group">
          <input type="number" name="user_phone" placeholder="Enter the Mobile Number" required>
          <i class="fas fa-mobile-alt"></i>
        </div>

        <div class="input-group">
          <input type="password" name="user_password" placeholder="Password" required>
          <i class="fas fa-lock"></i>
        </div>

        <button class="continue-button" type="submit">→ Continue</button>

        <div class="form-footer">
          Already have an account? <a href="{{route('login')}}">Sign in</a>
        </div>
      </form>
    </div>

    <div class="image-section"></div>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script>
    baseUrl = "{{ url('/') }}/";

    $(document).ready(function () {
      $('#signUpForm').on('submit', function (e) {
        e.preventDefault();
        $.ajax({
          url: "{{ route('signUpAjax') }}",
          type: "POST",
          data: $(this).serialize(),
          success: function (response) {
            showToast(response.msg);
            if(response.success==1){
              window.location.href = baseUrl+'home';
            }
          },
          error: function (xhr) {
            if(xhr.status === 422) {
              let errors = xhr.responseJSON.errors;
              let msg = "";
              $.each(errors, function(key, messages) {
                messages.forEach(function(message) {
                  msg += message + "<br>";
                });
              });
              showToast(msg, true);
            }
          }
        });
      });
    });

    function showToast(message, isError = false) {
      let toast = document.getElementById("toast");
      toast.innerHTML = message;
      toast.className = "toast show" + (isError ? " error" : "");
      setTimeout(() => { toast.className = "toast"; }, 3000);
    }
  </script>
</body>
</html>