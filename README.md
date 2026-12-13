# Nukeen India — Plataforma web i gestió de reserves

Projecte final per al mòdul **0613 Desenvolupament web en entorn servidor** (2n de DAW), Institut Rafael Campalans.  
Documentació corresponent a l'entrega del **Sprint 2** (mòdul de taules, franges horàries i reserves), que integra també totes les funcionalitats desenvolupades durant el **Sprint 1** (arquitectura base, gestió d'usuaris i carta).

---

## Índex
1. [Descripció del projecte](#descripció-del-projecte)
2. [Stack tecnològic](#stack-tecnològic)
3. [Estructura de la base de dades i disseny](#estructura-de-la-base-de-dades-i-disseny)
4. [Guia d'instal·lació local](#guia-dinstallació-local)
5. [Desplegament al servidor Isard](#desplegament-al-servidor-isard)
6. [Credencials i dades de prova](#credencials-i-dades-de-prova)
7. [Funcionalitats per perfil d'usuari](#funcionalitats-per-perfil-dusuari)
8. [Arquitectura de reserves i disponibilitat](#arquitectura-de-reserves-i-disponibilitat)
9. [Particularitats tècniques del codi](#particularitats-tècniques-del-codi)
10. [Bateria de proves](#bateria-de-proves)
11. [Limitacions actuals i millores futures](#limitacions-actuals-i-millores-futures)

---

## Descripció del projecte

**Nukeen India** és una aplicació web desenvolupada a mida per a un restaurant especialitzat en gastronomia tradicional i contemporània de l'Índia. El sistema cobreix tant la part pública per als comensals com el panell de control intern.

Les capacitats principals es divideixen segons el perfil:
* **Visitants anònims:** Poden explorar la informació del local, consultar la carta completa amb els seus al·lèrgens i formalitzar una reserva de taula sense necessitat de registrar-se.
* **Clients registrats:** Disposen d'un compte personal per iniciar sessió, actualitzar les seves dades de contacte i agilitzar el procés de reserva amb les dades carregades automàticament.
* **Administració:** Control total sobre el catàleg gastronòmic (categories i plats), gestió d'usuaris, configuració de la sala (taules), planificació de torns de servei i definició del dia de descans setmanal.

---

## Stack tecnològic

* **Backend:** PHP 8.2 amb el framework **Laravel 12**.
* **Base de dades:** MySQL / MariaDB (entorn XAMPP, configurat al port `3307`).
* **Sistema d'autenticació:** Laravel Breeze basat en plantilles Blade.
* **Frontend i estils:** Tailwind CSS empaquetat mitjançant Vite.
* **Configuració regional:** Zona horària establerta a `Europe/Madrid` dins de `config/app.php`.

---

## Estructura de la base de dades i disseny

### Taules implementades al Sprint 1
* `restaurants`: Emmagatzema la fitxa del local (`name`, `cuisine_type`, `description`, `address`, `phone`, `email`, `opening_hours` i `closing_day`). Conté un únic registre.
* `users`: Gestiona tant clients com administradors (`name`, `lastname`, `email`, `phone`, `role`, `password`). Relació `1:N` amb `reservations`.
* `categories`: Agrupacions de la carta (`name`, `description`, `sort_order`). Relació `1:N` amb `dishes`.
* `dishes`: Plats del restaurant (`category_id`, `name`, `description`, `price`, `image`). Relació `N:1` amb `categories` i `N:M` amb `allergens`.
* `allergens`: Llistat d'al·lèrgens alimentaris (`name`, `icon`). Relació `N:M` amb `dishes`.
* `allergen_dish`: Taula intermèdia (`allergen_id`, `dish_id`).

### Taules incorporades al Sprint 2
* `tables`: Inventari de taules físiques (`name` únic, `location`, `min_capacity`, `max_capacity`, `is_enabled`). Relació `1:N` amb `reservations`.
* `shifts`: Franges horàries de servei (`name`, `start_time`, `duration_minutes`, `is_enabled`). Relació `1:N` amb `reservations`.
* `reservations`: Registre de reserves (`locator` únic, `table_id`, `shift_id`, `user_id`, `date`, `starts_at`, `ends_at`, `guests`, `name`, `lastname`, `email`, `phone`, `status`). Relació `N:1` amb `tables`, `shifts` i `users`.

> **Nota sobre el descans setmanal:** A la taula `restaurants` s'ha afegit el camp `closing_day` (`tinyint`), que segueix l'estàndard ISO-8601 (`1` per a dilluns fins a `7` per a diumenge). Si el valor és `NULL`, s'interpreta que el restaurant obre cada dia.

### Justificació de les decisions tècniques

**Fase 1 (Base i Carta):**
1. **Taula única d'usuaris:** Com que administradors i clients comparteixen exactament els mateixos camps personals, s'han unificat a `users` diferenciant-los pel camp `role` (`admin` o `client`).
2. **Relació molts a molts per als al·lèrgens:** En lloc d'omplir la taula de plats amb columnes booleanes, una relació `N:M` permet assignar múltiples al·lèrgens a cada plat i afegir-ne de nous en el futur sense alterar l'esquema de la base de dades.
3. **Precisió decimal en preus:** S'utilitza `decimal(6,2)` en comptes de `float` per garantir l'exactitud matemàtica i evitar desviacions per arrodoniment.
4. **Integritat en cascada:** Esborrar una categoria elimina en cascada els seus plats; eliminar un plat o un al·lergen neteja automàticament les seves associacions a `allergen_dish`.
5. **Informació del local dinàmica:** Les dades de contacte i horaris resideixen a la base de dades i no al fitxer `.env` perquè l'administrador les pugui modificar des de la interfície web.

**Fase 2 (Taules, Torns i Reserves):**
1. **Rang de capacitat per taula:** Definir `min_capacity` i `max_capacity` evita que una reserva de dues persones bloquegi una taula gran de vuit comensals si n'hi ha de més petites disponibles.
2. **Torns per hora d'inici i durada:** Desar `start_time` i `duration_minutes` (en lloc d'una hora de finalització fixa) evita problemes de càlcul quan un torn creua la mitjanit (per exemple, de `23:00` a `01:00`, on l'hora de fi seria numèricament inferior a la d'inici).
3. **Marques de temps completes (`datetime`):** Els camps `starts_at` i `ends_at` de les reserves guarden la data i l'hora exactes (vegeu l'apartat de *Particularitats tècniques*).
4. **Codis localitzadors segurs:** Les URL públiques de consulta fan servir un codi alfanumèric aleatori de 8 caràcters en lloc de l'`id` autoincremental, impedint que ningú pugui consultar reserves d'altres clients provant números correlatius.
5. **Protecció de l'històric (`restrictOnDelete` i deshabilitació):** No es permet esborrar taules ni torns que ja tinguin reserves vinculades. En el seu lloc, el sistema ofereix la opció de marcar-los com a deshabilitats (`is_enabled = false`) per deixar d'oferir-los sense trencar registres antics.
6. **Persistència de reserves en esborrar comptes (`nullOnDelete`):** El camp `user_id` accepta valors nuls. Això permet reserves de visitants sense compte i conserva les reserves d'un client encara que aquest decideixi donar de baixa el seu perfil.
7. **Estats de reserva:** Les cancel·lacions canvien l'estat `status` (`confirmed` / `cancelled`) en comptes d'eliminar la fila de la base de dades.

---

## Guia d'instal·lació local

### Requisits previs
* PHP 8.2 o superior (amb l'extensió `zip` habilitada).
* Composer.
* Servidor MySQL o MariaDB (ex. XAMPP configurat al port `3307`).
* Node.js i npm (només necessaris si es volen modificar i recompilar els estils).
* Git.

### Passos per posar en marxa el projecte

1. **Descarregar el repositori:**
   ```bash
   git clone https://github.com/EricAlmodovar/Nukeen-India.git
   cd Nukeen-India
   ```

2. **Instal·lar les dependències de Laravel:**
   ```bash
   composer install
   ```

3. **Configurar l'entorn:**
   Duplica el fitxer d'exemple i ajusta els paràmetres de connexió (atenent al port `3307`):
   ```bash
   copy .env.example .env
   ```
   Dins del fitxer `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3307
   DB_DATABASE=restaurant
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Preparar la base de dades:**
   Crea una base de dades buida anomenada `restaurant` amb el cotejament `utf8mb4_unicode_ci`.

5. **Generar la clau de seguretat i l'enllaç simbòlic per a imatges:**
   ```bash
   php artisan key:generate
   php artisan storage:link
   ```

6. **Carregar l'estructura i les dades inicials:**
   Pots triar qualsevol d'aquestes dues vies equivalents:
   * **Opció A (Importació SQL directa del lliurament):**
     ```bash
     C:\xampp\mysql\bin\mysql.exe -u root --port=3307 restaurant -e "source database/restaurant.sql"
     ```
   * **Opció B (Migracions i seeders de Laravel):**
     ```bash
     php artisan migrate:fresh --seed
     ```

7. **Compilació d'assets (Opcional):**
   Els fitxers compilats ja s'inclouen a `public/build`. Si fas canvis a les vistes o al CSS, executa:
   ```bash
   npm install
   npm run build
   ```

---

## Desplegament al servidor Isard

Per executar l'aplicació a la màquina virtual Isard (Windows 10 amb XAMPP), s'aixeca el servidor integrat de Laravel escoltant a la interfície de xarxa (port `80` o `8000` segons la configuració de la màquina):

```bash
php artisan serve --host=192.168.10.170 --port=80
```
*(Nota: Si s'executa al port 8000 de forma genèrica, s'utilitza `--host=0.0.0.0 --port=8000`).*

**Aspectes clau per al funcionament en xarxa:**
* El servei MySQL de XAMPP (port `3307`) ha d'estar actiu.
* El tallafocs de Windows ha de tenir una regla d'entrada permesa per al port utilitzat:
  ```bash
  netsh advfirewall firewall add rule name="Laravel Web" dir=in action=allow protocol=TCP localport=80
  ```
* **Estils en producció:** Cal servir sempre els estils compilats de `public/build`. No s'ha de deixar obert `npm run dev`, ja que Vite només escolta a `localhost` i la resta d'equips de l'aula veurien la web sense format. Si existeix el fitxer `public/hot`, cal esborrar-lo.

---

## Credencials i dades de prova

**URL d'accés des de la xarxa local (`campalans1`):** `http://192.168.10.170:80` (o `http://IP_ISARD:8000`).

### Comptes d'usuari preconfigurats

| Perfil | Correu electrònic | Contrasenya |
| :--- | :--- | :--- |
| **Administrador** | `admin@restaurant.test` | `Admin1234` (o `admin1234` segons seeder) |
| **Client** | `laura@example.test` / `maria@example.test` | `Client1234` (o `client1234` segons seeder) |

### Configuració inicial de sala i torns (Seeders)

El restaurant té assignat `closing_day = 1` (tanca els **dilluns**).

| Taula | Zona | Capacitat (mín–màx) |
| :--- | :--- | :--- |
| T1 | Window | 1 – 2 persones |
| T2 | Main room | 2 – 4 persones |
| T3 | Main room | 2 – 4 persones |
| T4 | Main room | 4 – 6 persones |
| T5 | Terrace | 6 – 8 persones |

| Torn | Franja horària | Estat inicial |
| :--- | :--- | :--- |
| Lunch 1 | 13:00 – 14:30 | Actiu |
| Lunch 2 | 14:30 – 16:00 | Actiu |
| Dinner 1 | 20:00 – 21:30 | Actiu |
| Dinner 2 | 21:30 – 23:00 | Actiu |
| Late dinner | 23:00 – 01:00 (+1 dia) | Actiu |
| Old dinner | 21:00 – 22:30 | **Deshabilitat** |

> *El torn **Old dinner** es deixa desactivat expressament perquè se solapa amb Dinner 1 i Dinner 2, permetent verificar que el sistema impedeix oferir-lo o reactivar-lo.*

---

## Funcionalitats per perfil d'usuari

### 1. Zona pública (sense autenticació)
* **Portada:** Presentació de **Nukeen India** amb la seva proposta gastronòmica índia, ubicació, dades de contacte i horaris d'obertura.
* **Carta digital (`/menu`):** Plats agrupats per categories ordenades (`sort_order`), mostrant descripció, preu, al·lèrgens associats i fotografia. Les categories sense plats queden ocultes automàticament.
* **Assistent de reserves en 2 passos (`/reservations/new`):**
  * *Pas 1 (Disponibilitat):* Selecció de dia, torn i nombre de comensals. Si no hi ha lloc, s'informa del motiu exacte (dia de tancament, torn inactiu, torn ja iniciat o aforament complet).
  * *Pas 2 (Confirmació):* Resum de la reserva i formulari de contacte (nom, cognoms, email i telèfon opcional). Les dades del pas 1 es mantenen a la sessió; accedir directament a `/reservations/confirm` redirigeix a l'inici del procés.
* **Comprovant de reserva (`/reservations/{locator}`):** Mostra tots els detalls de la reserva confirmada mitjançant el seu codi localitzador. Si el codi no existeix, retorna un error `404`.

### 2. Àrea de clients
* **Registre i accés:** Formulari d'alta (assigna el rol `client` de manera interna i segura) i gestió de sessió amb Laravel Breeze.
* **Gestió del perfil:** Permet modificar nom, cognoms, correu electrònic i telèfon.
* **Reserves ràpides:** En iniciar una reserva amb la sessió oberta, les dades personals s'emplenen automàticament al segon pas.

### 3. Panell d'administració (`/admin`)
Protegit pel middleware `AdminMiddleware` (redirigeix al login si no hi ha sessió i retorna `403` si l'usuari és un client).
* **Categories:** Gestió completa (CRUD) amb validació de nom únic i ordre de visualització.
* **Plats:** Gestió completa (CRUD) amb assignació de categoria, selecció múltiple d'al·lèrgens i pujada d'imatges (eliminant automàticament els fitxers antics del disc en actualitzar o esborrar).
* **Usuaris:** Administració de comptes, canvi de rols i restabliment opcional de contrasenyes (amb protecció per evitar que un administrador s'esborri a si mateix).
* **Taules:** Creació i edició d'estat/ubicació. Per coherència amb les reserves existents, **les capacitats no es poden modificar** un cop creada la taula.
* **Torns:** Creació i activació/desactivació. Tampoc es permet editar l'hora ni la durada un cop creats. El sistema valida que no hi hagi solapaments amb altres torns actius abans de desar o habilitar-ne un.
* **Configuració del restaurant:** Edició de la informació general del local i del dia de tancament setmanal.

---

## Arquitectura de reserves i disponibilitat

Tota la lògica de negoci s'ha encapsulat a la classe de servei `app/Services/ReservationService.php` per mantenir els controladors nets i reutilitzar el codi entre la comprovació prèvia i la creació definitiva.

* **`checkAvailability($date, Shift $shift, $guests): ?string`**  
  Avalua quatre condicions de manera seqüencial (de menor a major cost computacional) i retorna `null` si tot és correcte o el missatge d'error corresponent:
  1. Comprova que el restaurant no tanqui aquell dia de la setmana (`Restaurant::isOpenOn($date)`).
  2. Verifica que el torn estigui actiu (`is_enabled`), protegint la petició contra manipulacions del formulari.
  3. Valida que l'hora d'inici del torn no hagi passat ja (`$shift->startsAtOn($date)->isPast()`).
  4. Cerca una taula disponible cridant a `findBestTable()`.

* **`findBestTable(Carbon $start, Carbon $end, $guests): ?Table`**  
  Filtra les taules actives que s'ajustin al rang de comensals (`min_capacity <= guests <= max_capacity`) i que no tinguin reserves confirmades que se solapin amb l'horari demanat (`whereDoesntHave`).  
  Els resultats s'ordenen per `max_capacity` ascendent i després per `id`. D'aquesta manera, **sempre s'assigna la taula més ajustada al grup**, reservant les taules grans per a grups nombrosos.

* **`create($date, Shift $shift, $guests, array $contact, ?User $user): ?Reservation`**  
  Torna a executar les validacions de disponibilitat i selecció de taula just abans d'inserir el registre a la base de dades, minimitzant el risc que dues reserves simultànies ocupin l'última taula lliure.

* **`generateLocator(): string`**  
  Crea un identificador únic de 8 caràcters fent servir `random_int()` (criptogràficament segur) sobre l'alfabet `ABCDEFGHJKLMNPQRSTUVWXYZ23456789` (s'ometen `I`, `O`, `0` i `1` per evitar confusions visuals o telefòniques).

---

## Particularitats tècniques del codi

### Gestió de torns nocturns amb `datetime`
El torn *Late dinner* comença a les `23:00` i dura 120 minuts, finalitzant a la `01:00` del dia següent. Treballar només amb hores provocarà errors perquè `01:00 < 23:00`. En desar `starts_at` i `ends_at` com a marques `datetime` completes (ex. `2026-12-20 23:00:00` fins a `2026-12-21 01:00:00`), qualsevol comparació temporal funciona de manera natural.

### Algorisme de detecció de solapaments
Per comprovar si dues franges horàries es creuen s'aplica la condició matemàtica:
```php
starts_at < $end AND ends_at > $start
```
L'ús de desigualtats estrictes (`<` i `>`) és intencionat: permet que un torn que acaba a les `21:30` s'encadeni perfectament amb un altre que comença a les `21:30` sense considerar-ho un conflicte.

### Comprovació de conflictes entre torns (`Shift::overlapsWith`)
Com que els torns són plantilles horàries sense una data concreta, per saber si dos torns es trepitgen es projecta el torn actual sobre un dia de referència fix (2 de gener de 2000) i es compara contra l'altre torn projectat en **tres dies consecutius** (dia anterior, mateix dia i dia següent). Això garanteix detectar solapaments en torns que creuen la mitjanit (per exemple, un torn de `23:00` a `01:00` amb un altre que comencés a les `00:30`).

---

## Bateria de proves

### Verificacions del Sprint 1
* **Models i relacions:** Provat via `php artisan tinker` creant categories i plats mitjançant relacions Eloquent.
* **Seguretat de rutes:** Accés a `/admin` bloquejat per a anònims (redirecció a login) i clients (`403 Forbidden`).
* **Validacions i CRUD:** Comprovació d'errors en camps buits o duplicats, gestió d'al·lèrgens a la taula pivot `allergen_dish` des de phpMyAdmin i pujada d'imatges a `storage/app/public/dishes`.
* **Gestió de comptes:** Registre de nous clients amb assignació automàtica de rol i protecció contra l'autoeliminació de l'administrador.

### Proves de lògica de reserves via Tinker (Sprint 2)

| # | Escenari provat | Comportament esperat | Estat |
| :---: | :--- | :--- | :---: |
| 1 | 2 comensals en torn lliure | Assigna la taula més petita disponible (T1) | Correcte |
| 2 | 2 comensals amb la T1 ocupada | Assigna la següent taula adequada (T2) | Correcte |
| 3 | 2 comensals amb T1 i T2 ocupades | Assigna la T3 | Correcte |
| 4 | Grup de 4 comensals | Assigna T2 (cap. 2–4) en lloc de T4 (cap. 4–6) | Correcte |
| 5 | Grup de 8 comensals | Assigna l'única taula de 8 places (T5) | Correcte |
| 6 | Grup de 30 comensals | Retorna avís de manca de disponibilitat | Correcte |
| 7 | Reserva en dilluns (`closing_day = 1`) | Indica que el restaurant està tancat | Correcte |
| 8 | Selecció del torn *Old dinner* (inactiu) | Indica que el torn no està disponible | Correcte |
| 9 | Reserva el mateix dia per a un torn passat | Indica que el torn ja ha començat | Correcte |
| 10 | Reserva al torn *Late dinner* (`23:00`–`01:00`) | `ends_at` registra el dia següent sense conflictes | Correcte |

### Proves funcionals al navegador (Sprint 2)

> *Taula de verificació manual pendent d'omplir amb els resultats finals.*

| # | Cas de prova | Resultat esperat | Resultat |
| :---: | :--- | :--- | :---: |
| 11 | Crear taula amb nom duplicat | Mostra error de validació al camp nom | |
| 12 | Editar una taula existent | Els camps de capacitat no són editables | |
| 13 | Intentar esborrar taula amb reserves | Bloqueja l'esborrat i mostra avís | |
| 14 | Crear torn de 21:00 a 22:30 | Error per solapament amb *Dinner 1* (20:00–21:30) | |
| 15 | Activar el torn *Old dinner* | Error per solapament i no desa el canvi | |
| 16 | Canviar el dia de tancament al panell | Es desa i s'aplica a la web pública | |
| 17 | Reserva completa com a visitant | Genera la reserva i mostra el localitzador | |
| 18 | Reserva com a client autenticat | Preomple les dades i vincula `user_id` | |
| 19 | Reservar deixant el telèfon en blanc | Permet la reserva i desa el camp com a `NULL` | |
| 20 | Esgotar taules d'un torn i tornar a provar | Informa que no queden taules lliures | |
| 21 | Seleccionar un dilluns al pas 1 | Avís de local tancat conservant el formulari | |
| 22 | Triar un torn d'avui ja iniciat | Avís que el torn ja ha començat | |
| 23 | Accedir directe a `/reservations/confirm` | Redirigeix a `/reservations/new` | |
| 24 | Enviar pas 2 sense el nom | Error de validació mantenint la resta de dades | |
| 25 | Consultar `/reservations/XXXXXXXX` inventat | Retorna pàgina d'error `404` | |
| 26 | Dues reserves seguides al mateix torn | Assigna taules i localitzadors diferents | |
| 27 | Modificar cognoms i telèfon al perfil | Desa els canvis correctament | |
| 28 | Reservar al torn *Late dinner* | Desa `starts_at` a les 23:00 i `ends_at` a la 01:00 (+1d) | |

---

## Limitacions actuals i millores futures

* **Control de concurrència:** Si dos usuaris confirmen exactament al mateix mil·lisegon l'última taula disponible, es podria produir una condició de cursa. Es resoldrà en futures versions aplicant transaccions amb bloqueig (`lockForUpdate()`) o índexs únics compostos.
* **Cancel·lació per part de l'usuari:** Tot i que el model suporta l'estat `cancelled`, falta implementar la interfície perquè el client o l'administrador puguin anul·lar reserves des del web.
* **Llistat de reserves a `/admin`:** L'administrador pot gestionar taules i torns, però encara no disposa d'un panell per visualitzar o filtrar totes les reserves rebudes.
* **Notificacions per correu:** Actualment el localitzador es mostra només per pantalla (`MAIL_MAILER=log`); queda pendent l'enviament real d'emails de confirmació i la verificació de comptes.
* **Validació d'aforament màxim al formulari:** El selector permet fins a 20 comensals, tot i que la taula més gran té capacitat per a 8 persones.
* **Persistència d'imatges en desplegaments:** La carpeta `storage/app/public/dishes` està exclosa del control de versions (Git), per la qual cosa les fotografies dels plats s'han de pujar manualment en cada nou entorn.
* **Execució del servidor a Isard:** En fer servir `php artisan serve`, cal mantenir oberta la consola del servidor mentre l'aplicació estigui en ús.