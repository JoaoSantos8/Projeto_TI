<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Smart Home Auth</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="css/login.css">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Ícones -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body>

<div class="card p-4">

  <!-- LOGIN -->
  <div id="loginForm">
    <h3 class="text-center mb-4">🔐 Smart Home Login</h3>

    <form method="POST" action="php/login.php">
      <div class="mb-3">
        <input type="text" name="username" class="form-control" placeholder="Utilizador" required>
      </div>

      <div class="mb-3 position-relative">
        <input type="password" name="password" id="loginPassword" class="form-control" placeholder="Password" required>
        <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3" onclick="togglePassword('loginPassword', this)"></i>
      </div>

      <div class="d-flex justify-content-between mb-3">
        <small class="toggle-link" onclick="showSignup()">Criar conta</small>
        <small class="toggle-link">Esqueceu-se da password?</small>
      </div>

      <button class="btn btn-custom w-100">Entrar</button>
    </form>
  </div>

  <!-- SIGN UP -->
  <div id="signupForm" class="hidden">
    <h3 class="text-center mb-4">🏠 Criar Conta</h3>

    <form method="POST" action="php/signup.php" enctype="multipart/form-data">
      
      <div class="mb-2">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
      </div>

      <div class="mb-2">
        <input type="text" name="username" class="form-control" placeholder="Nome de utilizador" required>
      </div>

      <div class="mb-2 position-relative">
        <input type="password" name="password" id="signupPassword" class="form-control" placeholder="Password" required>
        <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3" onclick="togglePassword('signupPassword', this)"></i>
      </div>

      <div class="mb-2">
        <select name="role" class="form-control" required>
          <option value="">Cargo / Nível</option>
          <option value="admin">Administrador</option>
          <option value="user">Utilizador</option>
          <option value="guest">Convidado</option>
        </select>
      </div>

      <div class="mb-3">
        <input type="file" name="profile_pic" class="form-control" accept="image/*">
      </div>

      <div class="d-flex justify-content-between mb-3">
        <small class="toggle-link" onclick="showLogin()">Já tenho conta</small>
      </div>

      <button class="btn btn-custom w-100">Registar</button>
    </form>
  </div>

</div>


</body>
    <script src="js/login.js"></script>
</html>