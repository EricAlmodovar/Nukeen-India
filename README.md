# Nukeen India — Sistema de gestió de restaurant

Projecte final del mòdul 0613 Desenvolupament web en entorn servidor (2n DAW).
Aquest lliurament correspon a l'**Sprint 1**: posada en marxa del projecte, gestió d'usuaris i carta del restaurant.

## Descripció

Aplicació web pensada per al restaurant **Nukeen India**, un local especialitzat en menjar indi.

Amb aquesta aplicació es pot fer el següent:

- Qualsevol visitant pot veure la informació del restaurant i consultar la carta sense necessitat de registrar-se.
- Els clients poden crear un compte, iniciar i tancar sessió, i revisar les seves dades personals.
- L'administrador pot gestionar les categories, els plats i els comptes dels clients.

## Tecnologies

| Component | Versió / eina |
|---|---|
| Framework | Laravel 12 |
| Llenguatge | PHP 8.2 |
| Base de dades | MySQL (MariaDB de XAMPP) |
| Autenticació | Laravel Breeze (Blade) |
| Estils | Tailwind CSS, compilat amb Vite |

## Model de dades

| Taula | Camps principals | Relacions |
|---|---|---|
| `restaurants` | name, cuisine_type, description, address, phone, email, opening_hours | — (un sol registre) |
| `users` | name, lastname, email, phone, role, password | — |
| `categories` | name, description, sort_order | 1:N amb `dishes` |
| `dishes` | category_id, name, description, price, image | N:1 amb `categories`, N:M amb `allergens` |
| `allergens` | name, icon | N:M amb `dishes` |
| `allergen_dish` | allergen_id, dish_id | Taula pivot |

Decisions de disseny:

- **Administradors i clients a la mateixa taula `users`:** es distingeixen mitjançant el camp `role` (`admin` / `client`). Com que comparteixen els mateixos camps, no cal separar-los en dues taules.
- **Al·lèrgens en relació N:M:** s'ha optat per una relació molts a molts en comptes de fer servir columnes booleanes. Així, un plat pot tenir diversos al·lèrgens i un mateix al·lergen pot aparèixer a molts plats sense tocar migracions si en cal algun de nou.
- **Preus en `decimal(6,2)`:** s'evita l'ús de `float` per no arrossegar errors d'arrodoniment en els imports.
- **Esborrat en cascada:** si s'esborra una categoria, se n'eliminen els plats associats; si s'esborra un plat o un al·lergen, desapareixen també els registres corresponents de la taula pivot.
- **Dades del restaurant a base de dades:** es guarden a la taula `restaurants` i no al `.env` per poder editar-les des de l'aplicació en futurs sprints.

## Requisits d'instal·lació

- PHP 8.2 o superior amb l'extensió `zip` habilitada
- Composer
- MySQL o MariaDB (per exemple, amb XAMPP)
- Node.js i npm (només si es volen recompilar els estils)
- Git

## Instal·lació i configuració

1. Clona el repositori:
   ```bash
   git clone [https://github.com/EricAlmodovar/Nukeen-India.git](https://github.com/EricAlmodovar/Nukeen-India.git)
   cd checkpoint
   ```

2. Instal·lar les dependències de PHP:
   ```bash
   composer install
   ```

3. Crear el fitxer de configuració:
   ```bash
   copy .env.example .env
   ```
   I editar-hi la connexió a la base de dades:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3307
   DB_DATABASE=restaurant
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Crear una base de dades buida anomenada `restaurant` (cotejament `utf8mb4_unicode_ci`).

5. Generar la clau, crear les taules amb les dades de prova i enllaçar l'emmagatzematge públic:
   ```bash
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

   Alternativament, es pot importar el fitxer SQL inclòs al lliurament en lloc d'executar `migrate:fresh --seed`.

6. Els estils ja es lliuren compilats a `public/build`. Només cal recompilar-los si es modifiquen les vistes:
   ```bash
   npm install
   npm run build
   ```

## Desplegament a la màquina Isard

L'aplicació s'executa a la màquina Isard (Windows 10, XAMPP) amb el servidor de Laravel al port 80 (No l'he canviat al port 8000 perque com no ho demanava ho he deixat aixi.):

```bash
php artisan serve --host=192.168.10.170 --port=80
```

- `--host=192.168.10.170` permet l'accés des d'altres equips de la xarxa.
- Cal tenir MySQL engegat des del panell de XAMPP.
- Cal tenir obert el port 80 al tallafocs de Windows:
  ```bash
  netsh advfirewall firewall add rule name="Laravel 80" dir=in action=allow protocol=TCP localport=80
  ```

## Accés

**URL des de la xarxa campalans1:** `http://192.168.10.170:80`

Usuaris de prova (dades fictícies):

| Rol | Correu electrònic | Contrasenya |
|---|---|---|
| Administrador | admin@restaurant.test | admin1234 |
| Client | laura@example.test | client1234 |

## Funcionalitats implementades

### Part pública (sense registre)

- Pàgina d'inici amb la identitat del restaurant: nom, tipologia, descripció, adreça, contacte i horari.
- Carta pública (`/menu`) amb els plats agrupats per categoria i ordenats segons `sort_order`. De cada plat es mostra nom, descripció, preu, al·lèrgens i fotografia (si en té).
- Les categories sense plats no es mostren a la carta.

### Clients

- Registre amb nom, cognoms, correu, telèfon i contrasenya. El rol `client` s'assigna automàticament i no es pot triar des del formulari.
- Inici i tancament de sessió (Laravel Breeze).
- Consulta de les dades personals des de la pàgina de perfil.

### Administració (`/admin`)

- Accés protegit pel middleware `AdminMiddleware`: un usuari sense sessió és redirigit al login, i un client rep un error 403.
- **CRUD de categories:** alta, consulta, modificació i eliminació, amb validació (nom obligatori i únic, ordre numèric).
- **CRUD de plats:** alta, consulta, modificació i eliminació, amb selecció de categoria, selecció múltiple d'al·lèrgens i pujada opcional de fotografia. En substituir o eliminar un plat, s'esborra també la seva imatge del disc.
- **Gestió de clients:** llistat, consulta, modificació (incloent-hi el rol i, opcionalment, la contrasenya) i eliminació de comptes. L'administrador no pot eliminar el seu propi compte.

### Aspectes tècnics

- Validació de totes les dades al servidor amb `$request->validate()`.
- Protecció CSRF a tots els formularis.
- Assignació massiva controlada amb `$fillable` als models.
- Contrasenyes emmagatzemades amb hash.
- *Eager loading* (`with()`) a les consultes de la carta i del llistat de plats, per evitar el problema N+1.
- Rutes de recurs (`Route::resource`) per als CRUD i *route model binding* als controladors.

## Rutes principals

| Mètode | URL | Descripció | Accés |
|---|---|---|---|
| GET | `/` | Inici amb la informació del restaurant | Públic |
| GET | `/menu` | Carta | Públic |
| GET/POST | `/register`, `/login` | Registre i inici de sessió | Públic |
| GET | `/profile` | Perfil de l'usuari | Usuari registrat |
| — | `/admin/categories` | CRUD de categories | Administrador |
| — | `/admin/dishes` | CRUD de plats | Administrador |
| — | `/admin/users` | Gestió de clients | Administrador |

## Proves realitzades

- **Relacions entre models** comprovades amb `php artisan tinker`: creació d'una categoria i d'un plat a través de la relació `hasMany`, i lectura de la col·lecció resultant.
- **Control d'accés a `/admin`:**
  - sense sessió → redirecció al login;
  - com a client → error 403;
  - com a administrador → accés correcte.
- **Validació de formularis:** enviament de camps obligatoris buits i de noms de categoria duplicats; es mostren els errors sota cada camp i es conserven les dades introduïdes.
- **CRUD de categories i plats:** creació, edició i eliminació des del panell. Comprovació a phpMyAdmin que la taula `allergen_dish` es reomple correctament en marcar i desmarcar al·lèrgens.
- **Pujada d'imatges:** la fotografia es desa a `storage/app/public/dishes` i es mostra a la carta.
- **Registre de clients:** els camps cognoms i telèfon es desen correctament i el rol assignat és `client`.
- **Gestió de clients:** edició d'un client sense canviar la contrasenya, i comprovació que l'administrador no veu el botó d'eliminar al seu propi compte.
- **Part pública** consultada sense sessió iniciada, tant en local com des d'un altre equip de la xarxa.

## Funcionalitats pendents i errors coneguts

- **Edició del perfil del client incompleta:** des de la pàgina de perfil, el client només pot modificar el nom i el correu. Els camps cognoms i telèfon es desen en el registre, però encara no es poden editar des del perfil.
- **Dades del restaurant no editables des del panell:** la informació del restaurant es carrega amb el seeder i no hi ha cap formulari d'administració per modificar-la.
- **Imatges de prova:** les dades de prova no inclouen fotografies. Cal pujar-les des del panell d'administració.
- **Servidor de desenvolupament:** a Isard l'aplicació s'executa amb `php artisan serve`, de manera que la finestra del terminal ha de romandre oberta. Si es tanca o es reinicia la màquina, cal tornar a executar l'ordre.
- **Verificació de correu electrònic:** no està implementada.