"""Build dist/beebi-adventskalender.zip, an installable WordPress plugin.

Usage: python build-wp.py
"""
import pathlib
import zipfile

ROOT = pathlib.Path(__file__).resolve().parent
SLUG = "beebi-adventskalender"
OUT = ROOT / "dist" / f"{SLUG}.zip"

FILES = {
    f"{SLUG}/{SLUG}.php": ROOT / "wordpress" / f"{SLUG}.php",
    f"{SLUG}/calendar/index.html": ROOT / "advent-calendar.html",
}

OUT.parent.mkdir(exist_ok=True)
with zipfile.ZipFile(OUT, "w", zipfile.ZIP_DEFLATED) as z:
    for arcname, src in FILES.items():
        z.write(src, arcname)  # forward-slash entry names, as WordPress expects
print(OUT)
