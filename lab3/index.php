<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Smart Home Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="css/index.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg px-4">
  <a class="navbar-brand text-white">🏠 SmartHome</a>


  
  <div class="ms-auto">
    <a href="#" class="btn btn-sm btn-outline-light me-2 p-2">Histórico</a>

    <?php if(isset($_SESSION['user'])): ?>
      <span class="me-2 text-white"> <img src="php/<?php echo $_SESSION['img']; ?>" width="50" height="50" style="border-radius:50%;"> <?php echo $_SESSION['user']; ?></span>
      <a href="php/logout.php" class="btn btn-sm btn-danger">Logout</a>
    <?php else: ?>
      <a href="login.php" class="btn btn-sm btn-light">Login / SignUp</a>
    <?php endif; ?>
  </div>
</nav>

<!-- CONTEÚDO -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-sm-4">
                <div class="card text-center border">
                    <div class="card-header sensor">
                        <strong>Temperatura: 40°</strong>
                    </div>
                    <div class="card-body">
                        <img src="imagens/temperature-high.png" alt="Sensor de Temperatura" class="img-fluid" width="100">
                    </div>
                    <div class="card-footer bg-white">
                        <strong>Atualização:</strong> 2024/03/10 14:31 - 
                        <a href="#" class="text-primary">Histórico</a>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card text-center border">
                    <div class="card-header sensor">
                        <strong>Humidade: 70%</strong>
                    </div>
                    <div class="card-body">
                        <img src="imagens/humidity-high.png" alt="Sensor de Humidade" class="img-fluid" width="100">
                    </div>
                    <div class="card-footer bg-white">
                        <strong>Atualização:</strong> 2024/03/10 14:31 - 
                        <a href="#" class="text-primary">Histórico</a>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card text-center border">
                    <div class="card-header atuador">
                        <strong>Led Arduino: Ligado</strong>
                    </div>
                    <div class="card-body">
                        <img src="imagens/light-on.png" alt="Led Arduino" class="img-fluid" width="100">
                    </div>
                    <div class="card-footer bg-white">
                        <strong>Atualização:</strong> 2024/03/10 14:31 - 
                        <a href="#" class="text-primary">Histórico</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-12">
                <div class="card border">
                    <div class="card-header">
                        <strong>Tabela de Sensores</strong>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Tipo de Dispositivo IoT</th>
                                    <th>Valor</th>
                                    <th>Data de Atualização</th>
                                    <th>Estado Alertas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Temperatura</td>
                                    <td>40°</td>
                                    <td>2024/03/10 14:31</td>
                                    <td><span class="badge bg-danger">Elevada</span></td>
                                </tr>
                                <tr>
                                    <td>Humidade</td>
                                    <td>70%</td>
                                    <td>2024/03/10 14:31</td>
                                    <td><span class="badge bg-primary">Normal</span></td>
                                </tr>
                                <tr>
                                    <td>Led Arduino</td>
                                    <td>Ligado</td>
                                    <td>2024/03/10 14:31</td>
                                    <td><span class="badge bg-success">Ativo</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>



</body>
</html>