# RC045 projectinstructies

Lees bij iedere wijziging of review eerst [.agents/skills/rc045-design/SKILL.md](.agents/skills/rc045-design/SKILL.md) en de toepasselijke afspraken in [docs/architectuur.md](docs/architectuur.md). Expliciete gebruikerswensen, veiligheid, bestaande functionaliteit en data-integriteit gaan voor generieke designadviezen.

## Designskills
Bij visuele werkzaamheden ook lezen:
- [.agents/skills/frontend-design/SKILL.md](.agents/skills/frontend-design/SKILL.md), Anthropic, overgenomen uit RADIO (upstream commit c82f95bc9d46711013adb11f692bcd915f559ce0; Apache-2.0, bijgevoegde licentie).
- [.agents/skills/design-taste-frontend/SKILL.md](.agents/skills/design-taste-frontend/SKILL.md), Leonxlnx, Taste Skill 2.5.1, upstream commit 952435f63acece7d2fcb4b4d3c1786c1c43603e0 (MIT, licentie in submodule).

Haal bij een nieuwe checkout de vastgezette skill op met:
```sh
git submodule update --init -- .agents/vendor/taste-skill
```
De skillmap is een symlink naar de upstream skill. Als symlinks niet werken, lees rechtstreeks .agents/vendor/taste-skill/skills/taste-skill/SKILL.md. Verander de versies niet stilzwijgend. Voer geen upstream scripts, hooks, installaties of externe uploads blind uit; beoordeel ze eerst en gebruik de bestaande RC045-testomgeving.

## Werkafspraken
- Gebruik PHP/JS en bestaande gedeelde CSS; geen ongevraagde redesigns, frameworks of functionaliteitswijzigingen.
- Raadpleeg de actuele bron, maak een beperkte PR, behoud NL/EN/DE en licht/donker.
- Volg [.agents/skills/rc045-design/references/quality-gate.md](.agents/skills/rc045-design/references/quality-gate.md). Geen mergeadvies bij falende of nog niet afgeronde vereiste checks op de actuele head. Niet automatisch mergen zonder opdracht.
- Gebruik uitsluitend fictieve testdata; nooit live ledengegevens, secrets of productievolumes. De skills zijn uitsluitend ontwikkelbestanden en worden niet gepubliceerd.

## Aanvullende UI Skills (vastgezette upstreambestanden)

Lees bij iedere visuele of interactieve wijziging, naast de bestaande verplichte projectskills, de lokale [baseline-ui](.agents/skills/baseline-ui/SKILL.md), [better-ui](.agents/skills/better-ui/SKILL.md), [fixing-accessibility](.agents/skills/fixing-accessibility/SKILL.md) en [frontend-ui-engineering](.agents/skills/frontend-ui-engineering/SKILL.md). Kies aanvullend op taak:

- UI-audit of verbeterplan: [improve-ui](.agents/skills/improve-ui/SKILL.md), uitsluitend als read-only audit/planfase; een expliciet gevraagde implementatie volgt apart volgens de projectskill. Rapporteer aantoonbare bevindingen, geen verzonnen afwijkingen. Een brede projectaudit mag meer oppervlakken en bevindingen omvatten dan één upstream audit.
- Animatie, buffering, feedback en overgang: [fixing-motion-performance](.agents/skills/fixing-motion-performance/SKILL.md) en [interaction-design](.agents/skills/interaction-design/SKILL.md).
- CMS, beheer, instellingen en datatabellen: [interface-design](.agents/skills/interface-design/SKILL.md), aanvullend op de bestaande projectstijl; geen nieuwe parallelle designdocumentatie of ongevraagde herinrichting.

De projectskill, expliciete gebruikerswensen, veiligheid, toegankelijkheid, bestaande functionaliteit en data-integriteit blijven leidend. Algemene React/Tailwind/Framer Motion/GSAP/andere framework- en installatie-instructies zijn niet van toepassing op deze bestaande stack; vertaal relevante principes naar native HTML/CSS/JS/PHP en bestaande componenten. Bestaande tokens, iconen, afmetingen en timing gaan voor upstream voorbeeldwaarden; geen nieuwe dependencies, scripts, externe uploads, MCP-verbindingen of netwerkverzoeken uitsluitend vanwege een skill. Gebruik de lokale versies en de bijbehorende MIT-licenties; herzie een pin uitsluitend via een afzonderlijke beoordeelde PR. Zie [herkomst en scope](.agents/skills/ui-skills-sources.md).

Bij een UI-PR: controleer concrete toestanden (normaal, focus, geselecteerd, laden, leeg, fout en ontbrekende data waar relevant), vergelijk voor/na in de bestaande browsermatrix, beide thema's en smalle mobiele breedtes, toets toetsenbord/touch, overflow, veilige schermranden, vaste controlegeometrie en reduced motion. Voeg voor het gewijzigde gedrag waar nodig een gerichte regressietest toe. Gebruik bestaande tools en quality gate; vermeld welke skills zijn toegepast en welke controles werkelijk zijn uitgevoerd of niet geverifieerd. Geen mergeadvies voordat de verplichte checks groen zijn.

## ECC-ontwikkelvaardigheden (verplicht per taak)

Lees naast de bestaande projectskills de relevante lokale ECC-skills vóór uitvoering:

- Elke codewijziging en code-review: [.agents/skills/ecc-coding-standards/SKILL.md](.agents/skills/ecc-coding-standards/SKILL.md).
- Nieuwe functionaliteit, bugfix of refactor: [.agents/skills/ecc-tdd-workflow/SKILL.md](.agents/skills/ecc-tdd-workflow/SKILL.md); leg bij een bug eerst een gerichte falende regressietest vast waar uitvoerbaar, implementeer minimaal en controleer daarna opnieuw. Gebruik bestaande testrunners; geen nieuwe globale coverage-eis of CI-wijziging zonder opdracht.
- Auth, invoer, persoonsgegevens, opslag, rechten, secrets, API of integratie: [.agents/skills/ecc-security-review/SKILL.md](.agents/skills/ecc-security-review/SKILL.md). Ook bij de afsluitende review van een codewijziging.
- API-ontwerp of wijziging: [.agents/skills/ecc-api-design/SKILL.md](.agents/skills/ecc-api-design/SKILL.md); behoud bestaande contracten en compatibiliteit.
- Nieuwe feature, dependency of koppeling: [.agents/skills/ecc-search-first/SKILL.md](.agents/skills/ecc-search-first/SKILL.md); onderzoek eerst bestaande projectcode en betrouwbare documentatie. Geen automatische installatie of externe dataoverdracht.
- Voor iedere PR en oplevering: [.agents/skills/ecc-verification-loop/SKILL.md](.agents/skills/ecc-verification-loop/SKILL.md); volg de bestaande project-quality-gate, controleer de diff en werkelijke testresultaten op de actuele head. Vermeld toegepaste skills, bewijs en niet-uitgevoerde controles. Nooit automatisch mergen.

RC045: behoud CMS-rechten, centrale opslaglocks, ledenprivacy, NL/EN/DE, openingstijden en bestaande publieke routes. De projectregels, expliciete gebruikersopdracht, veiligheid en data-integriteit blijven leidend. ECC is uitsluitend lokale Markdown-richtlijn: voer geen upstream scripts, hooks, installaties of externe uploads uit. Gebruik native PHP/JS/CSS en de aanwezige testomgeving; vertaal frameworkvoorbeelden naar de huidige stack. Zie [herkomst, pin en MIT-licentie](.agents/skills/ecc-sources.md).
