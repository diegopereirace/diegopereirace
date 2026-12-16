import { readFileSync } from 'node:fs';

const src = readFileSync(new URL('../assets/js/main.js', import.meta.url), 'utf8');
const start = src.indexOf('function revealPlays(');
const end = src.indexOf('function bindScrollReveal(');
if (start < 0 || end < start) throw new Error('revealPlays ausente em main.js');
Function(`${src.slice(start, end)}\nassertRevealPlays();`)();
