/* =========================================================
   Shubham & Harsha — Wedding e-invitation
   script.js

   EDIT EVERYTHING IN `WEDDING` BELOW. The layout reads from it.
   - Artwork: caricatures only, no real photos. Put each file in
     assets/caricatures/ and set its path below ('' = not ready yet).
   - Fields marked  // PLACEHOLDER  were not in the printed card.
   - Times are IST (Asia/Kolkata), 24-hour "HH:MM".
   ========================================================= */

const WEDDING = {
  groom: {
    name: 'Shubham',
    formal: 'Shubham',
    role: 'The groom',
    grandparents: 'Late Smt. Sajjan Devi & Late Shri Madangopal Ji Fatehpuria',
    parents: 'Smt. Lata Fatehpuria & Shri Sudarshan Kumar Fatehpuria',
    art: '',   // caricature of the groom, e.g. 'assets/caricatures/groom.jpeg'
    artAlt: 'Caricature of Shubham',
  },
  bride: {
    name: 'Harsha',
    formal: 'Harsha',
    role: 'The bride',
    grandparents: 'Smt. Lalita Devi & Late Shri Ramnarayan Ji Garg (Taluka)',
    parents: 'Smt. Urmila Devi & Shri Pradeep Ji Agarwal',
    art: '',   // caricature of the bride, e.g. 'assets/caricatures/bride.jpeg'
    artAlt: 'Caricature of Harsha',
  },

  weddingDate: '2026-11-26',
  countdownTarget: '2026-11-26T00:00:00+05:30',
  city: 'Jaipur',

  blessing: 'Shri Ganeshaya Namah',
  invocations: ['Shri Ganeshaya Namah', 'Shri Guruve Namah', 'Shri Rani Sati Dadi Namah'],
  shloka: ['Om Vakratunda Mahakaya Suryakoti Samaprabha,', 'Nirvighnam Kuru Me Deva Sarva-Karyeshu Sarvada.'],
  grace: 'By the boundless grace of the Almighty',
  inviteText: 'request the pleasure of your company, with love and respect, at the auspicious wedding celebration.',
  inviteBlessing: 'Kindly grace the occasion and bless the newlyweds.',
  closing: 'Your presence and blessings will make our celebrations complete.',

  /* Main couple caricature for the top of the page. '' shows the Shubh Vivah crest instead. */
  coupleArt: { src: '', alt: 'Caricature of Shubham and Harsha' },
  /* Closing caricature near the end of the page. '' hides that section. */
  closingArt: { src: 'assets/caricatures/welcome.jpeg', alt: 'Caricature of Shubham and Harsha seated together under the words Welcome to our wedding' },

  /* Venues are referenced by key from events. mapUrl (an exact shared location link) is used
     for Directions when set; otherwise mapQuery is searched on Google Maps. */
  venues: {
    residence: { name: 'Fatehpuria residence', address: '152, Vishweshwaraiya Nagar, Gopalpura Bypass, Jaipur', mapQuery: '152 Vishweshwaraiya Nagar Gopalpura Bypass Jaipur', mapUrl: 'https://maps.app.goo.gl/bnrN1VrRBx7LbN3u5' },
    kibana: { name: 'Kibana Banquet Hall', address: 'Durgapura, Jaipur', mapQuery: 'Kibana Banquet Hall Durgapura Jaipur' },
    maharaja: { name: 'Maharaja Banquet', address: 'B-5, C-Scheme, Jaipur', mapQuery: 'Maharaja Banquet B-5 C-Scheme Jaipur', mapUrl: 'https://share.google/oFpU7hsVId0Qkp4ts' },
    advaita: { name: 'Gyanjee’s Advaita', address: 'Sirsi Road, Jaipur', mapQuery: 'Gyanjee’s Advaita, 353 Sirsi Road, Jaipur' },
  },

  /* One section per function. items[].time = 'HH:MM' (IST) or null with a display label.
     art = that function's caricature ('' shows a matching poster until it arrives); artAlt optionally describes it.
     dressCode is optional — leave '' to hide. */
  events: [
    {
      key: 'ganesh', art: 'assets/caricatures/ganesh-nimantran.jpeg', artAlt: 'Lord Ganesha seated on a lotus, with Om Gan Ganapataye Namah and the Vakratunda shloka', title: 'Ganesh Nimantran', gloss: 'Inviting Lord Ganesha to bless the wedding', date: '2026-11-20', tone: 'saffron', icon: 'diya',
      items: [{ label: 'Ganesh Nimantran', time: '10:00', extra: 'followed by lunch' }], venue: 'residence', dressCode: ''
    },
    {
      key: 'sankadi', art: 'assets/caricatures/sankadi-bindayak.jpeg', artAlt: 'Caricature of Shubham seated on a chowki while his family blesses him with ubtan', title: 'Sankadi Bindayak', gloss: 'Seeking blessings before the festivities', date: '2026-11-23', tone: 'vermilion', icon: 'kalash',
      items: [{ label: 'Sankadi Bindayak', time: '10:00', extra: 'followed by lunch' }], venue: 'residence', dressCode: ''
    },
    {
      key: 'mehendi', art: 'assets/caricatures/mehendi.jpeg', title: 'Mehendi', gloss: 'Henna, music and a long lunch', date: '2026-11-24', tone: 'emerald', icon: 'leaf',
      items: [{ label: 'Mehendi', time: '10:30' }, { label: 'Lunch', time: '12:00' }, { label: 'Dinner', time: '18:30' }], venue: 'kibana', dressCode: ''
    },
    {
      key: 'haldi', art: 'assets/caricatures/haldi.jpeg', title: 'Haldi', gloss: 'A morning of turmeric and laughter', date: '2026-11-25', tone: 'marigold', icon: 'marigold',
      items: [{ label: 'Haldi', note: 'At the pool side', noteBold: true, time: '09:00' }], venue: 'maharaja', dressCode: ''
    },
    {
      key: 'sangeet', art: 'assets/caricatures/sangeet.jpeg', title: 'Ring Ceremony & Sangeet', gloss: 'Rings, songs and dancing into the night', date: '2026-11-25', tone: 'rani', icon: 'music',
      items: [{ label: 'Ring Ceremony', time: '18:30' }, { label: 'Sangeet', time: '18:30' }, { label: 'Dinner', time: '19:00', display: '7:00 PM onwards' }], venue: 'maharaja', dressCode: ''
    },
    {
      key: 'wedding', art: 'assets/caricatures/wedding.jpeg', title: 'The Wedding', gloss: 'Vaivahik Karyakram', date: '2026-11-26', tone: 'maroon', icon: 'arch',
      items: [
        { label: 'Chaak', note: 'At the residence', time: '11:00', venue: 'residence' },
        { label: 'Ghudchadhi', note: 'At the residence', time: '13:00', venue: 'residence' },
        { label: 'Baraat departure', time: '17:30', venue: null, extra: 'from Mahalaxmi Farms, Sirsi Road' },   // leaves from its own place (see directions below), not the wedding venue
        { label: 'Dinner', time: '20:00' },
        { label: 'Panigrahan Sanskar', time: '00:00', date: '2026-11-27', display: 'Midnight' },
      ], venue: 'advaita', dressCode: '',
      // extra Directions buttons shown before the venue's own button
      directions: [{ label: 'Baraat departure', url: 'https://maps.app.goo.gl/2kEHEhyaHg9w23gH7' }],
    },
  ],

  /* Optional travel info — leave text '' to hide the block. */
  travel: [
    { title: 'Parking', text: '' },        // PLACEHOLDER
    { title: 'Accommodation', text: '' },  // PLACEHOLDER
    { title: 'Pickup & travel', text: '' } // PLACEHOLDER
  ],

  /* Family blessings (from the printed card) */
  family: [
    { title: 'Awaiting your presence', lines: ['Anil & Kaushalya Devi Fatehpuria', 'Sudarshan & Lata Fatehpuria'] },
    { title: 'Eager to welcome you', lines: ['Pushpendra & Shivangi Derewala', 'Anurag & Rajshree Fatehpuria', 'Hemant & Tanisha Fatehpuria'] },
    { title: 'Maternal family', lines: ['Anil Ji Kandoi & Anju Agarwal', 'Sanjay Ji Kandoi & Vandana Agarwal', 'Keshav Agarwal & Khushboo Agarwal'], sub: 'Kandoi family, Ajmer' },
    { title: 'Looking forward to seeing you', lines: ['Kishan, Harish, Mahesh, Santosh', 'Akshat, Keshav', 'Raghav & Amisha'], sub: 'and the entire Fatehpuria family' },
    { title: 'With special regards', lines: ['Jaimala & Mahendra Ji Derewala', 'Pratibha & Rajesh Ji Tambaku Wale', 'Surbhi & Rishi Ji Jain'] },
    { title: 'Little ones waiting for you', lines: ['Krishang, Yashita, Aahan, Aarna, Rishvi, Krishiv, Anant, Ananya, Kushagra, Dhruvika'] },
  ],
  kidsNote: '“Please come to my Chacha’s wedding. You must, you must!”',
  business: {
    groomSide: ['S. K. Jewellers International, Jaipur', 'Passion & Fashion, Jaipur', 'Shri Fatehpuria Jewels, Jaipur'],
    brideSide: ['Nidhi Enterprises', 'Shri Lalita Trading Company', 'Lakshit & Company (CA)'],
  },

  sender: {
    name: 'Anil Kumar Sudarshan Kumar Fatehpuria',
    address: '152, Vishweshwaraiya Nagar, Gopalpura Bypass, Jaipur',
    phones: ['9928630305', '9829056842', '9680791091'],
  },

  /* Music: put an mp3 at assets/audio/ and set url to use it.
     Leave '' to play a soft synthesised tanpura-and-bells tune. */
  music: { url: 'assets/audio/rupak-tiary-qpid-rote-gachey-khobor-mp3pm_Lz1daSZc.mp3' },

  shareUrl: '',  // PLACEHOLDER — the final public link; '' uses the current page address
};

/* ================= Helpers ================= */
const ASSET_BASE = window.INVITE_ASSET_BASE || '';
const assetPath = (p) => (!p || /^(https?:|\/|data:)/.test(p) ? p : `${ASSET_BASE}${p}`);
const $ = (s, el = document) => el.querySelector(s);
const $$ = (s, el = document) => [...el.querySelectorAll(s)];
const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
const DAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

function parseDate(iso) { const [y, m, d] = iso.split('-').map(Number); return new Date(Date.UTC(y, m - 1, d)); }
function dayName(iso) { return DAYS[parseDate(iso).getUTCDay()]; }
function longDate(iso) { const d = parseDate(iso); return `${dayName(iso)}, ${d.getUTCDate()} ${MONTHS[d.getUTCMonth()]} ${d.getUTCFullYear()}`; }
function fmtTime(hhmm) {
  const [h, m] = hhmm.split(':').map(Number);
  const ap = h >= 12 ? 'PM' : 'AM'; const h12 = h % 12 || 12;
  return `${h12}:${String(m).padStart(2, '0')} ${ap}`;
}
function ordinal(n) { const s = ['th', 'st', 'nd', 'rd'], v = n % 100; return n + (s[(v - 20) % 10] || s[v] || s[0]); }
function itemTime(it) { return it.display || (it.time ? fmtTime(it.time) : ''); }
function mapsLink(q) { return `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(q)}`; }
function venueLink(v) { return v.mapUrl || mapsLink(v.mapQuery); }

/* Small inline icons */
const ICONS = {
  lotus: '<svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"><path d="M16 26c-3-3-4-7-0-14 4 7 3 11 0 14Z"/><path d="M16 26c-4-1-8-4-9-10 5 0 8 4 9 10Z"/><path d="M16 26c4-1 8-4 9-10-5 0-8 4-9 10Z"/><path d="M4 26h24"/></svg>',
  diya: '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M24 6c3 5 4 8 0 12-4-4-3-7 0-12Z" fill="currentColor" fill-opacity=".18"/><path d="M8 26c4 8 10 11 16 11s12-3 16-11Z"/><path d="M6 26h36M18 41h12"/></svg>',
  kalash: '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><circle cx="24" cy="9" r="4" fill="currentColor" fill-opacity=".18"/><path d="M16 14c3 2 13 2 16 0M18 15c-1 3-1 4 0 5M30 15c1 3 1 4 0 5"/><path d="M15 20h18c5 5 5 14-2 19H17c-7-5-7-14-2-19Z"/><path d="M14 28h20"/></svg>',
  leaf: '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M24 42C10 34 10 16 24 6c14 10 14 28 0 36Z" fill="currentColor" fill-opacity=".12"/><path d="M24 42V12M24 20l-6-5M24 26l7-6M24 32l-7-5M24 37l6-4"/></svg>',
  marigold: '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5"><g fill="currentColor" fill-opacity=".14"><circle cx="24" cy="12" r="6"/><circle cx="35" cy="20" r="6"/><circle cx="31" cy="33" r="6"/><circle cx="17" cy="33" r="6"/><circle cx="13" cy="20" r="6"/></g><circle cx="24" cy="24" r="5" fill="currentColor" fill-opacity=".35"/></svg>',
  music: '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><ellipse cx="24" cy="24" rx="16" ry="9" fill="currentColor" fill-opacity=".12"/><path d="M8 24v4c0 5 7 9 16 9s16-4 16-9v-4M8 24c0 5 7 9 16 9s16-4 16-9"/><circle cx="24" cy="10" r="3"/><path d="M27 10h8"/></svg>',
  arch: '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M8 44V22c0-3 2-5 4-5 0-5 4-8 8-7 1-3 3-5 4-5s3 2 4 5c4-1 8 2 8 7 2 0 4 2 4 5v22" fill="currentColor" fill-opacity=".1"/><path d="M4 44h40M17 44V30a7 7 0 0 1 14 0v14"/></svg>',
  pin: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg>',
  share: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="18" cy="5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="19" r="2.5"/><path d="M8.2 10.8l7.6-4.4M8.2 13.2l7.6 4.4"/></svg>',
  link: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M10 14a4 4 0 0 0 5.7 0l3-3A4 4 0 0 0 13 5.3l-1 1"/><path d="M14 10a4 4 0 0 0-5.7 0l-3 3A4 4 0 0 0 11 18.7l1-1"/></svg>',
  up: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 19V5M6 11l6-6 6 6"/></svg>',
};
function icon(name) { return ICONS[name] || ''; }
function hydrateIcons(root = document) {
  $$('svg[data-icon]', root).forEach((el) => {
    const tpl = document.createElement('div'); tpl.innerHTML = icon(el.dataset.icon);
    const svg = tpl.firstElementChild; if (!svg) return;
    svg.setAttribute('aria-hidden', 'true');
    if (el.getAttribute('style')) svg.setAttribute('style', el.getAttribute('style'));
    if (el.getAttribute('class')) svg.setAttribute('class', el.getAttribute('class'));
    el.replaceWith(svg);
  });
}

/* ================= Render ================= */
function render() {
  const W = WEDDING;
  const binds = {
    blessing: esc(W.blessing),
    names: `${esc(W.groom.name)} &amp; ${esc(W.bride.name)}`,
    namesStacked: `${esc(W.groom.name)}<span class="amp">&amp;</span>${esc(W.bride.name)}`,
    initials: `${esc(W.groom.name[0])}${esc(W.bride.name[0])}`,
    dateLong: esc(longDate(W.weddingDate)),
    dateShort: esc(W.weddingDate.split('-').reverse().join(' . ')),
    cityLine: `Celebrating in ${esc(W.city)}`,
    closing: esc(W.closing),
  };
  $$('[data-bind]').forEach((el) => { const v = binds[el.dataset.bind]; if (v != null) el.innerHTML = v; });

  // artwork shown in the full-screen viewer, in page order
  const art = [];
  const artBtn = (src, alt, extra = '') => {
    const resolved = assetPath(src);
    art.push({ src: resolved, alt });
    return `<button type="button" class="art-btn" data-art="${art.length - 1}" aria-label="View full size: ${esc(alt)}"><span class="art-zoom"><img src="${esc(resolved)}" alt="${esc(alt)}" loading="lazy" decoding="async"${extra}></span></button>`;
  };
  // twinkling stars around each framed illustration
  const sparkles = [['100%', '8%', '0s'], ['-2%', '44%', '1.2s'], ['94%', '97%', '2.4s']]
    .map(([x, y, d]) => `<span class="sparkle" aria-hidden="true" style="--x:${x};--y:${y};--d:${d}"></span>`).join('');

  // hero: couple caricature, or the Shubh Vivah crest until it is ready
  $('#heroArt').innerHTML = W.coupleArt.src
    ? artBtn(W.coupleArt.src, W.coupleArt.alt)
    : `<div class="crest">
        <img class="crest-ganesh" src="${esc(assetPath('assets/images/lord-ganesha-indian-god-with-elephant-head-hinduism-animal-crown-lotus_1284-43432.avif'))}" alt="" width="96" height="96">
        <span class="crest-title">Shubh Vivah</span>
        <span class="crest-mono" role="img" aria-label="${esc(W.groom.name[0])}${esc(W.bride.name[0])} monogram"></span>
        <span class="crest-date">${esc(W.weddingDate.split('-').reverse().join(' · '))}</span>
      </div>`;
  $('#heroArch').classList.toggle('has-art', !!W.coupleArt.src);

  // formal invitation
  $('#inviteCard').innerHTML = `
    <span class="om" role="img" aria-label="Om"></span>
    <div class="invocations">${W.invocations.map((t) => `<span>${esc(t)}</span>`).join('')}</div>
    <p class="shloka">${W.shloka.map(esc).join('<br>')}</p>
    <p class="grace">${esc(W.grace)}</p>
    <p class="lineage">Grandson of <b>${esc(W.groom.grandparents)}</b></p>
    <p class="lineage">Son of <b>${esc(W.groom.parents)}</b></p>
    <p class="invite-name">${esc(W.groom.formal)}</p>
    <p class="invite-with">with</p>
    <p class="invite-name">${esc(W.bride.formal)}</p>
    <p class="lineage">Granddaughter of <b>${esc(W.bride.grandparents)}</b></p>
    <p class="lineage">Daughter of <b>${esc(W.bride.parents)}</b></p>
    <div class="divider"><svg data-icon="lotus"></svg></div>
    <p class="invite-closing">${esc(W.inviteText)}</p>
    <p class="invite-closing"><b>${esc(W.inviteBlessing)}</b></p>
    <p class="invite-closing"><b>${esc(longDate(W.weddingDate))}</b></p>`;

  // couple
  const outline = '<svg class="arch-outline" viewBox="0 0 100 140" preserveAspectRatio="none" aria-hidden="true"><path d="M0 140V52C0 44 5 39 10 37C9 28 15 21 23 21C23 11 32 5 40 7C43 2 47 0 50 0C53 0 57 2 60 7C68 5 77 11 77 21C85 21 91 28 90 37C95 39 100 44 100 52V140" fill="none" stroke="currentColor" stroke-width="1" vector-effect="non-scaling-stroke"/></svg>';
  const person = (p, rel) => `
    <article class="person">
      ${p.art ? `<div class="arch-frame reveal-arch">${outline}<div class="arch">${artBtn(p.art, p.artAlt)}</div></div>` : ''}
      <h3>${esc(p.name)}</h3>
      <p class="role">${esc(p.role)}</p>
      <p>${rel} of ${esc(p.parents)}</p>
    </article>`;
  // The couple section appears once either caricature is added
  const hasCoupleArt = !!(W.bride.art || W.groom.art);
  $('#couple').hidden = !hasCoupleArt;
  $$('[data-needs="couple"]').forEach((el) => { el.hidden = !hasCoupleArt; });
  $('#coupleGrid').innerHTML = hasCoupleArt ? person(W.bride, 'Daughter') + person(W.groom, 'Son') : '';

  // events
  $('#events').innerHTML = W.events.map((ev, n) => {
    const v = ev.venue ? W.venues[ev.venue] : null;
    const d = parseDate(ev.date);
    const artBlock = ev.art
      ? artBtn(ev.art, ev.artAlt || `Caricature of ${W.groom.name} and ${W.bride.name} for ${ev.title}`)
      : `<div class="event-poster" aria-hidden="true">
          <span class="poster-icon">${icon(ev.icon)}</span>
          <span class="poster-title">${esc(ev.title)}</span>
          <span class="poster-date">${ordinal(d.getUTCDate())} ${MONTHS[d.getUTCMonth()]}</span>
        </div>`;
    return `
    <article class="event fade-in" data-tone="${esc(ev.tone)}">
      <figure class="event-art art-reveal" data-from="${n % 2 ? 'right' : 'left'}">${artBlock}${sparkles}</figure>
      <div class="event-body">
        <p class="event-step">${String(n + 1).padStart(2, '0')}<span> / ${String(W.events.length).padStart(2, '0')}</span></p>
        <div class="event-date"><b>${d.getUTCDate()}</b><span>${MONTHS[d.getUTCMonth()]}, ${dayName(ev.date)}</span></div>
        <h3>${esc(ev.title)}</h3>
        <p class="gloss">${esc(ev.gloss)}</p>
        <ul>${ev.items.map((i) => `<li><span>${esc(i.label)}${i.note ? `<em>${i.noteBold ? `<b>${esc(i.note)}</b>` : esc(i.note)}</em>` : ''}${i.extra ? `<em>${esc(i.extra[0].toUpperCase() + i.extra.slice(1))}</em>` : ''}</span><time>${esc(itemTime(i))}</time></li>`).join('')}</ul>
        ${v ? `<p class="venue"><svg data-icon="pin"></svg><span><b>${esc(v.name)}</b>${esc(v.address)}</span></p>` : ''}
        ${ev.dressCode ? `<p class="dress">Dress code: ${esc(ev.dressCode)}</p>` : ''}
        ${v || ev.directions ? `<div class="event-actions">${[
        ...(ev.directions || []).map((d) => [d.url, d.label]),
        ...(v ? [[venueLink(v), ev.directions ? v.name : 'Directions']] : []),
      ].map(([url, label]) => `<a class="btn small" href="${esc(url)}" target="_blank" rel="noopener"><svg data-icon="pin"></svg>${esc(label)}</a>`).join('')}</div>` : ''}
      </div>
    </article>`;
  }).join('');

  // timeline grouped by date
  const byDate = {};
  W.events.forEach((ev) => ev.items.forEach((i) => {
    (byDate[ev.date] = byDate[ev.date] || []).push({ ...i, venueKey: 'venue' in i ? i.venue : ev.venue });
  }));
  $('#timeline').innerHTML = Object.keys(byDate).sort().map((date) => {
    const d = parseDate(date);
    return `<li class="tl-day fade-in"><h3>${dayName(date)}<small>${d.getUTCDate()} ${MONTHS[d.getUTCMonth()]}</small></h3><ul>${byDate[date].map((i) => `<li><time>${esc(itemTime(i))}</time><span>${esc(i.label)}${i.venueKey ? ` <em>at ${esc(W.venues[i.venueKey].name)}</em>` : ''}${i.extra ? `${i.venueKey ? ',' : ''} <em>${esc(i.extra)}</em>` : ''}</span></li>`).join('')
      }</ul></li>`;
  }).join('');

  // venues
  const usedFor = {};
  W.events.forEach((ev) => {
    if (ev.venue) (usedFor[ev.venue] = usedFor[ev.venue] || new Set()).add(ev.title);
    ev.items.forEach((i) => { if (i.venue) (usedFor[i.venue] = usedFor[i.venue] || new Set()).add(i.label); });
  });
  $('#venues').innerHTML = Object.entries(W.venues).filter(([k]) => usedFor[k]).map(([k, v]) => `
    <div class="venue-card fade-in">
      <p class="for">${esc([...usedFor[k]].join(' and '))}</p>
      <h3>${esc(v.name)}</h3><p>${esc(v.address)}</p>
      <a class="btn small" href="${esc(venueLink(v))}" target="_blank" rel="noopener"><svg data-icon="pin"></svg>Get directions</a>
    </div>`).join('');
  $('#travelNotes').innerHTML = W.travel.filter((t) => t.text).map((t) => `<div class="info-note"><h4>${esc(t.title)}</h4><p>${esc(t.text)}</p></div>`).join('');

  // family
  $('#familyGrid').innerHTML = W.family.map((f) => `
    <div class="family-group fade-in"><h3>${esc(f.title)}</h3>${f.lines.map((l) => `<p>${esc(l)}</p>`).join('')}${f.sub ? `<p class="sub">${esc(f.sub)}</p>` : ''}</div>`).join('');
  $('#kidsNote').textContent = W.kidsNote;
  $('#business').innerHTML = `
    <div><h4>Groom’s side</h4>${W.business.groomSide.map((b) => `<p>${esc(b)}</p>`).join('')}</div>
    <div><h4>Bride’s side</h4>${W.business.brideSide.map((b) => `<p>${esc(b)}</p>`).join('')}</div>`;

  // closing illustration
  $('#welcome').hidden = !W.closingArt.src;
  $('#closingArt').innerHTML = W.closingArt.src ? artBtn(W.closingArt.src, W.closingArt.alt) + sparkles : '';

  // footer
  const s = W.sender;
  $('#sender').innerHTML = `<p>With regards from<br><b>${esc(s.name)}</b><br>${esc(s.address)}<br>${s.phones.map((p) => `<a href="tel:+91${esc(p)}">${esc(p)}</a>`).join(', ')}</p>`;

  hydrateIcons();
  return art;
}

/* ================= Opener ================= */
function initOpener() {
  const op = $('#opener'); const btn = $('#openBtn');
  btn.focus({ preventScroll: true });
  btn.addEventListener('click', () => {
    Music.play();
    btn.disabled = true;
    const finish = () => {
      op.classList.add('done'); document.body.classList.remove('locked');
      $('#heroArch').classList.add('in');
      setTimeout(() => op.remove(), 1300);
      $('#home').focus?.();
    };
    if (reduceMotion) return finish();
    op.classList.add('opening');
    setTimeout(() => op.classList.add('flipped'), 700);
    setTimeout(finish, 2300);
  });
}

/* ================= Petals ================= */
function initPetals() {
  if (reduceMotion) return;
  $$('[data-petals]').forEach((box) => {
    const n = Number(box.dataset.petals) || 10;
    for (let i = 0; i < n; i++) {
      const p = document.createElement('span');
      p.className = 'petal' + (i % 4 === 0 ? ' gold' : '');
      p.style.left = `${Math.random() * 100}%`;
      p.style.animationDuration = `${9 + Math.random() * 9}s`;
      p.style.animationDelay = `${-Math.random() * 15}s`;
      p.style.setProperty('--drift', `${(Math.random() - .5) * 160}px`);
      p.style.opacity = (.45 + Math.random() * .45).toFixed(2);
      box.appendChild(p);
    }
  });
}

/* ================= Scroll reveals ================= */
function initReveal() {
  const targets = $$('.fade-in, .reveal-arch, .art-reveal');
  if (!('IntersectionObserver' in window) || reduceMotion) { targets.forEach((t) => t.classList.add('in')); return; }
  const io = new IntersectionObserver((entries) => {
    entries.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
  }, { threshold: .18, rootMargin: '0px 0px -8% 0px' });
  targets.filter((t) => t.id !== 'heroArch').forEach((t) => io.observe(t));
}

/* ================= Caricature motion ================= */
function initArtMotion() {
  const figs = $$('.art-reveal');
  // pause the looping effects while an illustration is off screen
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => entries.forEach((e) => e.target.classList.toggle('offscreen', !e.isIntersecting)));
    figs.forEach((f) => io.observe(f));
  }
  // gentle 3D tilt that follows the mouse (desktop only)
  if (reduceMotion || !window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
  $$('.art-reveal .art-btn').forEach((b) => {
    b.addEventListener('pointermove', (e) => {
      const r = b.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width - .5; const y = (e.clientY - r.top) / r.height - .5;
      b.style.setProperty('--ry', `${(x * 10).toFixed(2)}deg`); b.style.setProperty('--rx', `${(-y * 8).toFixed(2)}deg`);
    });
    b.addEventListener('pointerleave', () => { b.style.removeProperty('--rx'); b.style.removeProperty('--ry'); });
  });
}

/* ================= Nav state ================= */
function initScroll() {
  const nav = $('#topnav'); const topBtn = $('#topBtn');
  const links = $$('#topnav li:not([hidden]) a'); const sections = links.map((a) => $(a.getAttribute('href')));
  let ticking = false;
  const update = () => {
    ticking = false;
    const y = window.scrollY; const vh = window.innerHeight;
    if (nav) {
      nav.classList.toggle('show', y > vh * .6);
      let current = sections[0];
      sections.forEach((s) => { if (s && s.getBoundingClientRect().top < vh * .35) current = s; });
      links.forEach((a, i) => a.classList.toggle('active', sections[i] === current));
    }
    topBtn.classList.toggle('show', y > vh);
  };
  window.addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
  update();
  topBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }));
}

/* ================= Countdown ================= */
function initCountdown() {
  const box = $('#countdown'); const target = new Date(WEDDING.countdownTarget).getTime();
  const units = [['days', 864e5], ['hours', 36e5], ['minutes', 6e4], ['seconds', 1e3]];
  box.innerHTML = units.map(([u]) => `<div><b data-u="${u}">0</b><span>${u}</span></div>`).join('');
  let timer;
  const tick = () => {
    let diff = target - Date.now();
    if (diff <= 0) { clearInterval(timer); box.outerHTML = '<p class="countdown-done">The celebrations have begun</p>'; return; }
    units.forEach(([u, ms]) => { const v = Math.floor(diff / ms); diff -= v * ms; $(`[data-u="${u}"]`, box).textContent = String(v).padStart(u === 'days' ? 1 : 2, '0'); });
  };
  tick(); timer = setInterval(tick, 1000);
}

/* ================= Music ================= */
const Music = (() => {
  let ctx, master, audio, playing = false, loopTimer;
  const btn = () => $('#musicBtn');
  const setUI = () => { const b = btn(); b.classList.toggle('playing', playing); b.setAttribute('aria-pressed', String(playing)); b.setAttribute('aria-label', playing ? 'Pause music' : 'Play music'); };

  // Soft tanpura drone (Pa–Sa–Sa–Sa) with occasional bell notes from a pentatonic scale
  function pluck(freq, when, gain, dur, type = 'sawtooth', cutoff = 900) {
    const o = ctx.createOscillator(); const g = ctx.createGain(); const f = ctx.createBiquadFilter();
    o.type = type; o.frequency.value = freq; f.type = 'lowpass'; f.frequency.value = cutoff;
    g.gain.setValueAtTime(0, when); g.gain.linearRampToValueAtTime(gain, when + .04); g.gain.exponentialRampToValueAtTime(.0001, when + dur);
    o.connect(f); f.connect(g); g.connect(master); o.start(when); o.stop(when + dur + .1);
  }
  function startSynth() {
    const AC = window.AudioContext || window.webkitAudioContext; if (!AC) return false;
    ctx = new AC(); master = ctx.createGain(); master.gain.value = 0;
    const delay = ctx.createDelay(); delay.delayTime.value = .38; const fb = ctx.createGain(); fb.gain.value = .32;
    master.connect(ctx.destination); master.connect(delay); delay.connect(fb); fb.connect(delay); delay.connect(ctx.destination);
    master.gain.linearRampToValueAtTime(.5, ctx.currentTime + 3);
    const Sa = 130.81; const drone = [Sa * 0.749, Sa, Sa, Sa / 2];
    const scale = [1, 9 / 8, 5 / 4, 3 / 2, 5 / 3, 2].map((r) => Sa * 4 * r);
    let step = 0;
    const schedule = () => {
      const t = ctx.currentTime + .05;
      for (let i = 0; i < 4; i++) pluck(drone[(step + i) % 4], t + i * .9, .05, 3.4, 'sawtooth', 700);
      if (Math.random() > .25) pluck(scale[Math.floor(Math.random() * scale.length)], t + .45 + Math.random() * 2, .06, 3, 'sine', 4000);
      if (Math.random() > .55) pluck(scale[Math.floor(Math.random() * scale.length)], t + 2.2, .04, 3, 'triangle', 3000);
      step++;
    };
    schedule(); loopTimer = setInterval(schedule, 3600);
    return true;
  }
  return {
    play() {
      if (playing) return;
      if (WEDDING.music.url) {
        audio = audio || Object.assign(new Audio(assetPath(WEDDING.music.url)), { loop: true, volume: .5 });
        audio.play().then(() => { playing = true; setUI(); }).catch(() => { });
        return;
      }
      if (!ctx) { if (!startSynth()) return; } else ctx.resume();
      playing = true; setUI();
    },
    pause() {
      if (audio) audio.pause();
      if (ctx) ctx.suspend();
      playing = false; setUI();
    },
    toggle() { playing ? this.pause() : this.play(); },
    init() {
      btn().addEventListener('click', () => this.toggle());
      document.addEventListener('visibilitychange', () => { if (document.hidden && playing) { this.pause(); this._resume = true; } else if (!document.hidden && this._resume) { this._resume = false; this.play(); } });
      window.addEventListener('pagehide', () => { clearInterval(loopTimer); ctx && ctx.close(); });
    },
  };
})();

/* ================= Lightbox ================= */
function initLightbox(G) {
  const lb = $('#lightbox'); const img = $('#lbImg'); let idx = 0; let lastFocus; let sx = 0;
  lb.classList.toggle('single', G.length < 2);
  const open = (i) => { idx = i; lastFocus = document.activeElement; set(); lb.classList.add('open'); document.body.classList.add('locked'); $('#lbClose').focus(); };
  const close = () => { lb.classList.remove('open'); document.body.classList.remove('locked'); lastFocus && lastFocus.focus(); };
  const set = () => { img.src = G[idx].src; img.alt = G[idx].alt; $('#lbCount').textContent = `${idx + 1} of ${G.length}`; };
  const go = (d) => { idx = (idx + d + G.length) % G.length; set(); };
  document.addEventListener('click', (e) => { const b = e.target.closest('[data-art]'); if (b) open(Number(b.dataset.art)); });
  $('#lbClose').addEventListener('click', close); $('#lbPrev').addEventListener('click', () => go(-1)); $('#lbNext').addEventListener('click', () => go(1));
  lb.addEventListener('click', (e) => { if (e.target === lb) close(); });
  document.addEventListener('keydown', (e) => {
    if (!lb.classList.contains('open')) return;
    if (e.key === 'Escape') close(); if (e.key === 'ArrowRight') go(1); if (e.key === 'ArrowLeft') go(-1);
    if (e.key === 'Tab') { const f = $$('.lb-btn', lb); const first = f[0], last = f[f.length - 1]; if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); } else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); } }
  });
  lb.addEventListener('touchstart', (e) => { sx = e.touches[0].clientX; }, { passive: true });
  lb.addEventListener('touchend', (e) => { const dx = e.changedTouches[0].clientX - sx; if (Math.abs(dx) > 50) go(dx < 0 ? 1 : -1); });
}

/* ================= Share / copy ================= */
function toast(msg) { const t = $('#toast'); t.textContent = msg; t.classList.add('show'); clearTimeout(toast._t); toast._t = setTimeout(() => t.classList.remove('show'), 2600); }
function initShare() {
  const url = WEDDING.shareUrl || location.href.split('#')[0];
  const text = `You’re invited to the wedding of ${WEDDING.groom.name} & ${WEDDING.bride.name}, ${longDate(WEDDING.weddingDate)}.`;
  const copy = async () => {
    try { await navigator.clipboard.writeText(url); toast('Link copied'); }
    catch {
      const ta = document.createElement('textarea'); ta.value = url; ta.style.position = 'fixed'; ta.style.opacity = '0'; document.body.appendChild(ta); ta.select();
      try { document.execCommand('copy'); toast('Link copied'); } catch { toast('Copy failed. Press and hold the address bar to copy the link.'); } ta.remove();
    }
  };
  $('#shareBtn').addEventListener('click', async () => {
    if (navigator.share) { try { await navigator.share({ title: document.title, text, url }); } catch (e) { if (e.name !== 'AbortError') copy(); } }
    else copy();
  });
  $('#copyBtn').addEventListener('click', copy);
}

/* ================= Boot ================= */
document.addEventListener('DOMContentLoaded', () => {
  const art = render();
  Music.init();
  initPetals();
  initOpener();
  initReveal();
  initScroll();
  initCountdown();
  initArtMotion();
  initLightbox(art);
  initShare();
});
