# Chei publice de încredere pentru pachetele de actualizare

Fiecare fișier `*.pub` conține o cheie publică Ed25519 (32 de octeți, base64, un singur rând).
Identificatorul cheii (`key_id`) este format din primele 16 caractere hex ale SHA-256 al cheii publice și apare în
`manifest.sig`.

- Cheia **privată** nu se pune niciodată în repository sau pe hosting. Se generează pe mașina de build cu
  `php artisan optoplus:release:keygen --out=<director în afara repository-ului>`.
- Adăugarea sau eliminarea unei chei se face numai printr-un release (cod revizuit), nu din panou.
- Rotația cheilor este descrisă în `docs/ACTUALIZARI.md`.

La data livrării nu există încă o cheie de producție: se generează de responsabilul de release Optoplus,
iar fișierul `.pub` se adaugă aici înainte de primul pachet semnat.

## Istoric

- `d230eb5c6722ea05` — prima cheie de producție (1.0.0 – 1.0.27). Rămâne acceptată. Cheia privată s-a pierdut odată
  cu mediul de build (2026-12-03).
- `b5bf0bfeac92a7f4` — cheia de semnare de la 1.0.28 (aprobată de Optoplus, 2026-12-07). O instalare 1.0.27 o acceptă
  după ce fișierul `b5bf0bfeac92a7f4.pub` este încărcat în `optoplus/releases/1.0.27/config/update-keys/` (cPanel →
  File Manager); de la 1.0.28 este inclusă în cod. Cheia privată o păstrează Optoplus, offline.
