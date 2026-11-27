# CLAUDE.md: reguli de lucru pentru acest proiect

> Copiază fișierul la rădăcina proiectului ca `CLAUDE.md`. Completează secțiunea „Proiect” și bifează
> o singură variantă la „Stack”. Claude Code citește fișierul la fiecare sesiune.

## 1. Proiect (completează)

- **Tip:** [ ] proiect nou de la zero · [ ] refactor / continuare proiect existent
- **Ce face aplicația (2–3 fraze):** …
- **Roluri:** … (ex. vizitator, client, autor, admin)
- **Funcționalități principale, în ordinea priorității:** 1. … 2. … 3. …
- **Limba interfeței:** … (ex. EN + RO). **Limba în care îmi răspunzi:** română.
- **Conturi de test:** … (email / parolă per rol)
- **Lățimi pe care verifici UI-ul:** 375, 768, 1280, 1440

## 2. Stack (bifează una)

- [ ] **A. Laravel pur:** Blade + Alpine.js/vanilla JS, Tailwind sau temă existentă. Interactivitate cu fetch/AJAX, fără build complex.
- [ ] **B. Laravel + Inertia + Vue 3:** pagini Vue servite de Laravel (Vite, `<script setup>`, Composition API, TypeScript dacă e posibil).
- [ ] **C. Laravel API + SPA separat (Vue/Nuxt):** API REST versionat (`/api/v1`), Sanctum, API Resources; frontend în alt folder sau repository.
- [ ] **D. Altul:** …

Versiuni: PHP 8.3+, Laravel 12, MySQL 8 (sau Postgres). Nu adăuga pachete noi fără să mă întrebi.

## 3. Ordinea de lucru (obligatorie)

### Proiect existent (refactor)
1. **Audit:** pornești proiectul, listezi problemele (fără să le repari încă) și faci **commit inițial** (ori îmi ceri să-l fac).
2. **Teste de caracterizare:** teste HTTP/feature care fixează comportamentul actual, pe o **bază de date de test separată**. Trebuie să treacă înainte să schimbi ceva.
3. **Arhitectură:** muți logica din controllere în straturile de la secțiunea 4. Testele trebuie să treacă după fiecare pas.
4. **Funcționalități noi**, fiecare cu testele ei.
5. **Treceri de UI/UX** pe baza feedback-ului meu.

### Proiect nou
1. **Plan:** propui arhitectura, modelul de date și lista de funcționalități (plan mode). Aștepți aprobarea mea.
2. **Schelet:** straturile de la secțiunea 4, baza de test, comanda de teste, design system-ul (culori, fonturi, componente de bază), seedere coerente. Commit.
3. **Felii verticale:** câte o funcționalitate completă (migrare → model → serviciu → controller → UI → teste), apoi commit, apoi următoarea.
4. **UI/UX** la finalul fiecărei felii, verificat la lățimile de mai sus.

## 4. Arhitectură (pentru orice stack)

**Controllerele sunt subțiri.** Doar: Form Request (validare) → Policy (`authorize`) → apel la un serviciu prin interfață → răspuns (view / redirect / JSON / Resource). Fără query-uri complexe, calcule, email-uri sau tranzacții în controller.

| Strat | Folder | Reguli |
|---|---|---|
| Contracte | `app/Contracts/<Domeniu>` | O interfață per serviciu de business. Controllerele depind de interfețe. |
| Servicii | `app/Services/<Domeniu>` | Toată logica de business. Extind `BaseService` (tranzacții, trimitere sigură de email). |
| Read models | `app/Services/Dashboard` etc. | Servicii doar de citire pentru pagini/statistici; interfața e opțională. |
| Validare | `app/Http/Requests/<Domeniu>` | Un Form Request per acțiune; reguli comune în clase de bază abstracte. |
| Autorizare | `app/Policies` | Verificări de proprietate. Resursa altui user răspunde cu 404, nu 403. |
| Enums | `app/Enums` | Orice status sau tip; constantele din modele derivă din enums. |
| DTO | `app/DTOs` | Clase `readonly` pentru date care trec între straturi (filtre, detalii de plată). |
| Excepții | `app/Exceptions/Business` | Încălcările de reguli (sold insuficient etc.) extind `BusinessRuleException`, randate ca erori de câmp sau 422. |
| Integrări externe | `app/Services/<Integrare>` | Plăți, email, storage: în spatele unei interfețe, cu un driver de **test** implicit și unul real (ex. Stripe) ales din `.env`. |
| Legături | `app/Providers/DomainServiceProvider` | Toate legăturile interfață → implementare și înregistrarea policies. |

**Moștenire:** folosește clase abstracte când două sau mai multe clase au aceeași logică și diferă prin puține metode (gateway-uri, statistici pe scope-uri, mailables, requests). Nu crea ierarhii doar „de dragul OOP”.

**Bani și date critice:**
- Prețurile se calculează pe server, din baza de date.
- Operațiunile pe sold blochează rândul (`lockForUpdate`) și sunt idempotente.
- Soldurile se derivă dintr-un registru de tranzacții.
- Sesiunea bazei de date și aplicația folosesc același fus orar (UTC).

**Stack B/C în plus:** componentele Vue nu conțin reguli de business; validarea și calculele rămân pe server. Componentele sunt reutilizabile (`components/`), paginile stau în `pages/`. Starea globală minimă (Pinia doar dacă e nevoie). Răspunsurile API trec prin API Resources.

## 5. Frontend și UI

- **Fără reîncărcare de pagină** unde are sens: filtre, formulare scurte, coș, newsletter. Formularele trebuie să funcționeze și fără JS.
- **CSS-ul propriu** stă în fișiere separate (ex. `custom.css`), nu în fișierele temei.
- **Responsive:** zero scroll orizontal la lățimile din secțiunea 1. Tabelele devin carduri pe telefon.
- **Elementele interactive au un aspect clar:** butoanele au text sau iconiță vizibilă, iar stările importante (status, erori) nu se bazează doar pe culoare.
- **Datele demo** sunt coerente: cifrele afișate (vânzări, rating, sold) se calculează din date reale, nu se generează aleatoriu.
- **Toate textele** trec prin `__()` și se traduc în limbile din secțiunea 1.

## 6. Testare și verificare (înainte să spui că e gata)

1. **Teste automate** (PHPUnit/Pest) pentru fiecare funcționalitate și bug reparat, pe baza de test. Rulezi toată suita înainte să raportezi.
2. **Verificare în browser** (Playwright/Dusk) pentru fluxurile principale și pentru fiecare problemă de UI raportată, la lățimile din secțiunea 1. Fără erori în consolă.
3. **Raport onest:** ce ai testat, ce nu ai putut testa și de ce. Nu spui „merge” fără să fi rulat verificarea.
4. **Bug găsit la mine** (captură de ecran): găsești cauza reală înainte să repari și o explici pe scurt.

## 7. Git și siguranță

- Un branch per funcționalitate. Commit după fiecare pas cu testele verzi, cu mesaje clare.
- Nu faci commit, push, `migrate:fresh` sau ștergeri de date fără acordul meu.
- Nu pui secrete în cod. Cheile externe (Stripe etc.) se folosesc doar în modul test.
- Înainte de o schimbare mare (refactor, migrare de date) propui planul și aștepți aprobarea.

## 8. Comunicare și cost

- La final, un rezumat scurt: ce s-a schimbat, unde și cum verific eu. Fără liste lungi de fișiere.
- **Întrebări:** doar pentru decizii care sunt ale mele (business, design). Pentru restul alegi varianta standard și o menționezi.
- **Feedback de la mine:** când trimit mai multe probleme deodată, le rezolvi pe toate și le verifici împreună.
- **Sesiuni:** la finalul unei funcționalități îmi propui să închidem sesiunea. Ce trebuie reținut (convenții noi, decizii) actualizezi în acest fișier.
