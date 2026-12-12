# Doganswer: motyw WordPress

Motyw strony [doganswer.com](https://doganswer.com/). Powstał z motywu Doginvoice,
stąd prefiks `doginvoice_` w nazwach funkcji i kluczach pól ACF (zmiana kluczy
odcięłaby treść zapisaną w bazie).

## Wymagane wtyczki

- Advanced Custom Fields Pro: cała treść strony głównej to pola ACF rejestrowane w kodzie.
- Yoast SEO: tytuły, opisy, mapa witryny, dane strukturalne.
- Contact Form 7: formularz na stronie Kontakt.

## Gdzie co jest

| Co | Gdzie |
| --- | --- |
| Strona główna | `front-page.php`, sekcje w `template-parts/front-page/` |
| Pola ACF sekcji | `inc/acf-fields.php`, `inc/doganswer.php` |
| Adresy aplikacji, numer demo, wyłączony blog | `inc/doganswer.php` |
| Strony tekstowe (regulamin, polityka) | `template-text.php` |
| Kontakt | `template-contact.php` |
| Style | `src/scss/`, skompilowane do `src/css/index.css` |
| Skrypty | `src/js/`, dołączane w `footer.php` |

## Style

Skompilowany `src/css/index.css` jest w repozytorium, serwer niczego nie buduje.
Po zmianie w `src/scss/` uruchom w katalogu motywu:

```
npx sass src/scss/index.scss src/css/index.css
```

## Skrypty

Każdy plik w `src/js/` definiuje funkcję `initX()`. Nowy skrypt trzeba dopisać
w dwóch miejscach: do listy `<script>` w `footer.php` i do listy nazw
w `src/js/page-transitions.js`, żeby uruchamiał się po przejściu między stronami.

## Treść

Repozytorium zawiera tylko kod. Teksty, cennik, FAQ, menu i ustawienia wtyczek
są w bazie danych.
