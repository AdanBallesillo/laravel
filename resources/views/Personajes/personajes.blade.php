@extends('layouts.app')

@section('titulo', 'Personajes — The Office Fan Page')

@section('contenido')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/stylepersonajes.css') }}">

   <main class="container">
      <!-- Hero pequeño -->
      <div class="row align-items-center mt-4">
        <div class="col-md-8">
          <h1 class="titulo-seccion">Galería de personajes</h1>
          <p class="text-muted">
            Explora tarjetas, descripciones, curiosidades y escenas icónicas.
          </p>
        </div>
        <div class="col-md-4 text-md-end">
          <span class="etiqueta">Fan Collection</span>
        </div>
      </div>

      <!-- Carousel con escenas -->
      <div
        id="carouselEscenas"
        class="carousel slide mt-3"
        data-bs-ride="carousel"
      >
        <div class="carousel-inner rounded-3 shadow-sm">
          <div class="carousel-item active">
            <img
              src="{{ asset('images/escena1.jpg') }}"
              class="d-block w-100"
              alt="Escena 1"
              style="height: 380px; object-fit: cover"
            />
          </div>
          <div class="carousel-item">
            <img
              src="{{ asset('images/escena2.jpg') }}"
              class="d-block w-100"
              alt="Escena 2"
              style="height: 380px; object-fit: cover"
            />
          </div>
          <div class="carousel-item">
            <img
              src="{{ asset('images/escena3.gif') }}"
              class="d-block w-100"
              alt="Escena 3"
              style="height: 380px; object-fit: cover"
            />
          </div>
          <div class="carousel-item">
            <img
              src="{{ asset('images/escena4.gif') }}"
              class="d-block w-100"
              alt="Escena 4"
              style="height: 380px; object-fit: cover"
            />
          </div>
        </div>
        <button
          class="carousel-control-prev"
          type="button"
          data-bs-target="#carouselEscenas"
          data-bs-slide="prev"
        >
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button
          class="carousel-control-next"
          type="button"
          data-bs-target="#carouselEscenas"
          data-bs-slide="next"
        >
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
      </div>

      <!-- Grid de personajes -->
      <section class="row mt-4 g-4">
        <!-- Michael -->
        <div class="col-sm-6 col-lg-3">
          <div class="card tarjeta-personaje shadow-sm">
            <img
              src="{{ asset('images/michael.png') }}"
              class="card-img-top"
              alt="Michael Scott"
            />
            <div class="card-body">
              <h5 class="card-title">Michael Scott</h5>
              <p class="card-text text-muted small">
                "World's Best Boss" — Director regional.
              </p>
              <div class="d-flex justify-content-between">
                <button
                  class="btn btn-primary btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#modalMichael"
                >
                  Ver ficha
                </button>
                <a href="#" class="btn btn-outline-secondary btn-sm">Fan art</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Dwight -->
        <div class="col-sm-6 col-lg-3">
          <div class="card tarjeta-personaje shadow-sm">
            <img
              src="{{ asset('images/dwight.jpg') }}"
              class="card-img-top"
              alt="Dwight Schrute"
            />
            <div class="card-body">
              <h5 class="card-title">Dwight Schrute</h5>
              <p class="card-text text-muted small">
                Asistente (del gerente regional) y granjero de remolachas.
              </p>
              <div class="d-flex justify-content-between">
                <button
                  class="btn btn-primary btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#modalDwight"
                >
                  Ver ficha
                </button>
                <a href="#" class="btn btn-outline-secondary btn-sm">Fan art</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Jim -->
        <div class="col-sm-6 col-lg-3">
          <div class="card tarjeta-personaje shadow-sm">
            <img src="{{ asset('images/jim.jpg') }}" class="card-img-top" alt="Jim Halpert" />
            <div class="card-body">
              <h5 class="card-title">Jim Halpert</h5>
              <p class="card-text text-muted small">
                El rey de las bromas y el romance con Pam.
              </p>
              <div class="d-flex justify-content-between">
                <button
                  class="btn btn-primary btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#modalJim"
                >
                  Ver ficha
                </button>
                <a href="#" class="btn btn-outline-secondary btn-sm">Fan art</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Pam -->
        <div class="col-sm-6 col-lg-3">
          <div class="card tarjeta-personaje shadow-sm">
            <img src="{{ asset('images/pam.jpg') }}" class="card-img-top" alt="Pam Beesly" />
            <div class="card-body">
              <h5 class="card-title">Pam Beesly</h5>
              <p class="card-text text-muted small">
                Recepcionista, luego artista y esposa de Jim.
              </p>
              <div class="d-flex justify-content-between">
                <button
                  class="btn btn-primary btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#modalPam"
                >
                  Ver ficha
                </button>
                <a href="#" class="btn btn-outline-secondary btn-sm">Fan art</a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="card tarjeta-personaje shadow-sm">
            <img src="{{ asset('images/angela.jpeg') }}" class="card-img-top" alt="Angela" />
            <div class="card-body">
              <h5 class="card-title">Angela Martin</h5>
              <p class="card-text text-muted small">
                Amante de los gatos y de las reglas.
              </p>
              <div class="d-flex justify-content-between">
                <button
                  class="btn btn-primary btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#modalAngela"
                >
                  Ver ficha
                </button>
                <a href="#" class="btn btn-outline-secondary btn-sm">Fan art</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-lg-3">
          <div class="card tarjeta-personaje shadow-sm">
            <img src="{{ asset('images/stanley.jpg') }}" class="card-img-top" alt="Stanley" />
            <div class="card-body">
              <h5 class="card-title">Stanley Hudson</h5>
              <p class="card-text text-muted small">
                Maestro del desinterés y crucigramas.
              </p>
              <div class="d-flex justify-content-between">
                <button
                  class="btn btn-primary btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#modalStanley"
                >
                  Ver ficha
                </button>
                <a href="#" class="btn btn-outline-secondary btn-sm">Fan art</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-lg-3">
          <div class="card tarjeta-personaje shadow-sm">
            <img src="{{ asset('images/creed.jpeg') }}" class="card-img-top" alt="Creed" />
            <div class="card-body">
              <h5 class="card-title">Creed Bratton</h5>
              <p class="card-text text-muted small">
                excéntrico y misterioso personaje.
              </p>
              <div class="d-flex justify-content-between">
                <button
                  class="btn btn-primary btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#modalCreed"
                >
                  Ver ficha
                </button>
                <a href="#" class="btn btn-outline-secondary btn-sm">Fan art</a>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Sección trivia -->
      <section class="mt-5 fondo-amarillo">
        <div class="row align-items-center">
          <div class="col-md-8">
            <h3>Trivia rápida</h3>
            <ul>
              <li>
                La versión US se basa en la versión británica creada por Ricky
                Gervais y Stephen Merchant.
              </li>
              <li>
                Steve Carell (Michael) casi no regresa tras su salida — la serie
                siguió con varios reemplazos.
              </li>
              <li>
                El episodio "Dinner Party" es considerado uno de los mejores por
                su incomodidad perfecta.
              </li>
            </ul>
          </div>
          <div class="col-md-4 text-md-end">
            <img src="{{ asset('images/mike.jpeg') }}" alt="sticker" style="max-width: 140px" />
          </div>
        </div>
      </section>

      
    </main>
    <!-- 
MODALES DE PERSONAJES
 -->
    <!-- MICHAEL SCOTT -->
    <div class="modal fade" id="modalMichael" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content fondo-modal">
          <div class="modal-header">
            <h5 class="modal-title">Michael Scott</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
            ></button>
          </div>
          <div class="modal-body text-center">
            <img
              src="{{ asset('images/michael.png') }}"
              class="img-fluid mb-3 rounded"
              alt="Michael Scott"
            />
            <p>
              <strong>Director Regional</strong> de Dunder Mifflin Scranton.
              Michael es un jefe bien intencionado, pero totalmente inapropiado
              y despistado. Famoso por frases como “That’s what she said”.
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- DWIGHT -->
    <div class="modal fade" id="modalDwight" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content fondo-modal">
          <div class="modal-header">
            <h5 class="modal-title">Dwight Schrute</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
            ></button>
          </div>
          <div class="modal-body text-center">
            <img
              src="{{ asset('images/dwight.jpg') }}"
              class="img-fluid mb-3 rounded"
              alt="Dwight Schrute"
            />
            <p>
              <strong>Asistente del Director Regional</strong>. Agricultor de
              remolachas, amante del orden, del karate y de las reglas. Vive
              para impresionar a Michael y derrotar a Jim.
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- JIM -->
    <div class="modal fade" id="modalJim" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content fondo-modal">
          <div class="modal-header">
            <h5 class="modal-title">Jim Halpert</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
            ></button>
          </div>
          <div class="modal-body text-center">
            <img
              src="{{ asset('images/jim.jpg') }}"
              class="img-fluid mb-3 rounded"
              alt="Jim Halpert"
            />
            <p>
              Vendedor carismático y bromista. Conocido por sus bromas a Dwight
              y su historia de amor con Pam. Representa el “tipo normal” entre
              tanto caos.
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- PAM -->
    <div class="modal fade" id="modalPam" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content fondo-modal">
          <div class="modal-header">
            <h5 class="modal-title">Pam Beesly</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
            ></button>
          </div>
          <div class="modal-body text-center">
            <img
              src="{{ asset('images/pam.jpg') }}"
              class="img-fluid mb-3 rounded"
              alt="Pam Beesly"
            />
            <p>
              Recepcionista amable, creativa y soñadora. Enamorada de Jim, y con
              el tiempo descubre su pasión por el arte y la autoexpresión.
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- ANGELA -->
    <div class="modal fade" id="modalAngela" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content fondo-modal">
          <div class="modal-header">
            <h5 class="modal-title">Angela Martin</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
            ></button>
          </div>
          <div class="modal-body text-center">
            <img
              src="{{ asset('images/angela.jpeg') }}"
              class="img-fluid mb-3 rounded"
              alt="Angela Martin"
            />
            <p>
              Contadora estricta, amante de los gatos y los juicios morales.
              Aunque seria, tiene una vida sentimental bastante... complicada.
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- STANLEY -->
    <div class="modal fade" id="modalStanley" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content fondo-modal">
          <div class="modal-header">
            <h5 class="modal-title">Stanley Hudson</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
            ></button>
          </div>
          <div class="modal-body text-center">
            <img
              src="{{ asset('images/stanley.jpg') }}"
              class="img-fluid mb-3 rounded"
              alt="Stanley Hudson"
            />
            <p>
              Empleado veterano que solo vive para el retiro. Siempre con su
              crucigrama en mano y una frase sarcástica lista para Michael.
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- CREED -->
    <div class="modal fade" id="modalCreed" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content fondo-modal">
          <div class="modal-header">
            <h5 class="modal-title">Creed Bratton</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
            ></button>
          </div>
          <div class="modal-body text-center">
            <img
              src="{{ asset('images/creed.jpeg') }}"
              class="img-fluid mb-3 rounded"
              alt="Creed Bratton"
            />
            <p>
              Un misterio andante. Nadie sabe exactamente qué hace en la oficina
              ni cómo llegó ahí. Cada frase suya es una joya del absurdo.
            </p>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@endsection
