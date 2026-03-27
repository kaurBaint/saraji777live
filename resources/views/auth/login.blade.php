<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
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

    .form-section h1 {
      font-size: 24px;
      font-weight: 700;
      color: #2a2fb8;
      margin-bottom: 8px;
    }

    .form-section p {
      font-size: 14px;
      color: #7c7c7c;
      margin-bottom: 24px;
    }

    .input-group {
      position: relative;
      margin-bottom: 18px;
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

    .forgot {
      margin-top: 15px;
      text-align: center;
    }

    .forgot a {
      color: #25d366;
      font-size: 14px;
      text-decoration: none;
      font-weight: 600;
    }

    .register {
      margin-top: 18px;
      font-size: 14px;
      text-align: center;
    }

    .register a {
      color: #2a2fb8;
      font-weight: 600;
      text-decoration: none;
    }

    /* Right image section */
    .image-section {
      flex: 1;
      background: url('img/login-side.jpg') center center/cover no-repeat;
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

  <div class="container">
    <div class="form-section">
      <h1>Welcome Back</h1>
      <p>Login to continue</p>

      <form method="post" id="loginForm">
        @csrf

        <div class="input-group">
          <input type="number" name="user_phone" placeholder="Enter your mobile number" required>
          <i class="fas fa-mobile-screen"></i>
        </div>

        <div class="input-group">
          <input type="password" name="user_password" placeholder="Enter your password" required>
          <i class="fas fa-lock"></i>
        </div>

        <button type="submit" class="continue-button">→ Login</button>
      </form>

      <div class="forgot">
        <a href="https://wa.me/{{ optional(session('admin_data'))['admin_wp'] ?? '919876543210' }}?text={{ urlencode('Hello, I forgot my password. Please help me to reset.') }}" target="_blank">
          <i class="fab fa-whatsapp"></i> Forgot Password?
        </a>
      </div>

      <div class="register">
        Don’t have an account? <a href="{{route('signup')}}">Register</a>
      </div>
    </div>

    <div class="image-section"></div>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script>
    baseUrl = "{{ url('/') }}";
    $(document).ready(function(){
      $('#loginForm').on('submit', function(e){
        e.preventDefault();
        $.ajax({
          url: "{{ route('signInAjax') }}",
          type: "POST",
          data: $(this).serialize(),
          success: function(response){
            if(response.success == 1){
              window.location.href = baseUrl + "/home";
            } else {
              alert(response.data.msg);
            }
          },
          error: function(xhr){
            alert("Something went wrong");
          }
        });
      });
    });
  </script>
</body>
</html>