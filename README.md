# Agni · Internet services portfolio demo

[**Open the live demo**](https://agni-portfolio-demo.vercel.app/) · [Mobile screenshot](docs/mobile.png)

Compare home internet plans, follow a Bengali registration flow or calculate a VPS estimate. The 18-page site uses PHP templates, Bootstrap, Bootstrap Icons, Animate.css, Lottie and JavaScript.

**Use fictional details only.** Forms validate examples in the browser. No accounts, messages, payments or orders reach a service. The investor directory uses sample figures and archive entries. Prices and coverage are illustrative.

![Desktop portfolio demo](docs/desktop.png)

## Run locally

Use Python 3.10 or later and PHP 8.4 CLI with mbstring enabled. Run these commands at the repository root. No packages, environment files or credentials are needed.

```sh
python build.py
python -m http.server 8000 --bind 127.0.0.1 --directory dist
```

Open [the local demo](http://127.0.0.1:8000/). Stop it with Ctrl+C. The build checks rendered pages and asset links. To check the result, try the actions above at desktop and phone widths. For production, publish only the generated `dist` folder, including its Vercel headers. Use the PHP files for building only.

## How the examples work

[Plan data](site/partials/home-package-data.php) defines three groups of plans, area choices and legacy plan aliases. A package link carries a `pkg` query string into the registration form. The [browser code](site/assets/js/main.js) resolves it against the available choices. The VPS calculator multiplies resource quantities by their demo rates and updates the estimate. Archive filters run locally.

The PHP templates use arrays. There is no database, SQL schema, account API or payment server. The portfolio edition removes live contact destinations and financial documents and keeps all interaction on the page.

```mermaid
flowchart LR
  Data[PHP arrays] --> Pages[Page templates]
  Pages --> HTML[18 static pages]
  HTML --> UI[Plan selection and VPS calculator]
```

## Rights

This is an authorized portfolio adaptation. It is a software demonstration with no live commercial services. Brand marks and third-party components remain the property of their respective owners. This repository grants no general reuse license.
