<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adorofilme</title>
    <link rel="stylesheet" href="adoroFilme.css">
</head>
<body>
    <header>
      <div class="cabecario">
        
      <div class="topo">
      <h1 class="logo">AdoroFilme</h1>
      <div class="area_procura">
      <form class="d-flex" role="search">
      <input class="form-control-me-2" type="search" placeholder="Procurar filmes ..." aria-label="clique aqui"/>
      <button class="btn btn-outline-success" type="submit">Search</button>
       </form>
      <p class="search-container">Ex: Batman, Superman, Magico de OZ</p>
   </div>
   
      
    
  </div>

        <nav class="contenier">
          
         
            <ul>
             <li><a href="#Filmes ">Filmes</a></li>
             <li><a href="#Programção">Programção</a></li>
             <li><a href="#trailer">trailer</a></li> 
             <li><a href="#Noticia">Noticias</a></li> 
             <li><a href="#Serie">Serie</a></li> 
             <li><a href="#Televisão">Televisão</a></li> 
             <li><a href="#Filme online ">Filme online</a></li> 
             <li><a href="#Novelas ">Novelas</a></li> 
             <li><a href="loguin_adoraFilme.html" style="text-decoration: none;">Minha conta</a></li> 
            
        </ul>
    </nav>
    </div>
</header>
<main>
 
      <div class="backgra"></div>
      <section id="Fimes">
    <h1>Filmes</h1>

    <?php include 'titulo_filme.php'; ?> 

    <div class="filme-cards">
        <div class="img-fimes">
            <img src="<?php echo $capa_dinamica; ?>" alt="<?php echo $titulo_dinamico; ?>">
           
        </div>
        
        <p class="Filme-titulo">
             <a href="<?php echo $link_dinamico; ?>" target="_blank" style="color: inherit; text-decoration: none;">
                <?php echo $titulo_dinamico; ?>
            </a>
        </p>
        
        <p class="Filme-Data">20/08</p>
    </div>

  
               
               <div class="filme-cards" >
                 <di class="img-fimes"><img src="imagem/images (1).jpg" alt=""></di>
                 <p class="Filme-titulo">Velozese furiozos 10</p>
                 <p class="Filme-Data">20/08</p>       
               </div>

               <div class="filme-cards" >
                 <di class="img-fimes"><img src="imagem/images (6).jpg" alt=""></di>
                 <p class="Filme-titulo">Batman o cavalerio das trevas </p>
                 <p class="Filme-Data">20/08</p>       
               </div>

               <div class="filme-cards" >
                 <di class="img-fimes"><img src="imagem/images (3).jpg" alt=""></di>
                 <p class="Filme-titulo">Branca de Neve</p>
                 <p class="Filme-Data">20/08</p>       
               </div>

               <div class="filme-cards" >
                 <di class="img-fimes"><img src="imagem/images (4).jpg" alt=""></di>
                 <p class="Filme-titulo">O magíco de Oz</p>
                 <p class="Filme-Data">20/08</p>       
               </div>

               <div class="filme-cards" >
                 <di class="img-fimes"><img src="imagem/images (5).jpg" alt=""></di>
                 <p class="Filme-titulo">Silvio</p>
                 <p class="Filme-Data">20/08</p>       
               </div>

               <div class="filme-cards" >
                 <di class="img-fimes"><img src="imagem/images (2).jpg" alt=""></di>
                 <p class="Filme-titulo">Superman</p>
                 <p class="Filme-Data">20/08</p>       
               </div>

               <div class="filme-cards" >
                 <di class="img-fimes"><img src="imagem/images.jpg" alt=""></di>
                 <p class="Filme-titulo">Quarteto Fantastico</p>
                 <p class="Filme-Data">20/08</p>       
               </div>

            </section>
    </main>
    <footer>
        <div class="containar footer-container">
            <h1 class="logo">Adorofilme</h1>
            <p>Todos direito Reservados José jefyson Oliveira de Almeida  </p>
            <div class="suporte"><img src="imagem/customer-service.png" alt=""></div>
        </div>
    </footer>
</body>
</html>
