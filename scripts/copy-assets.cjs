const fs = require('fs');
const path = require('path');

const root = path.join(__dirname, '..');
const manifestPath = path.join(root, 'public/build/manifest.json');

if (!fs.existsSync(manifestPath)) {
    console.error('Build manifest not found. Run vite build first.');
    process.exit(1);
}

const manifest = JSON.parse(fs.readFileSync(manifestPath, 'utf8'));

const cssEntry = manifest['resources/css/app.css'];
const jsEntry = manifest['resources/js/app.js'];

if (cssEntry) {
    const src = path.join(root, 'public/build', cssEntry.file);
    const dest = path.join(root, 'public/css/app.css');
    fs.copyFileSync(src, dest);
    console.log('Copied CSS → public/css/app.css');
}

if (jsEntry) {
    const src = path.join(root, 'public/build', jsEntry.file);
    const dest = path.join(root, 'public/js/app.js');
    fs.copyFileSync(src, dest);
    console.log('Copied JS → public/js/app.js');
}
