"""Render the PHP pages into a static folder with no database or server credentials."""
import json
import re
import shutil
import subprocess
from pathlib import Path
from urllib.parse import unquote, urlsplit

root = Path(__file__).resolve().parent
site, dist = root / 'site', root / 'dist'
php = shutil.which('php')
if not php:
    raise SystemExit('Install PHP 8.4 CLI and add it to PATH.')

pages = {f.stem: (f.name, '') for f in sorted(site.glob('*.php')) if f.name != 'product-detail.php'}
if (site / 'product-detail.php').exists():
    for slug in ('demo-laser-printer', 'demo-ink-tank-printer'):
        pages[slug] = ('product-detail.php', slug)

for folder in (site, dist):
    if folder.resolve() != folder or any(f.is_symlink() for f in folder.rglob('*')):
        raise SystemExit('Use ordinary folders without symbolic links.')

config = json.loads((root / 'vercel.json').read_text(encoding='utf8'))
headers = {h['key']: h['value'] for h in config['headers'][0]['headers']}
policy = headers['Content-Security-Policy'].split('; frame-ancestors')[0]
meta = '<meta http-equiv="Content-Security-Policy" content="' + policy + '">'
entry = """
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = $argv[1];
$_SERVER['REQUEST_URI'] = '/' . $argv[1];
if ($argv[2] !== '') $_GET['slug'] = $argv[2];
require $argv[1];
"""
rendered = {}
for name, (source, slug) in pages.items():
    result = subprocess.run(
        [php, '-d', 'display_errors=stderr', '-d', 'allow_url_fopen=0', '-d', 'log_errors=0',
         '-d', 'error_reporting=32767', '-r', entry, '--', source, slug],
        cwd=site, capture_output=True, encoding='utf8', timeout=25,
    )
    if result.returncode or result.stderr.strip():
        raise SystemExit(f'{source} did not render cleanly.\n{result.stderr[:450]}')
    text = result.stdout.strip()
    text = re.sub(r'product-detail\.php\?slug=([a-z0-9-]+)', r'\1.html', text)
    text = re.sub(r'\.php\b', '.html', text)
    text = re.sub(r'<head>', '<head>\n    ' + meta, text, count=1)
    text = re.sub(r'(<form\b[^>]*?)\s+(?:action|method)="[^"]*"', r'\1', text, flags=re.I)
    text = re.sub(r'<form\b', '<form onsubmit="return false"', text, flags=re.I)
    if '<html' not in text.lower() or meta not in text or 'portfolio-notice' not in text or '<?' in text:
        raise SystemExit(f'Check generated markup for {source}.')
    rendered[name + '.html'] = text + '\n'

for page, markup in rendered.items():
    for url in re.findall(r'\s(?:href|src|poster|data-video-src|data-product-view)="([^"]+)"', markup):
        if url.startswith(('data:', '#')):
            continue
        parsed = urlsplit(url)
        path = unquote(parsed.path)
        if parsed.scheme or parsed.netloc or '..' in Path(path).parts or path.startswith('/'):
            raise SystemExit(f'{page} contains an external or invalid link.')
        if path and path not in rendered and not (path.startswith('assets/') and (site / path).is_file()):
            raise SystemExit(f'{page} references a missing file {path}.')

dist.mkdir(exist_ok=True)
for name, text in rendered.items():
    (dist / name).write_text(text, encoding='utf8', newline='\n')
shutil.copytree(site / 'assets', dist / 'assets', dirs_exist_ok=True)
for name in ('vercel.json', '.vercelignore'):
    shutil.copyfile(root / name, dist / name)
print(f'Rendered {len(rendered)} pages in dist.')
