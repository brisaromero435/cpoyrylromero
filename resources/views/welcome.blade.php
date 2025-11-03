<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Copyright vs Copyleft - Guía Completa</title>
    <!-- Iconos de Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Fuente moderna y profesional -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /*
        * CSS PROFESIONAL Y REFINADO
        * Paleta de colores moderna, tipografía profesional y estilos elegantes.
        */
        
        :root {
            /* --- Paleta profesional --- */
            --color-fondo: #f8fafc;       /* Gris muy pálido para el fondo */
            --color-claro: #f1f5f9;       /* Gris pálido para hovers/tarjetas */
            --color-principal: #3b82f6;   /* Azul principal */
            --color-acento: #1e40af;      /* Azul más oscuro para acentos */
            
            /* Colores de acento para comparación */
            --color-copyright: #ef4444; /* Rojo */
            --color-copyleft: #10b981; /* Verde */

            /* Colores de texto */
            --texto-oscuro: #1e293b; 
            --texto-claro: #475569;
            --blanco: #ffffff;
            
            /* Sombras y transiciones */
            --sombra: 0 4px 12px rgba(30, 64, 175, 0.08);
            --sombra-grande: 0 10px 30px rgba(30, 64, 175, 0.12);
            --transicion: all 0.3s ease;
            --borde-radio: 12px; /* Bordes redondeados moderados */
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            /* Aplicamos la nueva fuente profesional */
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, var(--blanco) 0%, var(--color-fondo) 100%);
            color: var(--texto-oscuro);
            line-height: 1.7;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            scroll-behavior: smooth;
        }

        header {
            background: linear-gradient(135deg, var(--color-principal), var(--color-acento));
            color: var(--blanco);
            padding: 5rem 0 4rem;
            text-align: center;
            box-shadow: var(--sombra);
            position: relative;
            overflow: hidden;
        }
        
        /* Olas sutiles para el header */
        header::before {
            content: "";
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 100px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23f8fafc" fill-opacity="1" d="M0,192L48,170.7C96,149,192,107,288,112C384,117,480,171,576,197.3C672,224,768,224,864,202.7C960,181,1056,139,1152,122.7C1248,107,1344,117,1392,122.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            background-repeat: no-repeat;
            z-index: 1;
        }
        
        .header-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        header h1 {
            font-size: 3.0rem;
            margin-bottom: 1rem;
            font-weight: 700;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        header p {
            font-size: 1.25rem;
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.9;
            font-weight: 300;
        }

        nav {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        nav ul {
            display: flex;
            justify-content: center;
            list-style: none;
            flex-wrap: wrap;
        }

        nav li {
            margin: 0 0.5rem;
        }

        nav a {
            color: var(--color-acento);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transicion);
            padding: 0.5rem 1.2rem;
            border-radius: 30px;
            position: relative;
        }

        nav a:hover {
            color: var(--color-acento);
            background-color: var(--color-claro);
            transform: translateY(-2px);
        }
        
        nav a::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background-color: var(--color-principal);
            transition: width 0.3s ease;
        }
        
        nav a:hover::after {
            width: 50%;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        section {
            margin-bottom: 4rem;
            background-color: var(--blanco);
            border-radius: var(--borde-radio);
            padding: 3rem;
            box-shadow: var(--sombra);
            transition: var(--transicion);
            border: 1px solid var(--color-claro);
        }

        section:hover {
            transform: translateY(-6px);
            box-shadow: var(--sombra-grande);
        }

        h2 {
            color: var(--color-acento);
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--color-principal);
            font-size: 2.2rem;
            font-weight: 600;
            display: flex;
            align-items: center;
        }

        h2 i {
            margin-right: 12px;
            background: linear-gradient(135deg, var(--color-principal), var(--color-acento));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        h3 {
            color: var(--color-acento);
            margin: 2rem 0 1.2rem;
            font-size: 1.5rem;
            font-weight: 500;
        }

        p {
            margin-bottom: 1.5rem;
            color: var(--texto-claro);
            font-size: 1.05rem;
        }

        .comparison-container {
            display: flex;
            flex-wrap: wrap;
            gap: 2.5rem;
            margin: 2.5rem 0;
        }

        .comparison-box {
            flex: 1;
            min-width: 300px;
            background-color: var(--blanco);
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: var(--sombra);
            border-top: 5px solid;
            transition: var(--transicion);
            position: relative;
            overflow: hidden;
        }

        .comparison-box:hover {
            transform: translateY(-8px);
        }

        .copyright-box {
            border-top-color: var(--color-copyright);
        }
        .copyright-box h3 i {
             color: var(--color-copyright); 
        }

        .copyleft-box {
            border-top-color: var(--color-copyleft);
        }
        .copyleft-box h3 i {
             color: var(--color-copyleft);
        }

        .comparison-box h3 {
            display: flex;
            align-items: center;
            margin-top: 0;
        }

        .comparison-box h3 i {
            margin-right: 10px;
            font-size: 1.8rem;
        }

        .image-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin: 2.5rem 0;
        }

        .info-card {
            text-align: center;
            padding: 2rem 1.5rem;
            background: var(--blanco);
            border-radius: 16px;
            box-shadow: var(--sombra);
            transition: var(--transicion);
        }

        .info-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
        }

        .info-card i {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, var(--color-principal), var(--color-acento));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .info-card h3 {
            color: var(--color-acento);
            margin-bottom: 1rem;
        }

        .info-card p {
            color: var(--texto-claro);
            font-size: 0.95rem;
        }

        .highlight {
            background: linear-gradient(135deg, var(--color-fondo), var(--color-claro));
            padding: 2.2rem;
            border-radius: 16px;
            margin: 2.5rem 0;
            border-left: 5px solid var(--color-acento);
            box-shadow: var(--sombra);
        }

        .highlight h3 {
            color: var(--color-acento);
            margin-top: 0;
            display: flex;
            align-items: center;
        }

        .highlight h3 i {
            margin-right: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 2rem 0;
            border-radius: 16px; 
            overflow: hidden;
            box-shadow: var(--sombra);
        }

        th, td {
            padding: 1.2rem 1.5rem;
            text-align: left;
            border-bottom: 1px solid var(--color-claro);
        }

        th {
            background: linear-gradient(135deg, var(--color-principal), var(--color-acento));
            color: var(--blanco);
            font-weight: 500;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        tr {
            background-color: var(--blanco);
        }
        
        tr:nth-child(even) {
            background-color: var(--color-fondo);
        }

        tr:hover {
            background-color: var(--color-claro);
        }

        footer {
            background: linear-gradient(135deg, var(--color-principal), var(--color-acento));
            color: var(--blanco);
            text-align: center;
            padding: 3rem 0;
            margin-top: 4rem;
            position: relative;
        }
        
        /* Ola del footer */
        footer::before {
            content: "";
            position: absolute;
            top: -1px;
            left: 0;
            width: 100%;
            height: 100px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23f8fafc" fill-opacity="1" d="M0,192L48,170.7C96,149,192,107,288,112C384,117,480,171,576,197.3C672,224,768,224,864,202.7C960,181,1056,139,1152,122.7C1248,107,1344,117,1392,122.7L1440,128L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z"></path></svg>');
            background-size: cover;
            background-repeat: no-repeat;
            transform: scaleY(-1);
            top: -100px;
        }

        .footer-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 2rem;
            position: relative;
            z-index: 2;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            margin: 1.5rem 0;
        }

        .footer-links a {
            color: var(--blanco);
            text-decoration: none;
            margin: 0 1rem;
            transition: var(--transicion);
            opacity: 0.8;
        }

        .footer-links a:hover {
            opacity: 1;
            text-decoration: underline;
        }

        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, var(--color-principal), var(--color-acento));
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            opacity: 0;
            transition: var(--transicion);
            z-index: 99;
            transform: translateY(20px);
        }

        .back-to-top.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .back-to-top:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
        }

        ul, ol {
            margin-left: 1.5rem;
            margin-bottom: 1.5rem;
        }

        li {
            margin-bottom: 0.7rem;
            color: var(--texto-claro);
        }
        
        strong {
            color: var(--color-acento);
            font-weight: 600;
        }

        a {
            color: var(--color-acento);
            transition: var(--transicion);
        }

        a:hover {
            color: var(--color-principal);
        }

        @media (max-width: 768px) {
            header h1 {
                font-size: 2.5rem;
            }
            
            nav ul {
                flex-direction: column;
                align-items: center;
            }
            
            nav li {
                margin: 0.5rem 0;
            }
            
            section {
                padding: 2rem;
            }
            
            .container {
                padding: 1.5rem;
            }
            
            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        section {
            animation: fadeIn 0.6s ease-out;
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <h1><i class="fas fa-balance-scale"></i> Copyright vs Copyleft</h1>
            <p>Una guía completa sobre derechos de autor y licencias libres</p>
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="#introduccion"><i class="fas fa-info-circle"></i> Introducción</a></li>
            <li><a href="#copyright"><i class="fas fa-copyright"></i> Copyright</a></li>
            <li><a href="#copyleft"><i class="fas fa-sync-alt"></i> Copyleft</a></li>
            <li><a href="#comparacion"><i class="fas fa-arrows-left-right"></i> Comparación</a></li>
            <li><a href="#aplicaciones"><i class="fas fa-laptop-code"></i> Aplicaciones</a></li>
            <li><a href="#historia"><i class="fas fa-history"></i> Historia</a></li>
        </ul>
    </nav>

    <div class="container">
        <section id="introduccion">
            <h2><i class="fas fa-info-circle"></i> Introducción a los Derechos de Autor</h2>
            <p>En el mundo digital actual, comprender los conceptos de Copyright (derechos de autor) y Copyleft es fundamental para desarrolladores, creadores de contenido y usuarios en general. Estas licencias determinan cómo se puede usar, modificar y distribuir el trabajo creativo.</p>
            
            <div class="highlight">
                <h3><i class="fas fa-lightbulb"></i> ¿Por qué son importantes?</h3>
                <p>Las licencias de propiedad intelectual afectan directamente la innovación, la colaboración y el acceso al conocimiento. Comprender sus diferencias permite tomar decisiones informadas sobre cómo compartir y proteger el trabajo creativo.</p>
            </div>
            
            <div class="image-container">
                <div class="info-card floating">
                    <i class="fas fa-balance-scale"></i>
                    <h3>Equilibrio Legal</h3>
                    <p>Las licencias buscan equilibrar los derechos del creador con los de la comunidad y el acceso público.</p>
                </div>
                <div class="info-card floating" style="animation-delay: 0.2s;">
                    <i class="fas fa-gavel"></i>
                    <h3>Marco Legal</h3>
                    <p>Se basan en tratados internacionales como el Convenio de Berna y la Organización Mundial de la Propiedad Intelectual.</p>
                </div>
                <div class="info-card floating" style="animation-delay: 0.4s;">
                    <i class="fas fa-globe-americas"></i>
                    <h3>Impacto Global</h3>
                    <p>Estas licencias afectan a la innovación y colaboración a nivel mundial, con diferentes implementaciones por país.</p>
                </div>
            </div>
        </section>

        <section id="copyright">
            <h2><i class="fas fa-copyright"></i> Copyright (Derechos de Autor)</h2>
            <p>El Copyright es una forma de protección legal que se otorga automáticamente a los creadores de obras originales, incluyendo software, literatura, música, arte y otros trabajos creativos. Esta protección otorga al autor derechos exclusivos sobre su obra por un período limitado.</p>
            
            <div class="comparison-container">
                <div class="comparison-box copyright-box">
                    <h3><i class="fas fa-shield-alt"></i> Características del Copyright</h3>
                    <ul>
                        <li>Protección automática al crear la obra en formato tangible</li>
                        <li>Derechos exclusivos de reproducción, distribución y adaptación</li>
                        <li>Control sobre representaciones públicas y comunicaciones</li>
                        <li>Posibilidad de licenciamiento comercial exclusivo</li>
                        <li>Duración limitada (generalmente vida del autor + 70 años)</li>
                        <li>Reconocimiento de autoría y derecho a la integridad de la obra</li>
                    </ul>
                </div>
            </div>
            
            <h3><i class="fas fa-exclamation-circle"></i> Limitaciones y Excepciones</h3>
            <p>El Copyright no es absoluto. Existen excepciones como el "uso justo" (fair use) que permiten el uso limitado de material protegido sin permiso para fines educativos, de investigación, crítica, parodia o noticias. Estas excepciones varían según la jurisdicción.</p>
            
            <div class="highlight">
                <h3><i class="fas fa-lightbulb"></i> ¿Sabías que?</h3>
                <p>El símbolo © se utiliza para indicar que una obra está protegida por derechos de autor. Aunque no es obligatorio en todos los países desde la adhesión al Convenio de Berna, su uso ayuda a reforzar la protección legal y notificar a los usuarios sobre los derechos reservados.</p>
            </div>
        </section>

        <section id="copyleft">
            <h2><i class="fas fa-sync-alt"></i> Copyleft (Licencias Libres)</h2>
            <p>El Copyleft es una práctica que utiliza la legislación de derechos de autor para permitir la distribución libre de copias y versiones modificadas de una obra, exigiendo que los mismos derechos sean preservados en las versiones modificadas. Fue desarrollado inicialmente en el contexto del software libre.</p>
            
            <div class="comparison-container">
                <div class="comparison-box copyleft-box">
                    <h3><i class="fas fa-feather-alt"></i> Características del Copyleft</h3>
                    <ul>
                        <li>Libertad de usar el software para cualquier propósito</li>
                        <li>Libertad de estudiar cómo funciona el programa y adaptarlo</li>
                        <li>Libertad de distribuir copias para ayudar a otros</li>
                        <li>Libertad de mejorar el programa y publicar las mejoras</li>
                        <li>Requisito de mantener las mismas libertades en obras derivadas</li>
                        <li>Garantía de acceso al código fuente</li>
                    </ul>
                </div>
            </div>
            
            <h3><i class="fas fa-list-ul"></i> Licencias Copyleft Populares</h3>
            <p>Existen diversas licencias que implementan el concepto de Copyleft, siendo las más conocidas:</p>
            <ul>
                <li><strong>GPL (Licencia Pública General de GNU):</strong> Requiere que cualquier obra derivada se distribuya bajo la misma licencia. Es la licencia copyleft más utilizada.</li>
                <li><strong>AGPL (Licencia Pública General Affero):</strong> Similar a GPL pero aplica también a software ejecutado en servidores, garantizando que los usuarios puedan acceder al código fuente.</li>
                <li><strong>LGPL (Licencia Pública General Reducida de GNU):</strong> Permite enlazar software propietario con bibliotecas LGPL sin requerir que el software completo sea de código abierto.</li>
                <li><strong>Licencias Creative Commons ShareAlike:</strong> Aplican el principio copyleft a obras creativas como textos, imágenes y música.</li>
            </ul>
        </section>

        <section id="historia">
            <h2><i class="fas fa-history"></i> Historia y Evolución</h2>
            
            <h3><i class="fas fa-copyright"></i> Orígenes del Copyright</h3>
            <p>El concepto de derechos de autor se remonta al Estatuto de la Reina Ana de 1710 en Inglaterra, considerado la primera ley de copyright. Este estatuto estableció por primera vez que los autores, en lugar de los impresores, deberían tener control sobre sus obras.</p>
            
            <p>En el siglo XX, el Convenio de Berna para la Protección de las Obras Literarias y Artísticas (1886) estableció estándares internacionales para la protección del copyright, incluyendo la protección automática sin necesidad de registro.</p>
            
            <h3><i class="fas fa-sync-alt"></i> Nacimiento del Copyleft</h3>
            <p>El concepto de copyleft fue desarrollado en la década de 1980 por Richard Stallman, fundador del movimiento de software libre. Stallman creó la Licencia Pública General de GNU (GPL) como respuesta a las restricciones crecientes del software propietario.</p>
            
            <p>La filosofía detrás del copyleft se basa en las cuatro libertades esenciales del software libre definidas por la Free Software Foundation:</p>
            <ol>
                <li>Libertad de ejecutar el programa para cualquier propósito</li>
                <li>Libertad de estudiar cómo funciona el programa y adaptarlo a tus necesidades</li>
                <li>Libertad de redistribuir copias</li>
                <li>Libertad de mejorar el programa y publicar las mejoras</li>
            </ol>
            
            <div class="highlight">
                <h3><i class="fas fa-quote-left"></i> Cita de Richard Stallman</h3>
                <p>"El software libre es una cuestión de libertad, no de precio. Para entender el concepto, debes pensar en 'libre' como en 'libertad de expresión', no como en 'barra libre'".</p>
            </div>
        </section>

        <section id="comparacion">
            <h2><i class="fas fa-arrows-left-right"></i> Comparación: Copyright vs Copyleft</h2>
            <p>La siguiente tabla muestra las principales diferencias entre estos dos enfoques de licenciamiento:</p>
            
            <table>
                <thead>
                    <tr>
                        <th>Aspecto</th>
                        <th>Copyright</th>
                        <th>Copyleft</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Filosofía</td>
                        <td>Protección de derechos exclusivos del autor</td>
                        <td>Promoción de la colaboración y libertad de uso</td>
                    </tr>
                    <tr>
                        <td>Libertad de uso</td>
                        <td>Restringida sin permiso explícito</td>
                        <td>Generalmente libre con ciertas condiciones</td>
                    </tr>
                    <tr>
                        <td>Modificación</td>
                        <td>Prohibida sin autorización</td>
                        <td>Permitida y fomentada</td>
                    </tr>
                    <tr>
                        <td>Distribución</td>
                        <td>Controlada por el titular</td>
                        <td>Libre, con condiciones de licencia</td>
                    </tr>
                    <tr>
                        <td>Modelo de negocio</td>
                        <td>Venta de licencias, suscripciones</td>
                        <td>Servicios, soporte, personalización</td>
                    </tr>
                    <tr>
                        <td>Requisitos para obras derivadas</td>
                        <td>Generalmente requieren permiso</td>
                        <td>Deben mantener la misma licencia</td>
                    </tr>
                    <tr>
                        <td>Ejemplos destacados</td>
                        <td>Microsoft Windows, Adobe Photoshop</td>
                        <td>Linux, WordPress, Mozilla Firefox</td>
                    </tr>
                </tbody>
            </table>
            
            <div class="image-container" style="grid-template-columns: 1fr;">
                <div class="info-card">
                    <i class="fas fa-handshake"></i>
                    <h3>No son opuestos</h3>
                    <p>El Copyleft no es "anti-copyright". De hecho, utiliza inteligentemente el marco legal del Copyright para garantizar la libertad del software mediante la exigencia de que las obras derivadas mantengan las mismas libertades.</p>
                </div>
            </div>
            
            <h3><i class="fas fa-chart-bar"></i> Licencias Intermedias</h3>
            <p>Existe un espectro de licencias entre el copyright tradicional y el copyleft estricto:</p>
            <ul>
                <li><strong>Licencias permisivas:</strong> Como MIT y BSD, que imponen pocas restricciones y permiten su uso en software propietario.</li>
                <li><strong>Licencias de reciprocidad débil:</strong> Como LGPL, que permiten enlazado con software propietario.</li>
                <li><strong>Licencias de reciprocidad fuerte:</strong> Como GPL, que requieren que todo el software derivado sea de código abierto.</li>
            </ul>
        </section>

        <section id="aplicaciones">
            <h2><i class="fas fa-laptop-code"></i> Aplicaciones Prácticas</h2>
            <p>Comprender estas licencias es esencial en el desarrollo de software y creación de contenido digital:</p>
            
            <h3><i class="fas fa-code"></i> Para Desarrolladores</h3>
            <ul>
                <li>Seleccionar la licencia adecuada según los objetivos de tu proyecto</li>
                <li>Respetar las licencias del software de terceros que utilizas</li>
                <li>Entender las implicaciones legales de incorporar código de terceros</li>
                <li>Gestionar adecuadamente las dependencias y sus licencias</li>
                <li>Considerar la compatibilidad entre diferentes licencias en un proyecto</li>
            </ul>
            
            <h3><i class="fas fa-user"></i> Para Usuarios Finales</h3>
            <ul>
                <li>Conocer tus derechos al utilizar software y contenido digital</li>
                <li>Comprender los términos de uso de aplicaciones y servicios</li>
                <li>Participar en comunidades de software libre y contribuir a proyectos</li>
                <li>Tomar decisiones informadas sobre qué software utilizar</li>
                <li>Respetar los términos de licencia al compartir contenido</li>
            </ul>
            
            <h3><i class="fas fa-building"></i> Para Organizaciones</h3>
            <ul>
                <li>Desarrollar políticas de uso de software y contenido</li>
                <li>Evaluar riesgos legales asociados con el uso de software</li>
                <li>Considerar modelos de negocio basados en software libre</li>
                <li>Gestionar adecuadamente la propiedad intelectual de la organización</li>
                <li>Capacitar empleados en el cumplimiento de licencias</li>
            </ul>
            
            <div class="highlight">
                <h3><i class="fas fa-graduation-cap"></i> Consejo para Estudiantes</h3>
                <p>Al desarrollar proyectos académicos, considera utilizar licencias de código abierto. Esto no solo beneficia a la comunidad, sino que también demuestra tu comprensión de estos conceptos importantes. Además, contribuir a proyectos de código abierto es una excelente manera de construir tu portafolio profesional.</p>
            </div>
            
            <h3><i class="fas fa-book"></i> Recursos Adicionales</h3>
            <p>Para profundizar en este tema, te recomendamos consultar:</p>
            <ul>
                <li><a href="https://www.gnu.org/licenses/licenses.es.html" target="_blank" rel="noopener noreferrer">Fundación del Software Libre - Licencias</a></li>
                <li><a href="https://creativecommons.org/licenses/" target="_blank" rel="noopener noreferrer">Creative Commons - Tipos de Licencias</a></li>
                <li><a href="https://www.copyright.gov/" target="_blank" rel="noopener noreferrer">Oficina de Derechos de Autor de EE.UU.</a></li>
                <li><a href="https://choosealicense.com/" target="_blank" rel="noopener noreferrer">Choose a License - Guía para seleccionar licencias</a></li>
                <li><a href="https://www.wipo.int/copyright/es/" target="_blank" rel="noopener noreferrer">Organización Mundial de la Propiedad Intelectual</a></li>
            </ul>
        </section>
    </div>

    <footer>
        <div class="footer-content">
            <p>Guía Educativa sobre Copyright y Copyleft</p>
            <div class="footer-links">
                <a href="#introduccion">Inicio</a>
                <a href="#copyright">Copyright</a>
                <a href="#copyleft">Copyleft</a>
                <a href="#historia">Historia</a>
                <a href="#comparacion">Comparación</a>
                <a href="#aplicaciones">Aplicaciones</a>
            </div>
            <p>Desarrollado para fines académicos - 2023</p>
        </div>
    </footer>

    <a href="#" class="back-to-top" id="backToTop">
        <i class="fas fa-chevron-up"></i>
    </a>

    <script>
        const backToTopButton = document.getElementById('backToTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.add('visible');
            } else {
                backToTopButton.classList.remove('visible');
            }
        });
        
        backToTopButton.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        
        document.querySelectorAll('nav a').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if(targetElement) {
                    const navHeight = document.querySelector('nav').offsetHeight;
                    const targetPosition = targetElement.offsetTop - navHeight - 20;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>