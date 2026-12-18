# Ahsanul Furqon: Portfolio

Personal portfolio website. Fully static (HTML, Tailwind CSS, vanilla JS), bilingual (English / Indonesian), hosted on GitHub Pages.

## Structure

```
index.html            Single page; both languages live in the HTML (data-lang="en" / "id")
assets/css/style.css  Built Tailwind output (committed, so Pages needs no build step)
assets/js/main.js     Language switch, mobile menu, reveal-on-scroll
assets/img/           Profile photo, Open Graph image, favicons
assets/certs/         Certificate images (identifiers redacted)
assets/cv/            CV-Ahsanul-Furqon.pdf (download button target)
src/input.css         Tailwind source
```

## Editing

1. Edit text in `index.html`. Every visible sentence has an English and an Indonesian copy.
2. If you add or change Tailwind classes, rebuild the CSS:

   ```bash
   npm install       # first time only
   npm run build     # or: npm run dev (watch mode)
   ```

3. Preview locally: `npm run serve`, then open http://localhost:5500.

The previous CodeIgniter 4 version is kept on the `archive/ci4` branch.
