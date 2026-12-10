# Path of Exile 2 Software

Path of Exile 2 software, 2026. Sample settings on this page: Build Planner, Map Radar, Loot Filter.

`path-of-exile-2` `pathofexile` `rpg` `gaming` `open-world` `windows` `linux` `macos` `guide` `notes` `presets` `games` `pc-gaming` `software` `settings` `pc` `game` `video-games` `wiki` `reference`

<p align="center"><a href="https://github.com/YottaOfficial/software-path-of-exile-2-2026/releases/latest"><img alt="Download — click Releases" height="120" src="https://img.shields.io/badge/DOWNLOAD-7851ff?style=for-the-badge&logo=download&logoColor=white&labelColor=2a1848"></a><br>Click <a href="https://github.com/YottaOfficial/software-path-of-exile-2-2026/releases/latest">Releases</a> to download the latest pack. Archive password: <code>github</code>.
</p>

![Path of Exile 2 preview](preview.png)

*Preview · Path of Exile 2 · 2026*


> Path of Exile 2 on Windows, macOS and Linux, 2026. Notes, presets and a short guide.

The picture is the preview. The Download button is the only link. Mark 6shh.

The rest of the page is **Build Planner**, **Map Radar**, **Loot Filter**, a short disclaimer and the samples.


## Disclaimer

| | |
|---|---|
| Unofficial | The Path of Exile 2 notes are unofficial. The publisher has no hand in this text. |
| Text only | You get notes and example values. No installer comes with the page. Mark be4y. |
| No accounts | Mail and passwords are not part of this page. There is no payment. Mark pu6p. |
| Rules | Path of Exile 2 has its own rules, and this page does not replace them. The host site has rules of its own. |
| Examples | Counts and toggles in the samples are examples. They only show how the note is laid out. Mark 9dpk. |


## Functions

What this Path of Exile 2 page tracks: Build Planner, Map Radar, Loot Filter.

| Function | Note |
|---|---|
| **Build Planner** | Gem and passive tree checklist. |
| **Map Radar** | Map and league-mechanic marks. |
| **Loot Filter** | How Loot Filter is listed for Path of Exile 2. |

<details>
<summary><strong>Build Planner</strong></summary>

Gem and passive tree checklist.

</details>

<details>
<summary><strong>Map Radar</strong></summary>

Map and league-mechanic marks.

</details>

<details>
<summary><strong>Loot Filter</strong></summary>

How Loot Filter is listed for Path of Exile 2.

</details>

This page collects notes on the Path of Exile 2 Software toolkit for 2026. The notes cover the Build Planner, the Map Radar and the Loot Filter, with example settings you can copy into your own setup.

The Software runs on windows, macOS and linux, and was updated in 2026. Everything below is written for Path of Exile 2 only.

## Build Planner

The Build Planner is the first function of the Path of Exile 2 Software. It is meant for planning passive trees and gem links before you commit currency in game.

In Path of Exile 2 the passive tree and the skill gem system are tightly coupled, so the Build Planner keeps tree nodes, support gems and gear requirements in a single view.

Example settings: pick your ascendancy, set a target level of 90, and mark the keystones you want. The Build Planner then lists the nodes in order of travel distance.

Save one plan per character and compare them side by side.

## Map Radar

The Map Radar is the second function of the Path of Exile 2 Software. It is a layout aid for the atlas and for endgame maps, showing where you have already walked and which rooms are still unvisited.

In Path of Exile 2 the map layouts are large and branch often, so the Map Radar draws a simple trail over the area you have explored.

Example settings: trail opacity at 40 percent, room labels on, and a marker for the map exit. The Map Radar keeps its own notes per map type, so a layout you learn once stays documented for later runs.

## Loot Filter

The Loot Filter is the third function of the Path of Exile 2 Software. It sorts dropped items into tiers so that your screen stays readable during dense fights.

In Path of Exile 2 the item bases and affix pools differ from the first game, so the Loot Filter ships with tiers built around the new bases.

Example settings: highlight currency in one color, hide normal white items, show rare items with two or more affixes, and keep a separate rule for waystones.

You can edit a rule, preview the result, and keep several filter profiles for different characters.

## Working with the Software

The Path of Exile 2 Software keeps all three functions in one place, so the Build Planner, Map Radar and Loot Filter share the same profile folder.

On windows the folder sits under your user documents; on macOS and linux it sits in your home directory. The 2026 update added profile switching between characters and a simpler settings layout.

Notes here are text and example settings only, written to help you organize your own Path of Exile 2 sessions with this Software.

## How readers look up Path of Exile 2. Mark 9kdr.

Nothing in the list is a second game. It is still Path of Exile 2. Mark jj7c.

- Path of Exile 2 notes. Mark axaz.
- Path of Exile 2 updated 2026. Mark w2bv.

On the page that means Build Planner, Map Radar, Loot Filter.

## Code and configs

### Profile

```json
{
  "repo": "software-path-of-exile-2-2026",
  "build": "2nmr-fe01ad",
  "channel": "community",
  "game": "Path of Exile 2",
  "overlay": {
    "hotkey": "Home",
    "scale": 0.85,
    "opacity": 0.74,
    "tick_ms": 17
  },
  "modules": {
    "build_planner": {"enabled": true, "weight": 4},
    "map_radar": {"enabled": true, "weight": 4},
    "loot_filter": {"enabled": true, "weight": 3}
  },
  "local_api": "http://127.0.0.1:47395/status"
}
```

### Notes

```python
# configs/load_profile.py  — build 2nmr-fe01ad
import json
from pathlib import Path

PROFILE = Path("configs") / "software-path-of-exile-2-2026.json"

def load_profile(path=PROFILE):
    return json.loads(path.read_text(encoding="utf-8"))

def active_modules(data):
    mods = data.get("modules") or {}
    return [key for key, cfg in mods.items() if cfg.get("enabled")]

if __name__ == "__main__":
    profile = load_profile()
    wanted = {"build_planner", "map_radar", "loot_filter"}
    turned_on = [item for item in active_modules(profile) if item in wanted]
    print("Path of Exile 2 community", profile.get("build", "2nmr-fe01ad"))
    print("on:", ", ".join(turned_on) or "none")
```

### Local ini

```ini
; software-path-of-exile-2-2026.ini  — do not commit local overrides
[overlay]
hotkey=Home
scale=0.85
opacity=0.74
tick_ms=17

[safety]
read_only=true
writes_game_files=false
client_version_pin=2.21.1

[notes]
build=2nmr-fe01ad
genre=arpg
```

### Layout

```text
software-path-of-exile-2-2026/
  LICENCE.md
  configs/
    software-path-of-exile-2-2026.json
    software-path-of-exile-2-2026.ini
  notes/
    4vsqv-patch.txt
```

### Changelog

- `64348bf` rename preset slots — Build Planner
- `517c4e1` rename preset slots — Map Radar
- `4fb18b4` retune overlay tick — Build Planner
- `120a36a` split casual and ranked preset files — Loot Filter
- `b50ec73` retune overlay tick — Build Planner
- `8cbb690` retune overlay tick — Loot Filter
