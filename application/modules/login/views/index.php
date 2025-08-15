<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?=base_url('assets/template')?>/css/bootstrap.min.css">
  <title>Akademik | Login</title>

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, rgba(0,0,0,0.6), rgba(0,0,0,0.8)),
                  url('<?=base_url('assets/template')?>/images/akademik.jpg') center/cover no-repeat;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-card {
      background: rgba(255,255,255,0.95);
      border-radius: 15px;
      padding: 40px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.2);
      animation: fadeIn 0.8s ease-in-out;
      width: 100%;
      max-width: 400px;
    }
    .login-card h3 {
      font-weight: 600;
      margin-bottom: 20px;
      color: #333;
    }
    .form-control {
      border-radius: 10px;
      padding: 12px;
      border: 1px solid #ddd;
    }
    .btn-primary {
      background: linear-gradient(135deg, #4e73df, #224abe);
      border: none;
      border-radius: 10px;
      padding: 12px;
      font-size: 16px;
      transition: all 0.3s ease;
    }
    .btn-primary:hover {
      background: linear-gradient(135deg, #224abe, #1e3c72);
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>

  <div class="login-card">
    <h3 class="text-center">Silahkan Login</h3>

    <form action="<?= site_url('login/proses_login') ?>" method="post">
      <div class="form-group">
        <label>Username</label>
        <input type="text" class="form-control" name="username" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" class="form-control" name="password" required>
      </div>
      <button type="submit" class="btn btn-block btn-primary">Login</button>
    </form>
  </div>

</body>
</html>
