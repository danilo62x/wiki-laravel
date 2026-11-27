import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, {
  LANGUAGES,
  formatCurrency,
  formatCompact,
  formatDate,
  formatDateTime,
  formatTime,
  formatNumber,
} from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;
Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // zustand persist wraps state in { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const WK = window.WK || {};
const clone = (value) => JSON.parse(JSON.stringify(value ?? null));

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch the reactive `ui.lang` inside each magic so x-text/x-bind re-run when
// the language changes (keeps the whole UI reactive to language switching).
Alpine.magic('t', () => (key, params) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.t(key, params);
});
Alpine.magic('currency', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCompact(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDate(iso, i18n.lang);
});
Alpine.magic('datetime', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDateTime(iso, i18n.lang);
});
Alpine.magic('time', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatTime(iso, i18n.lang);
});
Alpine.magic('number', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatNumber(value, i18n.lang);
});
Alpine.magic('tArray', () => (key) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.tArray(key);
});
Alpine.magic('lang', () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.lang;
});
// Convenience: call any window.wkHelpers fn reactively to the language.
Alpine.magic('wkH', () => (name, ...args) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  const fn = window.wkHelpers && window.wkHelpers[name];
  return typeof fn === 'function' ? fn(...args) : undefined;
});

// ─── UI store — key: wk-ui (theme, sidebar, toasts, cookies, árvore) ─────────
let toastId = 0;
const savedUi = load('wk-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  /** Ids das páginas com os filhos abertos na árvore — persistido. */
  expandedPages: savedUi.expandedPages ?? [1, 4],
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.expandedPages.length;
      this.applyTheme();
      save('wk-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
        expandedPages: this.expandedPages,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },

  // ── Árvore de páginas ──
  toggleExpanded(pageId) {
    const i = this.expandedPages.indexOf(pageId);
    if (i === -1) this.expandedPages.push(pageId);
    else this.expandedPages.splice(i, 1);
  },
  expandPage(pageId) {
    if (!this.expandedPages.includes(pageId)) this.expandedPages.push(pageId);
  },
  setExpanded(ids) {
    this.expandedPages = [...new Set(ids)];
  },
  isExpanded(pageId) {
    return this.expandedPages.includes(pageId);
  },
});

// ─── Auth store — key: wk-auth (demo editor@compendio.com / demo123) ─────────
Alpine.store('auth', {
  user: load('wk-auth', { user: null }).user ?? null,

  init() {
    if (WK.user && !this.user) {
      this.user = WK.user;
    }
    Alpine.effect(() => {
      this.user;
      save('wk-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── Wiki data store — key: wk-data ──────────────────────────────────────────
// Mirrors wiki/react stores/wiki.ts: spaces / pages / revisions / comments /
// members, com as mesmas ações (movePage, markReviewed, restoreRevision…).
const nextId = (rows) => (rows.length ? Math.max(...rows.map((r) => r.id)) + 1 : 1);
const byOrder = (a, b) => a.order - b.order || a.title.localeCompare(b.title);

/** Recalcula o total de páginas de cada espaço. */
function withCounts(spaces, pages) {
  return spaces.map((s) => ({ ...s, pageCount: pages.filter((p) => p.spaceId === s.id).length }));
}

const seed = () => ({
  spaces: clone(WK.spaces || []),
  pages: clone(WK.pages || []),
  revisions: clone(WK.revisions || []),
  comments: clone(WK.comments || []),
  members: clone(WK.members || []),
});

const savedData = load('wk-data', {});
Alpine.store('wiki', {
  spaces: savedData.spaces ?? clone(WK.spaces || []),
  pages: savedData.pages ?? clone(WK.pages || []),
  revisions: savedData.revisions ?? clone(WK.revisions || []),
  comments: savedData.comments ?? clone(WK.comments || []),
  members: savedData.members ?? clone(WK.members || []),

  init() {
    Alpine.effect(() => {
      this.spaces.length;
      this.pages.length;
      this.revisions.length;
      this.comments.length;
      this.members.length;
      save('wk-data', {
        spaces: this.spaces,
        pages: this.pages,
        revisions: this.revisions,
        comments: this.comments,
        members: this.members,
      });
    });
  },

  /** Grava o estado atual (usado depois de mutações que não trocam o tamanho). */
  persist() {
    save('wk-data', {
      spaces: this.spaces,
      pages: this.pages,
      revisions: this.revisions,
      comments: this.comments,
      members: this.members,
    });
  },

  // ── Espaços ──
  addSpace(data) {
    const space = { ...data, id: nextId(this.spaces), pageCount: 0 };
    this.spaces.push(space);
    return space;
  },
  updateSpace(id, patch) {
    const s = this.spaces.find((x) => x.id === id);
    if (s) Object.assign(s, patch);
    this.persist();
  },
  removeSpace(id) {
    const removedIds = this.pages.filter((p) => p.spaceId === id).map((p) => p.id);
    this.pages = this.pages.filter((p) => p.spaceId !== id);
    this.spaces = withCounts(
      this.spaces.filter((s) => s.id !== id),
      this.pages
    );
    this.revisions = this.revisions.filter((r) => !removedIds.includes(r.pageId));
    this.comments = this.comments.filter((c) => !removedIds.includes(c.pageId));
  },

  // ── Páginas ──
  addPage(data) {
    const siblings = this.pages.filter((p) => p.spaceId === data.spaceId && p.parentId === data.parentId);
    const now = new Date().toISOString();
    const page = {
      ...data,
      id: nextId(this.pages),
      order: siblings.length,
      updatedAt: now,
      publishedAt: now,
      views: 0,
      helpful: 0,
      notHelpful: 0,
    };
    this.pages.push(page);
    this.spaces = withCounts(this.spaces, this.pages);
    return page;
  },
  updatePage(id, patch, summary) {
    const current = this.pages.find((p) => p.id === id);
    if (!current) return;

    // Toda alteração de corpo guarda a versão anterior no histórico.
    const bodyChanged =
      patch.blocks !== undefined && JSON.stringify(patch.blocks) !== JSON.stringify(current.blocks);
    if (bodyChanged) {
      this.revisions.push({
        id: nextId(this.revisions),
        pageId: id,
        authorId: current.authorId,
        at: new Date().toISOString(),
        summary: summary || 'Edição do corpo da página',
        blocksBefore: clone(current.blocks),
      });
    }

    // Trocar de espaço devolve a página ao primeiro nível.
    const movedSpace = patch.spaceId !== undefined && patch.spaceId !== current.spaceId;
    Object.assign(current, patch, {
      parentId: movedSpace ? patch.parentId ?? null : patch.parentId ?? current.parentId,
      updatedAt: new Date().toISOString(),
    });
    this.spaces = withCounts(this.spaces, this.pages);
    this.persist();
  },
  removePage(id) {
    // Os filhos sobem um nível em vez de sumirem junto.
    this.pages = this.pages
      .filter((p) => p.id !== id)
      .map((p) => (p.parentId === id ? { ...p, parentId: null } : p));
    this.spaces = withCounts(this.spaces, this.pages);
    this.revisions = this.revisions.filter((r) => r.pageId !== id);
    this.comments = this.comments.filter((c) => c.pageId !== id);
  },
  /** Move na árvore: novo pai (null = primeiro nível) e nova posição entre irmãos. */
  movePage(id, parentId, index) {
    const page = this.pages.find((p) => p.id === id);
    if (!page) return;
    // Limite de dois níveis: página com filhos continua no primeiro nível.
    if (parentId !== null && this.pages.some((p) => p.parentId === id)) return;
    if (parentId === id) return;
    const parent = parentId !== null ? this.pages.find((p) => p.id === parentId) : undefined;
    if (parentId !== null && (!parent || parent.parentId !== null)) return;

    const siblings = this.pages
      .filter((p) => p.id !== id && p.spaceId === page.spaceId && p.parentId === parentId)
      .sort(byOrder);
    const at = Math.max(0, Math.min(index, siblings.length));
    const ordered = [...siblings.slice(0, at), page, ...siblings.slice(at)];
    page.parentId = parentId;
    ordered.forEach((p, i) => {
      const row = this.pages.find((x) => x.id === p.id);
      if (row) row.order = i;
    });
    this.persist();
  },
  setStatus(id, status) {
    const p = this.pages.find((x) => x.id === id);
    if (!p) return;
    p.status = status;
    p.updatedAt = new Date().toISOString();
    this.persist();
  },
  markReviewed(id) {
    const p = this.pages.find((x) => x.id === id);
    if (!p) return;
    p.lastReviewedAt = new Date().toISOString();
    if (p.status === 'revisar') p.status = 'publicada';
    this.persist();
  },
  vote(id, helpful) {
    const p = this.pages.find((x) => x.id === id);
    if (!p) return;
    if (helpful) p.helpful += 1;
    else p.notHelpful += 1;
    this.persist();
  },

  // ── Revisões ──
  restoreRevision(revisionId) {
    const revision = this.revisions.find((r) => r.id === revisionId);
    if (!revision) return;
    const page = this.pages.find((p) => p.id === revision.pageId);
    if (!page) return;

    // O corpo atual entra no histórico antes de ser substituído.
    this.revisions.push({
      id: nextId(this.revisions),
      pageId: page.id,
      authorId: page.authorId,
      at: new Date().toISOString(),
      summary: 'Versão substituída por uma restauração',
      blocksBefore: clone(page.blocks),
    });
    page.blocks = clone(revision.blocksBefore);
    page.updatedAt = new Date().toISOString();
  },

  // ── Comentários ──
  addComment(data) {
    const comment = {
      ...data,
      id: nextId(this.comments),
      at: new Date().toISOString(),
      resolved: false,
    };
    this.comments.push(comment);
    return comment;
  },
  toggleResolved(id) {
    const c = this.comments.find((x) => x.id === id);
    if (c) c.resolved = !c.resolved;
    this.persist();
  },
  removeComment(id) {
    this.comments = this.comments.filter((c) => c.id !== id && c.parentId !== id);
  },

  reset() {
    const fresh = seed();
    this.spaces = fresh.spaces;
    this.pages = fresh.pages;
    this.revisions = fresh.revisions;
    this.comments = fresh.comments;
    this.members = fresh.members;
    this.persist();
  },

  // ── Lookups ──
  spaceById(id) {
    return this.spaces.find((s) => s.id === id) ?? null;
  },
  spaceBySlug(slug) {
    return this.spaces.find((s) => s.slug === slug) ?? null;
  },
  pageById(id) {
    return this.pages.find((p) => p.id === id) ?? null;
  },
  pageBySlug(slug) {
    return this.pages.find((p) => p.slug === slug) ?? null;
  },
  memberById(id) {
    return this.members.find((m) => m.id === id) ?? null;
  },
});

// ─── Editor store — key: wk-editor ───────────────────────────────────────────
// Mirrors wiki/react stores/editor.ts: um rascunho com ações por bloco.
const today = () => new Date().toISOString();

const EMPTY_DRAFT = () => ({
  id: null,
  title: '',
  slug: '',
  excerpt: '',
  blocks: [{ type: 'paragraph', text: '' }],
  spaceId: 1,
  parentId: null,
  tags: [],
  status: 'rascunho',
  authorId: 1,
  reviewEveryDays: 180,
  lastReviewedAt: today(),
  summary: '',
});

/** Bloco vazio do tipo pedido, já com os campos que aquele tipo usa. */
function emptyBlock(type) {
  if (type === 'list') return { type, items: [''] };
  if (type === 'table') return { type, rows: [['Coluna', 'Coluna'], ['', '']] };
  if (type === 'callout') return { type, text: '', tone: 'info' };
  if (type === 'code') return { type, text: '', lang: 'bash' };
  return { type, text: '' };
}

const savedEditor = load('wk-editor', {});
Alpine.store('editor', {
  draft: savedEditor.draft ?? EMPTY_DRAFT(),
  dirty: savedEditor.dirty ?? false,

  init() {
    Alpine.effect(() => {
      this.dirty;
      this.draft.blocks.length;
      this.draft.tags.length;
      save('wk-editor', { draft: this.draft, dirty: this.dirty });
    });
  },

  loadFrom(page) {
    this.draft = {
      id: page.id,
      title: page.title,
      slug: page.slug,
      excerpt: page.excerpt,
      blocks: clone(page.blocks),
      spaceId: page.spaceId,
      parentId: page.parentId,
      tags: [...page.tags],
      status: page.status,
      authorId: page.authorId,
      reviewEveryDays: page.reviewEveryDays,
      lastReviewedAt: page.lastReviewedAt,
      summary: '',
    };
    this.dirty = false;
  },
  startNew(spaceId) {
    this.draft = { ...EMPTY_DRAFT(), spaceId: spaceId ?? 1, lastReviewedAt: today() };
    this.dirty = false;
  },
  patch(patch) {
    this.draft = { ...this.draft, ...patch };
    this.dirty = true;
  },
  touch() {
    this.dirty = true;
    save('wk-editor', { draft: this.draft, dirty: this.dirty });
  },
  setBlockType(index, type) {
    // Trocar o tipo de um bloco limpa o conteúdo dele (igual ao React).
    this.draft.blocks.splice(index, 1, emptyBlock(type));
    this.touch();
  },
  addBlock(type, at) {
    this.draft.blocks.splice(at ?? this.draft.blocks.length, 0, emptyBlock(type));
    this.touch();
  },
  removeBlock(index) {
    this.draft.blocks.splice(index, 1);
    if (!this.draft.blocks.length) this.draft.blocks.push({ type: 'paragraph', text: '' });
    this.touch();
  },
  moveBlock(index, direction) {
    const target = index + direction;
    if (target < 0 || target >= this.draft.blocks.length) return;
    const blocks = this.draft.blocks;
    [blocks[index], blocks[target]] = [blocks[target], blocks[index]];
    this.touch();
  },

  // ── Lista ──
  addListItem(index) {
    const block = this.draft.blocks[index];
    if (!block.items) block.items = [];
    block.items.push('');
    this.touch();
  },
  removeListItem(index, j) {
    const block = this.draft.blocks[index];
    if (block.items) block.items.splice(j, 1);
    this.touch();
  },

  // ── Tabela ──
  setCell(index, row, col, value) {
    const block = this.draft.blocks[index];
    if (block.rows && block.rows[row]) block.rows[row][col] = value;
    this.touch();
  },
  addRow(index) {
    const block = this.draft.blocks[index];
    if (!block.rows) block.rows = [['Coluna', 'Coluna']];
    const cols = block.rows[0]?.length ?? 2;
    block.rows.push(new Array(cols).fill(''));
    this.touch();
  },
  addColumn(index) {
    const block = this.draft.blocks[index];
    if (!block.rows) block.rows = [[]];
    block.rows.forEach((r) => r.push(''));
    this.touch();
  },
  removeRow(index, row) {
    const block = this.draft.blocks[index];
    if (!block.rows) return;
    block.rows.splice(row, 1);
    if (!block.rows.length) block.rows.push(['', '']);
    this.touch();
  },
  removeColumn(index) {
    const block = this.draft.blocks[index];
    if (!block.rows) return;
    block.rows.forEach((r) => {
      if (r.length > 1) r.pop();
    });
    this.touch();
  },

  // ── Tags ──
  addTag(value) {
    const tag = (value || '').trim();
    if (!tag || this.draft.tags.includes(tag)) return false;
    this.draft.tags.push(tag);
    this.touch();
    return true;
  },
  removeTag(tag) {
    this.draft.tags = this.draft.tags.filter((x) => x !== tag);
    this.touch();
  },

  markClean() {
    this.dirty = false;
    save('wk-editor', { draft: this.draft, dirty: this.dirty });
  },
  reset() {
    this.draft = EMPTY_DRAFT();
    this.dirty = false;
  },
});

// ─── Shared helpers exposed to Alpine x-data components ──────────────────────
// Ported from wiki/react src/data/query.ts + lib/format.ts + data/mock.ts.

// ---- Imagens (mirror mock.ts wkImage) ----
const IMG = {
  work: [
    '1497366216548-37526070297c', '1497366811353-6870744d04b2', '1542744173-8e7e53415bb0',
    '1568992687947-868a62a9f521', '1521737711867-e3b97375f902', '1504384308090-c894fdcc538d',
    '1560264280-88b68371db39', '1486312338219-ce68d2c6f44d', '1521791136064-7986c2920216',
    '1560472354-b33ff0c44a43', '1516321318423-f06f85e504b3', '1600880292203-757bb62b4baf',
  ],
  people: [
    '1500648767791-00dcc994a43e', '1494790108377-be9c29b29330', '1507003211169-0a1dd7228f2d',
    '1438761681033-6461ffad8d80', '1633332755192-727a05c4013d', '1573496359142-b8d87734a5a2',
  ],
};
function imgHash(s) {
  let h = 0;
  for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0;
  return h;
}
function imgCategory(seed) {
  return /author|avatar|member|people|person|profile|staff|team|user/.test((seed || '').toLowerCase())
    ? 'people'
    : 'work';
}
function wkImage(seed, w = 960, h = 640) {
  const ids = IMG[imgCategory(seed)];
  const id = ids[imgHash('wk-' + seed) % ids.length];
  return `https://images.unsplash.com/photo-${id}?w=${w}&h=${h}&fit=crop&q=70&auto=format`;
}

// ---- Lookups ----
const spaceById = (list, id) => list.find((s) => s.id === id);
const spaceBySlug = (list, slug) => list.find((s) => s.slug === slug);
const pageById = (list, id) => list.find((p) => p.id === id);
const pageBySlug = (list, slug) => list.find((p) => p.slug === slug);
const memberById = (list, id) => list.find((m) => m.id === id);

/** Slug simples, usado no editor e nas âncoras do sumário. */
function slugify(value) {
  return (value || '')
    .normalize('NFD')
    .replace(/[̀-ͯ]/g, '')
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/(^-|-$)/g, '');
}

// ---- Árvore de páginas ----
const pagesOfSpace = (list, spaceId) => list.filter((p) => p.spaceId === spaceId).sort(byOrder);

function rootPages(list, spaceId) {
  return list
    .filter((p) => p.parentId === null && (spaceId === undefined || p.spaceId === spaceId))
    .sort(byOrder);
}

const childrenOf = (list, parentId) => list.filter((p) => p.parentId === parentId).sort(byOrder);

/** Árvore de dois níveis de um espaço (ou de todos, sem `spaceId`). */
function buildTree(list, spaceId) {
  return rootPages(list, spaceId).map((page) => ({ page, children: childrenOf(list, page.id) }));
}

/** Páginas que podem ser pai da página informada (nível 1, sem ciclo). */
function possibleParents(list, page) {
  return rootPages(list, page.spaceId).filter((p) => p.id !== page.id);
}

/** Uma página com filhos não pode virar filha de ninguém (limite de 2 níveis). */
const canNest = (list, pageId) => childrenOf(list, pageId).length === 0;

// ---- Sumário lateral ----
/** Sumário gerado dos blocos `heading`, com âncoras únicas. */
function tocFromBlocks(blocks) {
  const used = new Map();
  const items = [];
  (blocks || []).forEach((block, blockIndex) => {
    if (block.type !== 'heading' || !block.text) return;
    const base = slugify(block.text) || `secao-${blockIndex}`;
    const seen = used.get(base) ?? 0;
    used.set(base, seen + 1);
    items.push({ id: seen === 0 ? base : `${base}-${seen + 1}`, text: block.text, blockIndex });
  });
  return items;
}

// ---- Texto e busca ----
function blockText(block) {
  if (!block) return '';
  if (block.type === 'list') return (block.items ?? []).join(' ');
  if (block.type === 'table') return (block.rows ?? []).map((r) => r.join(' ')).join(' ');
  return block.text ?? '';
}

const pageText = (page) => [page.title, page.excerpt, ...page.blocks.map(blockText)].join(' ');

/** Minutos de leitura estimados a 200 palavras por minuto. */
function readingMinutes(blocks) {
  const words = (blocks || []).map(blockText).join(' ').trim().split(/\s+/).filter(Boolean).length;
  return Math.max(1, Math.round(words / 200));
}

/** Trecho com o termo destacado, para os resultados de busca. */
function makeSnippet(text, term, radius = 90) {
  const clean = (text || '').replace(/\s+/g, ' ').trim();
  const needle = (term || '').trim().toLowerCase();
  if (!needle) return { before: clean.slice(0, radius * 2), match: '', after: '' };
  const at = clean.toLowerCase().indexOf(needle);
  if (at === -1) return { before: clean.slice(0, radius * 2), match: '', after: '' };
  const start = Math.max(0, at - radius);
  const end = Math.min(clean.length, at + needle.length + radius);
  return {
    before: (start > 0 ? '… ' : '') + clean.slice(start, at),
    match: clean.slice(at, at + needle.length),
    after: clean.slice(at + needle.length, end) + (end < clean.length ? ' …' : ''),
  };
}

function filterPages(list, f = {}) {
  const term = (f.search ?? '').trim().toLowerCase();
  return list.filter((p) => {
    if (f.onlyPublished && p.status === 'rascunho') return false;
    if (f.spaceId && f.spaceId !== 'all' && p.spaceId !== Number(f.spaceId)) return false;
    if (f.status && f.status !== 'all' && p.status !== f.status) return false;
    if (f.authorId && f.authorId !== 'all' && p.authorId !== Number(f.authorId)) return false;
    if (f.tag && f.tag !== 'all' && !p.tags.includes(f.tag)) return false;
    if (!term) return true;
    return pageText(p).toLowerCase().includes(term);
  });
}

/** Busca da central de ajuda: título vale mais que corpo. */
function searchPages(list, term, f = {}) {
  const needle = (term || '').trim().toLowerCase();
  const scoped = filterPages(list, { ...f, onlyPublished: f.onlyPublished ?? true });
  if (!needle) {
    return [...scoped]
      .sort((a, b) => b.views - a.views)
      .map((page) => ({ page, snippet: makeSnippet(page.excerpt, ''), score: 0 }));
  }
  return scoped
    .map((page) => {
      const title = page.title.toLowerCase();
      const excerpt = page.excerpt.toLowerCase();
      const body = page.blocks.map(blockText).join(' ');
      let score = 0;
      if (title.includes(needle)) score += 10;
      if (excerpt.includes(needle)) score += 4;
      if (page.tags.some((tag) => tag.toLowerCase().includes(needle))) score += 3;
      if (body.toLowerCase().includes(needle)) score += 2;
      const source = excerpt.includes(needle)
        ? page.excerpt
        : body.toLowerCase().includes(needle)
          ? body
          : page.excerpt;
      return { page, snippet: makeSnippet(source, needle), score };
    })
    .filter((hit) => hit.score > 0)
    .sort((a, b) => b.score - a.score || b.page.views - a.page.views);
}

function allTags(list) {
  const seen = [];
  for (const page of list) for (const tag of page.tags) if (!seen.includes(tag)) seen.push(tag);
  return seen.sort((a, b) => a.localeCompare(b));
}

function popularPages(list, limit = 5) {
  return [...list]
    .filter((p) => p.status !== 'rascunho')
    .sort((a, b) => b.views - a.views)
    .slice(0, limit);
}

const recentlyUpdated = (list, limit = 5) =>
  [...list].sort((a, b) => b.updatedAt.localeCompare(a.updatedAt)).slice(0, limit);

/** Páginas parecidas: mesmo espaço primeiro, depois tags em comum. */
function relatedPages(list, current, limit = 4) {
  const score = (p) => {
    let s = 0;
    if (p.spaceId === current.spaceId) s += 3;
    if (p.parentId === current.parentId && current.parentId !== null) s += 2;
    s += p.tags.filter((tag) => current.tags.includes(tag)).length * 2;
    return s;
  };
  return list
    .filter((p) => p.id !== current.id && p.status !== 'rascunho')
    .map((p) => ({ p, s: score(p) }))
    .filter((row) => row.s > 0)
    .sort((a, b) => b.s - a.s || b.p.views - a.p.views)
    .slice(0, limit)
    .map((row) => row.p);
}

// ---- Revisão / página desatualizada ----
const DAY_MS = 24 * 60 * 60 * 1000;

/** Data em que a página precisa ser revisada de novo. */
const reviewDueAt = (page) => new Date(new Date(page.lastReviewedAt).getTime() + page.reviewEveryDays * DAY_MS);

/** Dias de atraso da revisão (0 quando ainda está em dia). */
function daysOverdue(page, now = new Date()) {
  const diff = now.getTime() - reviewDueAt(page).getTime();
  return diff <= 0 ? 0 : Math.floor(diff / DAY_MS);
}

/** Dias que faltam para a próxima revisão (0 quando já venceu). */
function daysUntilReview(page, now = new Date()) {
  const diff = reviewDueAt(page).getTime() - now.getTime();
  return diff <= 0 ? 0 : Math.ceil(diff / DAY_MS);
}

/** Página desatualizada: lastReviewedAt + reviewEveryDays já passou. */
const isStale = (page, now = new Date()) => daysOverdue(page, now) > 0;

/** Fila de revisões, da mais atrasada para a menos atrasada. */
function reviewQueue(list, now = new Date()) {
  return list
    .filter((page) => isStale(page, now) || page.status === 'revisar')
    .map((page) => ({
      page,
      dueAt: reviewDueAt(page).toISOString(),
      daysOverdue: daysOverdue(page, now),
    }))
    .sort((a, b) => b.daysOverdue - a.daysOverdue || a.page.title.localeCompare(b.page.title));
}

const staleCount = (list, now = new Date()) => list.filter((page) => isStale(page, now)).length;

// ---- Comparação de versões ----
/** Assinatura usada para casar blocos iguais entre duas versões. */
const blockSignature = (block) => [block.type, block.tone ?? '', block.lang ?? '', blockText(block)].join('');

/**
 * Diff simples por bloco entre a versão antiga e a atual. Casa os blocos
 * idênticos por maior subsequência comum e classifica o resto em
 * alterado / removido / novo.
 */
function diffBlocks(before, after) {
  const a = before.map(blockSignature);
  const b = after.map(blockSignature);

  // Tabela da maior subsequência comum.
  const lcs = Array.from({ length: a.length + 1 }, () => new Array(b.length + 1).fill(0));
  for (let i = a.length - 1; i >= 0; i--) {
    for (let j = b.length - 1; j >= 0; j--) {
      lcs[i][j] = a[i] === b[j] ? lcs[i + 1][j + 1] + 1 : Math.max(lcs[i + 1][j], lcs[i][j + 1]);
    }
  }

  const rows = [];
  let i = 0;
  let j = 0;
  const pending = { removed: [], added: [] };

  const flush = () => {
    const pairs = Math.min(pending.removed.length, pending.added.length);
    for (let k = 0; k < pairs; k++) {
      rows.push({ kind: 'alterado', before: pending.removed[k], after: pending.added[k] });
    }
    for (let k = pairs; k < pending.removed.length; k++) {
      rows.push({ kind: 'removido', before: pending.removed[k] });
    }
    for (let k = pairs; k < pending.added.length; k++) {
      rows.push({ kind: 'novo', after: pending.added[k] });
    }
    pending.removed = [];
    pending.added = [];
  };

  while (i < a.length && j < b.length) {
    if (a[i] === b[j]) {
      flush();
      rows.push({ kind: 'igual', before: before[i], after: after[j] });
      i++;
      j++;
    } else if (lcs[i + 1][j] >= lcs[i][j + 1]) {
      pending.removed.push(before[i]);
      i++;
    } else {
      pending.added.push(after[j]);
      j++;
    }
  }
  while (i < a.length) {
    pending.removed.push(before[i]);
    i++;
  }
  while (j < b.length) {
    pending.added.push(after[j]);
    j++;
  }
  flush();

  return rows;
}

function diffSummary(rows) {
  return rows.reduce((acc, row) => ({ ...acc, [row.kind]: acc[row.kind] + 1 }), {
    igual: 0,
    alterado: 0,
    removido: 0,
    novo: 0,
  });
}

// ---- Revisões e comentários ----
const revisionsOfPage = (list, pageId) =>
  list.filter((r) => r.pageId === pageId).sort((a, b) => b.at.localeCompare(a.at));

const commentsOfPage = (list, pageId) =>
  list.filter((c) => c.pageId === pageId).sort((a, b) => a.at.localeCompare(b.at));

const openComments = (list) => list.filter((c) => !c.resolved);

/** Comentários de primeiro nível com as respostas aninhadas. */
function commentThreads(list, pageId) {
  const scoped = pageId === undefined ? list : list.filter((c) => c.pageId === pageId);
  return scoped
    .filter((c) => c.parentId === null)
    .sort((a, b) => b.at.localeCompare(a.at))
    .map((comment) => ({
      comment,
      replies: list.filter((r) => r.parentId === comment.id).sort((a, b) => a.at.localeCompare(b.at)),
    }));
}

// ---- Números do painel ----
const countByStatus = (list, status) => list.filter((p) => p.status === status).length;
const totalViews = (list) => list.reduce((sum, p) => sum + p.views, 0);

function spaceStats(spaces, pages, now = new Date()) {
  return spaces.map((space) => {
    const rows = pages.filter((p) => p.spaceId === space.id);
    return {
      space,
      pages: rows.length,
      views: rows.reduce((sum, p) => sum + p.views, 0),
      stale: rows.filter((p) => isStale(p, now)).length,
    };
  });
}

/** Percentual de votos "foi útil" da página. */
function helpfulRate(page) {
  const total = page.helpful + page.notHelpful;
  return total === 0 ? 0 : Math.round((page.helpful / total) * 100);
}

// ---- Paginação ----
const paginate = (list, page, perPage) => list.slice((page - 1) * perPage, (page - 1) * perPage + perPage);
const pageCount = (total, perPage) => Math.max(1, Math.ceil(total / perPage));

// ---- Badges e pills (mirror ui/Badge.tsx + wk/StatusPill.tsx) ----
const BADGE_SOFT = {
  brand: 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',
  success: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
  warning: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
  error: 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500',
  gray: 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
};
const BADGE_SOLID = {
  brand: 'bg-brand-500 text-white',
  success: 'bg-success-500 text-white',
  warning: 'bg-warning-500 text-white',
  error: 'bg-error-500 text-white',
  gray: 'bg-gray-500 text-white',
};
const BADGE_DOT = {
  brand: 'bg-brand-500',
  success: 'bg-success-500',
  warning: 'bg-warning-500',
  error: 'bg-error-500',
  gray: 'bg-gray-400',
};
const PAGE_COLOR = { rascunho: 'gray', publicada: 'success', revisar: 'warning' };
const DIFF_COLOR = { igual: 'gray', alterado: 'warning', removido: 'error', novo: 'success' };
const DIFF_BORDER = {
  igual: 'border-themed',
  alterado: 'border-warning-300 dark:border-warning-500/40',
  removido: 'border-error-300 dark:border-error-500/40',
  novo: 'border-success-300 dark:border-success-500/40',
};

const badgeClass = (color = 'brand', variant = 'soft') =>
  (variant === 'solid' ? BADGE_SOLID : BADGE_SOFT)[color] ?? BADGE_SOFT.brand;
const badgeDotClass = (color = 'brand', variant = 'soft') =>
  variant === 'solid' ? 'bg-white' : BADGE_DOT[color] ?? BADGE_DOT.brand;
const pageColor = (status) => PAGE_COLOR[status] ?? 'gray';
const diffColor = (kind) => DIFF_COLOR[kind] ?? 'gray';
const diffBorder = (kind) => DIFF_BORDER[kind] ?? DIFF_BORDER.igual;

// ---- Destaques (mirror wk/PageBody.tsx) ----
const CALLOUT = {
  info: {
    wrap: 'border-blue-light-200 bg-blue-light-50 dark:border-blue-light-500/30 dark:bg-blue-light-500/10',
    icon: 'info',
    color: 'text-blue-light-500',
  },
  sucesso: {
    wrap: 'border-success-200 bg-success-50 dark:border-success-500/30 dark:bg-success-500/10',
    icon: 'check-circle',
    color: 'text-success-600',
  },
  aviso: {
    wrap: 'border-warning-200 bg-warning-50 dark:border-warning-500/30 dark:bg-warning-500/10',
    icon: 'alert-triangle',
    color: 'text-warning-600',
  },
  perigo: {
    wrap: 'border-error-200 bg-error-50 dark:border-error-500/30 dark:bg-error-500/10',
    icon: 'shield',
    color: 'text-error-500',
  },
};
const calloutWrap = (tone) => (CALLOUT[tone] ?? CALLOUT.info).wrap;
const calloutColor = (tone) => (CALLOUT[tone] ?? CALLOUT.info).color;
const calloutIcon = (tone) => (CALLOUT[tone] ?? CALLOUT.info).icon;

const TONE_CLASS = {
  info: 'border-blue-light-300 text-blue-light-500',
  sucesso: 'border-success-300 text-success-600',
  aviso: 'border-warning-300 text-warning-600',
  perigo: 'border-error-300 text-error-500',
};
const toneClass = (tone) => TONE_CLASS[tone] ?? TONE_CLASS.info;

const BLOCK_TYPES = ['paragraph', 'heading', 'list', 'quote', 'code', 'callout', 'table'];
const CALLOUT_TONES = ['info', 'sucesso', 'aviso', 'perigo'];

window.wkHelpers = {
  BLOCK_TYPES,
  CALLOUT_TONES,
  emptyBlock,
  wkImage,
  slugify,
  spaceById,
  spaceBySlug,
  pageById,
  pageBySlug,
  memberById,
  pagesOfSpace,
  rootPages,
  childrenOf,
  buildTree,
  possibleParents,
  canNest,
  tocFromBlocks,
  blockText,
  pageText,
  readingMinutes,
  makeSnippet,
  filterPages,
  searchPages,
  allTags,
  popularPages,
  recentlyUpdated,
  relatedPages,
  reviewDueAt: (page) => reviewDueAt(page).toISOString(),
  daysOverdue,
  daysUntilReview,
  isStale,
  reviewQueue,
  staleCount,
  blockSignature,
  diffBlocks,
  diffSummary,
  revisionsOfPage,
  commentsOfPage,
  openComments,
  commentThreads,
  countByStatus,
  totalViews,
  spaceStats,
  helpfulRate,
  paginate,
  pageCount,
  badgeClass,
  badgeDotClass,
  pageColor,
  diffColor,
  diffBorder,
  calloutWrap,
  calloutColor,
  calloutIcon,
  toneClass,
  formatCurrency: (v) => formatCurrency(v, i18n.lang),
  formatCompact: (v) => formatCompact(v, i18n.lang),
  formatNumber: (v) => formatNumber(v, i18n.lang),
  formatDate: (iso) => formatDate(iso, i18n.lang),
  formatDateTime: (iso) => formatDateTime(iso, i18n.lang),
  formatTime: (iso) => formatTime(iso, i18n.lang),
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
