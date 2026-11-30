<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#28251f">
    <meta name="description" content="Mr. Yuri, restaurante y tradición. Un lugar para compartir y disfrutar nuestros platos tradicionales.">
    <meta name="robots" content="index, follow">
    <title>Mr. Yuri | Restaurante y tradición</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css'])
</head>
<body class="public-home">
    <header class="public-header">
        <a class="public-brand" href="{{ url('/') }}" aria-label="Mr. Yuri, inicio">
            <img src="{{ asset('favicon.svg') }}" alt="" width="44" height="44">
            <span>
                <strong>Mr. Yuri</strong>
                <small>Restaurante &amp; tradición</small>
            </span>
        </a>

        <nav class="public-nav" aria-label="Navegación principal">
            <a href="#especialidades" class="public-nav-link">Especialidades</a>
            <a href="#experiencia" class="public-nav-link">Nuestra tradición</a>
            @auth
                <a class="public-login" href="{{ route('dashboard') }}">Ir al panel →</a>
            @else
                <a class="public-login" href="{{ route('login') }}">Acceso del personal</a>
            @endauth
        </nav>
    </header>

    <main>
        <section class="public-hero" aria-labelledby="hero-title">
            <div class="public-hero-copy">
                <div class="public-badge-pill">
                    <span class="public-badge-dot" aria-hidden="true"></span>
                    <span>Restaurante &amp; tradición peruana</span>
                </div>

                <h1 id="hero-title">Un lugar para compartir el verdadero <span>sabor tradicional.</span></h1>

                <p>
                    Bienvenido a <strong>Mr. Yuri</strong>. Nos alegra recibirte en un espacio cálido pensado para disfrutar en familia o con amigos, con platos servidos al instante y preparados al gusto de cada comensal.
                </p>

                <div class="public-hero-actions">
                    @auth
                        <a class="public-cta" href="{{ route('dashboard') }}">
                            <span>Entrar al sistema</span>
                            <span aria-hidden="true">→</span>
                        </a>
                    @else
                        <a class="public-cta" href="{{ route('login') }}">
                            <span>Acceso para el equipo</span>
                            <span aria-hidden="true">→</span>
                        </a>
                    @endauth
                    <a class="public-cta-secondary" href="#especialidades">Ver especialidades</a>
                </div>

                <div class="public-highlights" aria-label="Atributos del restaurante">
                    <div class="public-highlight-item">
                        <strong>100% al gusto</strong>
                        <span>Elige los ingredientes de tu Mixto</span>
                    </div>
                    <div class="public-highlight-divider" aria-hidden="true"></div>
                    <div class="public-highlight-item">
                        <strong>Salón y Delivery</strong>
                        <span>Atención en mesa o en tarrina para llevar</span>
                    </div>
                    <div class="public-highlight-divider" aria-hidden="true"></div>
                    <div class="public-highlight-item">
                        <strong>Atención ágil</strong>
                        <span>Servicio coordinado en tiempo real</span>
                    </div>
                </div>
            </div>

            <div class="public-hero-visual">
                <figure class="public-hero-frame">
                    <img
                        src="{{ asset('images/restaurant-table.jpg') }}"
                        alt="Mesa servida en el restaurante Mr. Yuri con platos tradicionales para compartir"
                        class="public-hero-photo"
                        loading="eager"
                    >
                    <figcaption class="public-hero-overlay">
                        <div class="public-overlay-tag">Plato bandera de la casa</div>
                        <div class="public-overlay-title">El Auténtico Mixto Mr. Yuri</div>
                        <p class="public-overlay-desc">
                            Ceviche · Chanfaina · Mondongo · Tallarines · Arroz · Tollito · Camote · Cancha
                        </p>
                    </figcaption>
                </figure>

                <div class="public-floating-card public-floating-top" aria-hidden="true">
                    <span class="public-floating-icon">🍽️</span>
                    <div>
                        <strong>Receta Tradicional</strong>
                        <small>Servido fresco todos los días</small>
                    </div>
                </div>

                <div class="public-floating-card public-floating-bottom" aria-hidden="true">
                    <span class="public-floating-icon">🥡</span>
                    <div>
                        <strong>En mesa o para llevar</strong>
                        <small>Disponible con tarrina de delivery</small>
                    </div>
                </div>
            </div>
        </section>

        <section id="especialidades" class="public-specialties" aria-labelledby="specialties-title">
            <div class="public-section-head">
                <p class="public-eyebrow">Sabores de la casa</p>
                <h2 id="specialties-title">Lo que hace único a Mr. Yuri</h2>
                <p>Preparaciones con identidad propia, porciones generosas y la libertad de armar tu plato exactamente como más te gusta.</p>
            </div>

            <div class="public-cards-grid">
                <article class="public-feature-card public-feature-card-featured">
                    <div class="public-card-top">
                        <span class="public-card-icon">🍲</span>
                        <span class="public-card-badge">Especialidad Principal</span>
                    </div>
                    <h3>El Mixto a tu Medida</h3>
                    <p>Nuestro plato estrella combina los sabores más queridos de nuestra cocina tradicional. Tú eliges la porción y qué ingredientes incluir:</p>
                    <ul class="public-ingredient-tags" aria-label="Ingredientes del Mixto">
                        <li>Arroz</li>
                        <li>Tallarines</li>
                        <li>Ceviche</li>
                        <li>Chanfaina</li>
                        <li>Mondongo</li>
                        <li>Tollito</li>
                        <li>Camote</li>
                        <li>Cancha</li>
                    </ul>
                </article>

                <article class="public-feature-card">
                    <div class="public-card-top">
                        <span class="public-card-icon">🥤</span>
                        <span class="public-card-badge">Bebidas Frías</span>
                    </div>
                    <h3>Clarito Tradicional y Refrescos</h3>
                    <p>El acompañamiento ideal para un buen Mixto: nuestro clásico <strong>Clarito</strong> bien fresco o gaseosas heladas servidas al instante en tu mesa.</p>
                    <div class="public-card-footer-note">Frescura garantizada en cada servicio</div>
                </article>

                <article class="public-feature-card">
                    <div class="public-card-top">
                        <span class="public-card-icon">☕</span>
                        <span class="public-card-badge">Para Compartir</span>
                    </div>
                    <h3>Bebidas Calientes y Para Llevar</h3>
                    <p>Disfruta de infusiones calientes después de comer o solicita tu pedido en modalidad <strong>Delivery con tarrina</strong> lista para llevar a casa.</p>
                    <div class="public-card-footer-note">Atención cordial en salón interior y exterior</div>
                </article>
            </div>
        </section>

        <section id="experiencia" class="public-welcome" aria-labelledby="welcome-title">
            <div class="public-welcome-box">
                <div class="public-welcome-content">
                    <p class="public-eyebrow">Mr. Yuri · Restaurante y tradición</p>
                    <h2 id="welcome-title">Tradición, orden y buena atención en cada mesa</h2>
                    <p>
                        En <strong>Mr. Yuri</strong> combinamos la sazón de siempre con un sistema de atención moderno que conecta a nuestros meseros y cocina en tiempo real, logrando que cada pedido llegue rápido, caliente y tal como lo pediste.
                    </p>
                    <div class="public-pillars">
                        <div class="public-pillar">
                            <strong>01. Atención por mesa</strong>
                            <span>Salón interior y exterior organizados al instante.</span>
                        </div>
                        <div class="public-pillar">
                            <strong>02. Platos personalizados</strong>
                            <span>Cada Mixto respeta la combinación que prefiere el cliente.</span>
                        </div>
                        <div class="public-pillar">
                            <strong>03. Servicio rápido</strong>
                            <span>Comunicación directa entre salón, cocina y caja.</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="public-footer">
        <div class="public-footer-brand">
            <img src="{{ asset('favicon.svg') }}" alt="" width="32" height="32">
            <span><strong>Mr. Yuri</strong> · Restaurante &amp; tradición</span>
        </div>
        <span>© {{ date('Y') }} Mr. Yuri. Todos los derechos reservados.</span>
    </footer>
</body>
</html>
