# Jurnalul modificărilor

Formatul: o secțiune `## [versiune] — dată` pentru fiecare release. Textul secțiunii este inclus în pachetul de
actualizare și afișat administratorului înainte de instalare.

## [1.0.29] — 2026-12-21

Se poate instala direct peste 1.0.0 – 1.0.28.

- **Export CSV cu lista de prețuri**, separat pentru rame și pentru lentile (se deschide direct în Excel: coloane
  separate prin „;”, virgulă zecimală, diacritice corecte):
  - **Rame** — butonul „Export prețuri rame (CSV)” din Catalog → Produse (ține cont de filtrele alese: căutare, stare,
    marcă, disponibilitate). Pentru fiecare culoare: produsul, marca, categoria, starea, culoarea, codul, prețul de
    bază, prețul afișat clienților (cu promoțiile active), reducerea activă, stocul și linkul.
  - **Lentile** — butonul „Export prețuri lentile (CSV)” din Lentile și matrice: codul ofertei, lentila, familia,
    proveniența (produsă de noi / stoc existent), indicele, prețul pe pereche, intervalele de dioptrii (SPH, CYL,
    ADD), starea și tratamentele cu prețul lor.
  - Ambele butoane sunt și în Prețuri → Gestionare prețuri. Costul de achiziție apare doar pentru cine are dreptul
    „Prețuri”. Fiecare export se notează în jurnalul de audit.

## [1.0.28] — 2026-12-03

Se poate instala direct peste 1.0.0 – 1.0.27.

- **Cod QR pentru recenzii după comandă**. În pagina fiecărei comenzi din panou apare caseta „Recenzie de la client”:
  - codul QR al comenzii, de pus în colet;
  - „Tipărește fișa (A6)”: fișa „Mulțumim pentru comandă!” cu codul QR, în limba comenzii (română, maghiară,
    engleză);
  - „Descarcă codul QR” (SVG, clar la orice mărime);
  - „Trimite pe email”: clientul primește un email cu butonul „Lasă o recenzie”.
- Clientul scanează codul și ajunge pe o pagină cu ramele din comanda lui (cu poză) și cu întrebarea despre magazin.
  Nu are nevoie de cont și nu-și scrie emailul. Recenziile de acolo primesc automat „Cumpărare verificată” și apar
  pe site după ce le publicați (Clienți → Recenzii).
- **Cod QR general** (Clienți → Recenzii), pentru fluturași, vitrină sau cartea de vizită, cu fișe în română,
  maghiară și engleză.
- **Proveniența lentilelor, fără să inducem în eroare**: lentilele monofocale (Standard și Premium) se livrează din
  **stocul existent** și apar cu eticheta „Stoc existent”; doar lentilele speciale (progresive, degresive, bifocale)
  apar ca „Produsă de noi”. Textele de pe site spun acum „Lentile speciale produse de noi” (prima pagină, pagina
  Lentile, banda de sus, subsolul, pagina ramei, coșul, finalizarea comenzii, emailul de comandă, „Producția
  noastră”, „Pentru parteneri”), iar pe pagina ramei „de la … (rama + o pereche de lentile monofocale din stocul
  existent)”. În panou, la Lentile și matrice, se alege pentru fiecare lentilă „Produsă în laboratorul Optoplus”,
  „Stoc existent” sau „Produs comercializat”. Ciorna termenilor și condițiilor a fost corectată la fel.
- **Cheie de semnare nouă pentru actualizări** (`b5bf0bfeac92a7f4`), alături de cea veche, care rămâne acceptată.
  Înainte de prima instalare a acestui pachet, fișierul `b5bf0bfeac92a7f4.pub` se încarcă o singură dată în
  `optoplus/releases/1.0.27/config/update-keys/` (pașii sunt în fișierul trimis separat).
- Reparat: în subsolul siteului, insignele SAL și ANPC (obligatorii) apăreau ca dreptunghiuri albe goale, pentru că
  textul lor era tot alb (din 1.0.22).

## [1.0.27] — 2026-11-27

Se poate instala direct peste 1.0.0 – 1.0.26.

- **Recenzii fără cont**, pe pagina fiecărei rame („Recenzii”) și pe prima pagină („Părerile clienților”, despre
  magazin): nota cu stele, titlu, mesaj, nume și, opțional, emailul.
  - Recenziile **se publică doar după verificare**, din panou: Clienți → **Recenzii** (Publică, Ascunde, Respinge cu
    motiv, Răspunde public, Șterge). Primiți alertă pe email la fiecare recenzie nouă.
  - „**Cumpărare verificată**” apare automat când emailul are o comandă cu acel produs.
  - Pe site apare doar prenumele și inițiala numelui; emailul nu se afișează niciodată.
  - Sub recenzii este explicat cum le verificăm (obligatoriu din 2022, Directiva Omnibus).
  - Protecție anti-spam: câmp-capcană, limită de trimiteri, fără linkuri. Nota medie apare și pentru Google
    (date structurate).
- **Prețuri → Gestionare prețuri** (în meniul Catalog):
  - **Schimbarea prețului de bază pentru mai multe rame deodată**: toate ramele, anumite mărci, categorii sau
    produse (coduri ori linkuri), opțional doar într-un interval de preț. Puteți crește sau scădea cu un procent ori
    cu o sumă în lei, sau seta un preț fix, cu rotunjire (ex. „terminat în 9 lei”: 349,00).
  - Vedeți întâi lista cu prețul vechi și cel nou (și avertisment dacă un preț ar coborî sub cost), apoi aplicați.
  - **Istoric cu „Anulează”**: orice modificare în masă se poate întoarce.
  - **Reducere pe o perioadă** (ex. Black Friday): procent sau sumă, cu dată de început și de sfârșit, pentru aceeași
    selecție. Prețul de bază rămâne neschimbat. Reducerea apare și în Promoții și cupoane.
- **Prețul tăiat la reduceri, conform legii**: prețul anterior afișat este cel mai mic preț din ultimele 30 de zile
  înainte de reducere. Siteul ține de acum istoricul prețurilor. Prețul tăiat și procentul apar doar la reducerile
  cu dată de sfârșit și doar după ce istoricul acoperă 30 de zile; până atunci reducerea se aplică, dar se afișează
  doar prețul nou. Fluxul Google Merchant urmează aceeași regulă.
- Stripe: cheile copiate cu spații în plus funcționează, iar dacă o cheie e pusă în câmpul greșit (cheia publică
  pk_… sau secretul webhookului) panoul spune clar ce lipsește. Cheia restricționată rk_live_… este acceptată.

## [1.0.26] — 2026-11-25

Se poate instala direct peste 1.0.0 – 1.0.25.

- **Google Merchant** (Setări → Google Merchant): conectarea magazinului la Google Merchant Center, ca ramele să
  apară în Google Shopping.
  - **Verificarea siteului**: lipiți eticheta HTML din Merchant Center; siteul o pune automat în pagini.
  - **Fluxurile de produse**, câte unul pe piață, citite zilnic de Google dintr-un link:
    România (română, lei), Ungaria (maghiară, forinți) și celelalte țări (engleză, euro).
    Conțin ramele și accesoriile publicate, câte un rând pe culoare (grupate pe ramă), cu prețul calculat de site
    (inclusiv promoțiile active, ca preț redus), poza la rezoluție mare și pozele culorii, marca, codul,
    disponibilitatea și costul livrării pentru fiecare țară. Lentilele nu se trimit.
  - În tab: pașii de conectare, linkurile fluxurilor, câte produse se trimit, când le-a citit Google ultima dată
    și lista produselor care nu se trimit, cu motivul (ex. fără poză).
  - Fluxul este **oprit** până îl activați.

## [1.0.25] — 2026-11-24

Se poate instala direct peste 1.0.0 – 1.0.24.

- **Culoarea ramei**, și la ramele cu o singură culoare: în panou (Catalog → Produse → rama → „Culoarea ramei”) se
  scrie numele culorii (ex. „Negru mat”) și, opțional, se alege o **mostră de culoare**. Pe site apare în dreptul
  butoanelor („Culoare ● Negru mat”) și în lista de detalii; la ramele cu mai multe culori, mostra apare lângă
  fiecare culoare. Util când în poză nuanța nu se vede bine. Nu cere dreptul „Prețuri”.
- **Mărirea pozelor la calitate mare**: la mărire se încarcă poza originală (până la 2560 px), nu varianta mică, iar
  mărirea se oprește la mărimea reală a pozei, ca să nu apară pixeli. Pe telefon, poza mărită se mută cu degetul.
- **Poza pe tot ecranul**: butonul cu lupa din colțul pozei o deschide mare, pe tot ecranul; o atingere o arată la
  mărime reală (se derulează), Esc sau ✕ închide.

## [1.0.24] — 2026-11-23

Se poate instala direct peste 1.0.0 – 1.0.23.

- **„Șterge definitiv”** în pagina unui produs din panou (Catalog → Produse → Editează), pentru ramele care nu sunt
  publicate (ciornă sau retrase) și nu apar în nicio comandă. Se șterg variantele, filtrele, dimensiunile și
  legăturile cu pozele (fișierele rămân în biblioteca media). Dacă rama a fost publicată vreodată, adresa ei veche
  duce automat la lista de rame. O ramă publicată trebuie întâi retrasă; o ramă cu comenzi rămâne „retrasă”.
- În lista de produse este explicat ce înseamnă fiecare stare (publicat, ciornă, retras).

## [1.0.23] — 2026-11-23

Se poate instala direct peste 1.0.0 – 1.0.22.

- **Livrarea prin curier în România costă 26 lei** (înainte 22 lei): tariful, banda de sus a siteului și textele
  juridice generate automat. Dacă tariful fusese deja schimbat din Setări → Livrare, rămâne cel ales. Se poate
  modifica oricând din Setări → Livrare. Ungaria (20 €) și celelalte țări (25 €) rămân neschimbate.
- **Poza ramei după culoarea aleasă**: pe pagina produsului, la ramele cu mai multe culori, alegerea culorii schimbă
  imaginea mare și miniaturile cu pozele acelei culori; fiecare culoare are în dreptul ei o mică poză. Coșul și
  lista de rame arată tot poza culorii.
- **În panou** (Catalog → Produse → rama → Poze): la fiecare poză se alege „Culoarea” (sau „Toate culorile”), iar la
  încărcare „Pentru culoarea”. O culoare fără poze proprii arată pozele „Toate culorile”. „Copiază rama” păstrează
  legăturile pozelor cu culorile.

## [1.0.22] — 2026-11-21

Se poate instala direct peste 1.0.0 – 1.0.21. Verificarea cerințelor legale pentru magazinul online
(raportul complet: `docs/CONFORMITATE-LEGALA.md`).

- **Retragere online din contract** (OUG 34/2014 art. 11¹, introdus prin OUG 18/2026, obligatoriu din 19.06.2026):
  butonul **„Retrageți-vă din contract aici”** (în subsol, pe pagina comenzii și în emailul de confirmare), pasul
  **„Confirmați retragerea”** și confirmarea de primire trimisă imediat pe email, cu conținutul declarației, data
  și ora. Fără cont. Declarațiile apar în panou la **Comenzi → Retrageri din contract** (stare, notă, audit) și ca
  notă pe comandă; echipa primește alertă pe adresele de notificare.
- **Formularul tip de retragere** (anexa 1 B), cu datele firmei, de tipărit: /formular-retragere/.
- **Garanția legală de conformitate**: notificarea armonizată a UE (Regulamentul (UE) 2025/1960, obligatorie din
  27.09.2026) pe /garantie-legala/, în română, engleză și maghiară, la finalizarea comenzii și pe pagina produsului.
- **Finalizarea comenzii**: caseta „Înainte să comandați” (dreptul de retragere, excepția produselor personalizate,
  retragerea online, garanția legală), iar butonul se numește **„Comandă cu obligație de plată”** (OUG 34/2014
  art. 8 alin. (2)).
- **Subsolul**: SOL (platforma europeană ODR, închisă la 20.07.2025) a fost scos; rămân SAL (ANPC) și depunerea
  online a reclamațiilor SAL; linkuri noi: retragere, formular, garanția legală.
- **Fără redirecționare automată după țară** (Regulamentul (UE) 2018/302 privind geo-blocking-ul): vizitatorul din
  Ungaria sau din altă țară vede o întrebare („Vedeți siteul în maghiară, cu prețuri în forinți?”) și alege; nu mai
  este mutat singur.
- **Date despre producător pe produs** (Regulamentul (UE) 2023/988 – GPSR, art. 19): la Catalog → Mărci se
  completează producătorul, adresa, contactul și persoana responsabilă în UE; apar pe pagina produsului.
- **Videoclipurile YouTube** nu mai contactează Google până nu sunt pornite (imaginea de previzualizare vine de pe
  siteul nostru); pornirea automată doar după ce vizitatorul a pornit o dată un videoclip.
- **Textele juridice** (termeni, retur, livrare UE, confidențialitate, cookie-uri): ciorne noi, actualizate pentru
  plata în euro/forinți, Stripe, livrarea în străinătate, retragerea online și garanția legală. **Nu se publică
  singure**: le verificați și le publicați din Site → Pagini → Juridice. Ciornele scrise deja de echipă nu sunt atinse.
- Traduceri EN/HU pentru toate textele noi.

## [1.0.21] — 2026-11-20

Se poate instala direct peste 1.0.0 – 1.0.20.

- **Buton „Editează”** pe fiecare rând din Catalog → Produse (plus „Vezi pe site” / „Previzualizare”).
- **„✎ Editează” pe fiecare ramă din lista de rame de pe site** (Ochelari și rame, căutare, carusele), doar pentru
  colegii autentificați în panou.
- **„✎ Editează produsul” direct pe pagina produsului de pe site**, în colțul din stânga jos, vizibil doar pentru
  colegii autentificați în panou (clienții nu îl văd). Duce la pagina ramei din panou.
- **Previzualizarea ciornelor:** colegii autentificați pot deschide pe site o ramă încă nepublicată, cu eticheta
  „Ciornă — clienții nu o văd”; pentru clienți, ciorna rămâne invizibilă, iar pagina nu se indexează și nu intră
  în cache.

## [1.0.20] — 2026-11-20

Se poate instala direct peste 1.0.0 – 1.0.19.

- **Rame noi din panou:** Catalog → Produse → **„Ramă nouă”**. Un formular cu numele, marca, categoria,
  disponibilitatea, dimensiunile (lățime lentilă, punte, braț, înălțime), tipul ramei, descrierea, filtrele de pe
  site (pentru cine, material, construcție, tip, formă), prima variantă (culoare, cod, preț, stoc) și pozele (mai
  multe deodată). Rama se salvează ca **ciornă** și apare pe site doar după „Publică”.
- **„Copiază rama”** în pagina unei rame: o copie (ciornă) cu aceleași date, filtre, dimensiuni și poze — util
  pentru modelele din aceeași serie; se schimbă doar ce diferă.
- **„Adaugă variantă”**: altă culoare a aceleiași rame (nume, cod, preț, stoc).
- **Pozele** se încarcă direct din pagina ramei: poza principală, ordinea (↑ ↓), textul alternativ și „Scoate”
  (fișierul rămâne în biblioteca media). Siteul face automat variantele mici pentru telefon.
- **Filtrele de pe site** se pot bifa și la ramele existente (secțiunea „Filtrele de pe site” din pagina ramei).
- Prețurile se completează doar cu dreptul „Prețuri” (auditat); fără preț, rama nu se poate publica.
- Numele și descrierea ramelor noi apar în Site → Traduceri (EN, HU) ca „lipsă”, gata de tradus; până la
  traducere, pe /en/ și /hu/ se afișează în română.

## [1.0.19] — 2026-11-20

Se poate instala direct peste 1.0.0 – 1.0.18.

- **Corectură importantă — plata cu cardul:** la „Plasează comanda” cu plata cu cardul nu se întâmpla nimic, deși
  datele BT erau corecte. Regulile de securitate ale paginii (Content-Security-Policy, „form-action”) permiteau
  formularului să trimită doar către site; browserul (Chrome, Edge, Safari) bloca astfel, fără niciun mesaj,
  trecerea către pagina de plată BT. Acum sunt permise paginile de plată BT iPay (test și producție, inclusiv
  adresele din Setări → Plăți) și Stripe Checkout. Verificat într-un browser real: după „Plasează comanda”, clientul
  ajunge pe pagina de plată BT.
- Comenzile create la încercările blocate au rămas cu plata neîncepută; le puteți anula din Panou → Comenzi.

## [1.0.18] — 2026-11-20

Se poate instala direct peste 1.0.0 – 1.0.17.

- **Rețeta trimisă cu o cerere se vede acum în CRM:** când clientul trimite rețeta prin formularul „Ajutor la
  alegerea lentilelor” (sau spune în configurator că nu înțelege rețeta), pagina cererii (Cereri primite → cererea)
  are secțiunea „Rețeta trimisă de client”, cu valorile completate și butonul „Deschide rețeta” pentru fișier.
  În lista cererilor apare eticheta „cu rețetă”. Cererile primite înainte de actualizare se leagă automat de rețeta lor.
- Rețeta o vede doar cine are dreptul „Consultă rețetele și fișierele lor” (implicit: specialist optic și producție;
  se poate acorda din Utilizatori → Editează → Drepturi). Ceilalți văd doar că există o rețetă. Fiecare deschidere
  se înregistrează în jurnalul de audit.
- Pe pagina comenzii, la ochelarii cu rețetă: butonul **„Vezi rețeta”**, care deschide fișa de lucru direct la rețetă.
- **Plata cu cardul care nu pornește se vede acum clar.** Dacă BT (sau Stripe) refuză deschiderea paginii de plată
  (de exemplu, datele de producție puse cu mediul „Test”), clientul vede „Plata nu a reușit” cu butonul de
  reîncercare (înainte rămânea la „Așteptăm confirmarea plății”). Echipa primește pe email motivul exact dat de
  procesator, iar în Setări → Plăți apare ultima eroare. „Testează conexiunea BT iPay” spune și mediul folosit și
  ce înseamnă „Access denied”.

## [1.0.17] — 2026-11-19

Se poate instala direct peste 1.0.0 – 1.0.16.

- **Siteul se deschide în limba și valuta țării vizitatorului** (la prima vizită): din Ungaria în maghiară, cu
  prețuri în forinți; din alte țări în engleză, cu prețuri în euro; din România în română, în lei. Vizitatorul
  poate schimba apoi limba din meniu. Roboții motoarelor de căutare nu sunt redirecționați. Țara se află din
  adresa IP cu baza gratuită DB-IP (descărcată lunar pe server; IP-ul nu pleacă nicăieri) sau din Cloudflare,
  dacă siteul trece prin el.
- **Prețuri în euro și forinți**, calculate din lei la cursul de referință BNR (citit automat în fiecare zi
  lucrătoare) — sau la un curs introdus manual, plus un adaos opțional. Fără curs, siteul rămâne în lei.
  Totalurile, reducerile și livrarea se calculează direct în valuta clientului. Comanda păstrează valuta, cursul
  folosit și echivalentul în lei (vizibile în panou). Panoul și portalul partenerilor rămân în lei.
- **Livrare în afara României:** Ungaria 20 € (afișat în forinți), celelalte țări europene 25 €; România rămâne
  22 lei. La finalizarea comenzii clientul alege țara; câmpurile adresei se adaptează (județ doar pentru România).
  **Plata ramburs doar pentru livrările în România.** Tarifele și lista țărilor: Setări → Livrare și termene.
- **Stripe** pentru plata cu cardul în euro și forinți (Setări → Plăți: cheia secretă și secretul webhookului,
  cu pașii explicați și buton „Testează conexiunea Stripe”). Comenzile în lei se plătesc în continuare prin
  **Banca Transilvania iPay** — utilizatorul și parola API de la BT se completează în aceeași pagină
  (Setări plăți și livrare → Plăți), apoi „Testează conexiunea BT iPay” și bifa „Plata cu cardul este activă”.
- **Notificări interne pe mai multe adrese** (implicit office@optoplus.ro și jeremias@optica-optofarm.ro):
  comandă nouă, plată primită, comandă anulată și orice cerere de pe site (contact, parteneriat, ajutor la
  lentile, verificare din configurator). Adresele se schimbă din Setări → Contact.
- **Utilizatori:** buton „Editează” în listă; în fișa utilizatorului, pe lângă roluri, se pot bifa drepturi
  suplimentare (grupate pe module). Un coleg poate acorda doar drepturi pe care le are și el; modificările se
  auditează.
- Setări → **Valute și țări**: cursul curent, „Citește acum cursul BNR”, cursul manual, adaosul, detectarea limbii
  după țară (se poate opri) și „Descarcă acum baza de țări (DB-IP)”.
- Traducerile noi (țări, livrare, mesaje) în engleză și maghiară; sumele în euro și forinți se traduc corect în
  textele existente.
- Corectură: formularele de pe site (contact, parteneriat, ajutor la lentile) dădeau „prea multe cereri” dacă
  clientul tocmai trecuse prin configurator; limita de 6 trimiteri pe minut se numără acum separat.

## [1.0.16] — 2026-11-14

Se poate instala direct peste 1.0.0 – 1.0.15.

- **Lentilele fotocromatice, într-un singur card la pasul „Tratamente”:** „Lentile fotocromatice — +250 lei”, cu
  variantele lui; clientul alege una (sau niciuna), apoi culoarea. O singură ilustrație (în casă / în mașină /
  afară) urmează varianta și culoarea alese.
  - **Transitions** („Pentru fiecare zi”): se închide până la 80%; verde, gri, maro; indicii 1,50, 1,60, 1,74.
  - **Xtractive** („Și pentru condus”): se închide și în mașină; verde, gri, maro; indicii 1,50, 1,60, 1,67.
  - **PhotoFast** („Culori la modă”): albastru sau mov; doar indicele 1,60.
  - **Heliomatic** („Varianta simplă”, fostul Helio): se închide 50–60%; doar indicele 1,56 — apare la clienți
    după ce se adaugă lentile 1,56 în panou.
  - Dacă o variantă nu există pentru lentila aleasă, cardul spune cu ce indice se poate alege (ex. „PhotoFast:
    se poate alege cu lentilele cu indicele 1,60”), cu legătură înapoi la lentile.
- **Ramele fără contur (prindere prin găurire):** nu se mai blochează fotocromaticele; se blochează lentilele cu
  indicele 1,50 și 1,56 (apar indisponibile la pasul „Lentile”, cu explicația). 1,60, 1,67 și 1,74 se pot alege,
  cu orice tratament.
- Bannerul din prima pagină despre fotocromatice are textul nou (dacă pagina nu a fost editată din panou; altfel
  noul text rămâne ciornă, de publicat de echipă).
- Toate textele noi au traducere în engleză și maghiară; s-au tradus și mesajele de compatibilitate (ex. „ochelari
  de citit”, „rame pe fir”), care rămăseseră în română pe /en/ și /hu/.
- Nimic nu se șterge: culorile și rândurile vechi Helio rămân în istoric (comenzile vechi le afișează corect), dar
  sunt inactive. Prețurile și textele modificate deja din panou nu se suprascriu.

## [1.0.15] — 2026-11-09

Se poate instala direct peste 1.0.0 – 1.0.14.

- **Siteul în engleză și maghiară:** comutator de limbă sus, în meniu — pe ecranele late „RO · EN · HU”, pe
  ecranele mai mici și pe telefon un buton cu globul și limba curentă (lista completă e și în meniul lateral).
  Adresele: `/en/…` și `/hu/…` (româna rămâne fără prefix), cu legăturile hreflang pentru motoarele de căutare.
- **Ce e tradus:** interfața, prima pagină, catalogul și filtrele, paginile ramelor (inclusiv cele 405 descrieri),
  lentilele și tratamentele, configuratorul complet, coșul, finalizarea comenzii, contul clientului, portalul
  pentru parteneri, ghidurile, întrebările frecvente, pagina „mod lucru” și emailurile comenzii (clientul le
  primește în limba în care a comandat). Traducerile sunt făcute automat și **trebuie verificate**.
- **Textele juridice rămân în română** (versiunea valabilă), cu o notă în engleză / maghiară.
- **Panou → Site → Traduceri (EN, HU):** fiecare text românesc cu traducerea lui, căutare, stare („de verificat”,
  „verificată”, „din siteul vechi”, „lipsă”) și corectare. „Scanează siteul” găsește textele noi (ex. o ramă
  adăugată); scanarea rulează și zilnic, din cron. O traducere marcată „verificată” nu e suprascrisă de
  actualizări.
- Meniul de sus încape acum la orice lățime de ecran, în toate limbile.

## [1.0.14] — 2026-11-09

Se poate instala direct peste 1.0.0 – 1.0.13.

- **Codurile de reducere din modulul WordPress (protocol MAPN) funcționează pe noul site:**
  - **LENTILE25:** 25% la lentile și tratamente (rama nu se reduce), permanent; cere dovada (legitimație,
    cupon de pensie);
  - **STUDENT10:** încă 10%, cumulat cu LENTILE25 (cele două se adună: 25% + 10% din prețul lentilelor), valabil
    până la 31 octombrie 2026, 23:59:59 — deci **deja expirat**; data se poate prelungi din panou;
  - în coș se pot pune mai multe coduri; fiecare arată dacă s-a aplicat, a expirat sau nu există;
  - la finalizarea comenzii clientul încarcă dovada (fotografie sau PDF, max. 10 MB). Fără ea comanda nu se
    plasează. Dovada e privată (nu are adresă publică): se deschide din panou, la comandă, în secțiunea
    „Dovezi pentru reduceri”, unde se poate marca „verificată”; fiecare deschidere se înregistrează în jurnal.
- **Promoții (Panou → Prețuri → Promoții):** se pot aplica la „Lentile și tratamente (tot în afară de ramă)”,
  procentul se poate calcula din prețul inițial (reducerile cumulate se adună), iar textul dovezii cerute se
  scrie pe promoție. O reducere pentru o categorie de beneficiari (ex. pensionari) cere acum un cod: înainte nu
  se aplica deloc, pentru că clientul nu avea unde să-și declare categoria.
- **„Modifică configurația” din coș** nu mai duce la „pagină inexistentă” după ce sesiunea expiră: configurațiile
  din coș rămân ale vizitatorului cât timp e păstrat coșul (30 de zile). Dacă configurația e salvată în contul
  clientului, iar acesta a fost delogat, siteul îl duce la autentificare și apoi înapoi la configurație.

## [1.0.13] — 2026-11-09

Se poate instala direct peste 1.0.0 – 1.0.12.

- **Tratamentele se aleg ușor și prețul lor intră în total:** la pasul „Tratamente” căsuța de bifat nu se vedea,
  iar butoanele din ilustrații („Cu antireflex”, „Cu filtru”) schimbau doar desenul. Acum căsuța se vede, lângă
  preț apare „Adaugă” / „✓ Adăugat”, un clic oriunde pe card alege tratamentul, iar „Cu antireflex” / „Cu filtru”
  îl adaugă (și „Fără” îl scoate). Totalul se recalculează imediat.

## [1.0.12] — 2026-11-07

Se poate instala direct peste 1.0.0 – 1.0.11.

- **Aspect nou, de magazin online:** titluri moderne fără serife, culori mai vii, butoane rotunjite.
- **Prima pagină:** bandă de anunț sus (textul se schimbă din Setări → Lansare), bannere mari care se schimbă
  singure (cu desene de persoane și fotografiile produselor), scurtături colorate, categorii (Femei, Bărbați,
  Copii, Clip-on, Optofarm, Lentile), rafturi cu cele mai noi rame și cu Optofarm. Lentila 3D s-a mutat mai jos,
  în secțiunea laboratorului. Dacă prima pagină a fost modificată din panou, varianta nouă rămâne ciornă.
- **Catalog, lentile, configurator:** antet colorat cu scurtături spre categorii; lentilele pe panouri colorate,
  câte unul pe familie; configuratorul începe cu trei variante clare, fiecare cu butonul ei.
- **Pagina ramei:** poze și descriere în stânga, cumpărarea în dreapta (rămâne vizibilă la derulare), ramele
  similare într-un raft derulabil. Pe telefon pagina nu mai iese din ecran.
- **Datele firmei:** OFA SRL, CUI 29223337, J2011001019267, sediul în sat Crăciunești nr. 235/A, C5, com.
  Crăciunești, jud. Mureș (din registrul ANAF). Adresa veche din subsol (Str. Poștei nr. 3, Târgu Mureș) a fost
  înlocuită. Ce a fost completat deja în Setări → Firma nu se suprascrie.
- În subsol: „Powered by VITIM”.

## [1.0.11] — 2026-11-06

Se poate instala direct peste 1.0.0 – 1.0.10.

- **Fotocromatic Xtractive activ:** 250 lei, pe toate lentilele care au și Helio, la toți indicii (1.50, 1.60,
  1.67, 1.74), în culorile Maro, Gri, Albastru, Verde, Mov.
- **Fotocromatic Helio:** pe lângă Maro și Gri (cu intensitățile 65% / 85% de până acum), are acum și Albastru,
  Verde și Mov, la toți indicii.
- **Ramele fără contur (montaj prin găurire): niciun fotocromatic,** nici Helio, nici Xtractive — clientul vede
  ambele variante inactive, cu motivul. Verificarea de specialist pentru Xtractive pe găurire a fost înlocuită
  de această interdicție.
- În fișa ramei din panou, tipul se numește acum „Fără contur (montaj prin găurire, șuruburi/capse)”.
- Prețurile și culorile modificate deja în panou nu sunt suprascrise.

## [1.0.10] — 2026-11-05

Se poate instala direct peste 1.0.0 – 1.0.9.

- **Fotocromatic Helio și Fotocromatic Xtractive:** Helio se închide doar afară, la soare (în mașină
  parbrizul oprește razele UV); Xtractive se închide și în mașină, deci e potrivit și pentru condus. Clientul
  poate alege un singur fotocromatic; ilustrația are acum și poziția „În mașină”, ca să se vadă diferența.
- **Xtractive se activează din panou:** e adăugat la aceleași lentile ca Helio, dar **inactiv, fără preț și
  fără culori**, până le completează laboratorul (Catalog → Tratamente lentile → Xtractive → culorile; apoi la
  fiecare lentilă: prețul, culorile permise și starea). Un tratament nu se poate activa pe o lentilă cu preț 0.
- **Culorile se văd mereu,** ca buline mari; un clic pe o culoare bifează și tratamentul.
- **Reguli noi:** ramele fără ramă, cu lentilele prinse prin găurire, nu se pot combina cu Helio (lentilele
  pentru găurire sunt din alt material) — clientul vede tratamentul inactiv, cu motivul; cu Xtractive, comanda
  trece prin verificarea specialistului. La ochelarii de citit nu se oferă niciun fotocromatic.
- Regula pentru găurire funcționează pentru ramele marcate „Fără ramă (prindere în șuruburi/capse)” la
  Catalog → Produse → rama → Tip ramă.

## [1.0.9] — 2026-11-05

Se poate instala direct peste 1.0.0 – 1.0.8.

- **Configurator, pasul „Tratamente”:** un tratament pe care regulile nu îl permit pentru alegerea clientului
  (ex. fotocromatic la ochelarii de citit) apare inactiv, cu motivul, în loc să fie oferit cu preț și respins
  abia după bifare. Nuanța fotocromaticului e cerută la trimitere, fără mesaj roșu în timp ce clientul alege.
- **Nuanța în comandă:** fișa de producție, comanda din panou, pagina comenzii pentru client și portalul
  partenerilor afișează „Fotocromatic (Gri 85%)”, nu codul intern („gri_85”). Clientul vede acum pe pagina
  comenzii și tratamentele alese.
- **Panou → Catalog → Tratamente lentile, nou:** numele și textele „Ce face” / „Limite” afișate clientului,
  activ/inactiv, nuanțele (etichetă, culoare, activă) și tratamente noi.
- **La fiecare lentilă:** se bifează nuanțele permise (ex. la indicele 1.60 doar 85%) și se poate adăuga un
  tratament care lipsește, cu prețul lui.
- Prețul lentilei din panou se numește „Preț B2C final” când firma nu e plătitoare de TVA. În meniu se
  evidențiază doar secțiunea deschisă.

## [1.0.8] — 2026-11-03

Se poate instala direct peste 1.0.0 – 1.0.7.

- **Utilizatori, acțiuni direct în listă:** „Retrimite invitația” (pentru cine nu s-a autentificat încă) sau
  „Resetare parolă”, plus „Șterge” / „Dezactivează”. Starea „invitat, neautentificat” arată cine nu și-a
  activat încă contul. Aceleași acțiuni sunt și în fișa utilizatorului.
- **Ștergerea** e definitivă doar pentru conturile care nu s-au autentificat niciodată (invitații neacceptate,
  conturi create din greșeală). Un coleg care a lucrat deja apare în istoricul comenzilor, al producției și
  în jurnalul de audit: contul lui se **dezactivează** (nu se mai poate autentifica, sesiunile se închid),
  ca istoricul să rămână corect; se poate reactiva oricând.
- Protecții: nu vă puteți șterge propriul cont, ultimul administrator tehnic activ nu poate fi șters sau
  dezactivat, iar un administrator tehnic poate fi șters doar de alt administrator tehnic. Toate acțiunile
  cer reconfirmarea identității și se înregistrează în jurnalul de audit.

## [1.0.7] — 2026-11-03

Se poate instala direct peste 1.0.0 – 1.0.6.

- **Setări → Email (SMTP), nou:** serverul prin care siteul trimite emailuri (confirmări și stări de comandă,
  resetări de parolă, invitații). Se completează serverul, portul, criptarea, utilizatorul și parola (păstrată
  criptat), adresa și numele expeditorului. Butonul „Trimite un email de test” arată exact ce răspunde serverul.
  Secțiunea e vizibilă pentru administratorul tehnic.
- Corectură: **crearea unui utilizator nou dădea eroare** când emailul nu putea fi trimis (la instalare,
  adresa expeditorului rămăsese goală). Acum contul se creează, iar panoul spune clar că emailul nu a plecat
  și ce e de făcut. Adresa expeditorului are mereu o valoare (setarea, apoi emailul de contact).
- Resetările de parolă (personal și clienți) nu mai dau eroare dacă emailul nu pleacă; invitațiile pentru
  parteneri spun clar dacă emailul nu a putut fi trimis.
- Detaliul comenzii din panou nu mai afișează „din care TVA 0,00 lei” când firma nu e plătitoare de TVA.

## [1.0.6] — 2026-11-02

Se poate instala direct peste 1.0.0 – 1.0.5.

- **Pagină nouă „Pentru clinici și parteneri”:** deschidere cu macheta animată a portalului (comandă rapidă,
  urmărirea unei lucrări pas cu pas, „rețetă verificată de specialist”), carduri „Pentru cine este portalul”,
  **turul interactiv al portalului** (comandă rapidă, import CSV, urmărirea producției, oferte, documente,
  echipa) care se derulează singur sau la apăsare, formularul de parteneriat cu „Ce urmează după cerere” și
  datele de contact pentru parteneri. Machetele folosesc date evident fictive și nu afișează prețuri.
- **Autentificare dedicată partenerilor** (`/portal/autentificare/`). Corectură: un partener neautentificat
  care deschidea `/portal/` ajungea la autentificarea personalului din panou.
- **Portalul partenerilor, mai prietenos:** bandă de întâmpinare, meniu tip file, carduri cu pictograme,
  „Cerere de ofertă” direct din panou și, până la prima comandă, o explicație ilustrată a etapelor.
- Banda pentru parteneri de pe prima pagină: card luminos cu urmărirea animată a unei lucrări.
- Corectură: nota despre TVA din portal ține cont că firma nu este plătitoare de TVA.
- Dacă ați editat deja pagina „Pentru clinici și parteneri” în panou, nu este suprascrisă: varianta nouă
  rămâne ciornă în Panou → Site → Pagini. Blocurile noi („Deschidere pentru parteneri”, „Pentru cine”,
  „Turul portalului”) se pot edita ca oricare altele.

## [1.0.5] — 2026-11-01

Se poate instala direct peste 1.0.0 – 1.0.4.

- **Site mai luminos:** fundaluri deschise (bleu, crem, piersică) în locul secțiunilor bleumarin închise, pete de
  culoare animate în prima secțiune, fotografii colorate de lentile din laboratorul nostru în locul celor maro.
- **Animații:** titlurile, cardurile, pașii și fotografiile apar lin la derulare; cardurile se ridică la trecerea
  mouse-ului; lentila din prima secțiune „plutește”. Vizitatorii care au cerut din sistem mai puțină mișcare
  văd pagina fără animații.
- **Bandă cu rame** pe prima pagină („Rame alese pentru tine”), care derulează continuu fotografiile ramelor din
  catalog și se oprește la trecerea mouse-ului.
- **Videoclipul nostru de pe YouTube** („Video Prezentare | Fabrica de lentile”) pe pagina „Producția noastră”:
  pornește singur, fără sunet, când ajunge pe ecran. Pe prima pagină pornește la apăsare. Se încarcă de pe
  youtube-nocookie.com; dacă YouTube nu îl poate reda, rămâne imaginea clipului cu link spre YouTube.
  Videoclipul, textele și pornirea automată se schimbă din Panou → Site → Pagini (blocul „Video YouTube”).
- Paginile pe care le-ați modificat deja în panou **nu sunt suprascrise**: varianta nouă rămâne ciornă, de
  publicat dacă vă convine. Politica de cookie-uri primește un paragraf despre YouTube, tot ca ciornă de verificat.
- Corectură: linkul vechi `/b2b/` duce acum la autentificarea partenerilor (`/portal/`).

## [1.0.4] — 2026-11-01

Se poate instala direct peste 1.0.0 – 1.0.3.

- Corectură: filtrele de la „Ochelari și rame” (pentru cine, material, construcție, tip ramă, formă, marcă,
  culoare, mărime, preț) nu se vedeau pe calculator; pe telefon erau sub butonul „Filtrează și ordonează”.
- Corectură: după o actualizare, paginile păstrate în cache puteau folosi stilurile vechi. Acum cache-ul
  paginilor se reînnoiește automat la fiecare versiune nouă.

## [1.0.3] — 2026-11-01

Se poate instala direct peste 1.0.0 – 1.0.2.

- Corectură: pe telefon, cu meniul deschis, linkurile nu se puteau apăsa (fundalul întunecat al meniului
  stătea deasupra lor). Acum toate paginile și submeniurile se deschid la atingere; pagina din spate nu mai
  derulează cât timp meniul e deschis.

## [1.0.2] — 2026-11-01

Se poate instala direct peste 1.0.0 sau 1.0.1.

- **Mod lucru (site în pregătire), pornit automat la această actualizare:** vizitatorii văd pagina „Noul magazin
  Optoplus prinde contur”, cu telefonul și emailul; panoul rămâne accesibil, iar personalul autentificat vede
  siteul normal. Pagina răspunde „503 — revine curând”, ca Google să nu scoată siteul din căutări.
  Se oprește la lansare din Panou → Setări → Lansare.
- **Imaginile produselor:** după înlocuirea WordPress-ului pe același domeniu, imaginile nu se mai puteau descărca
  de la vechile adrese (404). Aplicația le ia acum din pachetul de imagini (două arhive ZIP, dezarhivate în
  `optoplus/shared/`), iar cronul le procesează în lot de ~45 de secunde pe minut (aprox. 150 de imagini pe
  minut). Imaginile eșuate se repun automat la coadă la instalarea acestei actualizări.

- Panou → Prețuri: editorul de promoții (procent, sumă fixă, preț fix; pe comandă, rame, lentile, tratamente,
  categorii, mărci sau produse; perioadă, canal, limite de utilizare) și cupoane.
- Panou → Liste de preț B2B: prețuri pe cod (SKU ramă sau cod lentilă), cu praguri cantitative; adăugare în bloc.
- Panou → Site → Bibliotecă media: încărcare de imagini (reencodate, fără metadate; SVG respins), text alternativ.
- Panou → Administrare → Import WooCommerce: simulare fără scriere, import pe bucăți, reconciliere, starea
  imaginilor și reîncercarea celor eșuate.

## [1.0.1] — 2026-11-01

Se poate instala direct peste 1.0.0.

- Instalatorul și pagina de recuperare folosesc culorile Optoplus.
- Construirea pachetelor nu mai copiază pachetele de dezvoltare.

## [1.0.0] — 2026-11-01

Prima versiune a noii platforme Optoplus (instalare inițială).

- Siteul public: catalogul de rame importat din WooCommerce, lentilele produse în laboratorul propriu,
  configuratorul ghidat cu ilustrații interactive, coș, finalizarea comenzii, conturi de client.
- Plăți: numerar la livrare, transfer bancar, card prin Banca Transilvania iPay (după completarea datelor în
  Setări → Plăți).
- Portalul pentru parteneri B2B, fluxul de producție cu aprobarea specialistului optic, CRM, panoul de
  administrare, actualizări ZIP semnate, backup criptat.
