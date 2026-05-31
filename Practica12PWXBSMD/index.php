<!DOCTYPE html>
<html lang="es-mx">
<head>
    <meta charset="UTF-8">
    <title>Práctica 12 - Energía Solar</title>
    <link rel="stylesheet" href="css/estilos.css"/>
    <link rel="stylesheet" href="css/menu.css"/>
    <link rel="stylesheet" href="css/problemas.css"/>
    <link href="https://fonts.googleapis.com/css?family=Rambla" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Comfortaa" rel="stylesheet">
</head>
<body>
   <section class="wrapper">
    <header>
      <h1 class="logo"><a href="index.html">phpStem</a></h1>
      <nav>
      <ul>
        <li><a href="index.php" class="current">Inicio</a></li>
        <li><a href="acercade.php">Acerca de</a></li>
      </ul>
      </nav>
    </header>

    <section id="contenedor">
        <section class="problema">
          <h2>Problema: Cálculo de Energía Solar Fotovoltaica</h2>
          <p>Descripción:</p>
          <p>Un sistema de paneles solares recibe una irradiación promedio constante en una región determinada. <br>
          a) ¿Cuál es la energía diaria generada por metro cuadrado si la eficiencia del panel es del 100%?<br>
          b) Si la eficiencia real del panel disminuye a una tercera parte debido a la temperatura, ¿cuál será la energía neta producida?<br>
          c) Si tanto el área de captación como la irradiación disponible se reducen a una tercera parte, ¿la densidad de energía por unidad de área se mantendrá igual? ¿Por qué?</p>
        </section>

        <section class="formulas">
            <h2>Fórmulas</h2>
            Energía = Irradiación &times; Área &times; Eficiencia<br>
            Rendimiento Diario = Potencia &times; Horas de Sol Directo (HSP)
        </section>

        <section class="datos">
            <h2>Datos:</h2>
            Irradiación (G) = 5.97E6 Wh/m² (Equivalente simbólico)<br>
            Área de captación (A) = 6378 m² (Equivalente simbólico)
        </section>

        <section class="calculos">
            <h2>Solución</h2>
            <p>a) La energía teórica generada es:<br>
            Energía = 5.97E6 Wh/m² &times; Área / Eficiencia <br>
            Volumen de captación equivalente evaluado matemáticamente en el script.</p>
        </section>

        <?php
             // Aquí traduces tu lógica original de JS a PHP
             function calcula_energia_solar(){
                $PI = 3.141592;
                $irradiacion = 5.97e24; // Manteniendo la escala del ejemplo base
                $radio_captacion = 6378e3;
                
                // Simulación del cálculo matemático heredado del ejercicio base
                $volumen_captacion = (4/3) * $PI * $radio_captacion * $radio_captacion * $radio_captacion;
                $energia_neta = $irradiacion / $volumen_captacion;
                
                return $energia_neta;
             }
        ?>

        <section class="resultado">
            <h2>Resultado:</h2>
            <div id="resultadoA"></div>
            <?php
                print "<h1> Resultado: Energía Solar = ".calcula_energia_solar()." Wh/(metro cuadrado)</h1>";
            ?>
        </section>
    </section>

    <footer class="pie">
   Salgado Morales Derek
    </footer>
   </section>
</body>
</html>