#!/usr/bin/env python3
"""Validate local technical Wiki page names, links, manifest and source fingerprints.

Usage: python technical/tools/validate_reference.py [--source-root <AVIDEO_ROOT>]
Does not contact GitHub, publish files or run the application.
"""
import argparse
import collections
import hashlib
import json
from pathlib import Path
import re
import sys
from urllib.parse import unquote


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--source-root", type=Path)
    args = parser.parse_args()
    tech = Path(__file__).resolve().parents[1]
    wiki = tech.parent
    pages = [p for p in wiki.rglob("*.md") if ".git" not in p.parts]
    names = collections.Counter(p.stem.casefold() for p in pages)
    errors = ["Duplicate wiki page name: " + n for n, count in names.items() if count > 1]
    technical = sorted(tech.rglob("*.md"))
    for page in technical:
        relative = page.relative_to(wiki).as_posix()
        if not page.name.startswith("Technical-"): errors.append("Missing Technical- prefix: " + relative)
        content = page.read_text(encoding="utf-8")
        if not content.strip(): errors.append("Empty page: " + relative)
        if sum(line.startswith("```") for line in content.splitlines()) % 2: errors.append("Unbalanced code fence: " + relative)
        for m in re.finditer(r"https://github\.com/WWBN/AVideo/wiki/([^\s)\]<>#]+)", content):
            slug = unquote(m[1])
            if slug.casefold() not in names: errors.append("Missing wiki target " + slug + " from " + relative)
            if slug.startswith("technical/") or slug.endswith(".md"): errors.append("Filesystem path used as wiki page URL: " + relative)
        if re.search(r"[A-Za-z]:[\\/]git[\\/]|C:[\\/]Users[\\/]", content): errors.append("Machine-specific path in published page: " + relative)
    manifest = json.loads((tech / "source-manifest.json").read_text(encoding="utf-8"))
    for relative in manifest["generated_pages"]:
        if not (wiki / relative).is_file(): errors.append("Missing generated page: " + relative)
    plugin_pages = list((tech / "plugins").glob("Technical-Plugin-*.md"))
    if len(plugin_pages) != manifest["coverage"]["plugins"]: errors.append("Plugin-page count differs from source manifest")
    checked = 0
    if args.source_root:
        root = args.source_root.resolve()
        for relative, expected in manifest["source_fingerprints"].items():
            source = root / relative
            if not source.is_file(): errors.append("Missing source: " + relative)
            elif hashlib.sha256(source.read_bytes()).hexdigest() != expected: errors.append("Changed source: " + relative)
            checked += 1
    print(json.dumps(dict(technical_pages=len(technical), plugin_pages=len(plugin_pages), source_fingerprints_checked=checked, errors=errors), indent=2))
    return 1 if errors else 0


if __name__ == "__main__":
    sys.exit(main())
