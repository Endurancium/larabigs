# Larabigs — App Flow Document

> **Status:** Static review. The application was not booted in this environment (no PHP/Composer runtime), so “wired” below means the control is connected to a route/controller and the handler is consistent with the code. It was not click-tested in a browser. Button statuses should be re-checked after deployment.

## 1. At a glance

Larabigs is a Laravel 12 booking/personal-details application. Guests can register and log in; authenticated users can create, view, edit, and delete their own booking records. The header also exposes three third-party API pages: weather, Pokémon, and GitHub repository search.

- **Front end:** Blade templates with a shared `header_footer` shell.
- **Auth:** Laravel session auth; routes protected with `auth`; registration/login pages protected with `guest`.
- **Data:** `users` table for accounts; `lars` table for booking records.
- **External services:** OpenWeatherMap, PokeAPI, GitHub Search API.

## 2. Route map

| Method | URI | Route name | Access | Handler | Purpose |
|---|---|---|---|---|---|
| GET | `/` | `main.homepage` | Public | `HomepController::homepage` | Landing page: hero, search, booking cards, pagination |
| GET | `/welcome` | — | Public | Inline closure | Default Laravel welcome page; not linked from app navigation |
| GET | `/main/login` | `login` | `guest` | `UserController::loginform` | Login form |
| GET | `/main/user` | `user.form` | `guest` | `UserController::register` | Registration form |
| POST | `/main/register` | `register` | Public | `UserController::store` | Create user, authenticate, redirect to homepage |
| POST | `/login` | `logging` | Public | `UserController::login` | Validate credentials and log in |
| POST | `/logout` | `logout` | Public (header form) | `UserController::logout` | Log out, invalidate/regenerate session |
| GET | `/main/create` | — | `auth` | `HomepController::create` | New-booking form |
| POST | `/main/homepage` | — | `auth` | `HomepController::store` | Create booking record |
| GET | `/main/{Items_array}/edit` | `editing` | `auth` | `HomepController::edit` | Edit-booking form |
| PUT | `/main/{sn}/update` | `update` | `auth` | `HomepController::update` | Update booking |
| DELETE | `/main/{sn}/destroy` | `delete` | `auth` | `HomepController::destroy` | Delete booking |
| GET | `/single/{n}` | `link` | `auth` | `HomepController::show` | Single booking detail |
| GET | `/main/project` | `pokemon` | `auth` | `PokemonController::project` | Pokémon lookup |
| GET | `/main/team` | `team` | `auth` + `throttle:10,1` | `WEatherController::sky` | Weather lookup |
| GET | `/github` | `github` | `auth` + `throttle:10,1` | `GitHubController::github` | GitHub repository search |
| GET | `/Post/{id}` | — | Public | Inline closure | Plain-text demo route; not linked from the app |
| — | any unmatched URI | — | — | Fallback | Returns `404` with “Route Invalid. Check again” |

`/main/create`, `/main/project`, `/main/team`, and `/github` are inside the authenticated route group. `/main/team` and `/github` additionally use the `throttle:10,1` middleware.

## 3. Data model

### `users`

| Field | Notes |
|---|---|
| `id` | Primary key |
| `name` | Required on registration |
| `email` | Unique; used for login |
| `password` | Hashed by Eloquent cast |
| `email_verified_at` | Nullable; not required by the current flow |
| `remember_token` | Standard Laravel auth token |
| timestamps | Created/updated |

### `lars` (booking records)

| Field | Notes |
|---|---|
| `id` | Primary key |
| `User_id` | Owner; set from the authenticated user on create |
| `Name` | Required on create |
| `Country` | Required on create |
| `Gmail` | Required, email format, unique |
| `Phone` | Required on create; string |
| `Profile` | Nullable file path; column is capital-P |
| `Comment` | Required on create |
| timestamps | Created/updated |

> **Known data issue:** the `Homep` model’s `$fillable` list uses lowercase `profile`, while the migration column is `Profile`. Eloquent attribute access is case-sensitive, so `$Item->profile` in the views may be null even when a file was uploaded; the views then fall back to the default logo. Uploaded files are stored under `storage/app/public/profiles` and referenced as `storage/...`.

## 4. Primary flows

### 4.1 Guest landing

1. A guest opens `/`. `HomepController::homepage` renders `main.homepage`.
2. The page includes the hero, a search form, and a paginated grid of booking cards.
3. The hero’s **Signup now!** link goes to `/main/user`; **Login** goes to `/main/login`.
4. The hero’s **Get started** link uses `href="main/create"`. From `/` this resolves to `/main/create`, but it is not an absolute URL and is fragile under subdirectory deployments; it should be `/main/create`. The create route is authenticated, so a guest is redirected to login if they reach it.

### 4.2 Registration

1. Guest visits `/main/user` (`user.form`).
2. The form posts to `/main/register` with `name`, `email`, `password`, and `password_confirmation`.
3. `UserController::store` validates:
   - `name`: required string, max 255;
   - `email`: required email, unique in `users`;
   - `password`: required string, min 8, confirmed.
4. On success the user is created, `Auth::login($user)` is called, and the user is redirected to `/` with a “Registration successful” flash message.
5. Because the password confirmation field is present and named `password_confirmation`, the `confirmed` rule works as intended.

### 4.3 Login

1. Guest visits `/main/login` (`login`).
2. The form posts to `/login` (`logging`) with `email` and `password`.
3. `UserController::login` validates both fields and calls `Auth::attempt`.
4. On success the session ID is regenerated and the user is redirected to `/` with a “Welcome” flash message.
5. On failure a `ValidationException` is thrown with a `credentials` message: “Invalid Login Credentials”. The login view renders all validation errors.

### 4.4 Logout

1. The header renders a `POST /logout` form with a CSRF token when `@auth` is true.
2. `UserController::logout` calls `Auth::logout()`, invalidates the session, regenerates the token, and redirects to `/` with a “Logged out” message.
3. The logout route has no `auth` middleware; calling it while logged out is harmless (it simply redirects).

### 4.5 Booking lifecycle (authenticated)

1. **Create:** authenticated user opens `/main/create`; the form posts to `/main/homepage` with `Name`, `Gmail`, `Country`, `Phone`, `Comment`, and an optional `profile` file. `HomepController::store` validates the fields, ignores any client-supplied `User_id`, sets `User_id` to `auth()->user()->id`, stores the optional uploaded file, creates the record, and redirects to `/` with a success flash.
2. **List:** `/` renders all booking cards. Each card has a **Visit** link and a **Delete** form.
3. **View:** **Visit** goes to `/single/{n}` (`link`). The detail page shows the booking and includes an **Edit** link.
4. **Edit:** **Edit** goes to `/main/{n}/edit` (`editing`). The form posts to `PUT /main/{n}/update` (`update`) using `@method('PUT')`.
5. **Update:** `HomepController::update` first calls `authorizeOwnership()`, then validates the fields, stores an optional replacement file, updates the record, and redirects to `/` with a success flash.
6. **Delete:** the card’s **Delete** button submits `POST` with `@method('DELETE')` to `/main/{n}/destroy` (`delete`). `destroy()` calls `authorizeOwnership()`, deletes the record, and redirects to `/` with a success flash.

## 5. API-backed pages

### 5.1 Weather (`/main/team`)

- The **Team** nav link opens the weather page.
- The page has a city input and a **Get Weather** button; both submit `GET /main/team` with the `city` query parameter.
- `WEatherController::sky` trims the city, defaults empty input to `London`, calls OpenWeatherMap’s current-weather endpoint and geocoding endpoint, and renders `main/team`.
- If the upstream calls fail, the view shows “City not found or error fetching data” and “No locations found for …”.
- **Caveat:** the API key comes from `services.openweather.key` → `OPENWEATHER_API_K`. That variable is absent from `.env.example`, so the page will show the error state until a valid key is configured. The variable name also looks like it may be a typo for `OPENWEATHER_API_KEY`.

### 5.2 Pokémon (`/main/project`)

- The **Projects** and **Calendar** nav links both point to `/main/project`.
- The page has a name input and a **Search** button; both submit `GET /main/project` with `name`.
- `PokemonController::project` trims/lowercases the name, defaults empty input to `pikachu`, URL-encodes it, and calls PokeAPI.
- A successful response renders the sprite, height, and weight. A failed or unknown name renders “Pokémon not found.”
- **Caveat:** there is no try/catch around the HTTP call; a network failure is treated the same as a missing Pokémon.

### 5.3 GitHub (`/github`)

- The **Store** nav link opens `/github`.
- The page has `query` and `page` inputs and a **Search** button; both submit `GET /github`.
- `GitHubController::github` validates the inputs, calls GitHub’s repository search endpoint, and renders `main/calender`.
- **Previous** and **Next** links navigate pages; **Next** is shown when `count($repos) === 5`. That heuristic can show a Next link on the final page when the last page happens to contain exactly five results.
- **Caveat:** the request sends `Authorization: Bearer <config('services.github.token')>`. The token is absent from `.env.example`, so the header is effectively `Bearer null`; unauthenticated requests are subject to GitHub’s much lower rate limits and may fail.

## 6. Navigation and header shell

The shared header/footer is rendered by `components/header_footer.blade.php` on every app page.

- **Logo** → `/`.
- **Desktop nav (authenticated):** Team → `/main/team`; Projects → `/main/project`; Calendar → `/main/project`; Store → `/github`.
- **Desktop nav (guest):** Dashboard → `/`; Team → `#`; Projects → `#`; Calendar → `/main/project`; Store → `/github`.
- **Mobile menu:** a native `<details>`/`<summary>` disclosure. It opens a panel containing Dashboard, Team, Projects, and Calendar links.
- **Log Out:** `POST /logout` form.
- **Guest notification bell:** decorative button with no handler or dropdown.
- **Profile dropdown:** present only inside a commented-out `el-dropdown` block; it is not rendered.

The footer contains an external Creative Tim link and the church address; it does not affect app routing.

## 7. Button and control inventory

Status legend: **Wired** = connected to a route/controller; **Partial** = works but has a known limitation; **Not functional** = no handler or no-op; **Legacy** = not rendered.

| Control | Location | Action / target | Status | Notes |
|---|---|---|---|---|
| Logo | Header | `/` | Wired | Returns to landing page |
| Desktop nav — Team | Header | `/main/team` | Wired | Label matches weather page |
| Desktop nav — Projects | Header | `/main/project` | Wired | Label says “Projects”; page is Pokémon lookup |
| Desktop nav — Calendar | Header | `/main/project` | Wired | Same destination as Projects; label mismatch |
| Desktop nav — Store | Header | `/github` | Wired | Label says “Store”; page is GitHub search |
| Desktop nav — Dashboard (guest) | Header | `/` | Wired | Current-page style on guest dashboard |
| Desktop nav — Team (guest) | Header | `#` | Not functional | Anchor only; no route |
| Desktop nav — Projects (guest) | Header | `#` | Not functional | Anchor only; no route |
| Desktop nav — Calendar (guest) | Header | `/main/project` | Wired | Authenticated route; guest is redirected to login |
| Desktop nav — Store (guest) | Header | `/github` | Wired | Authenticated route; guest is redirected to login |
| Log Out | Header | `POST /logout` | Wired | Invalidates session and redirects |
| Notification bell | Header (guest) | — | Not functional | No `href`, form, or JS handler; no dropdown |
| Profile dropdown | Header | — | Legacy | Entire `el-dropdown` block is commented out; not rendered |
| Mobile menu toggle | Header (mobile) | `<details>` disclosure | Wired | Native HTML disclosure; no JS required |
| Mobile menu — Dashboard | Mobile panel | `#` | Not functional | Anchor only; should target `/` |
| Mobile menu — Team | Mobile panel | `#` | Not functional | Anchor only; should target `/main/team` |
| Mobile menu — Projects | Mobile panel | `#` | Not functional | Anchor only; should target `/main/project` |
| Mobile menu — Calendar | Mobile panel | `#` | Not functional | Anchor only; should target `/main/project` |
| Hero — Signup now! | Homepage | `/main/user` | Wired | Guest registration |
| Hero — Get started | Homepage | `main/create` (relative) | Partial | Resolves to `/main/create` from `/`, but lacks a leading slash; should be absolute. Route is authenticated. |
| Hero — Login | Homepage | `/main/login` | Wired | Guest login |
| Homepage search | Homepage | `GET /?search=...` | Not functional as intended | See search bug below |
| Booking card — Visit | Homepage | `/single/{id}` | Wired | Authenticated detail page |
| Booking card — Delete | Homepage | `DELETE /main/{id}/destroy` | Wired | Ownership-checked; no confirmation dialog |
| Pagination | Homepage | Laravel paginator links | Wired | Standard page links |
| Single page — Edit | Booking detail | `/main/{id}/edit` | Wired | Authenticated; ownership is not checked on the GET form |
| Single page search | Booking detail | `GET /?search=...` | Not functional as intended | Same search issue as homepage |
| Create — Proceed | `/main/create` | `POST /main/homepage` | Wired | Validation, profile upload, ownership set from session |
| Edit — Proceed | `/main/{id}/edit` | `PUT /main/{id}/update` | Wired | Ownership-checked on update |
| Login — Proceed | `/main/login` | `POST /login` | Wired | Invalid credentials render a validation error |
| Register — Proceed | `/main/user` | `POST /main/register` | Wired | Password confirmation required; auto-login |
| Weather — Get Weather | `/main/team` | `GET /main/team?city=…` | Partial | Wired, but depends on OpenWeatherMap credentials/network |
| Pokémon — Search | `/main/project` | `GET /main/project?name=…` | Partial | Wired, but depends on PokeAPI/network; failures show “not found” |
| GitHub — Search | `/github` | `GET /github?query=…&page=…` | Partial | Wired, but depends on GitHub API and token/rate limits |
| GitHub — Previous | `/github` | `GET /github?page=…` | Wired | Disabled on page 1 |
| GitHub — Next | `/github` | `GET /github?page=…` | Partial | Shown when exactly five results are returned; can appear on the final page |
| Footer link | Footer | External Creative Tim URL | Wired | External site |

## 8. Known issues and non-functional items

### 8.1 Buttons/links that do not work

1. **Notification bell** (guest header): no destination, form, or JavaScript handler. It does nothing.
2. **Profile dropdown**: the entire `el-dropdown` block is commented out, so no profile menu is rendered.
3. **Guest desktop nav “Team” and “Projects”**: both are `href="#"` anchors with no route.
4. **Mobile menu links**: Dashboard, Team, Projects, and Calendar are all `href="#"`; none navigates anywhere. They should point to `/`, `/main/team`, `/main/project`, and `/main/project` respectively (the latter two require authentication).
5. **Homepage search**: `HomepController::homepage()` calls `Homep::latest()->filter(request(['search']))->paginate(6)`. `filter()` is not the `scopeFilter()` method; the query is not filtered as intended and the call may error. The model’s `scopeFilter()` also reads `request('search')` instead of its `$filter` argument, so it is dead code in its current form.
6. **Hero “Get started”**: relative `main/create` link; it resolves correctly from `/` but is not robust. Use `/main/create`.

### 8.2 Operational limitations

- **Weather:** requires `OPENWEATHER_API_K`; missing credentials produce the “City not found or error fetching data” state. No request timeout is configured.
- **GitHub:** requires `GITHUB_API_TOKEN`; the token is not documented in `.env.example`, and the request currently sends `Bearer null` when unset. The “Next” heuristic can offer an empty page.
- **Pokémon:** no API key is required, but network failures are indistinguishable from “Pokémon not found.”

### 8.3 Data/security notes

- `GET /single/{n}` and `GET /main/{n}/edit` require authentication but do not verify ownership. Any authenticated user can open another user’s detail or edit form by ID. The update and delete handlers do enforce ownership, so saving/deleting another user’s record returns `403`, but the read/form access itself is not restricted.
- `lars.Profile` is stored with a capital `P`, while the `Homep` model exposes `profile`. Attribute access is case-sensitive; profile images may not render even when a file was uploaded.
- The **Delete** buttons submit immediately with no confirmation step.
- The create form displays a `User_id` input, but the controller ignores the submitted value and assigns the authenticated user’s ID. The field is misleading to users.
- The homepage lists all booking records publicly; there is no per-user filtering on the list view.
