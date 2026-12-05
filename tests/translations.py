import gettext
from pathlib import Path

languages = Path(__file__).resolve().parent.parent / "languages"
expected = {
    "Search": "Suchen",
    "Search galleries...": "Galerien durchsuchen...",
    "PictureSearch for FooGallery requires the FooGallery plugin to be installed and activated.":
        "PictureSearch for FooGallery benötigt das installierte und aktivierte Plugin FooGallery.",
    "PictureSearch for FooGallery requires FooGallery to be installed before it can be activated.":
        "Das FooGallery-Plugin muss installiert sein, bevor PictureSearch for FooGallery aktiviert werden kann.",
    "FooGallery did not initialize for gallery: %s":
        "FooGallery wurde für die Galerie nicht initialisiert: %s",
    "Gallery not found with ID: %s": "Galerie mit dieser ID nicht gefunden: %s",
    "No images found in gallery": "Keine Bilder in der Galerie gefunden",
    "Image not found at index: %s": "Bild mit diesem Index nicht gefunden: %s",
    "Integrates FooGallery galleries into the WordPress default search. Search for images by name and description.":
        "Integriert FooGallery-Galerien in die Standardsuche von WordPress. Suchen Sie nach Bildern anhand von Namen und Beschreibung.",
}

for locale in ("de_DE", "de_DE_formal", "de_AT", "de_CH", "de_CH_informal"):
    with (languages / f"gallery-search-{locale}.mo").open("rb") as file:
        catalog = gettext.GNUTranslations(file)
    for source, translation in expected.items():
        assert catalog.gettext(source) == translation, (locale, source)

print("German translation catalogs passed")
