// Generatore di QR code (byte mode, correzione M, versioni 1-13) e contenuto EPC per il bonifico SEPA.
(() => {
  // Per versione: codeword di correzione per blocco, poi coppie [numero blocchi, codeword dati]
  const BLOCKS = [null,
    [10, [1, 16]], [16, [1, 28]], [26, [1, 44]], [18, [2, 32]], [24, [2, 43]], [16, [4, 27]], [18, [4, 31]],
    [22, [2, 38], [2, 39]], [22, [3, 36], [2, 37]], [26, [4, 43], [1, 44]], [30, [1, 50], [4, 51]], [22, [6, 36], [2, 37]], [22, [8, 37], [1, 38]]];
  const ALIGN = [null, [], [6, 18], [6, 22], [6, 26], [6, 30], [6, 34], [6, 22, 38], [6, 24, 42], [6, 26, 46], [6, 28, 50], [6, 30, 54], [6, 32, 58], [6, 34, 62]];
  const EXP = [], LOG = [];
  for (let i = 0, x = 1; i < 255; i++) { EXP[i] = x; LOG[x] = i; x <<= 1; if (x & 256) x ^= 0x11d; }
  const mul = (a, b) => a && b ? EXP[(LOG[a] + LOG[b]) % 255] : 0;

  const correction = (data, count) => {
    let gen = [1];
    for (let i = 0; i < count; i++) {
      const next = new Array(gen.length + 1).fill(0);
      gen.forEach((g, j) => { next[j] ^= g; next[j + 1] ^= mul(g, EXP[i]); });
      gen = next;
    }
    const rest = [...data, ...new Array(count).fill(0)];
    for (let i = 0; i < data.length; i++) {
      const factor = rest[i];
      if (factor) gen.forEach((g, j) => { rest[i + j] ^= mul(g, factor); });
    }
    return rest.slice(data.length);
  };

  const MASKS = [(r, c) => (r + c) % 2 === 0, r => r % 2 === 0, (r, c) => c % 3 === 0, (r, c) => (r + c) % 3 === 0,
    (r, c) => (Math.floor(r / 2) + Math.floor(c / 3)) % 2 === 0, (r, c) => (r * c) % 2 + (r * c) % 3 === 0,
    (r, c) => ((r * c) % 2 + (r * c) % 3) % 2 === 0, (r, c) => ((r + c) % 2 + (r * c) % 3) % 2 === 0];

  const penalty = m => {
    const n = m.length; let score = 0, dark = 0;
    const line = get => {
      let run = 1, bits = get(0) ? '1' : '0';
      for (let i = 1; i < n; i++) {
        bits += get(i) ? '1' : '0';
        if (get(i) === get(i - 1)) { run++; if (run === 5) score += 3; else if (run > 5) score++; } else run = 1;
      }
      for (let i = 0; i + 11 <= n; i++) { const s = bits.substr(i, 11); if (s === '10111010000' || s === '00001011101') score += 40; }
    };
    for (let i = 0; i < n; i++) { line(j => m[i][j]); line(j => m[j][i]); }
    for (let r = 0; r < n; r++) for (let c = 0; c < n; c++) {
      if (m[r][c]) dark++;
      if (r && c && m[r][c] === m[r - 1][c] && m[r][c] === m[r][c - 1] && m[r][c] === m[r - 1][c - 1]) score += 3;
    }
    return score + Math.floor(Math.abs(dark * 20 / (n * n) - 10)) * 10;
  };

  const encode = text => {
    const bytes = [...new TextEncoder().encode(text)];
    let version = 0, capacity = 0;
    for (let v = 1; v < BLOCKS.length && !version; v++) {
      capacity = BLOCKS[v].slice(1).reduce((sum, [count, size]) => sum + count * size, 0);
      if (4 + (v > 9 ? 16 : 8) + bytes.length * 8 <= capacity * 8) version = v;
    }
    if (!version) throw new Error('Testo troppo lungo per il QR');

    let bits = '0100' + bytes.length.toString(2).padStart(version > 9 ? 16 : 8, '0') + bytes.map(b => b.toString(2).padStart(8, '0')).join('');
    bits += '0'.repeat(Math.min(4, capacity * 8 - bits.length));
    bits += '0'.repeat((8 - bits.length % 8) % 8);
    const words = bits.match(/.{8}/g).map(b => parseInt(b, 2));
    for (let i = 0; words.length < capacity; i++) words.push(i % 2 ? 0x11 : 0xec);

    const [ecCount, ...groups] = BLOCKS[version];
    const data = []; let at = 0;
    groups.forEach(([count, size]) => { for (let i = 0; i < count; i++) { data.push(words.slice(at, at + size)); at += size; } });
    const ec = data.map(block => correction(block, ecCount));
    const stream = [];
    for (let i = 0; i < Math.max(...data.map(b => b.length)); i++) data.forEach(b => { if (i < b.length) stream.push(b[i]); });
    for (let i = 0; i < ecCount; i++) ec.forEach(b => stream.push(b[i]));

    const n = version * 4 + 17;
    const base = Array.from({ length: n }, () => new Array(n).fill(null));
    const finder = (row, col) => {
      for (let r = -1; r < 8; r++) for (let c = -1; c < 8; c++) {
        if (row + r < 0 || row + r >= n || col + c < 0 || col + c >= n) continue;
        const ring = Math.max(Math.abs(r - 3), Math.abs(c - 3));
        base[row + r][col + c] = ring !== 2 && ring < 4;
      }
    };
    finder(0, 0); finder(0, n - 7); finder(n - 7, 0);
    ALIGN[version].forEach(r => ALIGN[version].forEach(c => {
      if (base[r][c] !== null) return;
      for (let i = -2; i < 3; i++) for (let j = -2; j < 3; j++) base[r + i][c + j] = Math.max(Math.abs(i), Math.abs(j)) !== 1;
    }));
    for (let i = 8; i < n - 8; i++) { if (base[6][i] === null) base[6][i] = i % 2 === 0; if (base[i][6] === null) base[i][6] = i % 2 === 0; }
    base[n - 8][8] = true;
    if (version > 6) {
      let rem = version;
      for (let i = 0; i < 12; i++) rem = (rem << 1) ^ ((rem >> 11) * 0x1f25);
      const info = version << 12 | rem;
      for (let i = 0; i < 18; i++) { const bit = (info >> i & 1) === 1, a = n - 11 + i % 3, b = Math.floor(i / 3); base[a][b] = bit; base[b][a] = bit; }
    }
    const format = (m, mask) => {
      const value = mask; // livello M = 00
      let rem = value;
      for (let i = 0; i < 10; i++) rem = (rem << 1) ^ ((rem >> 9) * 0x537);
      const info = (value << 10 | rem) ^ 0x5412;
      const bit = i => (info >> i & 1) === 1;
      for (let i = 0; i < 6; i++) m[i][8] = bit(i);
      m[7][8] = bit(6); m[8][8] = bit(7); m[8][7] = bit(8);
      for (let i = 9; i < 15; i++) m[8][14 - i] = bit(i);
      for (let i = 0; i < 8; i++) m[8][n - 1 - i] = bit(i);
      for (let i = 8; i < 15; i++) m[n - 15 + i][8] = bit(i);
    };
    format(base, 0);

    const all = stream.map(w => w.toString(2).padStart(8, '0')).join('');
    let best = null, bestScore = Infinity;
    MASKS.forEach((mask, index) => {
      const m = base.map(row => row.slice()); let k = 0;
      for (let right = n - 1; right > 0; right -= 2) {
        if (right === 6) right = 5;
        for (let step = 0; step < n; step++) {
          const up = ((right + 1) & 2) === 0, r = up ? n - 1 - step : step;
          for (const c of [right, right - 1]) if (base[r][c] === null) { m[r][c] = (all[k++] === '1') !== mask(r, c); }
        }
      }
      format(m, index);
      const score = penalty(m);
      if (score < bestScore) { best = m; bestScore = score; }
    });
    return best;
  };

  const svg = text => {
    const m = encode(text), size = m.length + 8;
    const path = m.flatMap((row, r) => row.map((on, c) => on ? 'M' + (c + 4) + ' ' + (r + 4) + 'h1v1h-1z' : '')).join('');
    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + size + ' ' + size + '" shape-rendering="crispEdges"><path fill="#fff" d="M0 0h' + size + 'v' + size + 'H0z"/><path fill="#000" d="' + path + '"/></svg>';
  };

  // EPC069-12, "SEPA Credit Transfer": lo standard letto dalle app bancarie.
  const epc = ({ name, iban, amount, reason }) => ['BCD', '002', '1', 'SCT', '', name, iban, 'EUR' + amount.toFixed(2), '', '', reason].join('\n');

  window.DemoQr = { svg, epc };
})();
