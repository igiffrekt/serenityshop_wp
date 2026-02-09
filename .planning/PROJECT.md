# Serenity — 3D Nyomtatott Kisállat Emlékek Webshop

## What This Is

Egyedi, prémium webshop 3D nyomtatott kisállat szobrok és kapcsolódó emlékek (urna, tábla, lámpa, Funko Pop bábu, kulcstartó) értékesítésére. A webshop fő feladata, hogy végigvezesse a vásárlót egy személyre szabott termék megrendelésén — egyszerűen és érthetően — kiváltva a jelenlegi kézi Instagram DM-alapú rendelési folyamatot. Kétnyelvű (magyar + angol), prémium megjelenéssel.

## Core Value

A vásárló egyszerűen és gyorsan tudjon személyre szabott kisállat emléket rendelni — képfeltöltéstől az árajánlatig — anélkül, hogy DM-ben kelljen egyeztetni.

## Requirements

### Validated

(None yet — ship to validate)

### Active

- [ ] WordPress sablon alapú webshop kétnyelvű (HU+EN) támogatással
- [ ] Termékoldal fix áras termékekkel (szobor, urna, tábla, Funko Pop, kulcstartó, lámpa)
- [ ] Termékopciók kezelése (egyedi festés fix felárral, lámpa fény/szöveg opciók, stb.)
- [ ] Sürgősségi felár opció (fix % pótlék)
- [ ] Árajánlat kérés űrlap kiskedvenc képfeltöltéssel
- [ ] Rendelési csatornák: Instagram DM link + email
- [ ] Fizetési információ: előreutalás + Revolut
- [ ] Gyártási idő kommunikáció (2-10 hét)
- [ ] Egyedi webdesign készítése (bővített fázis)
- [ ] Egyedi webdesign lefejlesztése — egyedi fejlesztésű weboldal (bővített fázis)
- [ ] Chatbot ügyfélkommunikációhoz — árazási kérdések és GYIK (bővített fázis)
- [ ] Lépésről-lépésre termék konfigurátor (kiskedvenc típus → termék → opciók → képfeltöltés → árajánlat) (bővített fázis)
- [ ] Termék elérhetőség egyszerű ki/bekapcsolása admin felületről (bővített fázis)
- [ ] AI line art generálás kisállat képéből vektoros formátumba — belső használatra (bővített fázis)

### Out of Scope

- Online fizetés (kártyás/PayPal) — nem szükséges, előreutalás és Revolut elegendő
- Mobilalkalmazás — web-first megközelítés
- Automatikus rendeléskezelő rendszer (ERP) — túl komplex v1-hez
- Vásárlói fiók/regisztráció — árajánlat-alapú modell, nem kosaras webshop
- Rendelés státusz követés chatbotban — nem prioritás, email elég

## Context

- **Jelenlegi helyzet:** Instagram-alapú közönség, rendelések DM-ben érkeznek, kézzel kezelik
- **Meglévő anyagok:** Termékfotók, pontos árlista, logo és arculat kész
- **Infrastruktúra:** Domain és tárhely megvan
- **Line art tábla termék:** Kiskedvenc fotójából 2D line art készül, 3D nyomtatva két plexi lap közé kerül (15x10cm). Jelenleg kézzel/szoftverrel készül minden line art
- **Célpiac:** Magyar + nemzetközi (Instagram-ről érkező vásárlók)
- **Üzleti modell:** Fix áras termékek, árajánlat-alapú rendelés (nem kosaras vásárlás)

## Constraints

- **Tech stack:** WordPress sablon alapú (alap fázis), majd egyedi fejlesztés (bővített fázis)
- **Nyelv:** Kétnyelvű (magyar + angol) kötelező
- **Fizetés:** Csak előreutalás és Revolut — nincs online payment gateway
- **Árazás:** Fix árak + fix felár egyedi festésre + fix % sürgősségi pótlék
- **Gyártási idő:** 2-10 hét, kommunikálni kell a vásárlónak

## Termékek és árazás

| Termék | Alap ár | Opciók |
|--------|---------|--------|
| Kisállat szobor | 63.000 Ft | Egyedi festés (fix felár) |
| Urna | Fix ár | Egyedi festés (fix felár) |
| Fizikai tábla (15x10cm) | Fix ár | Line art a kiskedvencről |
| Funko Pop kis bábu | Fix ár | — |
| Kulcstartó | Fix ár | Módosított opció |
| Egyedi lámpa (30cm) | Fix ár | Hideg/meleg fény, szöveg |

## Key Decisions

| Decision | Rationale | Outcome |
|----------|-----------|---------|
| Fokozatos fejlesztés (alap → bővített) | Gyorsabban piacra kerül az alap webshop, közben a bővítések fejleszthetők | — Pending |
| WordPress sablon alap fázisban | Költséghatékony indulás, később egyedire cserélhető | — Pending |
| Árajánlat-alapú modell (nem kosár) | A termékek személyre szabottak, nem polcról mennek — árajánlat kell | — Pending |
| Chatbot csak GYIK + árazás | A rendelés felvétel marad űrlap-alapú, chatbot a gyakori kérdésekre válaszol | — Pending |
| AI line art csak belső használatra | A vásárló nem látja az AI outputot, csak a csapat használja gyorsításra | — Pending |
| Fix % sürgősségi felár | Egyszerűbb kezelni, mint egyedi kalkuláció | — Pending |

---
*Last updated: 2026-02-09 after initialization*
