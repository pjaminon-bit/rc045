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
