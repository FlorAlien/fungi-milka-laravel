@extends('layout.template')
@section('title', 'Sobre Nosotros')

@section('content')
      <section class="glam-hero">
        <div class="glam-hero-content text-center text-white">
          <h2>Fungi Milka · El Poder del Mundo Fungi</h2>
          <p class="color-txt">
            Creamos extractos y fórmulas de hongos adaptógenos 100% puros,
            trazables y respaldados por ciencia para acompañar tu bienestar diario.
          </p>
        </div>
      </section>

      <section class="our-story">
        <div class="container">
          <div class="story-text">
            <span class="year">2021</span>
            <h2>Cómo comenzó nuestro camino en el mundo fungi</h2>
            <p class="p-5">
              Fungi Milka nació en abril de 2021 en Buenos Aires, cuando un pequeño
              grupo de apasionados por la micología y la alimentación consciente
              decidió empezar a cultivar sus primeros sustratos orgánicos en un
              laboratorio artesanal. Lo que arrancó como una búsqueda personal para
              mejorar el enfoque y la energía sin depender de estimulantes sintéticos,
              pronto se transformó en una comunidad que crecía boca a boca.
            </p>
           
          </div>
          <div class="story-image">
            <img
              src="{{ asset('storage/imagenes/background/s-nosotros.jpg') }}"
              alt="Historia del emprendimiento Fungi Milka"
            >
          </div>
        </div>
      </section>

      <!-- Beneficios y calidad de la tienda (ampliando los del Home) -->
      <section class="about">
        <div class="about-card">
          <div class="boxxx">
            <div class="about-box">
              <h3>100% Cuerpo Fructífero <i class="fa-solid fa-seedling"></i></h3>
              <p>
                Solo hongo, nada más. Trabajamos exclusivamente con el cuerpo fructífero
                maduro —donde se concentran los compuestos bioactivos—, sin granos de
                relleno, sin almidones, ni aditivos o conservantes artificiales.
              </p>
            </div>

            <div class="about-box">
              <h3>Cultivo Orgánico Certificado <i class="fa-solid fa-leaf"></i></h3>
              <p>
                Nuestros hongos crecen en ambientes controlados con certificación
                orgánica internacional, libres de pesticidas y químicos sintéticos,
                cuidando cada eslabón con trazabilidad completa y respeto ambiental.
              </p>
            </div>

            <div class="about-box">
              <h3>Análisis de Laboratorio (IPATEC · CONICET) <i class="fa-solid fa-flask"></i></h3>
              <p>
                Cada lote es evaluado por el IPATEC (CONICET) para verificar su pureza,
                identidad y concentración de principios activos, garantizando un
                estándar de calidad constante en cada frasco.
              </p>
            </div>

            <div class="about-box">
              <h3>Activados con Vapor <i class="fa-solid fa-fire-flame-curved"></i></h3>
              <p>
                Procesamos los hongos mediante vapor a temperatura controlada para
                romper las paredes celulares de quitina. Así liberamos sus betaglucanos
                y compuestos activos para que tu organismo los absorba mejor.
              </p>
            </div>
          </div>

          <div class="boxxx1">
            <img
              src="{{ asset('storage/imagenes/background/minibannercat.jpg') }}"
              alt="Proceso de calidad y cultivo orgánico de hongos Fungi Milka"
            >
          </div>
        </div>
      </section>

      <!-- Beneficios de consumir hongos adaptógenos -->
      <section class="cards-wrapper card-responsive-1">
        <div class="card-grid-space">
          <div class="num">01</div>
          <a class="card" style="--bs-card-bg:#fbab42;" href="{{ route('frontend.tienda') }}">
            <div>
              <h2>Mente, Enfoque y Memoria</h2>
              <p>
                Hongos como la Melena de León acompañan la claridad mental, la
                concentración diaria y el bienestar cognitivo de forma natural y sostenida.
              </p>
          
              <div class="tags">
                <p class="tag mt-10">Melena de León</p>
              </div>
            </div>
          </a>
        </div>

        <div class="card-grid-space">
          <div class="num">02</div>
          <a class="card" style="--bs-card-bg:#fbab42;" href="{{ route('frontend.tienda') }}">
            <div>
              <h2>Energía Vital y Rendimiento</h2>
              <p>
                Variedades como el Cordyceps ayudan a combatir la fatiga y potenciar la
                resistencia física sin los picos de ansiedad ni el bajón de la cafeína.
              </p>
       
              <div class="tags">
                <p class="tag mt-10">Cordyceps</p>
              </div>
            </div>
          </a>
        </div>

        <div class="card-grid-space">
          <div class="num">03</div>
          <a class="card" style="--bs-card-bg:#fbab42;" href="{{ route('frontend.tienda') }}">
            <div>
              <h2>Defensas, Calma y Equilibrio</h2>
              <p>
                Adaptógenos como el Reishi y el Cola de Pavo aportan betaglucanos y
                antioxidantes que fortalecen el sistema inmune y ayudan a gestionar el estrés.
              </p>
    
              <div class="tags">
                <p class="tag mt-10">Reishi · Adaptógenos</p>
              </div>
            </div>
          </a>
        </div>
      </section>
@endsection