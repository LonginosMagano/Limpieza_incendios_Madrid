# Plan SEO — Limpieza de Incendios Madrid (Comunidad de Madrid)

> **Ámbito EXCLUSIVO**: Comunidad de Madrid — Madrid capital (21 distritos),
> barrios y municipios. Ignoramos cualquier referencia del playbook a otras
> provincias/comunidades. Toda arquitectura, contenido y enlazado geográfico se
> circunscribe a Madrid.
>
> Documento derivado del *SEO Playbook Grupo Fénix*, adaptado punto por punto al
> estado real de esta web y convertido en microtareas priorizadas.

---

## 0. Variables de esta marca (rellenadas)

| Variable | Valor |
|---|---|
| `{{DOMINIO}}` | `https://limpiezadeincendiosmadrid.es` |
| `{{MARCA}}` | `Limpieza de Incendios Madrid` |
| `{{TELEFONO}}` | `+34 623 224 353` |
| `{{EMAIL}}` | `info@limpiezadeincendiosmadrid.es` |
| `{{KEYWORD}}` | `limpieza de incendios` |
| `{{SLUG_LOCAL}}` | `limpieza-incendios-{{poblacion}}` |
| `{{AUTOR}}` | `Javier Larreta` |
| `{{AUTOR_CARGO}}` | `CEO · Ingeniero Químico` |
| `{{AUTOR_SLUG}}` | `/equipo/javier-larreta/` |
| `{{MATRIZ}}` | `Grupo Fénix` |

> ✅ **Autor confirmado**: **Javier Larreta**, CEO e Ingeniero Químico — firma
> los artículos del blog. Su perfil (`Person` schema) irá en `/equipo/javier-larreta/`
> con `jobTitle` = "CEO", `hasCredential` = "Ingeniería Química", y será el `author`
> de todos los `Article`. Perfil de ingeniero químico = fuerte señal E-E-A-T para
> temas de descontaminación/toxicidad del hollín.

---

## 1. Diagnóstico del estado actual (auditoría)

**Arquitectura actual**: web de **una sola página** (`index.html`) + `contact.php`
+ `robots.txt` + `sitemap.xml`. Hosting con **PHP/Apache** (existe `contact.php`),
por lo que **`.htaccess` SÍ aplica** (no es GitHub Pages).

| Área | Estado | Nota |
|---|---|---|
| Home con contenido | 🟢 Bien | H1 correcto, ~1.000+ palabras, FAQ, secciones |
| Schema LocalBusiness | 🟡 Parcial | Falta `hasOfferCatalog` y `aggregateRating` |
| Schema FAQPage / Breadcrumb | 🟢 Presente | En home |
| Schema Organization + WebSite | 🔴 Falta | Obligatorio en Home |
| Landings de servicio | 🔴 No existen | 0 de 8 |
| Landings de municipio | 🔴 No existen | Los enlaces de "Zonas" van a `tel:` en vez de a páginas |
| Landings de distrito (Madrid capital) | 🔴 No existen | 0 de 21 |
| E-E-A-T (equipo/autor/byline) | 🔴 No existe | Diferenciador clave sin implementar |
| Blog + respuestas directas (AEO) | 🔴 No existe | Sin captación long-tail informacional |
| `llms.txt` | 🔴 No existe | — |
| `robots.txt` para bots IA | 🔴 No | No permite explícitamente GPTBot/ClaudeBot/etc. |
| `.htaccess` (301, HTTPS, headers, caché) | 🔴 No existe | Aplica por ser Apache |
| `sitemap.xml` | 🟡 Mínimo | Solo 1 URL (home), sin jerarquía |
| Páginas legales (`/privacidad/`, `/aviso-legal/`, `/cookies/`) | 🔴 Enlazadas pero inexistentes | Links rotos (404) |
| Perfil de autor enlazado en Article | 🔴 No | — |
| `og:image` real | 🟡 Riesgo | Apunta a `/assets/img/hero.jpg` que puede no existir (hero usa picsum) |
| Twitter Card completa | 🟡 Parcial | Falta `twitter:title`/`twitter:description`/`twitter:image` |
| Imágenes | 🔴 Placeholder | Usa `picsum.photos` externo; no WebP local, sin `width/height` |
| Fuentes | 🟡 Externas | Google Fonts (descarga bloqueante); playbook pide fallback/no-descarga |
| Enlazado interno | 🔴 Débil | "Zonas" no enlaza a landings; sin cross-linking geográfico |

**Conclusión**: la web tiene una **home sólida** pero le falta todo el **motor de
tráfico long-tail** (servicio × población), la **capa de confianza (E-E-A-T)** y
el **AEO** — que es justo lo que el playbook marca como diferencial.

---

## 2. Backlog de microtareas (priorizado)

Prioridad: **P0** = base imprescindible / arreglos rápidos · **P1** = motor de
tráfico · **P2** = capa de confianza y AEO · **P3** = rendimiento y pulido.

### 🔴 P0 — Base técnica y arreglos rápidos (1–2 días)

- [ ] **T-01** Crear `.htaccess` (Apache): forzar HTTPS, `www → no-www`, trailing
      slash, caché (1 año estáticos / 1 h HTML), Brotli+GZIP, headers de seguridad
      (HSTS, CSP, X-Frame-Options, X-Content-Type-Options, Referrer-Policy,
      Permissions-Policy) y bloqueo de `.git/.env/*.md/composer.*`.
- [ ] **T-02** Reescribir `robots.txt`: mantener `Allow: /`, **añadir bloque de
      bots IA** (GPTBot, ChatGPT-User, anthropic-ai, ClaudeBot, PerplexityBot,
      Applebot) y dejar el `Sitemap:`.
- [ ] **T-03** Crear **páginas legales** hoy rotas: `/aviso-legal/`,
      `/privacidad/`, `/cookies/` (con datos de la empresa). Evita 404 y da
      confianza legal (RGPD/LSSI).
- [ ] **T-04** Completar **Twitter Card** en `index.html` (`twitter:title`,
      `twitter:description`, `twitter:image`) y verificar que `og:image` apunta a
      una imagen real existente (crear `hero.webp` o corregir la ruta).
- [ ] **T-05** Añadir a la Home los schemas que faltan: **`Organization` +
      `WebSite`** (con `potentialAction` SearchAction opcional).
- [ ] **T-06** Enriquecer el `LocalBusiness` de la Home con `hasOfferCatalog`
      (los 8 servicios). **`aggregateRating`: en pausa por decisión del cliente
      ("de momento las dejamos")** — no se añade valoración al schema por ahora.

### 🟠 P1 — Motor de tráfico: landings servicio × Madrid (1–2 semanas)

- [ ] **T-07** Definir arquitectura de URLs definitiva y convención de slug
      (minúsculas, sin tildes, guiones; distritos con `madrid-` delante). Ver §3.
- [ ] **T-08** Crear plantilla base de **landing local** reutilizable (≥1.000
      palabras, ≥5 `<h2>`, FAQ propia, ≥20 enlaces internos, schema
      `LocalBusiness+Breadcrumb+FAQPage+HowTo`).
- [ ] **T-09** Crear **8 landings de servicio** (una por servicio, sufijo Madrid):
      hollín, olor a humo, descontaminación, láser, hielo seco, conductos,
      desescombro, naves/locales. Schema `Service + Breadcrumb`.
- [ ] **T-10** Crear **landings de municipio** para los 16 ya listados en "Zonas"
      (empezar por Madrid capital + 9 grandes del sur/corredor). Cada una con
      cuerpo único y FAQ no clonada.
- [ ] **T-11** **Sustituir los enlaces `tel:` de la sección "Zonas"** por enlaces
      a las landings de municipio creadas (hoy no enlazan a nada útil para SEO).
- [ ] **T-12** Crear **landings de distrito de Madrid capital** (21) en oleadas,
      empezando por los de mayor densidad/demanda (Centro, Salamanca, Tetuán,
      Chamberí, Carabanchel, Puente de Vallecas, Latina, Ciudad Lineal…).
- [ ] **T-13** Regenerar `sitemap.xml` con **todas las URLs** y `priority` /
      `changefreq` jerarquizados (Home 1.0 > servicios/municipios 0.8 > distritos
      0.6 > blog 0.5 > legales 0.2).

### 🟡 P2 — Capa de confianza (E-E-A-T) + AEO/GEO (1–2 semanas)

- [x] **T-14** Definir **autor real** — ✅ **Javier Larreta, CEO · Ingeniero
      Químico** (falta solo su foto para el perfil).
- [ ] **T-15** Crear índice `/equipo/` y **perfil de autor** en
      `/equipo/javier-larreta/` con schema `Person` (`jobTitle` = CEO,
      `hasCredential` = Ingeniería Química, `knowsAbout[]`, `worksFor` → Organization).
- [ ] **T-16** Montar **blog** (`/blog/`) con plantilla de post: respuesta directa
      de 40–60 palabras al inicio, byline visible bajo el H1, schema
      `Article (author=Person) + HowTo + FAQPage + Breadcrumb`.
- [ ] **T-17** Redactar **6 primeros posts** de alto valor AEO para Madrid (ver §4).
- [ ] **T-18** Crear **`/llms.txt`** en la raíz (quiénes, servicios, cobertura
      Madrid, FAQ, contacto, URLs clave).

### 🟢 P3 — Rendimiento / Core Web Vitals y pulido (continuo)

- [ ] **T-19** Sustituir imágenes `picsum.photos` por **WebP locales optimizadas**
      con `width`/`height` y `loading` (hero eager + `preload fetchpriority=high`;
      resto lazy). Fotos reales de antes/después.
- [ ] **T-20** Optimizar fuentes: `font-display:swap` + fallback con
      `size-adjust`/`ascent-override` (cero CLS), o autoalojar/eliminar Google
      Fonts para quitar la descarga bloqueante.
- [ ] **T-21** Añadir `min-height` + `contain:layout` en bloques que cargan tarde
      (slider antes/después, contadores) para anti-CLS.
- [ ] **T-22** Prefetch on-hover entre páginas una vez existan las landings.
- [ ] **T-23** Auditoría final: garantizar que **ninguna página tiene <3 enlaces
      internos entrantes** y validar todos los schemas (Rich Results Test).

---

## 3. Arquitectura de URLs propuesta (Madrid)

```
/                                             Home
/servicios/                                   Índice de servicios
  /limpieza-hollin-madrid/
  /eliminar-olor-humo-madrid/
  /descontaminacion-post-incendio-madrid/
  /limpieza-laser-madrid/
  /limpieza-hielo-seco-madrid/
  /limpieza-conductos-climatizacion-madrid/
  /desescombro-madrid/
  /limpieza-incendios-naves-locales-madrid/

/zonas/                                        Índice de cobertura
  /limpieza-incendios-madrid/                  (capital)
  /limpieza-incendios-alcala-de-henares/
  /limpieza-incendios-mostoles/
  /limpieza-incendios-getafe/
  /limpieza-incendios-leganes/
  /limpieza-incendios-fuenlabrada/
  /limpieza-incendios-alcorcon/
  /limpieza-incendios-torrejon-de-ardoz/
  /limpieza-incendios-parla/
  /limpieza-incendios-alcobendas/
  /limpieza-incendios-las-rozas/
  /limpieza-incendios-san-sebastian-de-los-reyes/
  /limpieza-incendios-pozuelo-de-alarcon/
  /limpieza-incendios-coslada/
  /limpieza-incendios-rivas-vaciamadrid/
  /limpieza-incendios-majadahonda/
  (2ª oleada: Collado Villalba, Aranjuez, Arganda del Rey, Boadilla del Monte,
   Tres Cantos, Valdemoro, Colmenar Viejo, Pinto, San Fernando de Henares…)

  Distritos de Madrid capital (prefijo madrid- para desambiguar):
  /limpieza-incendios-madrid-centro/
  /limpieza-incendios-madrid-salamanca/
  /limpieza-incendios-madrid-tetuan/
  /limpieza-incendios-madrid-chamberi/
  /limpieza-incendios-madrid-carabanchel/
  /limpieza-incendios-madrid-puente-de-vallecas/
  /limpieza-incendios-madrid-latina/
  /limpieza-incendios-madrid-ciudad-lineal/
  … (hasta los 21 distritos)

/blog/
/equipo/  ·  /equipo/{{autor-slug}}/
/aviso-legal/  ·  /privacidad/  ·  /cookies/
```

**Reglas de enlazado interno (§7 del playbook):**
- Cada landing de municipio enlaza a los **municipios cercanos** y a los
  **servicios** relevantes.
- Cada distrito enlaza a Madrid capital y a distritos colindantes.
- La sección "Zonas" de la Home enlaza a las landings (no a `tel:`).
- Ninguna página con <3 enlaces entrantes.

---

## 4. Blog inicial (AEO/GEO) — 6 posts para Madrid

Cada post: respuesta directa 40–60 palabras al inicio + `HowTo`/`FAQPage` +
byline de autor real.

1. **Qué hacer tras un incendio en casa: las primeras 72 horas** (Madrid).
2. **¿El seguro de hogar cubre la limpieza tras un incendio?** — coberturas y
   cómo se gestiona el parte en Madrid.
3. **Cómo eliminar el olor a humo de una vivienda** (ozono vs nebulización).
4. **Peligros del hollín para la salud** y por qué no debes limpiarlo tú.
5. **Limpieza post-incendio en comunidades de vecinos**: portales y escaleras.
6. **Recuperar una nave o local tras un incendio** minimizando la parada de
   actividad (hielo seco / láser).

---

## 5. Definition of Done (por landing)

Una landing se da por terminada cuando cumple:
- [ ] ≥1.000 palabras únicas (objetivo 1.200–1.500), ≥5 `<h2>`.
- [ ] H1 = keyword + zona, con `<em>` en la keyword.
- [ ] FAQ propia (no clonada literal de otra zona).
- [ ] ≥20 enlaces internos contextuales.
- [ ] `<title>` 30–60 chars, `meta description` 120–160, canonical correcto.
- [ ] Open Graph + Twitter Card + `og:image` propios.
- [ ] Schemas según tipo (§3 del playbook) validados en Rich Results Test.
- [ ] Dada de alta en `sitemap.xml` y enlazada desde ≥3 páginas.

---

## 5.bis Migración de URLs antiguas (Search Console) — HECHO

Search Console reportó **2.669 URLs únicas** con error en el dominio
`limpiezadeincendiomadrid.com` (404, error de servidor 5xx y "rastreada sin
indexar"). Todas pertenecen a un **sitio WordPress antiguo** organizado en 7
silos de categoría, todas páginas hijas por municipio/distrito:

| Silo antiguo | URLs | Acción |
|---|---|---|
| `/limpieza-incendios-madrid-2/…` | 536 | 301 → `/` |
| `/limpieza-por-incensios-madrid/…` (typo) | 522 | 301 → `/` |
| `/incendios-madrid/…` | 517 | 301 → `/` |
| `/limpieza-post-incendio-2/…` | 487 | 301 → `/` |
| `/limpieza-post-incendio/…` | 274 | 301 → `/` |
| `/limpieza-incendios-madrid/…` (solo hijas) | 195 | 301 → `/` |
| `/limpieza-de-incendio-madrid/…` | 138 | 301 → `/` |

Implementado en **`.htaccess`** con reglas por prefijo (no 2.669 reglas). Destino
provisional = home; cuando existan las landings de municipio/servicio (T-09/T-10),
se reapuntará cada silo a su landing específica para una migración aún más natural.

> ⚠️ **Incidencia de dominio pendiente de confirmar**: Search Console rastrea
> `limpiezadeincendiomadrid.com` (incendio **singular**, **.com**), pero el repo
> (`canonical`, `sitemap.xml`, `og:*`, `contact.php`) usa
> `limpiezadeincendiosmadrid.es` (incendios **plural**, **.es**). Hay que unificar
> el dominio canónico o los `canonical` estarán apuntando fuera del dominio real.

---

## 6. Riesgos / bloqueantes

- **Autor real (E-E-A-T)**: ✅ resuelto — Javier Larreta (falta su foto).
- **`aggregateRating`**: en pausa por decisión del cliente ("de momento las dejamos").
- **Dominio canónico (.com vs .es)**: pendiente de confirmar cuál es el definitivo.
- **Blog / color de títulos**: los títulos de los posts se ven del color del fondo
  (ilegibles). El template de blog no está en este repo → hay que localizar dónde
  vive el blog (WordPress .com u otra plataforma) para corregir el CSS.
- **Fotos antes/después**: hoy son placeholders `picsum`; se necesitan imágenes
  reales para credibilidad y para las WebP de T-19.
- **Hosting**: se asume Apache/PHP (por `contact.php`). Si migrase a GitHub
  Pages, `.htaccess` (301 y headers) dejaría de funcionar.

---

> Siguiente paso sugerido: ejecutar **P0 completo** (T-01 a T-06) en esta misma
> rama, ya que son cambios rápidos y de alto impacto que no dependen de datos del
> cliente.
