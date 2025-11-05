@extends('layouts.app')

@section('titulo', 'Inicio — The Office Fan Page')

@section('contenido')
   <section class="portada-principal">
      <div class="caja-hero">
        <h1 class="titulo-hero">
          Bienvenid@ a la Fan Page de <span class="resaltar">The Office</span>
        </h1>
        <p class="subtitulo-hero">
          Humor incómodo, oficinas, bromas épicas y muchas tazas de café
        </p>
        <div class="botones-hero">
          <a class="boton-principal" href="{{ route('personajes') }}">Ver personajes</a>
          <a class="boton-secundario" href="#momentos">Momentos épicos</a>
        </div>
      </div>
    </section>

    <!-- Sección Sobre la serie -->
    <section class="seccion-blanca">
      <div class="contenido-ancho">
        <h2>Sobre la serie</h2>
        <p class="texto-centrado">
          The Office (US) narra la vida de los empleados de Dunder Mifflin en
          Scranton. Su formato mockumentary y el desarrollo de personajes tan
          únicos la volvieron un clásico.
        </p>

        <div class="cards-info">
          <article class="tarjeta">
            <img src="{{ asset('images/elenco.jpeg') }}" alt="Elenco" />
            <h3>Un elenco inolvidable</h3>
            <p>
              Michael, Dwight, Jim, Pam, Angela, Stanley… cada personaje aporta
              algo único y memorable.
            </p>
          </article>

          <article class="tarjeta">
            <img src="{{ asset('images/elenco2.jpg') }}" alt="Momentos" />
            <h3>Humor incómodo</h3>
            <p>
              El poder del silencio y la mirada a cámara: comedia que nace de lo
              cotidiano.
            </p>
          </article>

          <article class="tarjeta">
            <img src="{{ asset('images/elenco3.jpg') }}" alt="Oficina" />
            <h3>Formato documental</h3>
            <p>
              Falso documental que hace al espectador cómplice de situaciones
              hilarantes.
            </p>
          </article>
        </div>
      </div>
    </section>

    <!-- Frases icónicas -->
    <section class="frases-icónicas">
      <div class="contenido-ancho">
        <h2>Frases que no olvidarás</h2>
        <div class="rejilla-frases">
          <div class="frase-caja">
            <blockquote>“Eso dijo ella”</blockquote>
            <cite>— Michael Scott</cite>
          </div>
          <div class="frase-caja">
            <blockquote>
              “Hoy me desperté decidido a hacer una cosa: ganar.”
            </blockquote>
            <cite>— Dwight</cite>
          </div>
          <div class="frase-caja">
            <blockquote>
              “Soy madrugador y noctámbulo. Entonces, soy sabio y tengo
              gusanos.”
            </blockquote>
            <cite>— Michael Scott</cite>
          </div>
          <div class="frase-caja">
            <blockquote>“Soy Kelly Kapoor, The Business B * Tch”</blockquote>
            <cite>— Kelly Kapoor</cite>
          </div>
        </div>
      </div>
    </section>

    <!-- Momentos memorables -->
    <section id="momentos" class="mini-galeria seccion-blanca">
      <div class="contenido-ancho">
        <h2>Momentos memorables</h2>
        <div class="rejilla-mini">
          <img src="{{asset('images/michaeldwight.jpg')}}" alt="Michael y Dwight" />
          <img src="{{ asset('images/nodios.gif') }}" alt="Michael gif" />
          <img src="{{ asset('images/dwightversion.gif') }}" alt="Dwight gif" />
          <img src="{{ asset('images/pamjim.jpg') }}" alt="Pam y Jim" />
          <img src="{{ asset('images/juntas.jpg') }}" alt="Conference Room" />
          <img src="{{ asset('images/oficina.jpg') }}" alt="Oficina interior" />
        </div>
      </div>
    </section>

    <!-- Mini sección de fans -->
    <section class="seccion-amarilla">
      <div class="contenido-ancho">
        <h2>Únete al club de fans</h2>
        <p>
          Suscríbete para recibir trivia, memes y noticias sobre Dunder Mifflin.
        </p>
        <form
          class="form-suscripcion"
          action="#"
          method="post"
          onsubmit="alert('¡Gracias por suscribirte!'); return false;"
        >
          <input
            class="campo-texto"
            type="email"
            placeholder="Tu correo electrónico"
            required
          />
          <button class="boton-oscuro" type="submit">Suscribir</button>
        </form>
      </div>
    </section>

@endsection