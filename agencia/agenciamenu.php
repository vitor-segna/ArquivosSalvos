<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>menu</title>
</head>
<body>
    <style>
     body {
  background: linear-gradient(135deg, #f0f0f0, #d9d9d9, #b0b0b0, #8a8a8a);
  color: #fff;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.titulo-principal {
  text-align: center;
  padding: 40px 20px 20px;
  color: white;
}

/* Navbar */
.navbar {
  background-color: #003366;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 50px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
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
  gap: 25px;
}

.nav-links li a {
  text-decoration: none;
  color: #ffffff;
  font-weight: 500;
  transition: color 0.3s, transform 0.3s;
}

.nav-links li a:hover {
  color: #00bfff;
  transform: scale(1.1);
}

/* Conteúdo principal */
.conteudo {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  color: #003366;
  padding: 50px;
}

.bemvindo {
  background: rgba(255, 255, 255, 0.8);
  padding: 50px;
  border-radius: 20px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.bemvindo h1 {
  font-size: 2.5rem;
  margin-bottom: 15px;
}

.bemvindo p {
  font-size: 1.2rem;
  margin-bottom: 25px;
  color: #333;
}

.bemvindo summary {
  background-color: #0055aa;
  border: none;
  padding: 12px 25px;
  border-radius: 8px;
  color: white;
  font-size: 1rem;
  cursor: pointer;
  transition: background-color 0.3s;
}

.bemvindo summary:hover {
  background-color: #0077dd;
}

/* Rodapé */
footer {
  background-color: #002244;
  text-align: center;
  padding: 15px 0;
  font-size: 0.9rem;
}
    .ii{
    background-color: #f98404;
    color: white;
    font-size: 30px;
    }
    </style>

   <div class="titulo-principal">
      <h1>Banco Azul</h1>
      <p>Segurança, Inovação e Confiança</p>
    
    </div>

  <header>
    <nav class="navbar">
      <div class="logo">Banco Azul</div>
      <ul class="nav-links">
        <li><a href="agenciaconta.php">Bancária</a></li>
        <li><a href="agenciacliente.php">Clientes</a></li>
        <li><a href="agencia.php">Agência</a></li>
        <li><a href="agenciainsti.php">Instituição</a></li>
        <li><a href="agenciamovimentacoes.php">Movimentações</a></li>
        <li><a href="agenciamanutencao.php">Manutenção</a></li>
      </ul>
    </nav>
  </header>

  <main class="conteudo">
    <section class="bemvindo">
      <h1>Bem-vindo à Agência Bancária Azul</h1>
      <p>Segurança, confiança e inovação no seu banco digital.</p>
      <details>
    <summary>Saiba Mais</summary>
    <p><strong>Banco Azul:</strong> compromisso com o seu futuro financeiro, unindo tecnologia, confiança e atendimento de excelência.</p>
  </details>
    </section>
  </main>

  <nav class="navbar">
    <div class="logo">Banco Azul</div>
    <ul class="nav-links">
      <li><a href="agenciabanctab.php">Tabela Bancária</a></li>
      <li><a href="agenciacltab.php">Tabela Clientes</a></li>
      <li><a href="agenciatab.php">Tabela Agência</a></li>
      <li><a href="agenciainstab.php">Tabela Instituição</a></li>
      <li><a href="agenciamotab.php">Tabela Movimentações</a></li>
      <li><a href="agenciamanutencaotab.php">Tabela Manutenção</a></li>
    </ul>
  </nav>

</body>
</html>

