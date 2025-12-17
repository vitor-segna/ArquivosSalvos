<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>menu bancoX</title>
</head>
<style>
body {
  background-color: #b0b0b0;
  color: #fff;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}
.navbar {
  background-color: #b6ff00;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 50px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
}
.titulo-principal {
  text-align: center;
  padding: 40px 20px 20px;
  color: white;
}
.logo {
  font-size: 1.5rem;
  font-weight: bold;
  color: #ffffff;
  letter-spacing: 1px;
}
.nav-links {
  list-style: none;
  display: flex;
  gap: 100px;
  font-size: 25px;
}

.nav-links li a {
  text-decoration: none;
  color: #ffffff;
  font-weight: 500;
  transition: color 0.3s, transform 0.3s;
}

.nav-links li a:hover {
  color: #6dd100;
  transform: scale(1.1);
}
h1{
    text-align: center;
    color: #6dd100;
    font-size: 40px;
    font-family: arial;
}
</style>
<body>

   <div class="titulo-principal">
      <h1>Banco X</h1>
      <p>Segurança, Inovação e Confiança</p>
    </div>

 <header>
    <nav class="navbar">
      <div class="logo">BANCO X</div>
      <ul class="nav-links">
        <li><a href="http://localhost/aulaPHP1/bancoX/inclusao.php">Inclusão</a></li>
        <li><a href="http://localhost/aulaPHP1/bancoX/alteracao.php">Alteração</a></li>
        <li><a href="http://localhost/aulaPHP1/bancoX/exclusao.php">Exclusão</a></li>
        <li><a href="http://localhost/aulaPHP1/bancoX/consulta.php">Consulta</a></li>
      </ul>
    </nav>
  </header>


    <h1>Clique e vá para sua aba do banco X </h1>


</body>
</html>